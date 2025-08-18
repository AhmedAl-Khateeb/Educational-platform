<?php

namespace App\Enums;

enum PackagesTypeEnum: int
{
    const SECTION = 1;
    const MONTHLY = 2;
    const TERM = 3;

    public static function getLabel($type)
    {
        $types = [
            self::SECTION =>  __('dashboard.Section'),
            self::MONTHLY => __('dashboard.monthly'),
            self::TERM => __('dashboard.TERM'),
        ];
        return $types[$type] ?? 'Unknown';
    }

    public static function getAvailable(): array
    {
        return [self::SECTION, self::MONTHLY, self::TERM];
    }
}
