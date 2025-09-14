@extends('admin.layouts.app')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="text-center mb-4">
                {{ __('dashboard.Add Package') }}
            </h4>

            <div class="col">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        {{ __('dashboard.Add Package') }}
                    </div>
                    <div class="card-body">

                        <form action="{{ route('package.store') }}" method="POST">
                            @csrf

                            {{-- اسم الباقة --}}
                            <div class="mb-3">
                                <label for="name_ar" class="form-label"> {{ __('dashboard.Name') }}AR</label>
                                <input type="text" name="name[ar]" id="name_ar"
                                    class="form-control @error('name.ar') is-invalid @enderror">
                                @error('name.ar')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="name_en" class="form-label">{{ __('dashboard.Name') }}EN</label>
                                <input type="text" name="name[en]" id="name_en"
                                    class="form-control @error('name.en') is-invalid @enderror">
                                @error('name.en')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- السعر --}}
                            <div class="mb-3">
                                <label for="price" class="form-label">{{ __('dashboard.Price') }}</label>
                                <input type="number" name="price" id="price"
                                    class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}">
                                @error('price')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- النوع / المدة --}}
                            <div class="mb-3">
                                <label for="duration" class="form-label">{{ __('dashboard.Duration') }}</label>
                                <select name="duration" id="duration"
                                    class="form-select @error('duration') is-invalid @enderror">
                                    @foreach (\App\Enums\PackagesTypeEnum::getAvailable() as $type)
                                        <option value="{{ $type }}"
                                            {{ old('duration') == $type ? 'selected' : '' }}>
                                            {{ \App\Enums\PackagesTypeEnum::getLabel($type) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('duration')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- الصف والقسم --}}
                            {{-- <div class="mb-3">
                                <label>{{ __('dashboard.Grade') }}</label>
                                <select name="grade_id" class="form-control" required>
                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>{{ __('dashboard.Section') }}</label>
                                <select name="section_id" class="form-control" required>
                                    @foreach ($sections as $section)
                                        <option value="{{ $section->id }}">{{ $section->name }}</option>
                                    @endforeach
                                </select>
                            </div> --}}

                            <div class="d-flex gap-2 mt-3">
                                <button type="submit" class="btn btn-success">{{ __('dashboard.Save') }}</button>
                                <a href="{{ route('package.index') }}"
                                    class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
