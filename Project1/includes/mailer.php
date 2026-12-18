<?php
declare(strict_types=1);

/**
 * Small SMTP sender (no extra library needed).
 * Returns null when the email was accepted, or a short error text.
 */
function smtp_send(string $to, string $subject, string $body): ?string
{
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return 'The email address is not valid.';
    }
    $from = MAIL_FROM !== '' ? MAIL_FROM : SMTP_USER;
    $subject = trim(preg_replace('/[\r\n]+/', ' ', $subject));
    $target = (SMTP_SECURE === 'ssl' ? 'ssl://' : 'tcp://') . SMTP_HOST . ':' . SMTP_PORT;

    $socket = @stream_socket_client($target, $errno, $errstr, 15);
    if (!$socket) {
        return 'Could not reach the mail server (' . $errstr . ').';
    }
    stream_set_timeout($socket, 15);

    // Read one full reply (replies can span several lines) and return its code.
    $read = function () use ($socket): array {
        $text = '';
        while (($line = fgets($socket, 1024)) !== false) {
            $text .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        return [(int) substr($text, 0, 3), trim($text)];
    };
    $say = function (string $command, int $expect) use ($socket, $read): ?string {
        if ($command !== '') {
            fwrite($socket, $command . "\r\n");
        }
        [$code, $text] = $read();
        return $code === $expect ? null : ($text !== '' ? $text : 'No answer from the mail server.');
    };

    $host = 'localhost';
    $steps = [['', 220], ['EHLO ' . $host, 250]];
    $error = null;
    foreach ($steps as [$command, $expect]) {
        $error = $error ?? $say($command, $expect);
    }
    if ($error === null && SMTP_SECURE === 'tls') {
        $error = $say('STARTTLS', 220);
        if ($error === null && !stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            $error = 'Could not start a secure connection.';
        }
        $error = $error ?? $say('EHLO ' . $host, 250);
    }
    if ($error === null && SMTP_PASS !== '') {
        $error = $say('AUTH LOGIN', 334)
            ?? $say(base64_encode(SMTP_USER), 334)
            ?? $say(base64_encode(SMTP_PASS), 235);
    }

    if ($error === null) {
        $headers = [
            'Date: ' . date('r'),
            'From: ' . mb_encode_mimeheader(SITE_NAME, 'UTF-8') . ' <' . $from . '>',
            'To: <' . $to . '>',
            'Subject: ' . mb_encode_mimeheader($subject, 'UTF-8'),
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
        ];
        $data = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($body), 76, "\r\n") . '.';
        $error = $say('MAIL FROM:<' . $from . '>', 250)
            ?? $say('RCPT TO:<' . $to . '>', 250)
            ?? $say('DATA', 354)
            ?? $say($data, 250);
    }
    @fwrite($socket, "QUIT\r\n");
    fclose($socket);
    return $error;
}
