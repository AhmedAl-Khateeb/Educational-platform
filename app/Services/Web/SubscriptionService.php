<?php

namespace App\Services\Web;

use App\Enums\PackagesTypeEnum;
use App\Enums\SubScriptionEnum;
use App\Models\SubScription;
use App\Notifications\UserStatusChangedNotification;

class SubscriptionService
{
    public function showSection()
    {
        return SubScription::with(['package', 'user', 'course', 'lesson'])
            ->where('status', SubScriptionEnum::ACTIVE->value)
            ->where('package_id', PackagesTypeEnum::SECTION->value)
            ->latest()->paginate(10);
    }

    public function monthly()
    {
        return SubScription::with(['package', 'user', 'course', 'lesson'])
            ->where('status', SubScriptionEnum::ACTIVE->value)
            ->where('package_id', PackagesTypeEnum::MONTHLY->value)
            ->latest()->paginate(10);
    }

    public function term()
    {
        return SubScription::with(['package', 'user', 'course', 'lesson'])
            ->where('status', SubScriptionEnum::ACTIVE->value)
            ->where('package_id', PackagesTypeEnum::TERM->value)
            ->latest()->paginate(10);
    }


    public function waiting()
    {
        return SubScription::where('status', SubScriptionEnum::PENDING)
            ->with(['user', 'package', 'course', 'lesson'])->latest()->paginate(10);
    }

    public function rejacted()
    {
        return SubScription::where('status', SubScriptionEnum::CANCELED)
            ->with(['package', 'user', 'course', 'lesson'])->latest()->paginate(10);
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
