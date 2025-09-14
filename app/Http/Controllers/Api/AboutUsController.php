<?php

namespace App\Http\Controllers\Api;

use App\Enums\AuthTypeEnum;
use App\Enums\SubScriptionEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\AboutUsResource;
use App\Http\Resources\Api\CategoryResource;
use App\Http\Resources\Api\ContactUsResource;
use App\Http\Resources\Api\GradeResource;
use App\Http\Resources\Api\IntroductionResource;
use App\Http\Resources\Api\PackageResource;
use App\Http\Resources\Api\PrivacyPolicyResource;
use App\Http\Resources\Api\SectionResource;
use App\Http\Resources\Api\SubscriptionResource;
use App\Http\Resources\Api\TermsAndConditionResource;
use App\Http\Resources\Api\ViewResource;
use App\Models\AboutUs;
use App\Models\Category;
use App\Models\ContactUs;
use App\Models\Grade;
use App\Models\Introduction;
use App\Models\Package;
use App\Models\PrivacyPolicy;
use App\Models\Section;
use App\Models\SubScription;
use App\Models\TermsAndCondition;
use App\Models\View;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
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

    public function contactUsStore(Request $request)
    {
        $contactUs = ContactUs::create([
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address
        ]);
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


    public function package(Request $request)
    {
        $query = Package::query();
        $user = Auth::guard('sanctum')->user();
        if ($user) {
            $query->where('grade_id', $user->grade_id)
                ->where('section_id', $user->section_id);
        }
        $packages = $query->paginate(10);
        return $this->paginatedResponse($packages, PackageResource::class);
    }


    public function mySubscription()
    {
        $user = auth()->user();

        if ($user->type === AuthTypeEnum::GUARDIAN) {
            $student = $user->studentChild;
            if (!$student) {
                return response()->json([
                    'message' => 'لا يوجد طالب مرتبط بهذا الحساب',
                    'code'    => 404,
                    'type'    => 'error'
                ], 404);
            }

            $subscriptions = $student->subscriptions()
                ->with([
                    'course.grade',
                    'course.section',
                    'package',
                    'lesson'
                ])
                ->where('status', SubScriptionEnum::ACTIVE)
                ->paginate(10);
        } else {
            $subscriptions = $user->subscriptions()
                ->with([
                    'course.grade',
                    'course.section',
                    'package',
                    'lesson'
                ])
                ->where('status', SubScriptionEnum::ACTIVE)
                ->paginate(10);
        }

        return $this->paginatedResponse($subscriptions, SubscriptionResource::class);
    }



    public function grade()
    {
        $grades = Grade::paginate(10);
        return $this->paginatedResponse($grades, GradeResource::class);
    }


    public function section($grade_id)
    {
        $sections = Section::where('grade_id', $grade_id)->paginate(10);
        return $this->paginatedResponse($sections, SectionResource::class);
    }

    public function showView()
    {
        $showView = View::all();
        return $this->successResponse(ViewResource::collection($showView), 'View retrieved successfully');
    }


    public function showintroductions()
    {
        $introductions = Introduction::all();
        return $this->okResponse(IntroductionResource::collection($introductions));
    }


    public function myChildSubscriptions()
    {
        $user = auth()->user();

        if ($user->type !== AuthTypeEnum::GUARDIAN) {
            return response()->json(['message' => 'Only guardians can access this'], 403);
        }

        $student = $user->studentChild;
        if (!$student) {
            return response()->json(['message' => 'No student found for this guardian'], 404);
        }

        $subscriptions = $student->subscriptions()
            ->with(['course.grade', 'course.section', 'package'])
            ->where('status', SubScriptionEnum::ACTIVE)
            ->paginate(10);

        return $this->paginatedResponse($subscriptions, SubscriptionResource::class);
    }
}
