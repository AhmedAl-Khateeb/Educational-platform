<?php

use App\Helpers\GeneralHelper;
use App\Http\Controllers\Api\AboutUsController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\HomeworkController;
use App\Http\Controllers\Api\LessonController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\RatingController;
use App\Http\Controllers\Api\StudentAnswerController;
use App\Http\Controllers\Api\TestController;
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

#####################################################################
//  About Us
Route::prefix('about_us')->group(function () {
    Route::get('/', [AboutUsController::class, 'show']);
});

#####################################################################
// privacy_policy
Route::prefix('privacy_policy')->group(function () {
    Route::get('/', [AboutUsController::class, 'privacyPolicy']);
});

#####################################################################
// terms_and_conditions
Route::prefix('terms_and_conditions')->group(function () {
    Route::get('/', [AboutUsController::class, 'termsAndConditions']);
});

#####################################################################
// contact_us
Route::prefix('contact_us')->group(function () {
    Route::get('/', [AboutUsController::class, 'contactUs']);
    Route::post('/store', [AboutUsController::class, 'contactUsStore']);
});

#####################################################################
// Countries
Route::prefix('countries')->group(function () {
    Route::get('/', [CountryController::class, 'index']);
});

#####################################################################
// Categories
Route::prefix('categories')->group(function () {
    Route::get('/', [AboutUsController::class, 'allCategories']);
    Route::get('{id}', [AboutUsController::class, 'oneCategory']);
});

#####################################################################
// packages
Route::prefix('packages')->group(function () {
    Route::get('/', [AboutUsController::class, 'package']);
});

#####################################################################
// Courses
Route::prefix('courses')->group(function () {
    Route::get('allCourses', [CourseController::class, 'allCourses']);
});

#####################################################################
// Grades
Route::prefix('grades')->group(function () {
    Route::get('/', [AboutUsController::class, 'grade']);
});

#####################################################################
// Sections
Route::prefix('sections')->group(function () {
    Route::get('/grade_id/{grade_id}', [AboutUsController::class, 'section']);
});

#####################################################################
// Messages
Route::prefix('messages')->group(function () {
    Route::post('/', [MessageController::class, 'store']);
});

#####################################################################
// views
Route::prefix('views')->group(function () {
    Route::get('/', [AboutUsController::class, 'showView']);
});

#####################################################################
// introductions
Route::prefix('introductions')->group(function () {
    Route::get('/', [AboutUsController::class, 'showintroductions']);
});


Route::middleware(['auth:sanctum'])->group(function () {

    //Courses
    Route::prefix('courses')->group(function () {
        Route::get('/', [CourseController::class, 'index']);
        Route::get('{id}', [CourseController::class, 'show'])->middleware('check.subscription');
    });

    #####################################################################
    // subscriptions
    Route::prefix('sub_scriptions')->group(function () {
        Route::get('/', [AboutUsController::class, 'mySubscription']);
        Route::post('/subscriptions/{courseId?}', [CourseController::class, 'subscribe']);
    });

    #############################################################################
    // Lessons
    Route::prefix('lessons')->group(function () {
        Route::get('/files', [LessonController::class, 'filePDF']);
        Route::get('/videos', [LessonController::class, 'videos']);
    });

    #####################################################################
    // ratings
    Route::prefix('ratings')->group(function () {
        Route::post('', [RatingController::class, 'rateStore']);
    });

    #####################################################################
    // Notifications
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
    });

    #####################################################################
    // Comments
    Route::prefix('comments')->group(function () {
        Route::get('/{courseId?}', [CommentController::class, 'index']);
        Route::post('store', [CommentController::class, 'store']);
        Route::post('{comment}', [CommentController::class, 'update']);
        Route::delete('{id}', [CommentController::class, 'destroy']);
    });

    #####################################################################
    // Homework
    Route::prefix('homeworks')->group(function () {
        Route::get('/', [HomeworkController::class, 'index']);
        Route::get('/answers', [StudentAnswerController::class, 'studentAnswers']);
        Route::get('/{id}', [HomeworkController::class, 'show']);
    });

    Route::prefix('homeworks')->middleware(GeneralHelper::userMiddlewares())->group(function () {
        Route::post('/{id}/answers', [StudentAnswerController::class, 'submitAnswer']);
    });

    #####################################################################
    // Tests
    Route::prefix('tests')->group(function () {
        Route::get('/', [TestController::class, 'index']);
        Route::get('/answers', [TestController::class, 'studentAnswers']);
        Route::get('/{id}', [TestController::class, 'show']);
    });

    Route::prefix('tests')->middleware(GeneralHelper::userMiddlewares())->group(function () {
        Route::post('{id}/submit', [TestController::class, 'submitAnswer']);
    });
});
