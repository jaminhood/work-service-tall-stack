<?php

namespace App\Models;

use App\Enums\StudentStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use App\Jobs\EmailUser;
use App\Jobs\EmailAdmin;
use App\Notifications\ApplicantMailOne;

class Applicant extends Model
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'course', 'duration', 'receipt_path'];

    public function emailLogs()
    {
        return $this->hasMany(EmailLog::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', StudentStatusEnum::PENDING->value);
    }

    public function scopeVerified($query)
    {
        return $query->where('status', StudentStatusEnum::VERIFIED->value);
    }

    protected static function booted()
    {
        static::created(function (Applicant $applicant) {
            $emailLog = $applicant->emailLogs()->create([
                'type' => \App\Enums\EmailTypeEnum::ONBOARDING->value,
                'recipient' => $applicant->email,
                'subject' => 'Applicant Proposal',
                'cohort' => $applicant->cohort ?? 2,
            ]);

            dispatch(new EmailUser($applicant, new ApplicantMailOne($applicant), $emailLog));
            dispatch(new EmailAdmin('User Application', "A new user, {$applicant->name}, just applied for the {$applicant->course} course."));
            startJobs();
        });

        static::deleting(function (Applicant $applicant) {
            $applicant->emailLogs()->delete();
        });
    }
}
