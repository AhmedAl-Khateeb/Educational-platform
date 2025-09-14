@extends('admin.layouts.app')

@section('privacy_active', 'active')

@section('content')
    <section class="py-5">
        <div class="container">
            <h2 class="fs-3 mb-4 text-center">{{ __('dashboard.Privacy Policy') }}</h2>

            @if (session('success'))
                <div class="alert alert-success text-center">{{ session('success') }}</div>
            @endif

            <script>
                setTimeout(function() {
                    $('.alert').fadeOut('slow');
                }, 3000);
            </script>

            {{-- General Error Message --}}
            @if (session()->has('Error'))
                <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                    <strong> {{ session()->get('Error') }} </strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            <form action="{{ route('privacy_policies.update') }}" method="POST">
                @csrf

                <!-- English Content -->
                <div class="mb-3">
                    <label class="form-label ">{{ __('dashboard.Content') }}(EN)</label>
                    <textarea name="content_en" class="form-control" rows="4" required>{{ old('content_en', $policy->getTranslation('content', 'en')) }}</textarea>
                    @error('content_en')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Arabic Content -->
                <div class="mb-3">
                    <label class="form-label ">{{ __('dashboard.Content') }}(AR)</label>
                    <textarea name="content_ar" class="form-control" rows="4" required>{{ old('content_ar', $policy->getTranslation('content', 'ar')) }}</textarea>
                    @error('content_ar')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit buttons -->
                <button type="submit" class="btn btn-success">{{ __('dashboard.Save') }}</button>
                <a href="{{ route('admin.home.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
            </form>
        </div>
    </section>
@endsection
