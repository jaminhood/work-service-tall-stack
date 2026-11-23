<?php

namespace App\Enums;

enum StudentStatusEnum: string
{
    case CANCELLED = 'cancelled';
    case PENDING = 'pending';
    case VERIFIED = 'verified';
}
