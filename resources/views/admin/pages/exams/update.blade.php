@extends('admin.layouts.app')

@section('exams_active', 'active')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center">{{ __('dashboard.Edit Exam') }}</h4>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('exam.update', $exam->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            {{-- بيانات الامتحان --}}
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Exam Name') }}</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $exam->name) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Homework Description') }}</label>
                                <textarea name="description" class="form-control" placeholder="{{ __('dashboard.Optional') }}">
        {{ old('description', $exam->description ?? '') }}
    </textarea>
                            </div>


                            <!-- اختيار الدرس -->
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Select Lesson') }}</label>
                                <select name="lesson_id" class="form-select" required>
                                    <option value="">{{ __('dashboard.Choose') }}</option>
                                    @foreach ($lessons as $lesson)
                                        <option value="{{ $lesson->id }}"
                                            {{ $exam->lesson_id == $lesson->id ? 'selected' : '' }}>
                                            {{ $lesson->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>


                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Start Time') }}</label>
                                <input type="datetime-local" name="start_time" class="form-control"
                                    value="{{ old('start_time', $exam->start_time ? date('Y-m-d\TH:i', strtotime($exam->start_time)) : '') }}"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.End Time') }}</label>
                                <input type="datetime-local" name="end_time" class="form-control"
                                    value="{{ old('end_time', $exam->end_time ? date('Y-m-d\TH:i', strtotime($exam->end_time)) : '') }}"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Degree') }}</label>
                                <input type="number" name="degree" class="form-control"
                                    value="{{ old('degree', $exam->degree) }}" min="1" required>
                            </div>

                            <hr>

                            {{-- الأسئلة القديمة --}}
                            <h5>{{ __('dashboard.Questions') }}</h5>
                            <div id="old-questions-container">
                                @foreach ($exam->questions as $qIndex => $question)
                                    <div class="mb-3 border p-3 old-question-item rounded"
                                        data-index="{{ $qIndex }}">
                                        <button type="button"
                                            class="btn btn-sm btn-danger float-end remove-old-question">X</button>

                                        <input type="hidden" name="old_questions[{{ $qIndex }}][id]"
                                            value="{{ $question->id }}">

                                        <label class="form-label">{{ __('dashboard.Question Text') }}</label>
                                        <input type="text" name="old_questions[{{ $qIndex }}][question]"
                                            class="form-control" value="{{ $question->question }}" required>

                                        <label class="form-label mt-2">{{ __('dashboard.Question Type') }}</label>
                                        <select name="old_questions[{{ $qIndex }}][format]"
                                            class="form-select question-type-select" required>
                                            <option value="">-- {{ __('dashboard.Select Format') }} --</option>
                                            <option value="1" {{ $question->format == 1 ? 'selected' : '' }}>
                                                {{ __('dashboard.Multiple Choice') }}
                                            </option>
                                            <option value="2" {{ $question->format == 2 ? 'selected' : '' }}>
                                                {{ __('dashboard.True / False') }}
                                            </option>
                                            <option value="3" {{ $question->format == 3 ? 'selected' : '' }}>
                                                {{ __('dashboard.Matching') }}
                                            </option>
                                        </select>

                                        <div class="question-content mt-2">
                                            @if ($question->format == 1)
                                                <label>{{ __('dashboard.Options') }}</label>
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
                                                            <span class="ms-1">{{ __('dashboard.Correct') }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button type="button"
                                                    class="btn btn-sm btn-secondary mt-1 add-mcq-option">{{ __('dashboard.Add Option') }}</button>
                                            @elseif($question->format == 2)
                                                <label>{{ __('dashboard.Answer') }}</label>
                                                <select name="old_questions[{{ $qIndex }}][answer]"
                                                    class="form-select">
                                                    <option value="true"
                                                        {{ $question->answers->first()->answer == 'true' ? 'selected' : '' }}>
                                                        {{ __('dashboard.True') }}</option>
                                                    <option value="false"
                                                        {{ $question->answers->first()->answer == 'false' ? 'selected' : '' }}>
                                                        {{ __('dashboard.False') }}</option>
                                                </select>
                                            @elseif($question->format == 3)
                                                <label>{{ __('dashboard.Pairs') }}</label>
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
                                                    class="btn btn-sm btn-secondary mt-1 add-matching-pair">{{ __('dashboard.Add Pair') }}</button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- أسئلة جديدة --}}
                            <h5 class="mt-4">{{ __('dashboard.Add New Questions') }}</h5>
                            <div id="new-questions-container"></div>
                            <button type="button" class="btn btn-secondary mt-2"
                                id="add-question-btn">{{ __('dashboard.Add New Questions') }}</button>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">{{ __('dashboard.Update Exam') }}</button>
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

{{-- ✅ JS في نفس الصفحة --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // 🔴 حذف سؤال قديم
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-old-question')) {
                e.target.closest('.old-question-item').remove();
            }
        });

        // 🔵 إضافة سؤال جديد
        const newQuestionsContainer = document.getElementById('new-questions-container');
        const addQuestionBtn = document.getElementById('add-question-btn');

        addQuestionBtn.addEventListener('click', function() {
            const index = newQuestionsContainer.children.length;
            const div = document.createElement('div');
            div.classList.add('mb-3', 'border', 'p-3', 'new-question-item', 'rounded');
            div.dataset.index = index;
            div.innerHTML = `
            <button type="button" class="btn btn-danger btn-sm float-end remove-new-question">X</button>
            <label class="form-label">Question Text</label>
            <input type="text" name="new_questions[${index}][question]" class="form-control" required>

            <label class="form-label mt-2">Question Type</label>
            <select name="new_questions[${index}][format]" class="form-select question-type-select" required>
                <option value="1">MCQ</option>
                <option value="2">True / False</option>
                <option value="3">Matching</option>
            </select>

            <div class="question-content mt-2"></div>
        `;
            newQuestionsContainer.appendChild(div);
        });

        // 🔴 حذف سؤال جديد
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-new-question')) {
                e.target.closest('.new-question-item').remove();
            }
        });

        // 🟢 تغيير نوع السؤال
        document.addEventListener('change', function(e) {
            if (!e.target.classList.contains('question-type-select')) return;

            const container = e.target.closest('.new-question-item')?.querySelector(
                    '.question-content') ||
                e.target.closest('.old-question-item')?.querySelector('.question-content');
            const type = parseInt(e.target.value);
            const idx = e.target.closest('[data-index]').dataset.index;
            let html = '';

            switch (type) {
                case 1: // MCQ
                    html = `<label>{{ __('dashboard.Options') }}</label>
                    <div class="mcq-options-container">
                        <div class="d-flex mb-2">
                            <input type="text" name="new_questions[${idx}][options][]" class="form-control me-2" placeholder="Option" required>
                            <input type="checkbox" name="new_questions[${idx}][correct][]" value="0">
                            <span class="ms-1">Correct</span>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary mt-1 add-mcq-option">Add Option</button>`;
                    break;
                case 2: // TRUE/FALSE
                    html = `<label>{{ __('dashboard.Answer') }}</label>
                        <select name="new_questions[${idx}][answer]" class="form-select">
                            <option value="true">True</option>
                            <option value="false">False</option>
                        </select>`;
                    break;
                case 3: // MATCHING
                    html = `<label>{{ __('dashboard.Pairs') }}</label>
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
        });

        // 🟣 إضافة Option أو Pair
        document.addEventListener('click', function(e) {
    if (e.target.classList.contains('add-mcq-option')) {
        const container = e.target.closest('.question-content').querySelector('.mcq-options-container');
        const idx = e.target.closest('[data-index]').dataset.index;
        const isOld = e.target.closest('.old-question-item') !== null;
        const optionCount = container.children.length;
        const namePrefix = isOld ? `old_questions[${idx}]` : `new_questions[${idx}]`;
        const div = document.createElement('div');
        div.className = 'd-flex mb-2';
        div.innerHTML = `<input type="text" name="${namePrefix}[options][]" class="form-control me-2" required>
                         <input type="checkbox" name="${namePrefix}[correct][]" value="${optionCount}">
                         <span class="ms-1">Correct</span>`;
        container.appendChild(div);
    }

    if (e.target.classList.contains('add-matching-pair')) {
        const container = e.target.closest('.question-content').querySelector('.matching-pairs-container');
        const idx = e.target.closest('[data-index]').dataset.index;
        const isOld = e.target.closest('.old-question-item') !== null;
        const namePrefix = isOld ? `old_questions[${idx}]` : `new_questions[${idx}]`;
        const div = document.createElement('div');
        div.className = 'd-flex gap-2 mb-2';
        div.innerHTML = `<input type="text" name="${namePrefix}[pairs_left][]" placeholder="Left" class="form-control" required>
                         <input type="text" name="${namePrefix}[pairs_right][]" placeholder="Right" class="form-control" required>`;
        container.appendChild(div);
    }
});

    });
</script>
