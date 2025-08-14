<?php

namespace App\Enums;

enum UserStatusEnum: int
{
    case WAITING = 1;
    case APPROVED = 2;
    case REJECTED = 3;



    public static function labels(): array
    {
        return [
            self::WAITING->value => 'Waiting',
            self::APPROVED->value => 'Approved',
            self::REJECTED->value => 'Rejected',
        ];
    }

    public function label(): string
    {
        return self::labels()[$this->value];
    }



    public static function getAvailable()
    {
        return [
            self::WAITING,
            self::APPROVED,
            self::REJECTED,
        ];
    }
}
