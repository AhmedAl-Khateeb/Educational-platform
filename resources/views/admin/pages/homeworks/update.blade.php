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

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Homework Description') }}</label>
                                <textarea name="description" class="form-control" placeholder="{{ __('dashboard.Optional') }}">{{ old('description', $homework->description) }}</textarea>
                            </div>


                            {{-- بيانات الواجب --}}
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Homework Dateline') }}</label>
                                <input type="datetime-local" name="dateline" class="form-control"
                                    value="{{ old('dateline', $homework->dateline ? date('Y-m-d\TH:i', strtotime($homework->dateline)) : '') }}"
                                    required>
                            </div>



                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Homework Degree') }}</label>
                                <input type="number" name="degree" class="form-control"
                                    value="{{ old('degree', $homework->degree) }}" min="1" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Homework Name') }}</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $homework->name) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Select Lesson') }}</label>
                                <select name="lesson_id" class="form-select" required>
                                    <option value="">{{ __('dashboard.Choose') }}</option>
                                    @foreach ($lessons as $lesson)
                                        <option value="{{ $lesson->id }}"
                                            {{ $homework->lesson_id == $lesson->id ? 'selected' : '' }}>
                                            {{ $lesson->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- ✅ الأسئلة القديمة --}}
                            <div id="old-questions-container" class="mb-4">
                                <h5>{{ __('dashboard.Existing Questions') }}</h5>
                                @foreach ($homework->homeworkQuestions as $qIndex => $hwQuestion)
                                    @if ($hwQuestion->question)
                                        {{-- تأكد إن السؤال موجود --}}
                                        @php $question = $hwQuestion->question; @endphp
                                        <div class="mb-3 border p-3 old-question-item rounded">
                                            <label class="form-label">{{ __('dashboard.Question Text') }}</label>
                                            <input type="text" name="old_questions[{{ $qIndex }}][question]"
                                                value="{{ $question->question }}" class="form-control" required>

                                            <label class="form-label mt-2">{{ __('dashboard.Question Type') }}</label>
                                            <select name="old_questions[{{ $qIndex }}][format]" class="form-select"
                                                required>
                                                <option value="1" @selected($question->format == 1)>
                                                    {{ \App\Enums\FormatQuestionEnum::getLabel(1) }}</option>
                                                <option value="2" @selected($question->format == 2)>
                                                    {{ \App\Enums\FormatQuestionEnum::getLabel(2) }}</option>
                                                <option value="3" @selected($question->format == 3)>
                                                    {{ \App\Enums\FormatQuestionEnum::getLabel(3) }}</option>
                                                <option value="4" @selected($question->format == 4)>
                                                    {{ \App\Enums\FormatQuestionEnum::getLabel(4) }}</option>
                                            </select>

                                            <div class="question-content mt-2">
                                                @if ($question->format == 1)
                                                    {{-- MCQ --}}
                                                    <label>Options</label>
                                                    @foreach ($question->options ?? [] as $oIndex => $option)
                                                        <div class="d-flex mb-2">
                                                            <input type="text"
                                                                name="old_questions[{{ $qIndex }}][options][{{ $oIndex }}]"
                                                                value="{{ $option->option }}" class="form-control me-2"
                                                                required>
                                                            <input type="checkbox"
                                                                name="old_questions[{{ $qIndex }}][correct][]"
                                                                value="{{ $oIndex }}" @checked($option->is_correct)>
                                                            <span class="ms-1">Correct</span>
                                                        </div>
                                                    @endforeach
                                                @elseif($question->format == 2)
                                                    {{-- TEXT --}}
                                                    <label>Answer</label>
                                                    <textarea name="old_questions[{{ $qIndex }}][answer]" class="form-control" required>{{ $question->answer }}</textarea>
                                                @elseif($question->format == 3)
                                                    {{-- TRUE/FALSE --}}
                                                    <label>Answer</label>
                                                    <select name="old_questions[{{ $qIndex }}][answer]"
                                                        class="form-select">
                                                        <option value="true" @selected($question->answer == 'true')>True</option>
                                                        <option value="false" @selected($question->answer == 'false')>False</option>
                                                    </select>
                                                @elseif($question->format == 4)
                                                    {{-- MATCHING --}}
                                                    <label>Pairs</label>
                                                    @foreach ($question->pairs ?? [] as $pIndex => $pair)
                                                        <div class="d-flex gap-2 mb-2">
                                                            <input type="text"
                                                                name="old_questions[{{ $qIndex }}][pairs_left][]"
                                                                value="{{ $pair->left }}" class="form-control" required>
                                                            <input type="text"
                                                                name="old_questions[{{ $qIndex }}][pairs_right][]"
                                                                value="{{ $pair->right }}" class="form-control" required>
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>

                                            <button type="button"
                                                class="btn btn-danger btn-sm mt-2 remove-old-question">حذف السؤال</button>
                                        </div>
                                    @endif
                                @endforeach

                            </div>

                            {{-- ✅ إضافة أسئلة جديدة --}}
                            <div id="new-questions-container" class="mt-4">
                                <h5>{{ __('dashboard.Add New Questions') }}</h5>
                            </div>

                            <button type="button" class="btn btn-secondary mt-2" id="add-question-btn">
                                {{ __('dashboard.Add Question') }}
                            </button>

                            <hr>

                            {{-- ✅ اختيار أسئلة من بنك الأسئلة --}}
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

                            <div id="selected-questions-container" class="mb-3"></div>

                            <div class="d-flex gap-2 mt-3">
                                <button type="submit" class="btn btn-primary">{{ __('dashboard.Update') }}</button>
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

