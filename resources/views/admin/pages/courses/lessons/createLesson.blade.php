@extends('admin.layouts.app')

@section('lesson_active', 'active')

@section('content')
<div class="container">
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="text-center mb-4">{{ __('dashboard.Add Lesson') }}</h4>

        <div class="col">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    {{ __('dashboard.Add Lesson') }}
                </div>

                <div class="card-body">
                    <form action="{{ route('lesson.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- اختيار الكورس --}}
                        <div class="mb-3">
                            <label>{{ __('dashboard.Course') }}</label>
                            <select name="course_id" required class="form-control">
                                <option value="" disabled selected>اختر كورس</option>
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->getTranslation('name', 'ar') }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- عنوان الدرس --}}
                        <div class="mb-3">
                            <label>{{ __('dashboard.Title') }}</label>
                            <input type="text" name="title" class="form-control" placeholder="اسم الدرس" required>
                        </div>

                        {{-- رابط الفيديو --}}
                        <div class="mb-3">
                            <label>{{ __('dashboard.Video URL') }} (YouTube أو Vimeo)</label>
                            <input type="url" name="video_url" class="form-control" placeholder="https://www.youtube.com/watch?v=..." required>
                            <small class="form-text text-muted">ادخل رابط الفيديو من YouTube أو Vimeo</small>
                        </div>

                        {{-- رفع صورة الدرس --}}
                        <div class="mb-3">
                            <label>{{ __('dashboard.Image') }}</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        {{-- أزرار --}}
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-success">{{ __('dashboard.Save') }}</button>
                            <a href="{{ route('lesson.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
