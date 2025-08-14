<?php

use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Web\CountryController;
use App\Http\Controllers\Web\GovernorateController;
use App\Http\Controllers\Web\ParentController;
use App\Http\Controllers\Web\StudentController;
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

        Route::get('forgot-password', [AdminLoginController::class, 'forgotPasswordForm'])->name('password.request');
        Route::post('forgot-password', [AdminLoginController::class, 'forgetPassword'])->name('password.send.code');
        Route::post('password/verify-code', [AdminLoginController::class, 'verifyCode'])->name('password.verify.code');

        Route::get('password/check-code', function (Request $request) {
            $email = $request->query('email');
            return view('admin.auth.check-code', compact('email'));
        })->name('password.check.code.form');

        Route::get('reset-password', [AdminLoginController::class, 'resetPasswordForm'])->name('password.reset.form');
        Route::post('reset-password', [AdminLoginController::class, 'resetPassword'])->name('password.reset.save');



        Route::middleware('auth:admin')->group(function () {
            // countries
            Route::prefix('countries')->group(function () {
                Route::get('index', [CountryController::class, 'index'])->name('countries.index');
                Route::get('/create', [CountryController::class, 'create'])->name('countries.create');
                Route::post('/store', [CountryController::class, 'store'])->name('countries.store');
                Route::get('/edit/{id}', [CountryController::class, 'edit'])->name('countries.edit');
                Route::put('/update/{id}', [CountryController::class, 'update'])->name('countries.update');
                Route::delete('/{id}', [CountryController::class, 'destroy'])->name('countries.delete');
            });

            // governorates
            Route::prefix('governorates')->group(function () {
                Route::get('index', [GovernorateController::class, 'index'])->name('governorates.index');
                Route::get('/create', [GovernorateController::class, 'create'])->name('governorates.create');
                Route::post('/store', [GovernorateController::class, 'store'])->name('governorates.store');
                Route::get('/edit/{id}', [GovernorateController::class, 'edit'])->name('governorates.edit');
                Route::put('/governorates/update/{id}', [GovernorateController::class, 'update'])->name('governorates.update');
                Route::get('/governorates/{id}', [GovernorateController::class, 'destroy'])->name('governorates.delete');
            });

            // students
            Route::prefix('students')->group(function () {
                Route::get('index', [StudentController::class, 'index'])->name('students.index');
                Route::get('/create', [StudentController::class, 'create'])->name('students.create');
                Route::post('/store', [StudentController::class, 'store'])->name('students.store');
                Route::get('/edit/{id}', [StudentController::class, 'edit'])->name('students.edit');
                Route::put('/students/update/{id}', [StudentController::class, 'update'])->name('students.update');
                Route::get('/students/{id}', [StudentController::class, 'destroy'])->name('students.delete');

                Route::get('waiting', [StudentController::class, 'waiting'])->name('students.waiting');
                Route::get('rejected', [StudentController::class, 'rejected'])->name('students.rejected');

                Route::put('change-status/{id}', [StudentController::class, 'changeStatus'])->name('students.changeStatus');
            });

            // parents
            Route::prefix('parents')->group(function () {
                Route::get('index', [ParentController::class, 'index'])->name('parents.index');
                Route::get('/create', [ParentController::class, 'create'])->name('parents.create');
                Route::post('/store', [ParentController::class, 'store'])->name('parents.store');
                Route::get('/edit/{id}', [ParentController::class, 'edit'])->name('parents.edit');
                Route::put('/parents/update/{id}', [ParentController::class, 'update'])->name('parents.update');
                Route::get('/parents/{id}', [ParentController::class, 'destroy'])->name('parents.delete');
            });
        });
    }
);
