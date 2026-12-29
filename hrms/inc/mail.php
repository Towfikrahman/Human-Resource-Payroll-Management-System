<?php // Put your own Gmail address and 16-letter App Password here
const SMTP_USER = 'tarekrahmantowfik@gmail.com';
const SMTP_PASS = 'tarek';
function send_mail($to, $subject, $body) {
    if (!SMTP_USER) return false;
    $smtp = @stream_socket_client('ssl://smtp.gmail.com:465', $errno, $error, 15);
    if (!$smtp) return false;
    $say = function ($line, $expect) use ($smtp) {
        if ($line !== null) fwrite($smtp, "$line\r\n");
        do { $reply = fgets($smtp); } while ($reply && ($reply[3] ?? '') === '-');
        return str_starts_with((string)$reply, $expect);
    };
    return $say(null, '220') && $say('EHLO localhost', '250') && $say('AUTH LOGIN', '334')
        && $say(base64_encode(SMTP_USER), '334') && $say(base64_encode(str_replace(' ', '', SMTP_PASS)), '235')
        && $say('MAIL FROM:<'.SMTP_USER.'>', '250') && $say("RCPT TO:<$to>", '250') && $say('DATA', '354')
        && $say("To: $to\r\nSubject: $subject\r\n\r\n$body\r\n.", '250');
}
