<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\{Applicant, EmailLog};
use Illuminate\Support\Facades\Log;
use Illuminate\Bus\Batchable;
use App\Enums\EmailStatusEnum;

class EmailUser implements ShouldQueue
{
    use Batchable, Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Applicant $applicant, public Notification $notification, public EmailLog $email_log)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $this->applicant->notify($this->notification);
            Log::info('Notification sent successfully');
            $this->email_log->status = EmailStatusEnum::SENT->value;
            $this->email_log->save();
            Log::info('Email Log', [$this->email_log]);
        } catch (\Exception $e) {
            Log::error('Notification failed: ' . $e->getMessage());
        }
    }
}
