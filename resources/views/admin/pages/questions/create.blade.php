@extends('admin.layouts.app')

@section('questions_active', 'active')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="text-center mb-4">
                {{ isset($question) ? __('dashboard.Edit Question') : __('dashboard.Add Question') }}
            </h4>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        {{-- Errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST"
                            action="{{ isset($question) ? route('question.update', $question) : route('question.store') }}">
                            @csrf
                            @if (isset($question))
                                @method('PUT')
                            @endif

                            {{-- Question Type --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Question Type') }}</label>
                                <select name="bank" class="form-control">
                                    <option value="0" {{ old('bank', $question->bank ?? 0) == 0 ? 'selected' : '' }}>
                                        {{ __('dashboard.One Time') }}
                                    </option>
                                    <option value="1" {{ old('bank', $question->bank ?? 0) == 1 ? 'selected' : '' }}>
                                        {{ __('dashboard.In Bank') }}
                                    </option>
                                </select>
                            </div>

                            {{-- Question Text --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Question') }}</label>
                                <input type="text" name="question" class="form-control"
                                    value="{{ old('question', $question->question ?? '') }}" required>
                            </div>

                            {{-- Question Format --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Format') }}</label>
                                <select name="format" id="format" class="form-control" required>
                                    <option value="">-- {{ __('dashboard.Select Format') }} --</option>
                                    <option value="{{ \App\Enums\FormatQuestionEnum::MCQ }}"
                                        {{ old('format', $question->format ?? '') == \App\Enums\FormatQuestionEnum::MCQ ? 'selected' : '' }}>
                                        {{ __('dashboard.Multiple Choice') }}
                                    </option>
                                    <option value="{{ \App\Enums\FormatQuestionEnum::TRUE_FALSE }}"
                                        {{ old('format', $question->format ?? '') == \App\Enums\FormatQuestionEnum::TRUE_FALSE ? 'selected' : '' }}>
                                        {{ __('dashboard.True / False') }}
                                    </option>
                                    <option value="{{ \App\Enums\FormatQuestionEnum::TEXT }}"
                                        {{ old('format', $question->format ?? '') == \App\Enums\FormatQuestionEnum::TEXT ? 'selected' : '' }}>
                                        {{ __('dashboard.Text Answer') }}
                                    </option>
                                    <option value="{{ \App\Enums\FormatQuestionEnum::MATCHING }}"
                                        {{ old('format', $question->format ?? '') == \App\Enums\FormatQuestionEnum::MATCHING ? 'selected' : '' }}>
                                        {{ __('dashboard.Matching') }}
                                    </option>
                                </select>
                            </div>

                            {{-- MCQ Options --}}
                            <div id="options-wrapper" class="mb-3" style="display:none;">
                                <h5>{{ __('dashboard.Options') }}</h5>
                                @php $options = old('options', $question->answers ?? []); @endphp
                                @foreach ($options as $i => $option)
                                    <div class="d-flex align-items-center mb-2">
                                        <input type="text" name="options[{{ $i }}][text]"
                                            class="form-control me-2" value="{{ old("options.$i.text") }}"
                                            placeholder="Option text">

                                        {{-- hidden دا علشان لو اتشال التشيك يترسل 0 --}}
                                        <input type="hidden" name="options[{{ $i }}][is_correct]"
                                            value="0">

                                        <input type="checkbox" name="options[{{ $i }}][is_correct]"
                                            value="1" {{ old("options.$i.is_correct") ? 'checked' : '' }}>
                                        <label class="ms-1">Correct</label>
                                    </div>
                                @endforeach

                                <button type="button" id="add-option" class="btn btn-secondary btn-sm">
                                    {{ __('dashboard.Add Option+') }}
                                </button>
                            </div>

                            {{-- True/False --}}
                            <div id="true-false-wrapper" class="mb-3" style="display:none;">
                                <h5>{{ __('dashboard.Answer') }}</h5>
                                <select name="answer" class="form-control">
                                    <option value="1" {{ old('answer') == '1' ? 'selected' : '' }}>
                                        {{ __('dashboard.True') }}</option>
                                    <option value="0" {{ old('answer') == '0' ? 'selected' : '' }}>
                                        {{ __('dashboard.False') }}
                                    </option>
                                </select>
                            </div>

                            {{-- Text Answer --}}
                            <div id="text-wrapper" class="mb-3" style="display:none;">
                                <h5>{{ __('dashboard.Expected Answer') }}</h5>
                                <textarea name="answer_text" class="form-control">{{ old('answer_text', $question->answers[0]->answer ?? '') }}</textarea>
                            </div>

                            {{-- Matching --}}
                            <div id="matching-wrapper" class="mb-3" style="display:none;">
                                <h5>{{ __('dashboard.Matching Pairs') }}</h5>
                                <div id="matching-pairs">
                                    @php $pairs = old('pairs', $question->answers ?? []); @endphp
                                    @foreach ($pairs as $i => $pair)
                                        @php
                                            $data = isset($pair->options) ? json_decode($pair->options, true) : $pair;
                                        @endphp
                                        <div class="d-flex mb-2">
                                            <input type="text" name="pairs[{{ $i }}][left]"
                                                class="form-control me-2" value="{{ $data['left'] ?? '' }}"
                                                placeholder="Left side">
                                            <input type="text" name="pairs[{{ $i }}][right]"
                                                class="form-control" value="{{ $data['right'] ?? '' }}"
                                                placeholder="Right side">
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" id="add-pair" class="btn btn-secondary btn-sm">
                                    {{ __('dashboard.Add Pair+') }}
                                </button>
                            </div>

                            {{-- Buttons --}}
                            <div class="d-flex gap-2 mt-3">
                                <button type="submit" class="btn btn-success">{{ __('dashboard.Save') }}</button>
                                <a href="{{ route('question.index') }}"
                                    class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const formatSelect = document.getElementById('format');
            const wrappers = {
                mcq: document.getElementById('options-wrapper'),
                tf: document.getElementById('true-false-wrapper'),
                text: document.getElementById('text-wrapper'),
                match: document.getElementById('matching-wrapper'),
            };

            function toggleWrappers() {
                Object.values(wrappers).forEach(el => el.style.display = 'none');
                let val = formatSelect.value;
                if (val == "{{ \App\Enums\FormatQuestionEnum::MCQ }}") wrappers.mcq.style.display = 'block';
                if (val == "{{ \App\Enums\FormatQuestionEnum::TRUE_FALSE }}") wrappers.tf.style.display = 'block';
                if (val == "{{ \App\Enums\FormatQuestionEnum::TEXT }}") wrappers.text.style.display = 'block';
                if (val == "{{ \App\Enums\FormatQuestionEnum::MATCHING }}") wrappers.match.style.display = 'block';
            }

            formatSelect.addEventListener('change', toggleWrappers);
            toggleWrappers();

            // Add option button
            document.getElementById('add-option')?.addEventListener('click', function() {
                let wrapper = document.getElementById('options-wrapper');
                let index = wrapper.querySelectorAll('input[type=text]').length;
                let div = document.createElement('div');
                div.classList.add('d-flex', 'mb-2');
                div.innerHTML = `
    <input type="text" name="options[${index}][text]" class="form-control me-2" placeholder="Option text">

    <input type="hidden" name="options[${index}][is_correct]" value="0">
    <input type="checkbox" name="options[${index}][is_correct]" value="1">
    <span class="ms-1">{{ __('dashboard.Correct') }}</span>
`;
                wrapper.insertBefore(div, this);
            });

            // Add pair button
            document.getElementById('add-pair')?.addEventListener('click', function() {
                let container = document.getElementById('matching-pairs');
                let index = container.querySelectorAll('input').length / 2;
                let div = document.createElement('div');
                div.classList.add('d-flex', 'mb-2');
                div.innerHTML =
                    `<input type="text" name="pairs[${index}][left]" class="form-control me-2" placeholder="Left side">
                         <input type="text" name="pairs[${index}][right]" class="form-control" placeholder="Right side">`;
                container.appendChild(div);
            });
        });
    </script>
@endsection
