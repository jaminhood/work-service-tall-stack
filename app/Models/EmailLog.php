<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    //
    protected $fillable = [
        'applicant_id',
        'type',
        'recipient',
        'subject',
        'status',
        'cohort',
    ];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }
}
