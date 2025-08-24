@extends('admin.layouts.app')

@section('content')
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold py-3 mb-4 text-center">بيانات الدرس</h4>

        <!-- جدول بيانات الدرس -->
        <div class="card mb-4">
            <div class="card-body">
                <table class="table table-bordered text-center">
                    <tr>
                        <th>العنوان</th>
                        <td>{{ $lesson->title }}</td>
                    </tr>
                    <tr>
                        <th>الكورس</th>
                        <td>{{ $lesson->course->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>الفيديو</th>
                        <td>
                            @if ($lesson->video_url)
                                <a href="{{ $lesson->video_url }}" target="_blank" class="btn btn-sm btn-success">
                                    عرض الفيديو
                                </a>
                            @else
                                لا يوجد فيديو
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>الصورة</th>
                        <td>
                            @if ($lesson->image)
                                <img src="{{ asset('storage/' . $lesson->image) }}" alt="lesson image" style="max-width: 150px;">
                            @else
                                لا يوجد صورة
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>الحالة</th>
                        <td>{{ $lesson->status ? 'مفعل' : 'غير مفعل' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- جدول الملفات التابعة للدرس -->
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">الملفات التابعة للدرس</h5>
                <table class="table table-striped text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم الملف</th>
                            <th>عرض الملف</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lesson->files as $file)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $file->title }}</td>
                                <td>
                                    <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" class="btn btn-info btn-sm">
                                        عرض الملف
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">لا توجد ملفات</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <a href="{{ route('lesson.index') }}" class="btn btn-secondary mt-3">رجوع</a>
    </div>
</div>
@endsection
