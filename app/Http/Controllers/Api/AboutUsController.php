<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\AboutUsResource;
use App\Http\Resources\Api\CategoryResource;
use App\Http\Resources\Api\ContactUsResource;
use App\Http\Resources\Api\PackageResource;
use App\Http\Resources\Api\PrivacyPolicyResource;
use App\Http\Resources\Api\SubscriptionResource;
use App\Http\Resources\Api\TermsAndConditionResource;
use App\Models\AboutUs;
use App\Models\Category;
use App\Models\ContactUs;
use App\Models\Package;
use App\Models\PrivacyPolicy;
use App\Models\SubScription;
use App\Models\TermsAndCondition;
use App\Traits\HttpResponse;
use Illuminate\Support\Facades\Auth;

class AboutUsController extends Controller
{
    use HttpResponse;

    public function show()
    {
        $aboutUs = AboutUs::query()->first();
        return $this->okResponse(new AboutUsResource($aboutUs));
    }

    public function privacyPolicy()
    {
        $privacyPolicy = PrivacyPolicy::query()->first();
        return $this->okResponse(new PrivacyPolicyResource($privacyPolicy));
    }

    public function termsAndConditions()
    {
        $termsAndConditions = TermsAndCondition::query()->first();
        return $this->okResponse(new TermsAndConditionResource($termsAndConditions));
    }

    public function contactUs()
    {
        $contactUs = ContactUs::query()->first();
        return $this->okResponse(new ContactUsResource($contactUs));
    }

    public function allCategories()
    {
        $categories = Category::paginate(10);
        return $this->paginatedResponse($categories, CategoryResource::class);
    }

    public function oneCategory($id)
    {
        $category = Category::find($id);
        return $this->okResponse(new CategoryResource($category));
    }


    public function package()
    {
        $package = Package::paginate(10);
        return $this->paginatedResponse($package, PackageResource::class);
    }


    public function mySubscription()
    {
        $user = Auth::user();
        $subscriptions = $user->subscriptions()->paginate(10);
        return $this->paginatedResponse($subscriptions, SubscriptionResource::class);
    }
}
