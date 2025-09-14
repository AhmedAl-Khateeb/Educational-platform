@extends('admin.layouts.app')
@section('studentAnswersExam_active', 'active')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center">إجابات الطلاب على الامتحانات</h4>
            <div class="d-flex  mt-3">
                <a href="{{ route('admin.home.index') }}" class="btn btn-secondary">
                    {{ __('dashboard.Back') }}
                </a>
            </div><br>
            <div class="card">

               
                <a href="{{ route('admin.home.index') }}" class="btn btn-secondary">
                    {{ __('dashboard.Back') }}
                </a>
            </div>
        </div>
    </div>
@endsection
