<?php

namespace App\Enums;

enum FormatQuestionEnum: int
{
    const MCQ = 1;
    const TRUE_FALSE = 2;
    const MATCHING = 3;

    public static function getLabel($type)
    {
        $types = [
            self::MCQ =>  __('dashboard.MCQ'),
            self::MATCHING => __('dashboard.MATCHING'),
            self::TRUE_FALSE => __('dashboard.TRUE_FALSE'),
        ];
        return $types[$type] ?? 'Unknown';
    }

    public static function getAvailable(): array
    {
        return [self::MCQ, self::MATCHING, self::TRUE_FALSE];
    }
}
