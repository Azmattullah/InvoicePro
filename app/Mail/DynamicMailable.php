<?php

namespace App\Mail;

use App\Models\MailTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DynamicMailable extends Mailable
{
    use Queueable, SerializesModels;

    public $template;
    public $data;
    public $htmlContent;

    /**
     * Create a new message instance.
     */
    public function __construct($templateKey, $data = [])
    {
        $this->template = MailTemplate::where('key', $templateKey)->first();

        if (!$this->template) {
            $defaults = [
                'verification' => [
                    'subject' => 'Confirm your email address - ' . config('app.name'),
                    'content' => '<h1 style="color: #1e293b; font-size: 24px; font-weight: 800; margin-bottom: 16px;">Welcome!</h1><p style="color: #475569; font-size: 16px; line-height: 24px; margin-bottom: 24px;">Please confirm your email address by clicking the button below:</p><table border="0" cellpadding="0" cellspacing="0" style="width: 100%; margin-bottom: 24px;"><tr><td align="center"><a href="{verify_url}" style="background-color: #2563eb; border-radius: 12px; color: #ffffff; display: inline-block; font-size: 16px; font-weight: 700; line-height: 56px; text-align: center; text-decoration: none; width: 240px;">Confirm Email</a></td></tr></table>',
                ],
                'password_reset' => [
                    'subject' => 'Reset your password - ' . config('app.name'),
                    'content' => '<h1 style="color: #1e293b; font-size: 24px;">Reset Password</h1><p>Click here to reset your password: <a href="{reset_url}">{reset_url}</a></p>',
                ],
            ];

            $default = $defaults[$templateKey] ?? [
                'subject' => 'Notification from ' . config('app.name'),
                'content' => '<p>Hello,</p><p>You have received a new message from ' . config('app.name') . '.</p>',
            ];

            $this->template = (object) $default;
        }

        $this->data = $data;
        $this->parseTemplate();
    }

    /**
     * Parse the template markers
     */
    protected function parseTemplate()
    {
        $content = $this->template->content;
        $subject = $this->template->subject;

        foreach ($this->data as $key => $value) {
            $content = str_replace('{' . $key . '}', (string) $value, $content);
            $subject = str_replace('{' . $key . '}', (string) $value, $subject);
        }

        $this->htmlContent = $content;
        $this->subject = $subject;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.dynamic',
            with: [
                'content' => $this->htmlContent,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
