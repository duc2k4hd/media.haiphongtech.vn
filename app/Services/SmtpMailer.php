<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

defined('HPT_APP') or exit;

/**
 * Gửi mail qua SMTP (SSL, STARTTLS hoặc không mã hóa) với AUTH LOGIN / PLAIN.
 * Chứng chỉ máy chủ luôn được kiểm tra. Lỗi được trả về bằng tiếng Việt kèm câu trả lời của máy chủ.
 */
final class SmtpMailer
{
    private const CONNECT_TIMEOUT = 10;
    private const READ_TIMEOUT = 15;

    /** @var resource|null */
    private $socket = null;

    /** Phản hồi EHLO gần nhất, dùng để chọn cách đăng nhập. */
    private string $features = '';

    /** @param array<string, mixed> $config kết quả của MailSettings::current() */
    public function __construct(private readonly array $config)
    {
    }

    /** Gửi một thư tới mọi người nhận trong cấu hình. */
    public function send(string $subject, string $text, string $html, ?string $replyTo = null): void
    {
        $from = $this->address((string) $this->config['from'], 'Email gửi');
        $recipients = array_map(fn (string $to): string => $this->address($to, 'Email nhận'), (array) $this->config['to']);
        if ($recipients === []) {
            throw new RuntimeException('Chưa nhập email nhận.');
        }

        try {
            $this->connect();
            if ((string) $this->config['username'] !== '') {
                $this->authenticate();
            }
            $this->command("MAIL FROM:<{$from}>", ['250'], "Máy chủ từ chối địa chỉ gửi {$from}");
            foreach ($recipients as $to) {
                $this->command("RCPT TO:<{$to}>", ['250', '251'], "Máy chủ từ chối địa chỉ nhận {$to}");
            }
            $this->command('DATA', ['354'], 'Máy chủ không nhận nội dung thư');
            $this->command($this->compose($from, $recipients, $subject, $text, $html, $replyTo) . "\r\n.", ['250'], 'Máy chủ từ chối thư');
            fwrite($this->socket, "QUIT\r\n");
        } finally {
            if (is_resource($this->socket)) {
                fclose($this->socket);
            }
            $this->socket = null;
        }
    }

