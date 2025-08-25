@extends('admin.layouts.app')

@section('exam_active', 'active')

@section('content')
    <div class="content-wrapper">

        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center">
                {{ __('dashboard.Exam Details') }}: {{ $exam->name }}
            </h4>

            <div class="card mb-4">
                <div class="card-body table-responsive text-nowrap">
                    <table class="table table-bordered text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('dashboard.Lesson') }}</th>
                                <th>{{ __('dashboard.Status') }}</th>
                                <th>{{ __('dashboard.Start Time') }}</th>
                                <th>{{ __('dashboard.End Time') }}</th>
                                <th>{{ __('dashboard.Degree') }}</th>
                                <th>{{ __('dashboard.Total Questions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $exam->lesson->title ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $exam->status ? 'bg-success' : 'bg-danger' }}">
                                        {{ $exam->status ? __('dashboard.Active') : __('dashboard.Inactive') }}
                                    </span>
                                </td>
                                <td>{{ $exam->start_time }}</td>
                                <td>{{ $exam->end_time }}</td>
                                <td>{{ $exam->degree }}</td>
                                <td>{{ $exam->tests->count() }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>


            <div class="card">
                <div class="card-body">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('dashboard.Question') }}</th>
                                    <th>{{ __('dashboard.Status') }}</th>
                                    <th>{{ __('dashboard.Degree') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($exam->tests as $index => $testQuestion)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $testQuestion->question->question ?? '-' }}</td>
                                        <td>
                                            <span class="badge {{ $testQuestion->status ? 'bg-success' : 'bg-danger' }}">
                                                {{ $testQuestion->status ? __('dashboard.Active') : __('dashboard.Inactive') }}
                                            </span>
                                        </td>
                                        <td>{{ $exam->degree }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <a href="{{ route('exam.index') }}" class="btn btn-secondary mt-3">{{ __('dashboard.Back') }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection
