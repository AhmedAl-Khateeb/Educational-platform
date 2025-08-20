@extends('admin.layouts.app')

@section('lesson_active', 'active')

@section('content')
    <div class="container">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="text-center mb-4">
                {{ __('dashboard.Update Lesson') }}
            </h4>

            <div class="col">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        {{ __('dashboard.Update Lesson') }}
                    </div>

                    <div class="card-body">
                        <form action="{{ route('lesson.update', $lesson->id) }}" method="POST" enctype="multipart/form-data">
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

                            {{-- رابط الفيديو --}}
                            <div class="form-group mb-3">
                                <label>رابط الفيديو (YouTube أو Vimeo):</label>
                                <input type="url" name="video_url" class="form-control"
                                    value="{{ old('video_url', $lesson->video_url) }}"
                                    placeholder="https://www.youtube.com/watch?v=..." required>
                                <small>ادخل رابط الفيديو من YouTube أو Vimeo</small>
                            </div>

                            {{-- عرض الفيديو الحالي --}}
                            @if ($lesson->video_url)
                                @php
                                    $youtube_id = null;
                                    $vimeo_id = null;

                                    if (
                                        strpos($lesson->video_url, 'youtube.com') !== false ||
                                        strpos($lesson->video_url, 'youtu.be') !== false
                                    ) {
                                        preg_match('/(youtu\.be\/|v=)([a-zA-Z0-9_-]+)/', $lesson->video_url, $matches);
                                        $youtube_id = $matches[2] ?? null;
                                    } elseif (strpos($lesson->video_url, 'vimeo.com') !== false) {
                                        preg_match('/vimeo\.com\/([0-9]+)/', $lesson->video_url, $matches);
                                        $vimeo_id = $matches[1] ?? null;
                                    }
                                @endphp

                                <div class="mb-3">
                                    @if ($youtube_id)
                                        <iframe width="400" height="225"
                                            src="https://www.youtube.com/embed/{{ $youtube_id }}" frameborder="0"
                                            allowfullscreen></iframe>
                                    @elseif($vimeo_id)
                                        <iframe src="https://player.vimeo.com/video/{{ $vimeo_id }}" width="400"
                                            height="225" frameborder="0" allowfullscreen></iframe>
                                    @endif
                                </div>
                            @endif

                            {{-- رفع ملفات جديدة --}}
                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Files') }}</label>
                                <input type="file" name="files[]" multiple class="form-control">
                            </div>

                            {{-- عرض الملفات الحالية --}}
                            @if ($lesson->files->count())
                                <div class="mb-3">
                                    <label>الملفات الحالية:</label>
                                    <ul class="list-unstyled mb-0">
                                        @foreach ($lesson->files as $file)
                                            <li
                                                style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank"
                                                    title="{{ basename($file->file_path) }}">
                                                    {{ basename($file->file_path) }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <button type="submit" class="btn btn-success">{{ __('dashboard.Update') }}</button>
                            <a href="{{ route('lesson.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
