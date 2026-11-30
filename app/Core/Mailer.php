<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Minimāls SMTP klients (STARTTLS + AUTH LOGIN). Ja SMTP nav konfigurēts,
 * vēstule tiek ierakstīta storage/logs/mail.log (ērti izstrādē).
 */
final class Mailer
{
    public static function send(string $to, string $subject, string $text): bool
    {
        $c = config('app.mail');
        $headers = [
            'From: Mācītava <' . $c['from'] . '>',
            'To: <' . $to . '>',
            'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
            'Date: ' . date('r'),
            'Message-ID: <' . bin2hex(random_bytes(8)) . '@macitava>',
        ];
        $message = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($text));

        if (!$c['host']) {
            file_put_contents(BASE_PATH . '/storage/logs/mail.log', "---- " . date('c') . " → $to\n$subject\n\n$text\n\n", FILE_APPEND);
            return true;
        }

        try {
            $fp = stream_socket_client("tcp://{$c['host']}:{$c['port']}", $errno, $errstr, 15);
            if (!$fp) {
                throw new \RuntimeException($errstr);
            }
            $read = function () use ($fp): string {
                $out = '';
                while (($line = fgets($fp, 515)) !== false) {
                    $out .= $line;
                    if (isset($line[3]) && $line[3] === ' ') {
                        break;
                    }
                }
                return $out;
            };
            $cmd = function (string $command, int $expect) use ($fp, $read): void {
                fwrite($fp, $command . "\r\n");
                $res = $read();
                if ((int) substr($res, 0, 3) !== $expect) {
                    throw new \RuntimeException("SMTP: $command → $res");
                }
            };
            $read();
            $cmd('EHLO macitava', 250);
            $cmd('STARTTLS', 220);
            stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            $cmd('EHLO macitava', 250);
            $cmd('AUTH LOGIN', 334);
            $cmd(base64_encode((string) $c['user']), 334);
            $cmd(base64_encode((string) $c['pass']), 235);
            $cmd('MAIL FROM:<' . $c['from'] . '>', 250);
            $cmd('RCPT TO:<' . $to . '>', 250);
            $cmd('DATA', 354);
            $cmd(str_replace("\r\n.", "\r\n..", $message) . "\r\n.", 250);
            fwrite($fp, "QUIT\r\n");
            fclose($fp);
            return true;
        } catch (\Throwable $e) {
            error_log('Mailer: ' . $e->getMessage());
            return false;
        }
    }
}
