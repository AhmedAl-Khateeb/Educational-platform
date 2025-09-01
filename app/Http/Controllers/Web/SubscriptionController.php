<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\SubscriptionRequest;
use App\Services\Web\SubscriptionService;

class SubscriptionController extends Controller
{

    public function __construct(private readonly SubscriptionService $subscriptionService) {}

    public function showSection()
    {
        $subscriptions = $this->subscriptionService->showSection();
        return view('admin.pages.subscriptions.section', compact('subscriptions'));
    }

    public function monthly()
    {
        $subscriptions = $this->subscriptionService->monthly();
        return view('admin.pages.subscriptions.monthly', compact('subscriptions'));
    }

    public function term()
    {
        $subscriptions = $this->subscriptionService->term();
        return view('admin.pages.subscriptions.term', compact('subscriptions'));
    }

    public function waiting()
    {
        $subscriptions = $this->subscriptionService->waiting();
        return view('admin.pages.subscriptions.waiting', compact('subscriptions'));
    }

    public function rejected()
    {
        $subscriptions = $this->subscriptionService->rejacted();
        return view('admin.pages.subscriptions.rejacted', compact('subscriptions'));
    }

    public function destroy($id)
    {
        $this->subscriptionService->delete($id);
        return redirect()->route('subscriptions.index')->with('delete', 'تم الحذف');
    }

    public function changeStatus(SubscriptionRequest $request, int $id)
    {
        $this->subscriptionService->updateStatus($id, $request->status);
        return back()->with('edit', __('dashboard.Status updated successfully'));
    }
}
