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
                                    <th>{{ __('dashboard.Answers / Options') }}</th>
                                    <th>{{ __('dashboard.Degree') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($homework->homeworkQuestions as $hq)
                                    @php
                                        $q = $hq->question;
                                    @endphp
                                    <tr>
                                        <td>{{ $q->id }}</td>
                                        <td>{{ $q->question }}</td>
                                        <td>{{ \App\Enums\FormatQuestionEnum::getLabel($q->format) }}</td>
                                        <td>
                                            @switch($q->format)
                                                @case(\App\Enums\FormatQuestionEnum::MCQ)
                                                    <ul class="list-unstyled mb-0">
                                                        @foreach ($q->answers as $ans)
                                                            <li>
                                                                {{ $ans->answer }}
                                                                @if ($ans->is_correct)
                                                                    <strong>(Correct)</strong>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @break

                                                @case(\App\Enums\FormatQuestionEnum::MATCHING)
                                                    <ul class="list-unstyled mb-0">
                                                        @foreach ($q->answers as $ans)
                                                            @php
                                                                // حاولنا نفك JSON لو كان مخزن بهذه الطريقة
                                                                $left = $ans->answer;
                                                                $right = $ans->options;
                                                            @endphp
                                                            <li>{{ $left }} → {{ $right }}</li>
                                                        @endforeach
                                                    </ul>
                                                @break

                                                @case(\App\Enums\FormatQuestionEnum::TRUE_FALSE)
                                                    <ul class="list-unstyled mb-0">
                                                        <li>{{ __('dashboard.True') }}</li>
                                                        <li>{{ __('dashboard.False') }}</li>
                                                    </ul>
                                                @break

                                                @case(\App\Enums\FormatQuestionEnum::TEXT)
                                                    <span>{{ $q->answers->first()?->answer }}</span>
                                                @break
                                            @endswitch
                                        </td>

                                        <td>{{ $homework->degree }}</td>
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
@endsection