    private function connect(): void
    {
        $host = (string) $this->config['host'];
        $port = (int) $this->config['port'];
        $encryption = (string) $this->config['encryption'];
        $context = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'peer_name' => $host]]);

        $warnings = [];
        set_error_handler(static function (int $level, string $message) use (&$warnings): bool {
            $warnings[] = preg_replace('/^[a-z_]+\(\):\s*/', '', $message);
            return true;
        });
        try {
            $socket = stream_socket_client(
                ($encryption === 'ssl' ? 'ssl://' : 'tcp://') . "{$host}:{$port}",
                $errorNumber,
                $errorText,
                self::CONNECT_TIMEOUT,
                STREAM_CLIENT_CONNECT,
                $context
            );
        } finally {
            restore_error_handler();
        }
        if ($socket === false) {
            $detail = implode(' ', $warnings) ?: (string) $errorText;
            throw new RuntimeException("Không kết nối được tới {$host}:{$port}. Kiểm tra máy chủ, cổng và kiểu mã hóa (465 dùng SSL/TLS, 587 dùng STARTTLS). Chi tiết: " . $this->clean($detail));
        }
        $this->socket = $socket;
        stream_set_timeout($socket, self::READ_TIMEOUT);

        $this->command('', ['220'], "Máy chủ {$host}:{$port} không phản hồi lời chào SMTP (kiểm tra cổng và kiểu mã hóa)");
        $this->features = $this->command('EHLO ' . $this->domain(), ['250'], 'Máy chủ từ chối EHLO');

        if ($encryption === 'tls') {
            $this->command('STARTTLS', ['220'], 'Máy chủ không hỗ trợ STARTTLS (thử chọn SSL/TLS cổng 465)');
            $warnings = [];
            set_error_handler(static function (int $level, string $message) use (&$warnings): bool {
                $warnings[] = preg_replace('/^[a-z_]+\(\):\s*/', '', $message);
                return true;
            });
            try {
                $enabled = stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            } finally {
                restore_error_handler();
            }
            if ($enabled !== true) {
                throw new RuntimeException('Không bật được TLS. Tên máy chủ phải khớp chứng chỉ SSL. Chi tiết: ' . $this->clean(implode(' ', $warnings)));
            }
            $this->features = $this->command('EHLO ' . $this->domain(), ['250'], 'Máy chủ từ chối EHLO sau TLS');
        }
    }

    private function authenticate(): void
    {
        $username = (string) $this->config['username'];
        $password = (string) $this->config['password'];
        $failure = 'Đăng nhập SMTP thất bại (kiểm tra tên đăng nhập và mật khẩu)';

        if (preg_match('/^250[ -]AUTH\b(.*)$/mi', $this->features, $match) === 1
            && stripos($match[1], 'LOGIN') === false && stripos($match[1], 'PLAIN') !== false) {
            $this->command('AUTH PLAIN ' . base64_encode("\0{$username}\0{$password}"), ['235'], $failure);
            return;
        }
        $this->command('AUTH LOGIN', ['334'], 'Máy chủ không cho đăng nhập (có thể cần bật mã hóa)');
        $this->command(base64_encode($username), ['334'], $failure);
        $this->command(base64_encode($password), ['235'], $failure);
    }

    /**
     * @param list<string> $expect mã phản hồi chấp nhận
     */
    private function command(string $line, array $expect, string $failure): string
    {
        if ($line !== '' && @fwrite($this->socket, $line . "\r\n") === false) {
            throw new RuntimeException($failure . ': mất kết nối.');
        }
        $response = '';
        while (($part = fgets($this->socket, 1024)) !== false) {
            $response .= $part;
            if (($part[3] ?? ' ') === ' ') {
                break;
            }
        }
        if (!in_array(substr($response, 0, 3), $expect, true)) {
            $reply = $response === '' ? 'không có phản hồi (hết thời gian chờ).' : $this->clean($response);
            throw new RuntimeException("{$failure}: {$reply}");
        }
        return $response;
    }

    /** @param list<string> $recipients */
    private function compose(string $from, array $recipients, string $subject, string $text, string $html, ?string $replyTo): string
    {
        $boundary = 'hpt-' . bin2hex(random_bytes(12));
        $headers = [
            'Date: ' . date(DATE_RFC2822),
            'From: ' . $this->encodeHeader((string) $this->config['from_name']) . " <{$from}>",
            'To: ' . implode(",\r\n ", array_map(static fn (string $to): string => "<{$to}>", $recipients)),
            'Subject: ' . $this->encodeHeader($subject),
            'Message-ID: <' . bin2hex(random_bytes(16)) . '@' . substr((string) strrchr($from, '@'), 1) . '>',
            'MIME-Version: 1.0',
            'Auto-Submitted: auto-generated',
            "Content-Type: multipart/alternative; boundary=\"{$boundary}\"",
        ];
        if ($replyTo !== null && filter_var($replyTo, FILTER_VALIDATE_EMAIL) !== false) {
            $headers[] = "Reply-To: <{$replyTo}>";
        }

        $body = '';
        foreach (['text/plain' => $text, 'text/html' => $html] as $type => $content) {
            $body .= "--{$boundary}\r\nContent-Type: {$type}; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
                . chunk_split(base64_encode($content));
        }
        return implode("\r\n", $headers) . "\r\n\r\n" . $body . "--{$boundary}--";
    }

    /** Mã hóa tiêu đề tiếng Việt, chia nhỏ theo ký tự để không vỡ dấu. */
    private function encodeHeader(string $value): string
    {
        $value = trim((string) preg_replace('/[\x00-\x1F\x7F]+/', ' ', $value));
        $words = [];
        for ($offset = 0, $length = strlen($value); $offset < $length; $offset += strlen($chunk)) {
            $chunk = mb_strcut($value, $offset, 45, 'UTF-8');
            if ($chunk === '') {
                break;
            }
            $words[] = '=?UTF-8?B?' . base64_encode($chunk) . '?=';
        }
        return implode("\r\n ", $words);
    }

    private function address(string $email, string $label): string
    {
        $email = trim($email);
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new RuntimeException("{$label} không hợp lệ: " . $this->clean($email));
        }
        return $email;
    }

    /** Tên miền dùng cho EHLO, lấy theo email gửi. */
    private function domain(): string
    {
        $domain = substr((string) strrchr((string) $this->config['from'], '@'), 1);
        return preg_match('/^[A-Za-z0-9.\-]+$/', $domain) === 1 ? $domain : 'localhost';
    }

    private function clean(string $text): string
    {
        $text = trim((string) preg_replace('/\s+/', ' ', $text));
        return mb_substr(mb_scrub($text, 'UTF-8'), 0, 300);
    }
}
