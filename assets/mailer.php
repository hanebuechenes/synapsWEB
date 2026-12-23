<?php
declare(strict_types=1);

function synaps_send_mail(string $to, string $subject, string $body): bool {
    $from = 'noreply@synapslabs.de';
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: synapsLABS <' . $from . '>',
        'Reply-To: support@synapslabs.de',
        'X-Mailer: synapsLABS-Mailer',
    ];
    return mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers));
}
