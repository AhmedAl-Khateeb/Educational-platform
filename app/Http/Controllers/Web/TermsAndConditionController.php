<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\TermsAndConditionRequest;
use App\Models\TermsAndCondition;
use Illuminate\Http\Request;

class TermsAndConditionController extends Controller
{
    public function index()
    {
        $term = TermsAndCondition::first();
        if (!$term) {
            $term = TermsAndCondition::create(['content' => ['en' => '', 'ar' => '']]);
        }
        return view('admin.pages.termsAndCondition.update', compact('term'));
    }

    public function edit()
    {
        $term = TermsAndCondition::first();
        return view('admin.pages.termsAndCondition.update', compact('term'));
    }

    public function update(TermsAndConditionRequest $request)
    {
        $term = TermsAndCondition::first();
        $term->content = [
            'en' => $request->input('content_en'),
            'ar' => $request->input('content_ar'),
        ];
        if (!$term) {
            return redirect()->route('terms_and_conditions.update')->with('Error', 'Terms And Condition not found.');
        }
        $term->save();
        return redirect()->route('terms_and_conditions.index')->with('success', 'تم التحديث بنجاح');
    }
}
