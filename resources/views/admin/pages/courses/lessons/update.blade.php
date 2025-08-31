@extends('admin.layouts.app')

@section('lesson_active', 'active')

@section('content')
    <div class="container">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="text-center mb-4">{{ __('dashboard.Update Lesson') }}</h4>

            <div class="col">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        {{ __('dashboard.Update Lesson') }}
                    </div>

                    <div class="card-body">

                        {{-- عرض رسائل الأخطاء --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('lesson.update', $lesson->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- اختيار الكورس --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Course') }}</label>
                                <select name="course_id" required class="form-control">
                                    <option value="" disabled>اختر كورس</option>
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}"
                                            {{ $lesson->course_id == $course->id ? 'selected' : '' }}>
                                            {{ $course->getTranslation('name', 'ar') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- عنوان الدرس --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Title') }}</label>
                                <input type="text" name="title" class="form-control" value="{{ $lesson->title }}"
                                    required>
                            </div>

                            {{-- رابط الفيديو --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Video URL') }} (YouTube أو Vimeo)</label>
                                <input type="url" name="video_url" class="form-control"
                                    value="{{ $lesson->video_url }}" required>
                                <small class="form-text text-muted">ادخل رابط الفيديو من YouTube أو Vimeo</small>
                            </div>

                            {{-- عرض الصورة الحالية --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Image') }}</label>
                                @if ($lesson->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $lesson->image) }}" alt="lesson image"
                                            style="max-width: 200px;">
                                    </div>
                                @endif
                                <input type="file" name="image" class="form-control">
                            </div>

                            {{-- أزرار --}}
                            <div class="d-flex gap-2 mt-3">
                                <button type="submit" class="btn btn-success">{{ __('dashboard.Update') }}</button>
                                <a href="{{ route('lesson.index') }}"
                                    class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
