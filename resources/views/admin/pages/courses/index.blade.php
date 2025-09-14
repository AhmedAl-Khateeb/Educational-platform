@extends('admin.layouts.app')

@section('courses_active', 'active')

@section('content')
    @if (session()->has('Add'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('Add') }} </strong>
        </div>
    @endif

    {{-- General Error Message --}}
    @if (session()->has('Error'))
        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('Error') }} </strong>
        </div>
    @endif

    {{-- Edit (Update) Message --}}
    @if (session()->has('edit'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('edit') }} </strong>
        </div>
    @endif

    {{-- Delete Message --}}
    @if (session()->has('delete'))
        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('delete') }} </strong>
        </div>
    @endif


    <script>
        // الانتظار لمدة 3 ثواني (3000 مللي ثانية) قبل إخفاء الرسالة
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 3000);
    </script>

    <br>


    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center"><span class="text-muted fw-light"></span>
                {{ __('dashboard.Courses') }}</h4>

            <!-- Basic Bootstrap Table -->
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <!-- Left: Search -->
                        {{-- <div> --}}
                        <form method="GET" action="{{ route('course.index') }}" id="searchForm" class="d-flex"
                            style="gap: 10px;">
                            <input type="text" name="search" id="searchInput" class="form-control bg-light text-dark"
                                placeholder="{{ __('dashboard.Search by Course name') }}" value="{{ request('search') }}"
                                style="width: 250px;">

                            <select name="category_id" class="form-control" onchange="this.form.submit()">
                                <option value="">{{ __('dashboard.All Categories') }}</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>

                        {{-- </div> --}}

                        <!-- Right: Add Button -->
                        <div>
                            <a href="{{ route('course.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> {{ __('dashboard.Add Course+') }}
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('dashboard.Name') }}</th>
                                    {{-- <th>{{ __('dashboard.Price') }}</th> --}}
                                    <th>{{ __('dashboard.Category') }}</th>
                                    <th> {{ __('dashboard.Lessons Count') }}</th>
                                    <th>{{ __('dashboard.Grade') }}</th>
                                    <th>{{ __('dashboard.Sections') }}</th>
                                    <th>{{ __('dashboard.Status') }}</th>
                                    <th>{{ __('dashboard.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($courses as $course)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $course->name }}</td>
                                        {{-- <td>{{ $course->price }}</td> --}}
                                        <td>{{ $course->category->name ?? '-' }}</td>
                                        <td>{{ $course->lessons->count() }}</td>
                                        <td>{{ $course->grade->name ?? '' }}</td>
                                        <td>{{ $course->section->name ?? '' }}</td>
                                        <td>
                                            <form action="{{ route('course.toggleStatus', $course->id) }}" method="POST"
                                                class="d-inline-block">
                                                @csrf
                                                <button type="submit"
                                                    class="btn btn-sm {{ $course->status ? 'btn-warning' : 'btn-success' }}">
                                                    {{ $course->status ? __('dashboard.Deactivate') : __('dashboard.Activate') }}
                                                </button>
                                            </form>
                                        </td>
                                        <td>
                                            <a href="{{ route('course.show', $course->id) }}"
                                                class="btn btn-info btn-sm">عرض</a>
                                            <a href="{{ route('course.edit', $course->id) }}"
                                                class="btn btn-warning btn-sm">تعديل</a>
                                            <form action="{{ route('course.destroy', $course->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-center mt-3">
                            {{ $courses->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                    <a href="{{ route('admin.home.index') }}"
                        class="btn btn-secondary mt-3">{{ __('dashboard.Back') }}</a>

                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('searchInput');
            const form = document.getElementById('searchForm');
            let timer = null;

            input.addEventListener('input', function() {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    form.submit();
                }, 500); // انتظر 0.5 ثانية بعد آخر حرف
            });
        });
    </script>
@endpush
