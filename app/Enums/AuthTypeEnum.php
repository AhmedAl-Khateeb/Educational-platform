<?php

namespace App\Enums;

use App\Models\User;

enum AuthTypeEnum
{
    const STUDENT = 1;
    const GUARDIAN = 2;


    public static function availableTypes(): array
    {
        return [
            self::GUARDIAN,
            self::STUDENT,
        ];
    }


    public static function getUserType(?User $user = null)
    {
        $user = ! is_null($user) ? $user : auth()->user();

        return $user?->type;
    }

    public static function alphaTypes(): array
    {
        return [
            self::GUARDIAN => 'guardian',
            self::STUDENT => 'student',
        ];
    }
    public static function textTypes($type)
    {
        $s = collect([
            'student' => 1,
            'guardian' => 2,
        ]);
        return  $s->only($type)->first();
    }
}
