<?php

namespace App\Enums;

enum TypeQuestionEnum: int
{
    const EXAM = 1;
    const ASSIGNMENT = 2;

    public static function getLabel($type)
    {
        $types = [
            self::EXAM =>  __('dashboard.EXAM'),
            self::ASSIGNMENT => __('dashboard.ASSIGNMENT'),
        ];
        return $types[$type] ?? 'Unknown';
    }

    public static function getAvailable(): array
    {
        return [self::EXAM, self::ASSIGNMENT];
    }
}
