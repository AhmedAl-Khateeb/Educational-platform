<?php

namespace App\Enums;

enum PackagesTypeEnum: int
{
    case SECTION = 1;
    case MONTHLY = 2;
    case TERM    = 3;

    public static function getAvailable(): array
    {
        return [
            self::SECTION->value,
            self::MONTHLY->value,
            self::TERM->value,
        ];
    }

    public static function getLabel(int $type): string
    {
        return match ($type) {
            self::SECTION->value => __('dashboard.Section'),
            self::MONTHLY->value => __('dashboard.Monthly'),
            self::TERM->value    => __('dashboard.Term'),
            default => __('dashboard.Unknown'),
        };
    }
}
