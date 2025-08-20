<?php

namespace App\Services\Web;

use App\Enums\SubScriptionEnum;
use App\Models\SubScription;
use App\Notifications\UserStatusChangedNotification;

class SubscriptionService
{
    public function index()
    {
        return SubScription::with(['package', 'user'])->where('status', SubScriptionEnum::ACTIVE)->latest()->paginate(10);
    }

    public function waiting()
    {
        return SubScription::where('status', SubScriptionEnum::PENDING)->latest()->paginate(10);
    }

    public function rejacted()
    {
        return SubScription::where('status', SubScriptionEnum::CANCELED)->latest()->paginate(10);
    }

    public function delete($id)
    {
        return SubScription::findOrFail($id)->delete();
    }


    public function updateStatus(int $id, int $status): SubScription
    {
        $available = SubScriptionEnum::getAvailable();

        if (!in_array($status, $available)) {
            throw new \InvalidArgumentException('Invalid status value');
        }

        $subscription = SubScription::findOrFail($id);

        $subscription->status = $status;
        $subscription->subscriber = $status === SubScriptionEnum::ACTIVE->value ? 1 : 0;
        $subscription->save();

        if ($subscription->user) {
            $subscription->user->notify(new UserStatusChangedNotification($status));
        }

        return $subscription;
    }
}
