<?php

use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\Api\HomeworkController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Web\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Web\ContactUsController;
use App\Http\Controllers\Web\CountryController;
use App\Http\Controllers\Web\GovernorateController;
use App\Http\Controllers\Web\GradeController;
use App\Http\Controllers\Web\HomeworkController as WebHomeworkController;
use App\Http\Controllers\Web\LessonAssignmentController;
use App\Http\Controllers\Web\LessonController;
use App\Http\Controllers\Web\LessonExamController;
use App\Http\Controllers\Web\LessonFileController;
use App\Http\Controllers\Web\NotificationController;
use App\Http\Controllers\Web\PackageController;
use App\Http\Controllers\Web\ParentController;
use App\Http\Controllers\Web\PrivacyPolicyController;
use App\Http\Controllers\Web\QuestionController;
use App\Http\Controllers\Web\QuestionOptionController;
use App\Http\Controllers\Web\RoleController;
use App\Http\Controllers\Web\SectionController;
use App\Http\Controllers\Web\SendNotificationController;
use App\Http\Controllers\Web\StudentController;
use App\Http\Controllers\Web\SubscriptionController;
use App\Http\Controllers\Web\TermsAndConditionController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\ViewController;
use App\Http\Controllers\Web\WebAboutUsController;
use App\Http\Controllers\Web\WebCategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {

        Route::get('/', function () {
            if (Auth::check()) {
                return redirect()->route('admin.home.index');
            }
            return redirect()->route('admin.login');
        });


        Route::get('/admin/home', [HomeController::class, 'index'])->name('admin.home.index')->middleware('auth:admin');

        Route::get('admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
        Route::post('admin/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');
        Route::post('admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

        Route::get('forgot-password-email', [AdminLoginController::class, 'showForgetPasswordEmailForm'])->name('password.email.form');
        Route::get('forgot-password', [AdminLoginController::class, 'forgotPasswordForm'])->name('password.request');
        Route::post('forgot-password', [AdminLoginController::class, 'forgetPassword'])->name('password.send.code');
        Route::post('password/verify-code', [AdminLoginController::class, 'verifyCode'])->name('password.verify.code');

        Route::get('password/check-code', function (Request $request) {
            $email = $request->query('email');
            return view('admin.auth.check-code', compact('email'));
        })->name('password.check.code.form');

        Route::get('reset-password', [AdminLoginController::class, 'resetPasswordForm'])->name('password.reset.form');
        Route::post('reset-password', [AdminLoginController::class, 'resetPassword'])->name('password.reset.save');



        Route::middleware(['auth:admin'])->group(function () {
            // countries
            Route::prefix('countries')->middleware('can:countries')->group(function () {
                Route::get('index', [CountryController::class, 'index'])->name('countries.index');
                Route::get('/create', [CountryController::class, 'create'])->name('countries.create');
                Route::post('/store', [CountryController::class, 'store'])->name('countries.store');
                Route::get('/edit/{id}', [CountryController::class, 'edit'])->name('countries.edit');
                Route::put('/update/{id}', [CountryController::class, 'update'])->name('countries.update');
                Route::delete('/{id}', [CountryController::class, 'destroy'])->name('countries.delete');
            });

            // governorates
            Route::prefix('governorates')->middleware('can:governorates')->group(function () {
                Route::get('index', [GovernorateController::class, 'index'])->name('governorates.index');
                Route::get('/create', [GovernorateController::class, 'create'])->name('governorates.create');
                Route::post('/store', [GovernorateController::class, 'store'])->name('governorates.store');
                Route::get('/edit/{id}', [GovernorateController::class, 'edit'])->name('governorates.edit');
                Route::put('/governorates/update/{id}', [GovernorateController::class, 'update'])->name('governorates.update');
                Route::delete('/governorates/{id}', [GovernorateController::class, 'destroy'])->name('governorates.delete');
            });

            // students
            Route::prefix('students')->middleware('can:students')->group(function () {
                Route::get('index', [StudentController::class, 'index'])->name('students.index');
                Route::get('/create', [StudentController::class, 'create'])->name('students.create');
                Route::post('/store', [StudentController::class, 'store'])->name('students.store');
                Route::get('/edit/{id}', [StudentController::class, 'edit'])->name('students.edit');
                Route::put('/students/update/{id}', [StudentController::class, 'update'])->name('students.update');
                Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.delete');
                Route::get('waiting', [StudentController::class, 'waiting'])->name('students.waiting');
                Route::get('rejected', [StudentController::class, 'rejected'])->name('students.rejected');
                Route::put('change-status/{id}', [StudentController::class, 'changeStatus'])->name('students.changeStatus');

                Route::get('first-middle', [StudentController::class, 'firstYearOfMiddleSchool'])->name('students.firstMiddle');
                Route::get('second-middle', [StudentController::class, 'secondYearOfMiddleSchool'])->name('students.secondMiddle');
                Route::get('third-middle', [StudentController::class, 'thirdYearOfMiddleSchool'])->name('students.thirdMiddle');

                Route::get('first-scondary', [StudentController::class, 'firstYearOfScondarySchool'])->name('students.firstScondary');
                Route::get('second-scondary', [StudentController::class, 'secondYearOfScondarySchool'])->name('students.secondscondary');
                Route::get('third-scondary', [StudentController::class, 'thirdYearOfScondarySchool'])->name('students.thirdscondary');
            });

            // parents
            Route::prefix('parents')->middleware('can:parents')->group(function () {
                Route::get('index', [ParentController::class, 'index'])->name('parents.index');
                Route::get('/create', [ParentController::class, 'create'])->name('parents.create');
                Route::post('/store', [ParentController::class, 'store'])->name('parents.store');
                Route::get('/edit/{id}', [ParentController::class, 'edit'])->name('parents.edit');
                Route::put('/parents/update/{id}', [ParentController::class, 'update'])->name('parents.update');
                Route::get('/parents/{id}', [ParentController::class, 'destroy'])->name('parents.delete');
                Route::get('waiting', [ParentController::class, 'waiting'])->name('parents.waiting');
                Route::get('rejected', [ParentController::class, 'rejected'])->name('parents.rejected');
                Route::put('change-status/{id}', [ParentController::class, 'changeStatus'])->name('parents.changeStatus');
            });

            // SubScription
            Route::prefix('subscriptions')->middleware('can:subscriptions')->group(function () {
                Route::get('index', [SubscriptionController::class, 'showSection'])->name('subscriptions.section');
                Route::get('monthly', [SubscriptionController::class, 'monthly'])->name('subscriptions.monthly');
                Route::get('term', [SubscriptionController::class, 'term'])->name('subscriptions.term');
                Route::get('waiting', [SubscriptionController::class, 'waiting'])->name('subscriptions.waiting');
                Route::get('rejected', [SubscriptionController::class, 'rejected'])->name('subscriptions.rejected');
                Route::get('/subscriptions/{id}', [SubscriptionController::class, 'destroy'])->name('subscriptions.delete');
                Route::put('change-status/{id}', [SubscriptionController::class, 'changeStatus'])->name('subscriptions.changeStatus');
            });


            // Privacy Policy
            Route::prefix('privacy_policies')->middleware('can:privacy_policies')->group(function () {
                Route::get('/', [PrivacyPolicyController::class, 'show'])->name('privacy_policies.show');
                Route::get('edit', [PrivacyPolicyController::class, 'edit'])->name('privacy_policies.edit');
                Route::post('update', [PrivacyPolicyController::class, 'update'])->name('privacy_policies.update');
            });

            // About Us
            Route::prefix('about_us')->middleware('can:aboutUs')->group(function () {
                Route::get('/', [WebAboutUsController::class, 'show'])->name('about_us.show');
                Route::get('edit', [WebAboutUsController::class, 'edit'])->name('about_us.edit');   // GET
                Route::post('update', [WebAboutUsController::class, 'update'])->name('about_us.update'); // POST
            });


            // TermsAndConditions
            Route::prefix('terms_and_conditions')->middleware('can:termsandcondition-update')->group(function () {
                Route::get('/', [TermsAndConditionController::class, 'index'])->name('terms_and_conditions.index');
                Route::get('edit', [TermsAndConditionController::class, 'edit'])->name('terms_and_conditions.edit');
                Route::post('update', [TermsAndConditionController::class, 'update'])->name('terms_and_conditions.update');
            });

            // Notifications
            Route::prefix('notifications')->middleware(['auth', 'check.notification'])->group(function () {
                Route::post('/mark-as-read', [NotificationController::class, 'markAsRead'])->name('Admin.notifications.markAsRead');
                Route::get('/mark-all-read', [NotificationController::class, 'ReadAll'])->name('Admin.notifications.markAllRead');
                Route::get('/', [NotificationController::class, 'getNotifications'])->name('Admin.notifications');
                Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('Admin.notifications.delete');
                Route::delete('/', [NotificationController::class, 'delete'])->name('Admin.notifications.deleteAll');
            });

            Route::prefix('categories')->middleware('can:categories')->group(function () {
                Route::get('parent-categories', [WebCategoryController::class, 'index'])->name('categories.index');
                Route::get('categories/create', [WebCategoryController::class, 'create'])->name('categories.create');
                Route::post('categories', [WebCategoryController::class, 'store'])->name('categories.store');
                Route::get('categories/{id}/edit', [WebCategoryController::class, 'edit'])->name('categories.edit');
                Route::put('categories/{id}', [WebCategoryController::class, 'update'])->name('categories.update');
                Route::delete('categories/{id}', [WebCategoryController::class, 'destroy'])->name('categories.destroy');
            });

            Route::prefix('courses')->middleware('can:courses')->group(function () {
                Route::get('/', [CourseController::class, 'index'])->name('course.index');
                Route::get('/create', [CourseController::class, 'create'])->name('course.create');
                Route::post('course', [CourseController::class, 'store'])->name('course.store');
                Route::get('course/{course}/show', [CourseController::class, 'show'])->name('course.show');
                Route::get('course/{course}/edit', [CourseController::class, 'edit'])->name('course.edit');
                Route::put('course/{course}', [CourseController::class, 'update'])->name('course.update');
                Route::delete('course/{course}', [CourseController::class, 'destroy'])->name('course.destroy');
                Route::post('course/{course}/toggle-status', [CourseController::class, 'toggleStatus'])->name('course.toggleStatus');

                Route::get('course/subscription/{subscription}/approve', [CourseController::class, 'approveSubscription'])->name('course.subscription.approve');
            });

            Route::prefix('lessons')->middleware('can:lessons')->group(function () {
                Route::get('/', [LessonController::class, 'index'])->name('lesson.index');
                Route::get('/create', [LessonController::class, 'create'])->name('lesson.create');
                Route::post('/store', [LessonController::class, 'store'])->name('lesson.store');
                Route::get('lesson/{lesson}/show', [LessonController::class, 'show'])->name('lesson.show');
                Route::get('/{id}/edit', [LessonController::class, 'edit'])->name('lesson.edit');
                Route::put('/{id}/update', [LessonController::class, 'update'])->name('lesson.update');
                Route::delete('lessons/{id}', [LessonController::class, 'destroy'])->name('lesson.delete');
                Route::post('lesson/{lesson}/toggle-status', [LessonController::class, 'toggleStatus'])->name('lesson.toggleStatus');
            });


            Route::prefix('lesson_files')->middleware('can:lesson_files')->group(function () {
                Route::get('/', [LessonFileController::class, 'index'])->name('lesson_file.index');
                Route::get('/create', [LessonFileController::class, 'create'])->name('lesson_file.create');
                Route::post('/store', [LessonFileController::class, 'store'])->name('lesson_file.store');
                Route::get('/{id}/edit', [LessonFileController::class, 'edit'])->name('lesson_file.edit');
                Route::put('/{id}/update', [LessonFileController::class, 'update'])->name('lesson_file.update');
                Route::delete('lessons/{id}', [LessonFileController::class, 'destroy'])->name('lesson_file.delete');
                Route::post('lesson/{lesson}/toggle-status', [LessonFileController::class, 'toggleStatus'])->name('lesson_file.toggleStatus');
            });

            Route::prefix('questions')->middleware('can:questions')->group(function () {
                Route::get('/', [QuestionController::class, 'index'])->name('question.index');
                Route::get('/create', [QuestionController::class, 'create'])->name('question.create');
                Route::post('/', [QuestionController::class, 'store'])->name('question.store');
                Route::get('/{question}/edit', [QuestionController::class, 'edit'])->name('question.edit');
                Route::put('/{question}', [QuestionController::class, 'update'])->name('question.update');
                Route::delete('/{id}', [QuestionController::class, 'destroy'])->name('question.delete');
                Route::post('/{question}/toggle-status', [QuestionController::class, 'toggleStatus'])->name('question.toggleStatus');
                Route::post('/{question}/toggle-bank', [QuestionController::class, 'toggleBank'])->name('question.toggleBank');
            });


            Route::prefix('packages')->middleware('can:packages')->group(function () {
                Route::get('/', [PackageController::class, 'index'])->name('package.index');
                Route::get('/create', [PackageController::class, 'create'])->name('package.create');
                Route::post('/store', [PackageController::class, 'store'])->name('package.store');
                Route::get('/{id}/edit', [PackageController::class, 'edit'])->name('package.edit');
                Route::put('/{id}/update', [PackageController::class, 'update'])->name('package.update');
                Route::get('package/{id}', [PackageController::class, 'destroy'])->name('package.delete');
            });

            Route::prefix('grader')->middleware('can:grades')->group(function () {
                Route::get('/', [GradeController::class, 'index'])->name('grade.index');
                Route::get('/create', [GradeController::class, 'create'])->name('grade.create');
                Route::post('/store', [GradeController::class, 'store'])->name('grade.store');
                Route::get('/{id}/edit', [GradeController::class, 'edit'])->name('grade.edit');
                Route::put('/{id}/update', [GradeController::class, 'update'])->name('grade.update');
                Route::delete('grade/{id}', [GradeController::class, 'destroy'])->name('grade.delete');
            });

            Route::prefix('sections')->middleware('can:sections')->group(function () {
                Route::get('/', [SectionController::class, 'index'])->name('section.index');
                Route::get('/create', [SectionController::class, 'create'])->name('section.create');
                Route::post('/store', [SectionController::class, 'store'])->name('section.store');
                Route::get('/{id}/edit', [SectionController::class, 'edit'])->name('section.edit');
                Route::put('/{id}/update', [SectionController::class, 'update'])->name('section.update');
                Route::delete('section/{id}', [SectionController::class, 'destroy'])->name('section.delete');
            });

            Route::prefix('homeworks')->middleware('can:homeworks')->group(function () {
                Route::get('/', [WebHomeworkController::class, 'index'])->name('homeworks.index');
                Route::get('/create', [WebHomeworkController::class, 'create'])->name('homeworks.create');
                Route::post('/store', [WebHomeworkController::class, 'store'])->name('homeworks.store');
                Route::get('homeworks/{id}/show', [WebHomeworkController::class, 'show'])->name('homeworks.show');
                Route::get('/{id}/edit', [WebHomeworkController::class, 'edit'])->name('homeworks.edit');
                Route::put('/{id}/update', [WebHomeworkController::class, 'update'])->name('homeworks.update');
                Route::delete('homeworks/{id}', [WebHomeworkController::class, 'destroy'])->name('homeworks.delete');
                Route::post('/{homework}/toggle-status', [WebHomeworkController::class, 'toggleStatus'])->name('homework.toggleStatus');

                // Route::get('student', [WebHomeworkController::class, 'homeworkAnswers'])->name('homework.studentAnswers');

                Route::get('middle/first', [WebHomeworkController::class, 'firstYearOfMiddleSchool'])->name('homeworkAnswers.middle.first');
                Route::get('middle/second', [WebHomeworkController::class, 'secondYearOfMiddleSchool'])->name('homeworkAnswers.middle.second');
                Route::get('middle/third', [WebHomeworkController::class, 'thirdYearOfMiddleSchool'])->name('homeworkAnswers.middle.third');

                // secondary school
                Route::get('secondary/first', [WebHomeworkController::class, 'firstSecondaryGradeSchedule'])->name('homeworkAnswers.secondary.first');
                Route::get('secondary/second', [WebHomeworkController::class, 'secondSecondaryGradeSchedule'])->name('homeworkAnswers.secondary.second');
                Route::get('secondary/third', [WebHomeworkController::class, 'thirdSecondaryGradeSchedule'])->name('homeworkAnswers.secondary.third');



                Route::get('show/{id}', [WebHomeworkController::class, 'showstudentAnswer'])->name('homework.studentAnswers.show');
                Route::delete('delete-student-answers/{user}', [WebHomeworkController::class, 'deleteAllStudentAnswers'])
                    ->name('homework.studentAnswers.deleteAll');

                Route::delete('student-answers/{user}/homework/{homework}', [WebHomeworkController::class, 'deleteHomeworkCard'])
                    ->name('homework.studentAnswers.deleteHomeworkCard');

                Route::get('student-answers/{user}/report', [WebHomeworkController::class, 'report'])
                    ->name('homework.studentAnswers.report');

                Route::post(
                    'student-answers/{student}/{guardian}/send-report',
                    [WebHomeworkController::class, 'sendReport']
                )->name('homework.studentAnswers.sendReport');

                // مسح التقارير
                Route::delete('student/{student}/homework/{homework}/delete', [WebHomeworkController::class, 'deleteHomework'])
                    ->name('homework.studentAnswers.deleteHomework');

                Route::delete('student/{student}/test/{test}/delete', [WebHomeworkController::class, 'deleteTest'])
                    ->name('homework.studentAnswers.deleteTest');
            });


            Route::prefix('exams')->middleware('can:tests')->group(function () {
                Route::get('/', [LessonExamController::class, 'index'])->name('exam.index');
                Route::get('/create', [LessonExamController::class, 'create'])->name('exam.create');
                Route::post('/store', [LessonExamController::class, 'store'])->name('exam.store');
                Route::get('exam/{id}/show', [LessonExamController::class, 'show'])->name('exam.show');
                Route::get('/{id}/edit', [LessonExamController::class, 'edit'])->name('exam.edit');
                Route::put('/{exam}', [LessonExamController::class, 'update'])->name('exam.update');
                Route::delete('exam/{id}', [LessonExamController::class, 'destroy'])->name('exam.delete');
                Route::post('/{exam}/toggle-status', [LessonExamController::class, 'toggleStatus'])->name('exam.toggleStatus');

                Route::get('student', [LessonExamController::class, 'examAnswers'])->name('exam.studentAnswers');
                Route::get('show/{id}', [LessonExamController::class, 'showstudentAnswer'])->name('exam.studentAnswers.show');
                Route::delete('delete-student-answers/{user}', [LessonExamController::class, 'deleteAllStudentAnswers'])
                    ->name('exam.studentAnswers.deleteAll');

                Route::delete('student-answers/{user}/exam/{exam}', [LessonExamController::class, 'deleteexamCard'])
                    ->name('exam.studentAnswers.deleteexamCard');


                Route::get('middle/first', [LessonExamController::class, 'firstYearOfMiddleSchool'])->name('examAnswers.middle.first');
                Route::get('middle/second', [LessonExamController::class, 'secondYearOfMiddleSchool'])->name('examAnswers.middle.second');
                Route::get('middle/third', [LessonExamController::class, 'thirdYearOfMiddleSchool'])->name('examAnswers.middle.third');

                // secondary school
                Route::get('secondary/first', [LessonExamController::class, 'firstSecondaryGradeSchedul'])->name('examAnswers.secondary.first');
                Route::get('secondary/second', [LessonExamController::class, 'secondSecondaryGradeSchedul'])->name('examAnswers.secondary.second');
                Route::get('secondary/third', [LessonExamController::class, 'thirdSecondaryGradeSchedul'])->name('examAnswers.secondary.third');
            });

            Route::prefix('views')->group(function () {
                Route::get('/', [ViewController::class, 'index'])->name('view.index');
                Route::get('/create', [ViewController::class, 'create'])->name('view.create');
                Route::post('/store', [ViewController::class, 'store'])->name('view.store');
                Route::get('/{id}/edit', [ViewController::class, 'edit'])->name('view.edit');
                Route::put('/{view}', [ViewController::class, 'update'])->name('view.update');
                Route::delete('view/{id}', [ViewController::class, 'destroy'])->name('view.delete');
            });

            Route::prefix('admins')->middleware('can:admin-profile')->group(function () {
                Route::get('profile', [AdminProfileController::class, 'profile'])->name('admin.profile');
                Route::post('/updateProfile', [AdminProfileController::class, 'updateProfile'])->name('admin.updateProfile');
            });

            Route::prefix('contact_us')->middleware('can:contact_us')->group(function () {
                Route::get('/', [ContactUsController::class, 'index'])->name('Admin.contact_us');
                Route::get('show/{id}', [ContactUsController::class, 'show'])->name('Admin.contact_us.show');
                Route::delete('delete/{id}', [ContactUsController::class, 'destroy'])->name('Admin.contact_us.delete');
            });

            Route::prefix('send_notifications')->middleware('can:send_notifications')->group(function () {
                Route::get('/', [SendNotificationController::class, 'index'])->name('Admin.send_notifications');
                Route::get('create', [SendNotificationController::class, 'create'])->name('Admin.send_notifications.create');
                Route::post('store', [SendNotificationController::class, 'store'])->name('Admin.send_notifications.store');
                Route::get('edit/{id}', [SendNotificationController::class, 'edit'])->name('Admin.send_notifications.edit');
                Route::put('update/{id}', [SendNotificationController::class, 'update'])->name('Admin.send_notifications.update');
                Route::delete('delete/{id}', [SendNotificationController::class, 'destroy'])->name('Admin.send_notifications.delete');
            });

            // Roles
            Route::prefix('roles')->middleware('can:roles')->group(function () {
                Route::get('/', [RoleController::class, 'index'])->name('admin.pages.roles.index');
                Route::get('create', [RoleController::class, 'create'])->name('admin.pages.roles.create');
                Route::post('store', [RoleController::class, 'store'])->name('admin.pages.roles.store');
                Route::get('/edit/{id}', [RoleController::class, 'edit'])->name('admin.pages.roles.edit');
                Route::put('update/{id}', [RoleController::class, 'update'])->name('admin.pages.roles.update');
                Route::delete('delete/{id}', [RoleController::class, 'destroy'])->name('admin.pages.roles.delete');
            });

            Route::prefix('users')->middleware('can:users')->group(function () {
                Route::get('index', [UserController::class, 'index'])->name('admin.pages.users.index');
                Route::get('create', [UserController::class, 'create'])->name('admin.pages.users.create');
                Route::post('store', [UserController::class, 'store'])->name('admin.pages.users.store');
                Route::get('edit/{user}', [UserController::class, 'edit'])->name('admin.pages.users.edit');
                Route::put('update/{user}', [UserController::class, 'update'])->name('admin.pages.users.update');
                Route::delete('delete/{id}', [UserController::class, 'destroy'])->name('admin.pages.users.delete');
            });
        });
    }
);
