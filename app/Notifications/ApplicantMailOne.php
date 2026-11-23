<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Applicant;

class ApplicantMailOne extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Applicant $applicant)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        // return (new MailMessage)
        //     ->line('The introduction to the notification.')
        //     ->action('Notification Action', url('/'))
        //     ->line('Thank you for using our application!');

        return (new MailMessage)
            ->subject("Step One Application Process")
            ->greeting("Hi {$this->applicant->name}")
            ->line("Thank you for your application to NexBiT! To complete your registration, you will need to complete the following steps, starting with tuition payment.")
            ->line("Due to some regulations issues we are having with our payment platform, we would like you to reach out to our CFO on WhatsApp to make payments directly and afterwards reply this email with a PDF file of the receipt")
            ->line("If you have any issues whatsoever with this procedure, you can as well reach out to us for more clarification as we are more than willing to assist you in every way possible")
            ->line("After we've confirmed your payment, you would be added to a Discord channel where more informations as partaining the training would be communicated")
            ->action('Contact CFO', 'https://wa.link/f0xh5r')
            ->line("Thank you for trusting us, we hope to see you on the other side!");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
