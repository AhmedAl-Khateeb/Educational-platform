@extends('admin.layouts.app')
@section('category_active', 'active')

@section('title', __('dashboard.Category'))
@section('content')
    {{-- <br> --}}
    <div class="breadcrumb-header justify-content-between" style="color: #fff">
        <div class="my-auto">
            <div class="breadcrumb-header text-center mt-4"><br>
                <h4 class="content-title mb-0 text-center">{{ __('dashboard.Update Category') }} {{ $category->id }}</h4>
            </div>
        </div>
    </div><br>
    <div class="card">
        <div class="card-body">
                <form method="POST" action="{{ route('categories.update', $category->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name_ar" class="form-label">{{ __('dashboard.Name') }} (AR)</label>
                        <input type="text" class="form-control" name="name[ar]"
                            value="{{ old('name.ar', $category->getTranslation('name', 'ar')) }}" required>
                        @error('name.ar')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="name_en" class="form-label">{{ __('dashboard.Name') }} (EN)</label>
                        <input type="text" class="form-control" name="name[en]"
                            value="{{ old('name.en', $category->getTranslation('name', 'en')) }}" required>
                        @error('name.en')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('dashboard.Update') }}</button>
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                </form>
        </div>
    </div>
@endsection
