@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">إضافة كورس جديد</h2>

    <form action="{{ route('dashboard.courses.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>اسم الكورس</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
        </div>

        <div class="mb-3">
            <label>الوصف</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label>السعر</label>
            <input type="number" name="price" class="form-control" value="{{ old('price') }}">
        </div>

        <div class="mb-3">
            <label>الفئة</label>
            <select name="category_id" class="form-control" required>
                <option value="">اختر الفئة</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success">حفظ</button>
    </form>
</div>
@endsection
