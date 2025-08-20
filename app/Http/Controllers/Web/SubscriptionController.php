<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\SubscriptionRequest;
use App\Services\Web\SubscriptionService;

class SubscriptionController extends Controller
{

    public function __construct(private readonly SubscriptionService $subscriptionService) {}


    public function index()
    {
        $subscriptions = $this->subscriptionService->index();
        return view('admin.pages.subscriptions.index', compact('subscriptions'));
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
