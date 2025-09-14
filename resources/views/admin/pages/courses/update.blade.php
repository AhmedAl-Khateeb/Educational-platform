@extends('admin.layouts.app')

@section('courses_active', 'active')

@section('content')
    <div class="container">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h2 class="mb-4 text-center">{{ __('dashboard.Edit Course') }}</h2>

            <div class="col">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        {{-- {{ __('dashboard.Edit Course') }} --}}
                    </div>

                    <div class="card-body">

                        <form action="{{ route('course.update', $course->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- الاسم --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Name') }} (AR)</label>
                                <input type="text" name="name[ar]" class="form-control"
                                    value="{{ $course->getTranslation('name', 'ar') }}" required>
                            </div>
                            <div class="mb-3">
                                <label>{{ __('dashboard.Name') }} (EN)</label>
                                <input type="text" name="name[en]" class="form-control"
                                    value="{{ $course->getTranslation('name', 'en') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="month">{{ __('dashboard.Month') }}</label>
                                <select name="month" id="month" class="form-control">
                                    <option value="">{{ __('dashboard.SelectMonth') }}</option>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}"
                                            {{ old('month', $course->month) == $i ? 'selected' : '' }}>
                                            {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="semester">{{ __('dashboard.Semester') }}</label>
                                <select name="semester" id="semester" class="form-control">
                                    <option value="">{{ __('dashboard.SelectSemester') }}</option>
                                    <option value="1" {{ old('semester', $course->semester) == 1 ? 'selected' : '' }}>
                                        {{ __('dashboard.FirstSemester') }}
                                    </option>
                                    <option value="2" {{ old('semester', $course->semester) == 2 ? 'selected' : '' }}>
                                        {{ __('dashboard.SecondSemester') }}
                                    </option>
                                </select>
                            </div>


                            {{-- الوصف --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Description') }} (AR)</label>
                                <textarea name="description[ar]" class="form-control">{{ $course->getTranslation('description', 'ar') }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label>{{ __('dashboard.Description') }} (EN)</label>
                                <textarea name="description[en]" class="form-control">{{ $course->getTranslation('description', 'en') }}</textarea>
                            </div>

                            {{-- السعر --}}
                            {{-- <div class="mb-3">
                                <label>{{ __('dashboard.Price') }}</label>
                                <input type="number" name="price" class="form-control" value="{{ $course->price }}">
                            </div> --}}

                            {{-- الفيديو --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Video URL') }}</label>
                                <input type="url" name="video_url" class="form-control"
                                    value="{{ $course->video_url }}">
                            </div>

                            {{-- التصنيف --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Category') }}</label>
                                <select name="category_id" class="form-control" required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $course->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- الصف والقسم --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Grade') }}</label>
                                <select name="grade_id" class="form-control" required>
                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->id }}"
                                            {{ $course->grade_id == $grade->id ? 'selected' : '' }}>{{ $grade->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>{{ __('dashboard.Section') }}</label>
                                <select name="section_id" class="form-control" required>
                                    @foreach ($sections as $section)
                                        <option value="{{ $section->id }}"
                                            {{ $course->section_id == $section->id ? 'selected' : '' }}>
                                            {{ $section->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- الصورة --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Image') }}</label>
                                <input type="file" name="image" class="form-control">
                                @if ($course->image)
                                    <img src="{{ asset('storage/' . $course->image) }}" alt="Course Image" class="mt-2"
                                        style="max-width: 150px;">
                                @endif
                            </div>

                            {{-- الحالة --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Status') }}</label>
                                <select name="status" class="form-control">
                                    <option value="1" {{ $course->status ? 'selected' : '' }}>
                                        {{ __('dashboard.Active') }}</option>
                                    <option value="0" {{ !$course->status ? 'selected' : '' }}>
                                        {{ __('dashboard.Inactive') }}</option>
                                </select>
                            </div>

                            <div class="d-flex gap-2 mt-3">
                                <button type="submit" class="btn btn-success">{{ __('dashboard.Update') }}</button>
                                <a href="{{ route('course.index') }}"
                                    class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
