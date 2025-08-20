<?php

namespace App\Enums;

enum SubScriptionEnum: int
{
    case PENDING  = 1;
    case ACTIVE   = 2;
    case CANCELED = 3;
    case EXPIRED  = 4;

    public static function getAvailable(): array
    {
        return [
            self::ACTIVE->value,
            self::PENDING->value,
            self::CANCELED->value,
            self::EXPIRED->value,
        ];
    }

    public static function getLabel(int $status): string
    {
        return match ($status) {
            self::ACTIVE->value   => __('dashboard.Active'),
            self::PENDING->value  => __('dashboard.Pending'),
            self::CANCELED->value => __('dashboard.Canceled'),
            self::EXPIRED->value  => __('dashboard.Expired'),
            default => __('dashboard.Unknown'),
        };
    }
}
