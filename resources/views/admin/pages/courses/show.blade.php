@extends('admin.layouts.app')

@section('courses_active', 'active')

@section('content')
    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center">{{ __('dashboard.Course Details') }}</h4>

            <!-- بيانات الكورس -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('dashboard.Name') }}</th>
                                    {{-- <th>{{ __('dashboard.Price') }}</th> --}}
                                    <th>{{ __('dashboard.Category') }}</th>
                                    <th>{{ __('dashboard.Lessons Count') }}</th>
                                    <th>{{ __('dashboard.Grade') }}</th>
                                    <th>{{ __('dashboard.Sections') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>{{ $course->getTranslation('name', 'ar') }}</td>
                                    {{-- <td>{{ $course->price }}</td> --}}
                                    <td>{{ $course->category->name ?? '-' }}</td>
                                    <td>{{ $course->lessons->count() }}</td>
                                    <td>{{ $course->grade->name ?? '-' }}</td>
                                    <td>{{ $course->section->name ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- الدروس -->
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3 text-center">{{ __('dashboard.Lessons') }}</h5>

                    @forelse($course->lessons as $lessonIndex => $lesson)
                        <div class="mb-4 border p-3 rounded">
                            <h6 class="mb-3">
                                الدرس رقم ({{ $lessonIndex + 1 }}) : {{ $lesson->title }}
                            </h6>

                            <div class="table-responsive">
                                <table class="table table-bordered text-center">
                                    <thead class="table-light">
                                        <tr>
                                            <th>{{ __('dashboard.Video') }}</th>
                                            <th>{{ __('dashboard.Image') }}</th>
                                            <th>{{ __('dashboard.Status') }}</th>
                                            <th>{{ __('dashboard.Action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                @if ($lesson->video_url)
                                                    <a href="{{ $lesson->video_url }}" target="_blank"
                                                        class="btn btn-sm btn-success">
                                                        عرض الفيديو
                                                    </a>
                                                @else
                                                    <span class="text-muted">لا يوجد</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($lesson->image)
                                                    <img src="{{ asset('storage/' . $lesson->image) }}" alt="lesson image"
                                                        style="max-width: 120px;" class="rounded shadow-sm">
                                                @else
                                                    <span class="text-muted">لا يوجد</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $lesson->status ? 'success' : 'danger' }}">
                                                    {{ $lesson->status ? 'مفعل' : 'غير مفعل' }}
                                                </span>
                                            </td>
                                            <td>
                                                <form action="{{ route('lesson.toggleStatus', $lesson->id) }}"
                                                    method="POST" class="d-inline-block">
                                                    @csrf
                                                    <button type="submit"
                                                        class="btn btn-sm {{ $lesson->status ? 'btn-warning' : 'btn-success' }}">
                                                        {{ $lesson->status ? __('dashboard.Deactivate') : __('dashboard.Activate') }}
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- ملفات الدرس --}}
                            @if ($lesson->files->count())
                                <h6 class="mt-3 text-center">{{ __('dashboard.Lesson Files') }}</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('dashboard.File Title') }}</th>
                                                <th>{{ __('dashboard.File Path') }}</th>
                                                <th>{{ __('dashboard.Status') }}</th>
                                                <th>{{ __('dashboard.Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($lesson->files as $fileIndex => $file)
                                                <tr>
                                                    <td>{{ $fileIndex + 1 }}</td>
                                                    <td>{{ $file->title ?? '-' }}</td>
                                                    <td>
                                                        <a href="{{ asset($file->file_path) }}" target="_blank"
                                                            class="btn btn-sm btn-primary">
                                                            {{ __('dashboard.View File') }}
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-{{ $file->status ? 'success' : 'danger' }}">
                                                            {{ $file->status ? __('dashboard.Active') : __('dashboard.Inactive') }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <form action="{{ route('lesson_file.toggleStatus', $file->id) }}"
                                                            method="POST" class="d-inline-block">
                                                            @csrf
                                                            <button type="submit"
                                                                class="btn btn-sm {{ $file->status ? 'btn-warning' : 'btn-success' }}">
                                                                {{ $file->status ? __('dashboard.Deactivate') : __('dashboard.Activate') }}
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted">{{ __('dashboard.No Files Found') }}</p>
                            @endif

                            <hr class="text-black">

                            {{-- واجب الدرس  --}}
                            @if ($lesson->homeworks->count())
                                <h6 class="mt-3 text-center">{{ __('dashboard.Lesson Homeworks') }}</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('dashboard.Homework Title') }}</th>
                                                <th>{{ __('dashboard.Status') }}</th>
                                                <th>{{ __('dashboard.Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($lesson->homeworks as $hwIndex => $homework)
                                                <tr>
                                                    <td>{{ $hwIndex + 1 }}</td>
                                                    <td>{{ $homework->name ?? '-' }}</td>
                                                    <td>
                                                        <span
                                                            class="badge bg-{{ $homework->status ? 'success' : 'danger' }}">
                                                            {{ $homework->status ? __('dashboard.Active') : __('dashboard.Inactive') }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <form action="{{ route('homework.toggleStatus', $homework->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit"
                                                                class="btn btn-sm {{ $homework->status ? 'btn-warning' : 'btn-success' }}">
                                                                {{ $homework->status ? __('dashboard.Deactivate') : __('dashboard.Activate') }}
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted text-center text-black">{{ __('dashboard.No Homeworks Found') }}</p>
                            @endif


                            <hr class="text-black">

                            {{-- امتحانات الدرس --}}
                            @if ($lesson->tests->count())
                                <h6 class="mt-3 text-center">{{ __('dashboard.Lesson Exams') }}</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('dashboard.Exam Name') }}</th>
                                                <th>{{ __('dashboard.Degree') }}</th>
                                                <th>{{ __('dashboard.Start Time') }}</th>
                                                <th>{{ __('dashboard.End Time') }}</th>
                                                <th>{{ __('dashboard.Status') }}</th>
                                                <th>{{ __('dashboard.Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($lesson->tests as $examIndex => $exam)
                                                <tr>
                                                    <td>{{ $examIndex + 1 }}</td>
                                                    <td>{{ $exam->name }}</td>
                                                    <td>{{ $exam->degree ?? '-' }}</td>
                                                    <td>{{ $exam->start_time ?? '-' }}</td>
                                                    <td>{{ $exam->end_time ?? '-' }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $exam->status ? 'success' : 'danger' }}">
                                                            {{ $exam->status ? __('dashboard.Active') : __('dashboard.Inactive') }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <form action="{{ route('exam.toggleStatus', $exam->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit"
                                                                class="btn btn-sm {{ $exam->status ? 'btn-warning' : 'btn-success' }}">
                                                                {{ $exam->status ? __('dashboard.Deactivate') : __('dashboard.Activate') }}
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted text-center">{{ __('dashboard.No Exams Found') }}</p>
                            @endif

                            <hr class="text-black mt-4">

                            {{-- Comments Section --}}

                            @if ($comments->count())
                                <h5 class="mb-3 text-center">{{ __('dashboard.Course Comments') }}</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('dashboard.User Name') }}</th>
                                                <th>{{ __('dashboard.Comment') }}</th>
                                                <th>{{ __('dashboard.Course') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($comments as $index => $comment)
                                                <tr>
                                                    <td>{{ $comments->firstItem() + $index }}</td>
                                                    <td>{{ $comment->user->name ?? '-' }}</td>
                                                    <td>{{ $comment->comment }}</td>
                                                    <td>{{ $course->getTranslation('name', 'ar') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="d-flex justify-content-center mt-3">
                                    {{ $comments->links('pagination::bootstrap-4') }}
                                </div>
                            @else
                                <p class="text-center text-muted">{{ __('dashboard.No Comments Found') }}</p>
                            @endif


                            {{-- Ratings Section --}}
                            @if ($ratings->count())
                                <h5 class="mb-3 text-center">{{ __('dashboard.Course Ratings') }}</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('dashboard.User Name') }}</th>
                                                <th>{{ __('dashboard.Rating') }}</th>
                                                <th>{{ __('dashboard.Course') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($ratings as $index => $rating)
                                                <tr>
                                                    <td>{{ $ratings->firstItem() + $index }}</td>
                                                    <td>{{ $rating->user->name ?? '-' }}</td>
                                                    <td>{{ $rating->rating }}/5</td>
                                                    <td>{{ $course->getTranslation('name', 'ar') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="d-flex justify-content-center mt-3">
                                    {{ $ratings->links('pagination::bootstrap-4') }}
                                </div>
                            @else
                                <p class="text-center text-muted">{{ __('dashboard.No Ratings Found') }}</p>
                            @endif


                            <p class="mt-3 text-center">
                                <strong>{{ __('dashboard.Average Rating') }}:
                                    {{ ($avg = $course->averageRating()) == floor($avg) ? floor($avg) : number_format($avg, 1) }}/5
                                </strong>
                            </p>



                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $ratings->links('pagination::bootstrap-4') }}
                        </div>
                    @empty
                        <p class="text-center text-muted">{{ __('dashboard.No Lessons Found') }}</p>
                    @endforelse
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('course.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
            </div>
        </div>
    </div>
@endsection
