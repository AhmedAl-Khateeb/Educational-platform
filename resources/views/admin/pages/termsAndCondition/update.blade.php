@extends('admin.layouts.app')

@section('terms_active', 'active')

@section('content')
    <section class="py-5">
        <div class="container">
            <h2 class="fs-3 mb-4 text-center">{{ __('dashboard.Terms And Conditions') }}</h2>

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
            <form action="{{ route('terms_and_conditions.update') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label ">{{ __('dashboard.Content') }}(EN)</label>
                    <textarea name="content_en" class="form-control" rows="4" required>{{ old('content_en', $term->getTranslation('content', 'en')) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label ">{{ __('dashboard.Content') }}(AR)</label>
                    <textarea name="content_ar" class="form-control" required rows="4">{{ old('content_ar', $term->getTranslation('content', 'ar')) }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">{{ __('dashboard.Save') }}</button>
                <a href="{{ route('admin.home.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
            </form>
        </div>
    </section>
@endsection
