@extends('admin.layouts.app')

@section('exam_active', 'active')

@section('content')
    <div class="content-wrapper">

        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center">{{ __('dashboard.Add Exam') }}</h4>

            <div class="col">
                <div class="card">
                    <div class="card-body">

                        <form action="{{ route('exam.store') }}" method="POST">
                            @csrf

                            <!-- اسم الاختبار -->
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Exam Name') }}</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Description') }}</label>
                                <textarea name="description" class="form-control" placeholder="{{ __('dashboard.Optional') }}"></textarea>
                            </div>

                            <!-- اختيار الدرس -->
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Select Lesson') }}</label>
                                <select name="lesson_id" class="form-select" required>
                                    <option value="">{{ __('dashboard.Choose') }}</option>
                                    @foreach ($lessons as $lesson)
                                        <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- درجة الاختبار -->
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Exam Degree') }}</label>
                                <input type="number" name="degree" class="form-control" value="0" min="0"
                                    required>
                            </div>

                            <!-- وقت بداية الامتحان -->
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Exam Start Time') }}</label>
                                <input type="datetime-local" name="start_time" class="form-control" required>
                            </div>

                            <!-- وقت نهاية الامتحان -->
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Exam End Time') }}</label>
                                <input type="datetime-local" name="end_time" class="form-control" required>
                            </div>



                            <!-- اختيار أسئلة من البنك -->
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

                            <!-- إضافة أسئلة جديدة -->
                            <h5>{{ __('dashboard.Or Add New Questions') }}</h5>
                            <div id="new-questions-container"></div>

                            <div class="d-flex gap-2 mt-3">
                                <button type="button" class="btn btn-secondary"
                                    id="add-question-btn">{{ __('dashboard.Add Question') }}</button>
                                <button type="submit" class="btn btn-primary">{{ __('dashboard.Save') }}</button>
                                <a href="{{ route('exam.index') }}"
                                    class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        const questionBankInput = document.getElementById('question-bank');
        const selectedContainer = document.getElementById('selected-questions-container');
        const newQuestionsContainer = document.getElementById('new-questions-container');
        const addQuestionBtn = document.getElementById('add-question-btn');

        // اختيار أسئلة من البنك
        questionBankInput.addEventListener('change', function() {
            let id = this.value;
            if (!id) return;

            if (selectedContainer.querySelector(`input[value="${id}"]`)) {
                this.value = '';
                return;
            }

            let option = document.querySelector(`#questions-list option[value='${id}']`);
            let text = option ? option.text : id;

            selectedContainer.insertAdjacentHTML('beforeend', `
            <div class="mb-2 border p-2">
                <strong>${text}</strong>
                <input type="hidden" name="question_ids[]" value="${id}">
            </div>
        `);

            this.value = '';
        });

        // إضافة أسئلة جديدة ديناميكيًا
        addQuestionBtn.addEventListener('click', function() {
            const index = newQuestionsContainer.children.length;
            const div = document.createElement('div');
            div.classList.add('mb-3', 'border', 'p-3', 'new-question-item');
            div.dataset.index = index;

            div.innerHTML = `
            <label class="form-label">{{ __('dashboard.Question Text') }}</label>
            <input type="text" name="new_questions[${index}][question]" class="form-control mb-2" required>

            <label class="form-label">{{ __('dashboard.Question Type') }}</label>
            <select name="new_questions[${index}][format]" class="form-select mb-2 question-type-select" required>
                <option value="1">{{ \App\Enums\FormatQuestionEnum::MCQ }}</option>
                <option value="2">{{ \App\Enums\FormatQuestionEnum::TRUE_FALSE }}</option>
                <option value="3">{{ \App\Enums\FormatQuestionEnum::MATCHING }}</option>
            </select>

            <div class="question-content"></div>
        `;

            newQuestionsContainer.appendChild(div);
        });

        // التعامل مع أنواع الأسئلة الجديدة
        document.addEventListener('change', function(e) {
            if (!e.target.classList.contains('question-type-select')) return;

            const container = e.target.closest('.new-question-item').querySelector('.question-content');
            const type = parseInt(e.target.value);
            const idx = e.target.closest('.new-question-item').dataset.index;
            let html = '';

            switch (type) {
                case 1: // MCQ
                    html = `
                    <label>Options</label>
                    <div class="mcq-options-container mb-2">
                        <div class="d-flex mb-2">
                            <input type="text" name="new_questions[${idx}][options][]" class="form-control me-2" placeholder="Option" required>
                            <input type="checkbox" name="new_questions[${idx}][correct][]" value="0">
                            <span class="ms-1">Correct</span>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary mt-1 add-mcq-option">Add Option</button>
                `;
                    break;
                case 2: // TRUE_FALSE
                    html = `<label>Answer</label>
                        <select name="new_questions[${idx}][answer]" class="form-select mb-2">
                            <option value="true">True</option>
                            <option value="false">False</option>
                        </select>`;
                    break;
                case 3: // MATCHING
                    html = `
                    <label>Pairs</label>
                    <div class="matching-pairs-container mb-2">
                        <div class="d-flex gap-2 mb-2">
                            <input type="text" name="new_questions[${idx}][pairs_left][]" placeholder="Left" class="form-control" required>
                            <input type="text" name="new_questions[${idx}][pairs_right][]" placeholder="Right" class="form-control" required>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary mt-1 add-matching-pair">Add Pair</button>
                `;
                    break;
            }

            container.innerHTML = html;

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
</script> --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const newQuestionsContainer = document.getElementById('new-questions-container');
    const addQuestionBtn = document.getElementById('add-question-btn');

    // إضافة سؤال جديد
    addQuestionBtn.addEventListener('click', function() {
        const index = newQuestionsContainer.children.length;
        const div = document.createElement('div');
        div.classList.add('mb-3', 'border', 'p-3', 'new-question-item');
        div.dataset.index = index;

        div.innerHTML = `
            <label class="form-label">Question Text</label>
            <input type="text" name="new_questions[${index}][question]" class="form-control mb-2" required>

            <label class="form-label">Question Type</label>
            <select name="new_questions[${index}][format]" class="form-select mb-2 question-type-select" required>
                <option value="1">MCQ</option>
                <option value="2">TRUE/FALSE</option>
                <option value="3">MATCHING</option>
            </select>

            <div class="question-content"></div>
        `;

        newQuestionsContainer.appendChild(div);
    });

    // التعامل مع تغيير نوع السؤال
    document.addEventListener('change', function(e) {
        if (!e.target.classList.contains('question-type-select')) return;

        const container = e.target.closest('.new-question-item').querySelector('.question-content');
        const type = parseInt(e.target.value);
        const idx = e.target.closest('.new-question-item').dataset.index;
        let html = '';

        switch(type) {
            case 1: // MCQ
                html = `
                    <label>Options</label>
                    <div class="mcq-options-container mb-2">
                        <div class="d-flex mb-2">
                            <input type="text" name="new_questions[${idx}][options][]" class="form-control me-2" placeholder="Option" required>
                            <input type="checkbox" name="new_questions[${idx}][correct][]" value="0">
                            <span class="ms-1">Correct</span>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary mt-1 add-mcq-option">Add Option</button>
                `;
                break;
            case 2: // TRUE/FALSE
                html = `
                    <label>Answer</label>
                    <select name="new_questions[${idx}][answer]" class="form-select mb-2">
                        <option value="true">True</option>
                        <option value="false">False</option>
                    </select>
                `;
                break;
            case 3: // MATCHING
                html = `
                    <label>Pairs</label>
                    <div class="matching-pairs-container mb-2">
                        <div class="d-flex gap-2 mb-2">
                            <input type="text" name="new_questions[${idx}][pairs_left][]" placeholder="Left" class="form-control" required>
                            <input type="text" name="new_questions[${idx}][pairs_right][]" placeholder="Right" class="form-control" required>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary mt-1 add-matching-pair">Add Pair</button>
                `;
                break;
        }

        container.innerHTML = html;

        // إضافة خيار MCQ جديد
        if (type === 1) {
            const addOptionBtn = container.querySelector('.add-mcq-option');
            addOptionBtn.addEventListener('click', function() {
                const optionIndex = container.querySelectorAll('.mcq-options-container > div').length;
                const div = document.createElement('div');
                div.className = 'd-flex mb-2';
                div.innerHTML = `
                    <input type="text" name="new_questions[${idx}][options][]" class="form-control me-2" placeholder="Option" required>
                    <input type="checkbox" name="new_questions[${idx}][correct][]" value="${optionIndex}">
                    <span class="ms-1">Correct</span>
                `;
                container.querySelector('.mcq-options-container').appendChild(div);
            });
        }

        // إضافة زوج جديد للسؤال MATCHING
        if (type === 3) {
            const addPairBtn = container.querySelector('.add-matching-pair');
            addPairBtn.addEventListener('click', function() {
                const div = document.createElement('div');
                div.className = 'd-flex gap-2 mb-2';
                div.innerHTML = `
                    <input type="text" name="new_questions[${idx}][pairs_left][]" placeholder="Left" class="form-control" required>
                    <input type="text" name="new_questions[${idx}][pairs_right][]" placeholder="Right" class="form-control" required>
                `;
                container.querySelector('.matching-pairs-container').appendChild(div);
            });
        }
    });
});
</script>
