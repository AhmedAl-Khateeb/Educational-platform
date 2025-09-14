<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\PrivacyPolicyRequest;
use App\Models\PrivacyPolicy;

class PrivacyPolicyController extends Controller
{
    public function index()
    {
        $policy = PrivacyPolicy::first();
        if (!$policy) {
            $policy = PrivacyPolicy::create(['content' => ['en' => '', 'ar' => '']]);
        }
        return view('admin.pages.privacypolicy.update', compact('policy'));
    }

    public function edit()
    {
        $policy = PrivacyPolicy::first();
        return view('admin.pages.privacypolicy.update', compact('policy'));
    }

    public function update(PrivacyPolicyRequest $request)
    {
        $policy = PrivacyPolicy::first();
        $policy->content = [
            'en' => $request->input('content_en'),
            'ar' => $request->input('content_ar'),
        ];
        if (!$policy) {
            return redirect()->route('admin.pages.privacypolicy.update')->with('Error', 'Privacy Policy not found.');
        }
        $policy->save();
        return redirect()->route('privacy_policies.edit')->with('success', 'تم التحديث بنجاح');
    }
}
