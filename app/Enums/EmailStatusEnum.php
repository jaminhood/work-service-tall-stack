<?php

namespace App\Enums;

enum EmailStatusEnum: string
{
    case REJECTED = "rejected";
    case SENT = "sent";
}
