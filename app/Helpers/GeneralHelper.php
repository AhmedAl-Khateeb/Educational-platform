<?php

namespace App\Helpers;

use App\Enums\AuthTypeEnum;

class GeneralHelper
{
      public static function adminMiddlewares(): array
    {
        return array_merge(self::getDefaultLoggedUserMiddlewares(), ['user_type_in:' . AuthTypeEnum::STUDENT . '|' . AuthTypeEnum::GUARDIAN]);
    }

    public static function getDefaultLoggedUserMiddlewares(array $additionalMiddlewares = []): array
    {
        return [
            self::authMiddleware(),
            ...$additionalMiddlewares,
        ];
    }

    public static function userMiddlewares(): array
    {
        return self::getDefaultLoggedUserMiddlewares(['user_type_in:' . AuthTypeEnum::STUDENT]);
    }

    public static function authMiddleware(): string
    {
        return 'auth:sanctum';
    }

    public static function getAllLang($model, $key)
    {
        if (request()->lang) {
            return $model->getTranslations($key);
        }
        return "";
    }
}
