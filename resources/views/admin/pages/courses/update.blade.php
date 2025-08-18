@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">تعديل الكورس</h2>

    <form action="{{ route('dashboard.courses.update', $course->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>اسم الكورس</label>
            <input type="text" name="name" class="form-control" value="{{ $course->name }}" required>
        </div>

        <div class="mb-3">
            <label>الوصف</label>
            <textarea name="description" class="form-control">{{ $course->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>السعر</label>
            <input type="number" name="price" class="form-control" value="{{ $course->price }}">
        </div>

        <button class="btn btn-success">تحديث</button>
    </form>
</div>
@endsection
