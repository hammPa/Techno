<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Notifikasi email transaksional yang dikirim secara sinkron (tanpa queue/worker).
 */
class TransactionalEmail extends Notification
{
    /**
     * @param  array<int, string>  $lines
     * @param  array<string, string|int|float|null>  $details
     */
    public function __construct(
        public string $subject,
        public string $heading,
        public array $lines = [],
        public array $details = [],
        public ?string $actionText = null,
        public ?string $actionUrl = null,
    ) {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->subject)
            ->view('emails.transactional', [
                'subject' => $this->subject,
                'heading' => $this->heading,
                'lines' => $this->lines,
                'details' => array_filter(
                    $this->details,
                    fn ($value) => $value !== null && $value !== ''
                ),
                'actionText' => $this->actionText,
                'actionUrl' => $this->actionUrl,
                'name' => $notifiable->name ?? 'Pengguna',
            ]);
    }
}
