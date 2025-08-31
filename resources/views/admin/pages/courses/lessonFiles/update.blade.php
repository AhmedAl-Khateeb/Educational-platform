@extends('admin.layouts.app')

@section('lessin_file_active', 'active')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center">تحديث الملف</h4>

            <div class="card">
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

                    <form action="{{ route('lesson_file.update', $lesson_file->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">العنوان</label>
                            <input type="text" name="title" class="form-control"
                                value="{{ old('title', $lesson_file->title) }}">
                            @error('title')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">الدرس</label>
                            <select name="lesson_id" class="form-control">
                                @foreach ($lessons as $lesson)
                                    <option value="{{ $lesson->id }}"
                                        {{ $lesson_file->lesson_id == $lesson->id ? 'selected' : '' }}>
                                        {{ $lesson->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('lesson_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">الملف الحالي</label><br>
                            <a href="{{ asset($lesson_file->file_path) }}" target="_blank" class="btn btn-info btn-sm">عرض
                                الملف</a>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">رفع ملف جديد (اختياري)</label>
                            <input type="file" name="file_path" class="form-control">
                            @error('file_path')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success">تحديث</button>
                        <a href="{{ route('lesson_file.index') }}" class="btn btn-secondary">رجوع</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
