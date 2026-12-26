<?php

declare(strict_types=1);

namespace App\Services;

use Core\Config;
use RuntimeException;
use Throwable;

defined('HPT_APP') or exit;

/** Báo có yêu cầu báo giá mới qua email (SMTP) và Telegram, sau khi đã trả phản hồi cho khách. */
final class LeadNotificationService
{
    private const LABELS = [
        'full_name' => 'Khách hàng', 'phone' => 'Điện thoại', 'email' => 'Email', 'company' => 'Đơn vị',
        'service_interest' => 'Nhu cầu', 'product_code' => 'Mã thiết bị', 'message' => 'Nội dung',
    ];

    private const CHANNELS = ['form' => 'Form báo giá', 'assistant' => 'Trợ lý HPT', 'video_cta' => 'Nút báo giá trên video'];

    private const LANGUAGES = ['vi' => 'Tiếng Việt', 'en' => 'Tiếng Anh', 'zh' => 'Tiếng Trung', 'ko' => 'Tiếng Hàn'];

    /**
     * Gọi trước khi xuất phản hồi: thư được gửi sau khi trình duyệt đã nhận xong kết quả.
     *
     * @param array<string, mixed> $lead
     */
    public function dispatch(array $lead): void
    {
        // Giữ phản hồi trong bộ đệm để biết độ dài và đóng kết nối trước khi gửi.
        ob_start();
        register_shutdown_function(function () use ($lead): void {
            $this->finishResponse();
            try {
                $this->sendMail($lead);
            } catch (Throwable $exception) {
                error_log('Gửi mail báo giá thất bại: ' . $exception->getMessage());
            }
            try {
                $this->sendTelegram($this->plainText($lead));
            } catch (Throwable $exception) {
                error_log('Gửi Telegram thất bại: ' . $exception->getMessage());
            }
        });
    }

    /**
     * Gửi thư mẫu từ nút "Gửi thử" trong admin. Lỗi được ném ra để hiển thị cho người dùng.
     *
     * @return list<string> các địa chỉ đã nhận
     */
    public function sendTest(): array
    {
        $config = MailSettings::current();
        $problem = MailSettings::problem($config);
        if ($problem !== null) {
            throw new RuntimeException($problem);
        }
        $sample = [
            'full_name' => 'Khách hàng mẫu (thư gửi thử)', 'phone' => '0900 000 000', 'email' => '',
            'company' => 'Công ty Mẫu', 'service_interest' => 'Kiểm tra cấu hình gửi mail', 'product_code' => 'TEST-01',
            'message' => 'Nếu bạn đọc được thư này, cấu hình SMTP của website đã hoạt động.',
            'source_page' => '/admin/settings', 'source_channel' => 'form', 'locale' => 'vi',
        ];
        (new SmtpMailer($config))->send('[Thử] ' . $this->subject($sample), $this->plainText($sample), $this->html($sample));
        return $config['to'];
    }

    private function finishResponse(): void
    {
        ignore_user_abort(true);
        set_time_limit(90);
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        if (function_exists('fastcgi_finish_request')) {
            while (ob_get_level() > 0) {
                ob_end_flush();
            }
            fastcgi_finish_request();
            return;
        }
        if (!headers_sent()) {
            // mod_php: tắt nén cho phản hồi này để Content-Length đúng và trình duyệt kết thúc ngay.
            if (function_exists('apache_setenv')) {
                apache_setenv('no-gzip', '1');
            }
            header('Connection: close');
            header('Content-Length: ' . (int) ob_get_length());
        }
        while (ob_get_level() > 0) {
            ob_end_flush();
        }
        flush();
    }

    /** @param array<string, mixed> $lead */
    private function sendMail(array $lead): void
    {
        $config = MailSettings::current();
        if (!$config['enabled']) {
            return;
        }
        $subject = $this->subject($lead);
        try {
            $problem = MailSettings::problem($config);
            if ($problem !== null) {
                throw new RuntimeException($problem);
            }
            (new SmtpMailer($config))->send($subject, $this->plainText($lead), $this->html($lead), (string) ($lead['email'] ?? '') ?: null);
            MailSettings::recordResult(true, "{$subject} → " . implode(', ', $config['to']));
        } catch (RuntimeException $exception) {
            MailSettings::recordResult(false, "{$subject}: {$exception->getMessage()}");
            throw $exception;
        }
    }

