<?php

namespace App\Enums;

enum EmailTypeEnum: string
{
    case PAYMENT = "payment";
    case ONBOARDING = "onboarding";
    case REMINDER = "reminder";
    case REJECTION = "rejection";
    case COMPLETION = "completion";
}
