<?php

declare(strict_types=1);

namespace App\Services;

use Core\Config;
use Throwable;

defined('HPT_APP') or exit;

/** Gửi cảnh báo Lead mới qua Telegram / SMTP sau khi đã trả phản hồi cho khách. */
final class LeadNotificationService
{
    /** @param array<string, mixed> $lead */
    public function dispatch(array $lead): void
    {
        if (!$this->configured()) {
            return;
        }
        register_shutdown_function(function () use ($lead): void {
            // Đóng kết nối với trình duyệt trước, gửi thông báo sau (không chặn người dùng).
            if (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            } else {
                while (ob_get_level() > 0) {
                    ob_end_flush();
                }
                flush();
            }
            foreach (['telegram', 'mail'] as $channel) {
                try {
                    $this->{$channel}($this->message($lead));
                } catch (Throwable $exception) {
                    error_log("Gửi thông báo lead ({$channel}) thất bại: " . $exception->getMessage());
                }
            }
        });
    }

    private function configured(): bool
    {
        return (Config::get('app.telegram.token') !== '' && Config::get('app.telegram.chat_id') !== '')
            || (Config::get('app.smtp.host') !== '' && Config::get('app.smtp.to') !== '');
    }

    /** @param array<string, mixed> $lead */
    private function message(array $lead): string
    {
        $lines = ['[HPT Media] Yêu cầu tư vấn mới'];
        $labels = [
            'full_name' => 'Khách', 'phone' => 'Điện thoại', 'email' => 'Email', 'company' => 'Đơn vị',
            'service_interest' => 'Nhu cầu', 'product_code' => 'Mã thiết bị', 'message' => 'Nội dung', 'source_page' => 'Trang',
        ];
        foreach ($labels as $key => $label) {
            $value = trim((string) ($lead[$key] ?? ''));
            if ($value !== '') {
                $lines[] = "{$label}: {$value}";
            }
        }
        return implode("\n", $lines);
    }

    private function telegram(string $text): void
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
            throw new \RuntimeException(curl_error($curl));
        }
    }

    private function mail(string $text): void
    {
        $smtp = (array) Config::get('app.smtp');
        if ($smtp['host'] === '' || $smtp['to'] === '') {
            return;
        }
        $host = ($smtp['encryption'] === 'ssl' ? 'ssl://' : '') . $smtp['host'];
        $socket = @fsockopen($host, (int) $smtp['port'], $errorNumber, $errorText, 6);
        if ($socket === false) {
            throw new \RuntimeException("SMTP: {$errorText} ({$errorNumber})");
        }
        stream_set_timeout($socket, 8);

        $read = static function () use ($socket): string {
            $response = '';
            while (($line = fgets($socket, 515)) !== false) {
                $response .= $line;
                if (($line[3] ?? ' ') === ' ') {
                    break;
                }
            }
            return $response;
        };
        $command = static function (string $line, string $expect) use ($socket, $read): void {
            if ($line !== '') {
                fwrite($socket, $line . "\r\n");
            }
            $response = $read();
            if (!str_starts_with($response, $expect)) {
                throw new \RuntimeException('SMTP phản hồi: ' . trim($response));
            }
        };

        try {
            $command('', '220');
            $command('EHLO media.haiphongtech.vn', '250');
            if ($smtp['encryption'] === 'tls') {
                $command('STARTTLS', '220');
                if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    throw new \RuntimeException('Không bật được TLS.');
                }
                $command('EHLO media.haiphongtech.vn', '250');
            }
            if ($smtp['username'] !== '') {
                $command('AUTH LOGIN', '334');
                $command(base64_encode($smtp['username']), '334');
                $command(base64_encode($smtp['password']), '235');
            }
            $from = str_replace(["\r", "\n"], '', $smtp['from']);
            $to = str_replace(["\r", "\n"], '', $smtp['to']);
            $command("MAIL FROM:<{$from}>", '250');
            $command("RCPT TO:<{$to}>", '250');
            $command('DATA', '354');
            $headers = [
                "From: Hai Phong Tech Media <{$from}>",
                "To: <{$to}>",
                'Subject: =?UTF-8?B?' . base64_encode('Yêu cầu tư vấn mới từ media.haiphongtech.vn') . '?=',
                'Date: ' . date(DATE_RFC2822),
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
            ];
            $command(implode("\r\n", $headers) . "\r\n\r\n" . rtrim(chunk_split(base64_encode($text))) . "\r\n.", '250');
            fwrite($socket, "QUIT\r\n");
        } finally {
            fclose($socket);
        }
    }
}
