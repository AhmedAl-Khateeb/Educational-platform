<?php

namespace App\Enums;

enum FormatQuestionEnum: int
{
    const MCQ = 1;
    const TEXT = 2;
    const TRUE_FALSE = 3;
    const MATCHING = 4;

    public static function getLabel($type)
    {
        $types = [
            self::MCQ =>  __('dashboard.MCQ'),
            self::TEXT => __('dashboard.TEXT'),
            self::MATCHING => __('dashboard.MATCHING'),
            self::TRUE_FALSE => __('dashboard.TRUE_FALSE'),
        ];
        return $types[$type] ?? 'Unknown';
    }

    public static function getAvailable(): array
    {
        return [self::MCQ, self::MATCHING, self::TEXT, self::TRUE_FALSE];
    }
}