    /** @param array<string, mixed> $lead */
    private function subject(array $lead): string
    {
        $parts = array_filter(
            array_map(static fn (string $key): string => trim((string) ($lead[$key] ?? '')), ['full_name', 'phone', 'product_code']),
            static fn (string $value): bool => $value !== ''
        );
        return mb_substr('[Báo giá] ' . implode(' - ', $parts), 0, 180);
    }

    /**
     * Các dòng thông tin có giá trị, theo thứ tự hiển thị.
     *
     * @param array<string, mixed> $lead
     * @return array<string, string>
     */
    private function rows(array $lead): array
    {
        $rows = [];
        foreach (self::LABELS as $key => $label) {
            $value = trim((string) ($lead[$key] ?? ''));
            if ($value !== '') {
                $rows[$label] = $value;
            }
        }
        $channel = (string) ($lead['source_channel'] ?? 'form');
        $rows['Gửi từ'] = self::CHANNELS[$channel] ?? $channel;
        $page = trim((string) ($lead['source_page'] ?? ''));
        if ($page !== '') {
            $rows['Trang khách đang xem'] = str_starts_with($page, '/') ? $this->siteUrl($page) : $page;
        }
        $language = (string) ($lead['locale'] ?? '');
        if (isset(self::LANGUAGES[$language])) {
            $rows['Ngôn ngữ'] = self::LANGUAGES[$language];
        }
        $rows['Thời gian'] = date('H:i d/m/Y');
        return $rows;
    }

    /** @param array<string, mixed> $lead */
    private function plainText(array $lead): string
    {
        $lines = ['[HPT Media] Yêu cầu báo giá mới', ''];
        foreach ($this->rows($lead) as $label => $value) {
            $lines[] = "{$label}: {$value}";
        }
        $lines[] = '';
        $lines[] = 'Xử lý yêu cầu: ' . $this->siteUrl('/admin/leads');
        return implode("\n", $lines);
    }

    /** @param array<string, mixed> $lead */
    private function html(array $lead): string
    {
        $rows = '';
        foreach ($this->rows($lead) as $label => $value) {
            $cell = nl2br(e($value), false);
            if ($label === self::LABELS['phone']) {
                $cell = '<a href="tel:' . e(preg_replace('/[^\d+]/', '', $value)) . '" style="color:#0b63ce;font-weight:600;">' . $cell . '</a>';
            } elseif ($label === self::LABELS['email']) {
                $cell = '<a href="mailto:' . e($value) . '" style="color:#0b63ce;">' . $cell . '</a>';
            }
            $rows .= '<tr><td style="padding:8px 12px;border-bottom:1px solid #e6eaf0;color:#5b6577;white-space:nowrap;vertical-align:top;">' . e($label)
                . '</td><td style="padding:8px 12px;border-bottom:1px solid #e6eaf0;color:#101828;word-break:break-word;">' . $cell . '</td></tr>';
        }
        return '<!doctype html><html lang="vi"><body style="margin:0;padding:16px;background:#f4f6fa;font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:1.5;">'
            . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #e6eaf0;border-radius:10px;border-collapse:separate;">'
            . '<tr><td style="padding:14px 16px;background:#0b1a33;color:#ffffff;border-radius:9px 9px 0 0;font-size:16px;">Yêu cầu báo giá mới</td></tr>'
            . '<tr><td style="padding:6px 4px;"><table role="presentation" width="100%" cellpadding="0" cellspacing="0">' . $rows . '</table></td></tr>'
            . '<tr><td style="padding:12px 16px 18px;"><a href="' . e($this->siteUrl('/admin/leads')) . '" style="display:inline-block;padding:9px 16px;background:#0b63ce;color:#ffffff;text-decoration:none;border-radius:7px;">Mở danh sách yêu cầu</a></td></tr>'
            . '</table></body></html>';
    }

    /** Liên kết tuyệt đối trong thư (APP_URL, chưa cấu hình thì dùng tên miền chính thức). */
    private function siteUrl(string $path): string
    {
        $base = (string) Config::get('app.url', '');
        return ($base !== '' ? $base : 'https://media.haiphongtech.vn') . '/' . ltrim($path, '/');
    }

    private function sendTelegram(string $text): void
    {
        $token = (string) Config::get('app.telegram.token');
        $chat = (string) Config::get('app.telegram.chat_id');
        if ($token === '' || $chat === '') {
            return;
        }
        $curl = curl_init("https://api.telegram.org/bot{$token}/sendMessage");
        curl_setopt_array($curl, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => ['chat_id' => $chat, 'text' => mb_substr($text, 0, 4000)],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT        => 6,
        ]);
        if (curl_exec($curl) === false) {
            throw new RuntimeException(curl_error($curl));
        }
    }
}
