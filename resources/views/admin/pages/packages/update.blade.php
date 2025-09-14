@extends('admin.layouts.app')
@section('packages_active', 'active')
@section('title', __('dashboard.Edit Package'))

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="content-title mb-3 text-center">{{ __('dashboard.Edit Package') }}</h4>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('package.update', $package->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- اسم الباقة --}}
                    <div class="mb-3">
                        <label for="name_ar" class="form-label"> {{ __('dashboard.Name') }}AR</label>
                        <input type="text" name="name[ar]" id="name_ar"
                            class="form-control @error('name.ar') is-invalid @enderror"
                            value="{{ old('name.ar', $package->getTranslation('name', 'ar')) }}">
                        @error('name.ar')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="name_en" class="form-label">{{ __('dashboard.Name') }}EN</label>
                        <input type="text" name="name[en]" id="name_en"
                            class="form-control @error('name.en') is-invalid @enderror"
                            value="{{ old('name.en', $package->getTranslation('name', 'en')) }}">
                        @error('name.en')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                    {{-- السعر --}}
                    <div class="mb-3">
                        <label for="price" class="form-label">{{ __('dashboard.Price') }}</label>
                        <input type="number" name="price" id="price"
                            class="form-control @error('price') is-invalid @enderror"
                            value="{{ old('price', (int) $package->price) }}" min="0" step="1">
                        @error('price')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- النوع / المدة --}}
                    <div class="mb-3">
                        <label for="duration" class="form-label">{{ __('dashboard.Duration') }}</label>
                        <select name="duration" id="duration" class="form-select @error('duration') is-invalid @enderror">
                            <option value="1" {{ old('duration', $package->duration) == 1 ? 'selected' : '' }}>
                                {{ __('dashboard.Section') }}
                            </option>
                            <option value="2" {{ old('duration', $package->duration) == 2 ? 'selected' : '' }}>
                                {{ __('dashboard.Monthly') }}
                            </option>
                            <option value="3" {{ old('duration', $package->duration) == 3 ? 'selected' : '' }}>
                                {{ __('dashboard.Term') }}
                            </option>
                        </select>
                        @error('duration')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- الصف --}}
                    {{-- <div class="mb-3">
                        <label>{{ __('dashboard.Grade') }}</label>
                        <select name="grade_id" class="form-control" required>
                            @foreach ($grades as $grade)
                                <option value="{{ $grade->id }}"
                                    {{ old('grade_id', $package->grade_id) == $grade->id ? 'selected' : '' }}>
                                    {{ $grade->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- القسم --}}
                    {{-- <div class="mb-3">
                        <label>{{ __('dashboard.Section') }}</label>
                        <select name="section_id" class="form-control" required>
                            @foreach ($sections as $section)
                                <option value="{{ $section->id }}"
                                    {{ old('section_id', $package->section_id) == $section->id ? 'selected' : '' }}>
                                    {{ $section->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>  --}}


                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-success">{{ __('dashboard.Update') }}</button>
                        <a href="{{ route('package.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
