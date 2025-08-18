<?php

use App\Http\Controllers\Api\AboutUsController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Auth\DeleteAccountController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\OTPController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VeriFyController;
use Illuminate\Http\Request;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('register/student', [RegisterController::class, 'registerStudent']);
Route::post('register/guardian', [RegisterController::class, 'registerGuardian']);

// verify
Route::post('/verify', [VeriFyController::class, 'verify']);
Route::post('/otp', [OTPController::class, 'otp']);
//login
Route::post('/login', [LoginController::class, 'login']);
//forget-password
Route::post('/forget_password', [PasswordController::class, 'forgetPassword']);
Route::post('/verifyOtp', [PasswordController::class, 'verifyOtp']);
Route::post('/reset-password', [PasswordController::class, 'resetPassword']);
Route::get('/delete_account', [DeleteAccountController::class, 'deleteAccount']);

Route::group(['middleware' => ['auth:sanctum']], function () {
    // user
    Route::get('/show_profile', [ProfileController::class, 'profile']);
    Route::post('/update_profile', [ProfileController::class, 'updateProfile']);
    Route::post('/change-password', [PasswordController::class, 'changePassword']);
    Route::post('/logout', [LogoutController::class, 'logout']);
});


//  About Us
Route::prefix('about_us')->group(function () {
    Route::get('/', [AboutUsController::class, 'show']);
});

Route::prefix('privacy_policy')->group(function () {
    Route::get('/', [AboutUsController::class, 'privacyPolicy']);
});

Route::prefix('terms_and_conditions')->group(function () {
    Route::get('/', [AboutUsController::class, 'termsAndConditions']);
});
// contact_us
Route::prefix('contact_us')->group(function () {
    Route::get('/', [AboutUsController::class, 'contactUs']);
});
// Countries
Route::prefix('countries')->group(function () {
    Route::get('/', [CountryController::class, 'index']);
});
// Categories
Route::prefix('categories')->group(function () {
    Route::get('/', [AboutUsController::class, 'allCategories']);
    Route::get('{id}', [AboutUsController::class, 'oneCategory']);
});

// packages
Route::prefix('packages')->group(function () {
    Route::get('/', [AboutUsController::class, 'package']);
});



Route::middleware(['auth:sanctum'])->group(function () {

    // subscriptions
    Route::prefix('sub_scriptions')->group(function () {
        Route::get('/', [AboutUsController::class, 'mySubscription']);
    });

    // Notifications
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
    });
});
