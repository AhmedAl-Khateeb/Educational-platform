@extends('admin.layouts.app')

@section('homeworks_active', 'active')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center">{{ __('dashboard.Edit Homework') }}</h4>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('homeworks.update', $homework->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            {{-- بيانات الواجب --}}
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Homework Name') }}</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $homework->name) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Homework Description') }}</label>
                                <textarea name="description" class="form-control" placeholder="{{ __('dashboard.Optional') }}">
                                  {{ old('description', $homework->description ?? '') }}
                                </textarea>
                            </div>


                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Homework Dateline') }}</label>
                                <input type="datetime-local" name="dateline" class="form-control"
                                    value="{{ old('dateline', $homework->dateline ? date('Y-m-d\TH:i', strtotime($homework->dateline)) : '') }}"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Degree') }}</label>
                                <input type="number" name="degree" class="form-control"
                                    value="{{ old('degree', $homework->degree) }}" min="1" required>
                            </div>

                            <hr>

                            <h5>{{ __('dashboard.Questions') }}</h5>
                            <div id="old-questions-container">
                                @foreach ($homework->questions as $qIndex => $question)
                                    <div class="mb-3 border p-3 old-question-item" data-index="{{ $qIndex }}">
                                        <button type="button"
                                            class="btn btn-sm btn-danger float-end remove-question">X</button>

                                        <input type="hidden" name="old_questions[{{ $qIndex }}][id]"
                                            value="{{ $question->id }}">

                                        <label class="form-label">{{ __('dashboard.Question Text') }}</label>
                                        <input type="text" name="old_questions[{{ $qIndex }}][question]"
                                            class="form-control" value="{{ $question->question }}" required>

                                        <label class="form-label mt-2">{{ __('dashboard.Question Type') }}</label>
                                        <select name="old_questions[{{ $qIndex }}][format]"
                                            class="form-select question-type-select" required>
                                            <option value="">-- {{ __('dashboard.Select Format') }} --</option>
                                            <option value="{{ \App\Enums\FormatQuestionEnum::MCQ }}"
                                                {{ $question->format == \App\Enums\FormatQuestionEnum::MCQ ? 'selected' : '' }}>
                                                {{ __('dashboard.Multiple Choice') }}
                                            </option>
                                            <option value="{{ \App\Enums\FormatQuestionEnum::TRUE_FALSE }}"
                                                {{ $question->format == \App\Enums\FormatQuestionEnum::TRUE_FALSE ? 'selected' : '' }}>
                                                {{ __('dashboard.True / False') }}
                                            </option>
                                            <option value="{{ \App\Enums\FormatQuestionEnum::MATCHING }}"
                                                {{ $question->format == \App\Enums\FormatQuestionEnum::MATCHING ? 'selected' : '' }}>
                                                {{ __('dashboard.Matching') }}
                                            </option>
                                        </select>

                                        <div class="question-content mt-2">
                                            {{-- النوع الحالي --}}
                                            @if ($question->format == \App\Enums\FormatQuestionEnum::MCQ)
                                                <label>Options</label>
                                                <div class="mcq-options-container">
                                                    @foreach ($question->answers as $i => $ans)
                                                        <div class="d-flex mb-2">
                                                            <input type="text"
                                                                name="old_questions[{{ $qIndex }}][options][]"
                                                                value="{{ $ans->answer }}" class="form-control me-2"
                                                                required>
                                                            <input type="checkbox"
                                                                name="old_questions[{{ $qIndex }}][correct][]"
                                                                value="{{ $i }}"
                                                                {{ $ans->is_correct ? 'checked' : '' }}>
                                                            <span class="ms-1">Correct</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button type="button"
                                                    class="btn btn-sm btn-secondary mt-1 add-mcq-option">Add Option</button>
                                            @elseif($question->format == \App\Enums\FormatQuestionEnum::TRUE_FALSE)
                                                <label>Answer</label>
                                                <select name="old_questions[{{ $qIndex }}][answer]"
                                                    class="form-select">
                                                    <option value="true"
                                                        {{ $question->answers->first()->answer == 'true' ? 'selected' : '' }}>
                                                        True</option>
                                                    <option value="false"
                                                        {{ $question->answers->first()->answer == 'false' ? 'selected' : '' }}>
                                                        False</option>
                                                </select>
                                            @elseif($question->format == \App\Enums\FormatQuestionEnum::MATCHING)
                                                <label>Pairs</label>
                                                <div class="matching-pairs-container">
                                                    @foreach ($question->answers as $i => $ans)
                                                        <div class="d-flex gap-2 mb-2">
                                                            <input type="text"
                                                                name="old_questions[{{ $qIndex }}][pairs_left][]"
                                                                value="{{ $ans->answer }}" class="form-control" required>
                                                            <input type="text"
                                                                name="old_questions[{{ $qIndex }}][pairs_right][]"
                                                                value="{{ $ans->options }}" class="form-control" required>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button type="button"
                                                    class="btn btn-sm btn-secondary mt-1 add-matching-pair">Add
                                                    Pair</button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- أسئلة جديدة --}}
                            <h5 class="mt-4">{{ __('dashboard.Add New Questions') }}</h5>
                            <div id="new-questions-container"></div>
                            <button type="button" class="btn btn-secondary mt-2" id="add-question-btn">+ Add New
                                Question</button>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">{{ __('dashboard.Update') }}</button>
                                <a href="{{ route('homeworks.index') }}"
                                    class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- JS --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // تغيير نوع السؤال
        document.addEventListener('change', function(e) {
            if (!e.target.classList.contains('question-type-select')) return;
            const container = e.target.closest('.old-question-item, .new-question-item').querySelector(
                '.question-content');
            const idx = e.target.closest('.old-question-item, .new-question-item').dataset.index;
            const prefix = e.target.closest('.old-question-item') ? 'old_questions' : 'new_questions';
            const type = parseInt(e.target.value);

            let html = '';
            switch (type) {
                case 1: // MCQ
                    html =
                        `<label>Options</label>
                        <div class="mcq-options-container"></div>
                        <button type="button" class="btn btn-sm btn-secondary mt-1 add-mcq-option">Add Option</button>`;
                    break;
                case 2: // True/False
                    html = `<label>Answer</label>
                        <select name="${prefix}[${idx}][answer]" class="form-select">
                            <option value="true">True</option>
                            <option value="false">False</option>
                        </select>`;
                    break;
                case 3: // Matching
                    html =
                        `<label>Pairs</label>
                        <div class="matching-pairs-container"></div>
                        <button type="button" class="btn btn-sm btn-secondary mt-1 add-matching-pair">Add Pair</button>`;
                    break;
            }
            container.innerHTML = html;
        });

        // إضافة خيار/زوج
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('add-mcq-option')) {
                const container = e.target.closest('.question-content').querySelector(
                    '.mcq-options-container');
                const idx = e.target.closest('.old-question-item, .new-question-item').dataset.index;
                const prefix = e.target.closest('.old-question-item') ? 'old_questions' :
                    'new_questions';
                const optionCount = container.children.length;
                const div = document.createElement('div');
                div.className = 'd-flex mb-2';
                div.innerHTML = `<input type="text" name="${prefix}[${idx}][options][]" class="form-control me-2" required>
                             <input type="checkbox" name="${prefix}[${idx}][correct][]" value="${optionCount}">
                             <span class="ms-1">Correct</span>`;
                container.appendChild(div);
            }

            if (e.target.classList.contains('add-matching-pair')) {
                const container = e.target.closest('.question-content').querySelector(
                    '.matching-pairs-container');
                const idx = e.target.closest('.old-question-item, .new-question-item').dataset.index;
                const prefix = e.target.closest('.old-question-item') ? 'old_questions' :
                    'new_questions';
                const div = document.createElement('div');
                div.className = 'd-flex gap-2 mb-2';
                div.innerHTML =
                    `<input type="text" name="${prefix}[${idx}][pairs_left][]" class="form-control" required>
                             <input type="text" name="${prefix}[${idx}][pairs_right][]" class="form-control" required>`;
                container.appendChild(div);
            }

            if (e.target.classList.contains('remove-question')) {
                e.target.closest('.old-question-item, .new-question-item').remove();
            }
        });

        // إضافة سؤال جديد
        const newQuestionsContainer = document.getElementById('new-questions-container');
        const addQuestionBtn = document.getElementById('add-question-btn');
        addQuestionBtn.addEventListener('click', function() {
            const index = newQuestionsContainer.children.length;
            const div = document.createElement('div');
            div.classList.add('mb-3', 'border', 'p-3', 'new-question-item');
            div.dataset.index = index;
            div.innerHTML = `
            <button type="button" class="btn btn-sm btn-danger float-end remove-question">X</button>
            <label class="form-label">{{ __('dashboard.Question Text') }}</label>
            <input type="text" name="new_questions[${index}][question]" class="form-control" required>

            <label class="form-label mt-2">{{ __('dashboard.Question Type') }}</label>
            <select name="new_questions[${index}][format]" class="form-select question-type-select" required>
                <option value="">-- {{ __('dashboard.Select Format') }} --</option>
                <option value="{{ \App\Enums\FormatQuestionEnum::MCQ }}">{{ __('dashboard.Multiple Choice') }}</option>
                <option value="{{ \App\Enums\FormatQuestionEnum::TRUE_FALSE }}">{{ __('dashboard.True / False') }}</option>
                <option value="{{ \App\Enums\FormatQuestionEnum::MATCHING }}">{{ __('dashboard.Matching') }}</option>
            </select>
            <div class="question-content mt-2"></div>
        `;
            newQuestionsContainer.appendChild(div);
        });
    });
</script>
