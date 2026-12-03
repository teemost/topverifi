<?php

namespace App\Mail\Transport;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

/**
 * Sends mail through Brevo's HTTP API (api.brevo.com:443).
 * Used because the host blocks outbound SMTP ports.
 */
class BrevoApiTransport extends AbstractTransport
{
    public function __construct(private string $apiKey)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());

        $addr = fn (Address $a) => array_filter(['email' => $a->getAddress(), 'name' => $a->getName() ?: null]);

        $from = $email->getFrom()[0] ?? null;
        $payload = [
            'sender'  => $from ? $addr($from) : ['email' => config('mail.from.address'), 'name' => config('mail.from.name')],
            'to'      => array_map($addr, $email->getTo()),
            'subject' => (string) $email->getSubject(),
        ];
        if ($email->getCc())  $payload['cc']  = array_map($addr, $email->getCc());
        if ($email->getBcc()) $payload['bcc'] = array_map($addr, $email->getBcc());
        if ($r = $email->getReplyTo()[0] ?? null) $payload['replyTo'] = $addr($r);
        if ($html = $email->getHtmlBody()) $payload['htmlContent'] = is_string($html) ? $html : stream_get_contents($html);
        if ($text = $email->getTextBody()) $payload['textContent'] = is_string($text) ? $text : stream_get_contents($text);
        if (empty($payload['htmlContent']) && empty($payload['textContent'])) $payload['textContent'] = ' ';

        $skip = ['from', 'to', 'cc', 'bcc', 'reply-to', 'subject', 'content-type', 'mime-version', 'date', 'message-id', 'sender', 'content-transfer-encoding'];
        $headers = [];
        foreach ($email->getHeaders()->all() as $h) {
            if (!in_array(strtolower($h->getName()), $skip, true)) {
                $headers[$h->getName()] = $h->getBodyAsString();
            }
        }
        if ($headers) $payload['headers'] = $headers;

        $attachments = [];
        foreach ($email->getAttachments() as $att) {
            $attachments[] = ['name' => $att->getFilename() ?: 'attachment', 'content' => base64_encode($att->getBody())];
        }
        if ($attachments) $payload['attachment'] = $attachments;

        $res = Http::withHeaders(['api-key' => $this->apiKey, 'accept' => 'application/json'])
            ->timeout(20)
            ->post('https://api.brevo.com/v3/smtp/email', $payload);

        if (!$res->successful()) {
            throw new TransportException('Brevo API error ' . $res->status() . ': ' . $res->body());
        }
        if ($id = $res->json('messageId')) {
            $message->setMessageId(trim($id, '<>'));
        }
    }

    public function __toString(): string
    {
        return 'brevo+api://api.brevo.com';
    }
}
