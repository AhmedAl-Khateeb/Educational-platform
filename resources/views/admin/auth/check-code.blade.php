@extends('admin.layouts.app')

@section('content')
<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner d-flex justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="card" style="width: 400px; border-radius: 12px;">
                <div class="card-body">
                    <!-- Logo -->
                    <div class="app-brand justify-content-center mb-3">
                        <a href="#" class="app-brand-link gap-2">
                            <span class="app-brand-text demo text-body fw-bolder">{{ __('dashboard.StudyLMS') }}</span>
                        </a>
                    </div>
                    <!-- /Logo -->

                    <h4 class="mb-2 text-center">{{ __('dashboard.Check the code') }}</h4>
                    <p class="mb-4 text-center">{{ __('dashboard.Enter the code sent to your email') }}</p>

                    @if ($errors->any())
                        <div class="alert alert-danger mt-2">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.verify.code') }}">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">

                        <div class="mb-3">
                            <label for="code" class="form-label">{{ __('dashboard.Verification code') }}</label>
                            <input type="text" name="code" class="form-control" required placeholder="أدخل الكود المكون من 4 أرقام">
                        </div>

                        <button type="submit" class="btn btn-primary d-grid w-100">{{ __('dashboard.Save') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
