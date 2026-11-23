<?php

namespace App\Enums;

enum CoursesEnum: string
{
    case GRAPHICS_DESIGN = "Graphics Design";
    case UI_UX_DESIGN = "UI/UX Design";
    case FRONTEND_DESIGN = "Frontend Design";
    case BACKEND_DEV = "Backend Development";
    case FOREX_TRADING = "Forex Trading";
    case CRYPTO_TRADING = "Crypto Trading";

    public static function fromName(string $name)
    {
        return constant("self::$name")->value;
    }
}
