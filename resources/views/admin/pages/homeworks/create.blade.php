@extends('admin.layouts.app')

@section('homeworks_active', 'active')

@section('content')
    <div class="content-wrapper">

        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center">{{ __('dashboard.Add Homework') }}</h4>

            <div class="col">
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
                <div class="card">

                    <div class="card-body">

                        <form action="{{ route('homeworks.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Homework Description') }}</label>
                                <textarea name="description" class="form-control" placeholder="{{ __('dashboard.Optional') }}"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Homework Dateline') }}</label>
                                <input type="datetime-local" name="dateline" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Homework Degree') }}</label>
                                <input type="number" name="degree" class="form-control" value="1" min="1"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Homework Name') }}</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Select Lesson') }}</label>
                                <select name="lesson_id" class="form-select" required>
                                    <option value="">{{ __('dashboard.Choose') }}</option>
                                    @foreach ($lessons as $lesson)
                                        <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Select Questions from Bank') }}</label>
                                <input list="questions-list" id="question-bank" class="form-control"
                                    placeholder="{{ __('dashboard.Type to search question') }}">
                                <datalist id="questions-list">
                                    @foreach ($questions as $question)
                                        <option value="{{ $question->id }}">{{ $question->question }}</option>
                                    @endforeach
                                </datalist>
                            </div>
                            <div id="selected-questions-container" class="mt-2"></div>

                            <hr>

                            <h5>{{ __('dashboard.Or Add New Questions') }}</h5>
                            <div id="new-questions-container"></div>

                            <div class="d-flex gap-2 mt-3">
                                <button type="button" class="btn btn-secondary" id="add-question-btn">
                                    {{ __('dashboard.Add Question') }}
                                </button>
                                <button type="submit" class="btn btn-primary">{{ __('dashboard.Save') }}</button>
                                <a href="{{ route('homeworks.index') }}" class="btn btn-secondary">
                                    {{ __('dashboard.Back') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // اختيار أسئلة من البنك
        const questionBankInput = document.getElementById('question-bank');
        const selectedContainer = document.getElementById('selected-questions-container');

        questionBankInput.addEventListener('change', function() {
            let id = this.value;
            if (!id) return;
            if (selectedContainer.querySelector(`input[value="${id}"]`)) {
                this.value = '';
                return;
            }
            let option = document.querySelector(`#questions-list option[value='${id}']`);
            let text = option ? option.text : id;
            let html = `
                <div class="mb-2">
                    <strong>${text}</strong>
                    <input type="hidden" name="question_ids[]" value="${id}">
                </div>`;
            selectedContainer.insertAdjacentHTML('beforeend', html);
            this.value = '';
        });

        // إضافة أسئلة جديدة ديناميكيًا
        const newQuestionsContainer = document.getElementById('new-questions-container');
        const addQuestionBtn = document.getElementById('add-question-btn');

        addQuestionBtn.addEventListener('click', function() {
            const index = newQuestionsContainer.children.length;
            const div = document.createElement('div');
            div.classList.add('mb-3', 'border', 'p-3', 'new-question-item');
            div.dataset.index = index;
            div.innerHTML = `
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

        // التعامل مع أنواع الأسئلة المختلفة
        document.addEventListener('change', function(e) {
            if (!e.target.classList.contains('question-type-select')) return;
            const container = e.target.closest('.new-question-item').querySelector('.question-content');
            const type = parseInt(e.target.value);
            const idx = e.target.closest('.new-question-item').dataset.index;
            let html = '';

            switch (type) {
                case 1: // MCQ
                    html =
                    `<label>Options</label>
                        <div class="mcq-options-container">
                            <div class="d-flex mb-2">
                                <input type="text" name="new_questions[${idx}][options][]" class="form-control me-2" placeholder="Option" required>
                                <input type="checkbox" name="new_questions[${idx}][correct][]" value="0">
                                <span class="ms-1">Correct</span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-secondary mt-1 add-mcq-option">Add Option</button>`;
                    break;

                case 2: // TRUE_FALSE
                    html = `<label>Answer</label>
                        <select name="new_questions[${idx}][answer]" class="form-select">
                            <option value="true">True</option>
                            <option value="false">False</option>
                        </select>`;
                    break;

                case 3: // MATCHING
                    html =
                        `<label>Pairs</label>
                        <div class="matching-pairs-container">
                            <div class="d-flex gap-2 mb-2">
                                <input type="text" name="new_questions[${idx}][pairs_left][]" placeholder="Left" class="form-control" required>
                                <input type="text" name="new_questions[${idx}][pairs_right][]" placeholder="Right" class="form-control" required>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-secondary mt-1 add-matching-pair">Add Pair</button>`;
                    break;
            }

            container.innerHTML = html;

            // زر إضافة خيار جديد (MCQ)
            if (type === 1) {
                container.querySelector('.add-mcq-option').addEventListener('click', function() {
                    const div = document.createElement('div');
                    div.className = 'd-flex mb-2';
                    div.innerHTML = `<input type="text" name="new_questions[${idx}][options][]" class="form-control me-2" placeholder="Option" required>
                                     <input type="checkbox" name="new_questions[${idx}][correct][]" value="0">
                                     <span class="ms-1">Correct</span>`;
                    container.querySelector('.mcq-options-container').appendChild(div);
                });
            }

            // زر إضافة زوج جديد (Matching)
            if (type === 3) {
                container.querySelector('.add-matching-pair').addEventListener('click', function() {
                    const div = document.createElement('div');
                    div.className = 'd-flex gap-2 mb-2';
                    div.innerHTML =
                        `<input type="text" name="new_questions[${idx}][pairs_left][]" placeholder="Left" class="form-control" required>
                                     <input type="text" name="new_questions[${idx}][pairs_right][]" placeholder="Right" class="form-control" required>`;
                    container.querySelector('.matching-pairs-container').appendChild(div);
                });
            }
        });
    });

    // حذف سؤال جديد
    container?.addEventListener("click", function(e) {
        if (e.target.classList.contains("remove-question")) {
            e.target.closest(".mb-3").remove();
        }
    });
</script>
