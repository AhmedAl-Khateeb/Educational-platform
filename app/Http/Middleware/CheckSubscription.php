<?php

namespace App\Http\Middleware;

use App\Enums\PackagesTypeEnum;
use App\Enums\SubScriptionEnum;
use App\Models\SubScription;
use Closure;

class CheckSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        $user = $request->user();
        $courseId = $request->route('courseId'); // صح هنا

        $subscription = SubScription::where('user_id', $user->id)
            ->where('status', SubScriptionEnum::ACTIVE)
            ->first();

        if (!$subscription) {
            return response()->json(['message' => 'You have no active subscription'], 403);
        }

        // Section → لازم يكون لنفس الكورس
        if ($subscription->package_id == PackagesTypeEnum::SECTION) {
            if ($subscription->course_id != $courseId) {
                return response()->json(['message' => 'This course is not included in your subscription'], 403);
            }
        }

        return $next($request);
    }
}
