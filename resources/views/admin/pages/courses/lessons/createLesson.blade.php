@extends('admin.layouts.app')

@section('lesson_active', 'active')

@section('content')
    <div class="container">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="text-center mb-4">
                {{ __('dashboard.Add Lesson') }}
            </h4>

            <div class="col">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        {{ __('dashboard.Add Lesson') }}
                    </div>

                    <div class="card-body">
                        <form action="{{ route('lesson.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label>{{ __('dashboard.Course') }}</label>
                                <select name="course_id" required class="form-control">
                                    <option value="" disabled>اختر كورس</option>
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}">{{ $course->getTranslation('name', 'ar') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label>رابط الفيديو (YouTube أو Vimeo):</label>
                                <input type="url" name="video_url" class="form-control"
                                    placeholder="https://www.youtube.com/watch?v=..." required>
                                <small>ادخل رابط الفيديو من YouTube أو Vimeo</small>
                            </div>

                            <div class="form-group mb-3">
                                <label> {{ __('dashboard.Files') }}</label>
                                <input type="file" name="files[]" multiple class="form-control">
                            </div>

                            <button type="submit">{{ __('dashboard.Save') }}</button>
                            <a href="{{ route('lesson.index') }}"
                                class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>
    </div>
@endsection
