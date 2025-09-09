<?php

namespace App\Http\Middleware;

use App\Enums\AuthTypeEnum;
use App\Traits\HttpResponse;
use Closure;
use Illuminate\Http\Request;

class CheckUserType
{
    use HttpResponse;

    /**
     * Handle an incoming request.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $types, bool $includeAdmins = false)
    {
        $types = explode('|', $types);

        if ($includeAdmins) {
            $types[] = AuthTypeEnum::STUDENT;
            $types[] = AuthTypeEnum::GUARDIAN;
        }

        if (! auth()->check() || ! in_array(AuthTypeEnum::getUserType(), $types)) {
            return $this->forbiddenResponse('الطالب فقط يمكنه الوصول لهذه الصفحة');
        }

        return $next($request);
    }
}
