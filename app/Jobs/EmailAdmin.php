<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Bus\Batchable;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminNotify;

class EmailAdmin implements ShouldQueue
{
    use Batchable, Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public string $title, public string $message)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Notification::route('mail', env('ADMIN_EMAIL'))
            ->notify(new AdminNotify($this->title, $this->message));
    }
}
