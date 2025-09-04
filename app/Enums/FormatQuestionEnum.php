<?php

namespace App\Enums;

enum FormatQuestionEnum: int
{
    case MCQ = 1;
    case TRUE_FALSE = 2;
    case MATCHING = 3;

    public static function getLabel(int $type): string
    {
        $types = [
            self::MCQ->value => 'MCQ',
            self::TRUE_FALSE->value => 'True/False',
            self::MATCHING->value => 'Matching',
        ];

        return $types[$type] ?? 'Unknown';
    }

    public static function getAvailable(): array
    {
        return [self::MCQ->value, self::MATCHING->value, self::TRUE_FALSE->value];
    }
}
