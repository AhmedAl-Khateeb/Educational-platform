@extends('admin.layouts.app')

@section('content')
    <div class="container">

        <h2 class="text-center">{{ __('dashboard.Details') }} : {{ $course->getTranslation('name', 'ar') }}</h2>
        <p>{{ $course->getTranslation('description', 'ar') }}</p>

        <p><strong>{{ __('dashboard.Price') }} : </strong> {{ $course->price }}</p>

        <h4>{{ __('dashboard.Lessons') }}</h4>

        @forelse($course->lessons as $lesson)
            <div class="card mb-3">
                <div class="card-body">
                    <h5>درس رقم {{ $loop->iteration }}</h5>

                    {{-- عرض الفيديو --}}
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

                        @if ($youtube_id)
                            <iframe width="560" height="315" src="https://www.youtube.com/embed/{{ $youtube_id }}"
                                frameborder="0" allowfullscreen></iframe>
                        @elseif($vimeo_id)
                            <iframe src="https://player.vimeo.com/video/{{ $vimeo_id }}" width="560" height="315"
                                frameborder="0" allowfullscreen></iframe>
                        @endif
                    @endif

                    {{-- عرض الملفات --}}
                    <h6>📂 الملفات</h6>
                    <ul>
                        @forelse($lesson->files as $file)
                            <li>
                                <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank">
                                    {{ basename($file->file_path) }}
                                </a>

                                {{-- إذا كان الملف صورة، اعرضها --}}
                                @if (in_array(pathinfo($file->file_path, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'svg']))
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $file->file_path) }}" alt="image"
                                            style="max-width: 200px;">
                                    </div>
                                @endif
                            </li>
                        @empty
                            <li>لا توجد ملفات لهذا الدرس</li>
                        @endforelse
                    </ul>

                    {{-- عرض الامتحانات --}}
                    <h6>📝 الامتحانات</h6>
                    <ul>
                        @forelse($lesson->exams as $exam)
                            <li>{{ $exam->title }} - {{ $exam->instructions }}</li>
                        @empty
                            <li>لا توجد امتحانات لهذا الدرس</li>
                        @endforelse
                    </ul>

                    {{-- عرض الواجبات --}}
                    <h6>📖 الواجبات</h6>
                    <ul>
                        @forelse($lesson->assignments as $assign)
                            <li>{{ $assign->title }} - {{ $assign->deadline }}</li>
                        @empty
                            <li>لا توجد واجبات لهذا الدرس</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        @empty
            <p>لا توجد دروس لهذا الكورس بعد.</p>
        @endforelse

        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('course.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
        </div>
    </div>
@endsection
