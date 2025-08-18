<?php

namespace App\Enums;

enum SubScriptionEnum
{

    const PENDING = 1;
    const ACTIVE = 2;
    const EXPIRED = 3;
    const CANCELED = 4;


    public static function getLabel($type)
    {
        $types = [
            self::PENDING =>  __('dashboard.PENDING'),
            self::ACTIVE => __('dashboard.ACTIVE'),
            self::EXPIRED => __('dashboard.EXPIRED'),
            self::CANCELED => __('dashboard.CANCELED'),
        ];
        return $types[$type] ?? 'Unknown';
    }

    public static function getAvailable()
    {
        return [
            self::PENDING,
            self::ACTIVE,
            self::EXPIRED,
            self::CANCELED,
        ];
    }
}
