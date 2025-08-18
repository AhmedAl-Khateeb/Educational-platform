@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">إدارة الكورسات</h2>
    <a href="{{ route('course.store') }}" class="btn btn-primary mb-3">إضافة كورس جديد</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم الكورس</th>
                <th>السعر</th>
                <th>الفئة</th>
                <th>عدد الدروس</th>
                <th>تحكم</th>
            </tr>
        </thead>
        <tbody>
            @foreach($courses as $course)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->price }}</td>
                    <td>{{ $course->category->name ?? '-' }}</td>
                    <td>{{ $course->lessons->count() }}</td>
                    <td>
                        <a href="{{ route('course.show', $course->id) }}" class="btn btn-info btn-sm">عرض</a>
                        <a href="{{ route('course.edit', $course->id) }}" class="btn btn-warning btn-sm">تعديل</a>
                        <form action="{{ route('course.destroy', $course->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $courses->links() }}
</div>
@endsection
