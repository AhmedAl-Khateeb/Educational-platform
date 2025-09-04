<?php

namespace App\Http\Resources\Auth;


use Illuminate\Http\Resources\Json\JsonResource;

class ProfileUserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'type' => $this->type,
            'grade_id' => $this->grade_id,
            'grade' => $this->grade?->name,
            'section_id' => $this->section_id,
            'section' => $this->section?->name,
            'country_id' => $this->country_id,
            'country' => $this->country?->name,
            'governorate_id' => $this->governorate_id,
            'governorate' => $this->governorate?->name,
            'child_code' => $this->child_code,
            'is_active' => $this->is_active,
            'homeworks' => $this->studentHomeworkAnswers
                ->groupBy('homework_id')
                ->map(function ($answers, $homeworkId) {
                    $firstAnswer = $answers->first();
                    $total = $answers->count();
                    $correct = $answers->where('degree', 1)->count();
                    $percentage = $total > 0 ? round(($correct / $total) * 100, 2) : 0;

                    return [
                        'id' => $homeworkId,
                        'name' => $firstAnswer->homework?->name,
                        'lesson_id' => $firstAnswer->homework?->lesson_id,
                        'lesson_name' => $firstAnswer->homework?->lesson?->title,
                        'lesson_image' => $firstAnswer->homework?->lesson?->image,
                        'date' => $firstAnswer->created_at?->format('Y-m-d'),
                        'percentage' => $percentage
                    ];
                })->values(),

            'tests' => $this->studentTestAnswers
                ->groupBy('test_id')
                ->map(function ($answers, $testId) {
                    $firstAnswer = $answers->first();
                    $total = $answers->count();
                    $correct = $answers->where('degree', 1)->count();
                    $percentage = $total > 0 ? round(($correct / $total) * 100, 2) : 0;

                    return [
                        'test_id' => $testId,
                        'test_name' => $firstAnswer?->test?->name,
                        'lesson_id' => $firstAnswer?->test?->lesson_id,
                        'lesson_name' => $firstAnswer?->test?->lesson?->title,
                        'lesson_image' => $firstAnswer?->test?->lesson?->image,
                        'date' => $firstAnswer?->created_at?->format('Y-m-d'),
                        'percentage' => $percentage
                    ];
                })->values(),

        ];
    }
}
