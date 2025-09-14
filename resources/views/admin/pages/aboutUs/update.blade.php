@extends('admin.layouts.app')

@section('about_active', 'active')

@section('content')
    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">

            <h2 class="fs-3 mb-4 text-center">{{ __('dashboard.About Us') }}</h2>

            @if (session('success'))
                <div class="alert alert-success text-center">{{ session('success') }}</div>
            @endif

            <script>
                setTimeout(function() {
                    $('.alert').fadeOut('slow');
                }, 3000);
            </script>

            <form action="{{ route('about_us.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- English Title -->
                <div class="mb-3">
                    <label class="form-label">{{ __('dashboard.Title') }} (EN)</label>
                    <textarea name="title[en]" class="form-control" rows="4" required>{{ old('title.en', $about->getTranslation('title', 'en')) }}</textarea>
                    @error('title.en')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Arabic Title -->
                <div class="mb-3">
                    <label class="form-label ">{{ __('dashboard.Title') }} (AR)</label>
                    <textarea name="title[ar]" class="form-control" rows="4" required>{{ old('title.ar', $about->getTranslation('title', 'ar')) }}</textarea>
                    @error('title.ar')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Arabic Description -->
                <div class="mb-3">
                    <label class="form-label ">{{ __('dashboard.Description') }} (AR)</label>
                    <textarea name="description[ar]" class="form-control" rows="4" required>{{ old('description.ar', $about->getTranslation('description', 'ar')) }}</textarea>
                    @error('description.ar')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- English Description -->
                <div class="mb-3">
                    <label class="form-label ">{{ __('dashboard.Description') }} (EN)</label>
                    <textarea name="description[en]" class="form-control" rows="4" required>{{ old('description.en', $about->getTranslation('description', 'en')) }}</textarea>
                    @error('description.en')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>


                {{-- Current Image --}}
                @if ($about->image)
                    <div class="mb-3">
                        <label>{{ __('dashboard.Current image') }}</label><br>
                        <img src="{{ asset('storage/' . $about->image) }}" width="200" class="img-thumbnail">
                    </div>
                @endif

                {{-- رفع صورة جديدة --}}
                <div class="mb-3">
                    <label>{{ __('dashboard.Upload new image') }}</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <!-- Submit buttons -->
                <button type="submit" class="btn btn-success">{{ __('dashboard.Save') }}</button>
                <a href="{{ route('admin.home.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
            </form>
        </div>
        </section>
    @endsection
