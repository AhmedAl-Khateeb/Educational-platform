@extends('Admin.layouts.app')

@section('category_active', 'active')

@section('title', __('dashboard.Category'))

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title text-center">{{ __('dashboard.Category') }}</h5>

            <form method="POST" action="{{ route('categories.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="name_ar" class="form-label">{{ __('dashboard.Name') }} (AR)</label>
                    <input type="text" class="form-control" placeholder="{{ __('dashboard.Category Name in Arabic') }}"
                        id="name_ar" name="name[ar]" value="{{ old('name.ar') }}" required>
                    @error('name.ar')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="name_en" class="form-label">{{ __('dashboard.Name') }} (EN)</label>
                    <input type="text" class="form-control" placeholder="{{ __('dashboard.Category Name in English') }}"
                        id="name_en" name="name[en]" value="{{ old('name.en') }}" required>
                    @error('name.en')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">{{ __('dashboard.Save') }}</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
            </form>
       

        </div>
    </div>
@endsection
