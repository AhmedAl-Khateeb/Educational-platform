<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ProfileRequest;
use App\Http\Resources\Auth\LoginStudantResource;
use App\Http\Resources\Auth\ProfileUserResource;
use App\Services\ProfileService;
use App\Traits\HttpResponse;

class ProfileController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly ProfileService $profileService) {}

    public function profile()
    {
        $user = $this->profileService->profile();
        return $this->okResponse(ProfileUserResource::make($user), 'Profile fetched successfully');
    }


    public function updateProfile(ProfileRequest $profileRequest)
    {
        $user = $this->profileService->updateProfile($profileRequest->validated());
        return $this->okResponse(LoginStudantResource::make($user), __('The user profile has been updated successfully', [], Request()->header('Accept-language')));
    }
}
