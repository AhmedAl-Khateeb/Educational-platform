@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>تفاصيل الكورس: {{ $course->name }}</h2>
    <p>{{ $course->description }}</p>
    <p><strong>السعر:</strong> {{ $course->price }}</p>

    <h4 class="mt-4">الدروس</h4>
    <a href="#" class="btn btn-primary btn-sm mb-2">إضافة درس جديد</a>

    @foreach($course->lessons as $lesson)
        <div class="card mb-3">
            <div class="card-body">
                <h5>درس رقم {{ $loop->iteration }}</h5>
                <p><strong>الفيديو:</strong> 
                    <a href="{{ $lesson->video_url }}" target="_blank">مشاهدة</a>
                </p>

                <h6>📂 الملفات</h6>
                <ul>
                    @foreach($lesson->files as $file)
                        <li>
                            <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank">
                                {{ basename($file->file_path) }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                {{-- إضافة ملف --}}
                <form action="{{ route('lesson.files.store', $lesson->id) }}" method="POST" enctype="multipart/form-data" class="mb-2">
                    @csrf
                    <input type="file" name="file" required>
                    <button type="submit" class="btn btn-sm btn-primary">رفع ملف</button>
                </form>

                <h6>📝 الامتحانات</h6>
                <ul>
                    @foreach($lesson->exams as $exam)
                        <li>{{ $exam->title }} - {{ $exam->instructions }}</li>
                    @endforeach
                </ul>

                {{-- إضافة امتحان --}}
                <form action="{{ route('lesson.exams.store', $lesson->id) }}" method="POST" class="mb-2">
                    @csrf
                    <input type="text" name="title" placeholder="عنوان الامتحان" required>
                    <textarea name="instructions" placeholder="تعليمات"></textarea>
                    <button type="submit" class="btn btn-sm btn-warning">إضافة امتحان</button>
                </form>

                <h6>📖 الواجبات</h6>
                <ul>
                    @foreach($lesson->assignments as $assign)
                        <li>{{ $assign->title }} - {{ $assign->deadline }}</li>
                    @endforeach
                </ul>

                {{-- إضافة واجب --}}
                <form action="{{ route('lesson.assignments.store', $lesson->id) }}" method="POST">
                    @csrf
                    <input type="text" name="title" placeholder="عنوان الواجب" required>
                    <textarea name="description" placeholder="تفاصيل"></textarea>
                    <input type="date" name="deadline">
                    <button type="submit" class="btn btn-sm btn-success">إضافة واجب</button>
                </form>

            </div>
        </div>
    @endforeach
</div>
@endsection
