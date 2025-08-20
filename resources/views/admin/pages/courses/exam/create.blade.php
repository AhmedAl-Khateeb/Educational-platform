@extends('admin.layouts.app')

@section('exam_active', 'active')

@section('content')
    <div class="container">


        <h2>إضافة امتحان للدرس</h2>

        <form action="{{ route('exam.store') }}" method="POST">
            @csrf
            <input type="text" name="title" placeholder="عنوان الامتحان" required>
            <textarea name="instructions" placeholder="تعليمات"></textarea>
            <button type="submit">حفظ الامتحان</button>
        </form>

    </div>
@endsection
