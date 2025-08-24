 @extends('admin.layouts.app')

@section('questions_active', 'active')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="text-center mb-4">
                {{ __('dashboard.Edit Question') }}
            </h4>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('question.update', $question->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- Question Type --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Question Type') }}</label>
                                <select name="bank" class="form-control">
                                    <option value="0" {{ old('bank', $question->bank) == 0 ? 'selected' : '' }}>
                                        {{ __('dashboard.One Time') }}
                                    </option>
                                    <option value="1" {{ old('bank', $question->bank) == 1 ? 'selected' : '' }}>
                                        {{ __('dashboard.In Bank') }}
                                    </option>
                                </select>
                            </div>

                            {{-- Lesson --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Lesson') }}</label>
                                <select name="lesson_id" class="form-control" required>
                                    <option value="">-- {{ __('dashboard.Select Lesson') }} --</option>
                                    @foreach ($lessons as $lesson)
                                        <option value="{{ $lesson->id }}"
                                            {{ old('lesson_id', $question->lesson_id) == $lesson->id ? 'selected' : '' }}>
                                            {{ $lesson->title }} (Course: {{ $lesson->course->name }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Question Text --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Question') }}</label>
                                <input type="text" name="question" class="form-control"
                                    value="{{ old('question', $question->question) }}" required>
                            </div>

                            {{-- Question Format --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Format') }}</label>
                                <select name="format" id="format" class="form-control" required>
                                    <option value="">-- {{ __('dashboard.Select Format') }} --</option>
                                    @foreach (\App\Enums\FormatQuestionEnum::getAvailable() as $format)
                                        <option value="{{ $format }}"
                                            {{ old('format', $question->format) == $format ? 'selected' : '' }}>
                                            {{ \App\Enums\FormatQuestionEnum::getLabel($format) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            @php
                                $mcqOptions = old(
                                    'options',
                                    $question->answers
                                        ->map(
                                            fn($a) => [
                                                'text' => $a->answer,
                                                'is_correct' => $a->is_correct,
                                            ],
                                        )
                                        ->toArray(),
                                );

                                $firstAnswer = $question->answers->first();
                                $pairs = old(
                                    'pairs',
                                    $question->answers->map(fn($a) => json_decode($a->answer, true))->toArray(),
                                );
                            @endphp

                            {{-- MCQ --}}
                            <div id="mcq-wrapper" class="mb-3" style="display:none;">
                                <h5>{{ __('dashboard.Options') }}</h5>
                                <div id="options-container">
                                    @foreach ($mcqOptions as $i => $option)
                                        <div class="d-flex mb-2">
                                            <input type="text" name="options[{{ $i }}][text]"
                                                class="form-control me-2" value="{{ $option['text'] ?? '' }}"
                                                placeholder="{{ __('dashboard.Option Text') }}">
                                            <div class="form-check">
                                                <input type="checkbox" name="options[{{ $i }}][is_correct]"
                                                    class="form-check-input"
                                                    {{ !empty($option['is_correct']) ? 'checked' : '' }}>
                                                <label class="form-check-label">{{ __('dashboard.Correct') }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" id="add-option" class="btn btn-sm btn-primary">
                                    + {{ __('dashboard.Add Option') }}
                                </button>
                            </div>

                            {{-- True/False --}}
                            <div id="true-false-wrapper" class="mb-3" style="display:none;">
                                <h5>{{ __('dashboard.Answer') }}</h5>
                                <select name="answer" class="form-control">
                                    <option value="True"
                                        {{ old('answer', $firstAnswer?->answer) == 'True' ? 'selected' : '' }}>
                                        {{ __('dashboard.True') }}
                                    </option>
                                    <option value="False"
                                        {{ old('answer', $firstAnswer?->answer) == 'False' ? 'selected' : '' }}>
                                        {{ __('dashboard.False') }}
                                    </option>
                                </select>
                            </div>

                            {{-- Text --}}
                            <div id="text-wrapper" class="mb-3" style="display:none;">
                                <h5>{{ __('dashboard.Expected Answer') }}</h5>
                                <textarea name="answer_text" class="form-control">{{ old('answer_text', $firstAnswer?->answer) }}</textarea>
                            </div>

                            {{-- Matching --}}
                            <div id="matching-wrapper" class="mb-3" style="display:none;">
                                <h5>{{ __('dashboard.Matching Pairs') }}</h5>
                                <div id="pairs-container">
                                    @foreach ($pairs as $i => $pair)
                                        <div class="d-flex mb-2">
                                            <input type="text" name="pairs[{{ $i }}][left]"
                                                class="form-control me-2" value="{{ $pair['left'] ?? '' }}"
                                                placeholder="{{ __('dashboard.Left Text') }}">
                                            <input type="text" name="pairs[{{ $i }}][right]"
                                                class="form-control" value="{{ $pair['right'] ?? '' }}"
                                                placeholder="{{ __('dashboard.Right Text') }}">
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" id="add-pair" class="btn btn-sm btn-primary">
                                    + {{ __('dashboard.Add Pair') }}
                                </button>
                            </div>

                            <div class="d-flex gap-2 mt-3">
                                <button type="submit" class="btn btn-success">{{ __('dashboard.Update') }}</button>
                                <a href="{{ route('question.index') }}"
                                    class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
 @endsection

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const formatSelect = document.getElementById('format');
        const wrappers = {
            mcq: document.getElementById('mcq-wrapper'),
            tf: document.getElementById('true-false-wrapper'),
            text: document.getElementById('text-wrapper'),
            match: document.getElementById('matching-wrapper'),
        };

        function toggleWrappers() {
            Object.values(wrappers).forEach(el => el.style.display = 'none');
            const val = formatSelect.value; // لا تستخدم parseInt
            if (val == '{{ \App\Enums\FormatQuestionEnum::MCQ }}') wrappers.mcq.style.display = 'block';
            if (val == '{{ \App\Enums\FormatQuestionEnum::TRUE_FALSE }}') wrappers.tf.style.display = 'block';
            if (val == '{{ \App\Enums\FormatQuestionEnum::TEXT }}') wrappers.text.style.display = 'block';
            if (val == '{{ \App\Enums\FormatQuestionEnum::MATCHING }}') wrappers.match.style.display = 'block';

        }

        formatSelect.addEventListener('change', toggleWrappers);
        toggleWrappers();

        // Add MCQ option
        document.getElementById('add-option')?.addEventListener('click', function() {
            let wrapper = document.getElementById('options-container');
            let index = wrapper.querySelectorAll('input[type=text]').length;
            let div = document.createElement('div');
            div.classList.add('d-flex', 'mb-2');
            div.innerHTML = `
            <input type="text" name="options[${index}][text]" class="form-control me-2" placeholder="Option text">
            <div class="form-check">
                <input type="checkbox" name="options[${index}][is_correct]" class="form-check-input">
                <label class="form-check-label">{{ __('dashboard.Correct') }}</label>
            </div>`;
            wrapper.appendChild(div);
        });

        // Add Matching pair
        document.getElementById('add-pair')?.addEventListener('click', function() {
            let container = document.getElementById('pairs-container');
            let index = container.querySelectorAll('input').length / 2;
            let div = document.createElement('div');
            div.classList.add('d-flex', 'mb-2');
            div.innerHTML = `
            <input type="text" name="pairs[${index}][left]" class="form-control me-2" placeholder="Left side">
            <input type="text" name="pairs[${index}][right]" class="form-control" placeholder="Right side">`;
            container.appendChild(div);
        });
    });
</script> 
