<?php

namespace App\Enums;

enum ClassEnum: int
{
    case FIRST_PREPARATORY = 1;   // أولى إعدادي
    case SECOND_PREPARATORY = 2;  // ثاني إعدادي
    case THIRD_PREPARATORY = 3;   // ثالث إعدادي
    case FIRST_SECONDARY = 4;     // أولى ثانوي
    case SECOND_SECONDARY = 5;    // ثاني ثانوي
    case THIRD_SECONDARY = 6;     // ثالث ثانوي

    public static function labels(): array
    {
        return [
            self::FIRST_PREPARATORY->value => 'أولى إعدادي',
            self::SECOND_PREPARATORY->value => 'ثاني إعدادي',
            self::THIRD_PREPARATORY->value => 'ثالث إعدادي',
            self::FIRST_SECONDARY->value => 'أولى ثانوي',
            self::SECOND_SECONDARY->value => 'ثاني ثانوي',
            self::THIRD_SECONDARY->value => 'ثالث ثانوي',
        ];
    }

    public function label(): string
    {
        return self::labels()[$this->value];
    }

    public static function getAvailable()
    {
        return [
            self::FIRST_PREPARATORY,
            self::SECOND_PREPARATORY,
            self::THIRD_PREPARATORY,
            self::FIRST_SECONDARY,
            self::SECOND_SECONDARY,
            self::THIRD_SECONDARY,
        ];
    }
}
