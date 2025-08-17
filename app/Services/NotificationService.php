<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class NotificationService
{
    public function index($limit = 10)
    {
        $user = Auth::user();
        $notifications = $user->notifications()->latest()->paginate($limit);
        $lang = request()->header('Accept-Language', 'ar');

        // حول كل عنصر في الـ collection
        $notifications->getCollection()->transform(function ($note) use ($lang) {
            $data = $note->data;

            $titleKey = 'title_' . $lang;
            $bodyKey  = 'body_' . $lang;

            return [
                'id'    => $note->id,
                'title' => $data[$titleKey] ?? $data['title'] ?? $data['message'] ?? 'إشعار جديد',
                'body'  => $data[$bodyKey] ?? $data['body'] ?? $data['message'] ?? '',
                'date'  => Carbon::parse($note->created_at)->diffForHumans(),
            ];
        });

        return [
            'data' => $notifications->items(),
            'current_page'  => $notifications->currentPage(),
            'per_page'      => $notifications->perPage(),
            'total'         => $notifications->total(),
        ];
    }
}
