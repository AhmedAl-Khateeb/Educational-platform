<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\RatingRequest;
use App\Models\Course;
use App\Models\Rating;
use App\Traits\HttpResponse;

class RatingController extends Controller
{
    use HttpResponse;

    public function rateStore(RatingRequest $request)
    {
        $validated = $request->validated();

        $course = Course::findOrFail($validated['course_id']);
        $userId = auth()->id();

        $existingRating = Rating::where('course_id', $course->id)
            ->where('user_id', $userId)
            ->first();

        if ($existingRating) {
            return response()->json([
                'error' => false,
                'message' => __('dashboard.Course already evaluated'),
            ], 409);
        }

        Rating::create([
            'course_id' => $course->id,
            'user_id'  => $userId,
            'rating'   => $validated['rating'],
        ]);

        return $this->createdResponse([
            'message' => __('dashboard.Course evaluation created successfully'),
        ]);
    }


    public function showStoreRatings($storeId)
    {
        $store = Course::with('ratings.user')->findOrFail($storeId);
        return response()->json([
            'average' => round($store->averageRating(), 2),
            'ratings' => $store->ratings
        ]);
    }
}
