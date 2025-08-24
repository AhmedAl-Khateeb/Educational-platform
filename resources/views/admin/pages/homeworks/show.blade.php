@extends('admin.layouts.app')

@section('homeworks_active', 'active')

@section('content')
    <div class="content-wrapper">

        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center">
                {{ __('dashboard.Homework Questions') }}: {{ $homework->name }}
            </h4>

            <div class="card">
                <div class="card-body">

                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>{{ __('dashboard.Question') }}</th>
                                    <th>{{ __('dashboard.Type') }}</th>
                                    <th>{{ __('dashboard.Degree') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($homework->homeworkQuestions as $q)
                                    <tr>
                                        <td>{{ $q->id }}</td>
                                        <td>{{ $q->question->question }}</td> <!-- هنا النص الفعلي للسؤال -->
                                        <td>{{ \App\Enums\FormatQuestionEnum::getLabel($q->question->format) }}</td>
                                        <td>{{ $homework->degree }}</td> <!-- درجة الواجب كاملة -->
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                    <a href="{{ route('homeworks.index') }}" class="btn btn-secondary mt-3">{{ __('dashboard.Back') }}</a>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