{{-- ✅ JavaScript --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // حذف سؤال قديم
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-old-question')) {
                e.target.closest('.old-question-item').remove();
            }
        });

        // إضافة أسئلة جديدة ديناميكيًا
        const newQuestionsContainer = document.getElementById('new-questions-container');
        const addQuestionBtn = document.getElementById('add-question-btn');

        addQuestionBtn.addEventListener('click', function() {
            const index = newQuestionsContainer.children.length;
            const div = document.createElement('div');
            div.classList.add('mb-3', 'border', 'p-3', 'new-question-item', 'rounded');
            div.dataset.index = index;
            div.innerHTML = `
                <label class="form-label">{{ __('dashboard.Question Text') }}</label>
                <input type="text" name="new_questions[${index}][question]" class="form-control" required>

                         <label class="form-label mt-2">{{ __('dashboard.Question Type') }}</label>
<select name="new_questions[${index}][format]" class="form-select question-type-select" required>
    <option value="">-- {{ __('dashboard.Select Format') }} --</option>
    <option value="{{ \App\Enums\FormatQuestionEnum::MCQ }}">{{ __('dashboard.Multiple Choice') }}</option>
    <option value="{{ \App\Enums\FormatQuestionEnum::TEXT }}">{{ __('dashboard.Text') }}</option>
    <option value="{{ \App\Enums\FormatQuestionEnum::TRUE_FALSE }}">{{ __('dashboard.True / False') }}</option>
    <option value="{{ \App\Enums\FormatQuestionEnum::MATCHING }}">{{ __('dashboard.Matching') }}</option>
</select>

                <div class="question-content mt-2"></div>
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
                case 2: // TEXT
                    html = `<label>Answer</label>
                        <textarea name="new_questions[${idx}][answer]" class="form-control" required></textarea>`;
                    break;
                case 3: // TRUE_FALSE
                    html = `<label>Answer</label>
                        <select name="new_questions[${idx}][answer]" class="form-select">
                            <option value="true">True</option>
                            <option value="false">False</option>
                        </select>`;
                    break;
                case 4: // MATCHING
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

            // إضافة خيارات MCQ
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

            // إضافة أزواج MATCHING
            if (type === 4) {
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

        // اختيار أسئلة من بنك الأسئلة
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
                <div class="mb-2 selected-question-item d-flex justify-content-between align-items-center border p-2 rounded">
                    <div>
                        <strong>${text}</strong>
                        <input type="hidden" name="question_ids[]" value="${id}">
                    </div>
                    <button type="button" class="btn btn-sm btn-danger remove-selected-question">X</button>
                </div>`;
            selectedContainer.insertAdjacentHTML('beforeend', html);

            this.value = '';
        });

        // حذف سؤال من بنك الأسئلة
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-selected-question')) {
                e.target.closest('.selected-question-item').remove();
            }
        });
    });
</script>
