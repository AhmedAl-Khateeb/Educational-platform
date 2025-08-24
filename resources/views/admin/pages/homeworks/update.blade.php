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

                        <!-- الدرجة الواحدة للواجب -->
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.Homework Degree') }}</label>
                            <input type="number" name="degree" class="form-control" value="{{ $homework->degree }}" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.Homework Name') }}</label>
                            <input type="text" name="name" class="form-control" value="{{ $homework->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.Select Lesson') }}</label>
                            <select name="lesson_id" class="form-select" required>
                                <option value="">{{ __('dashboard.Choose') }}</option>
                                @foreach ($lessons as $lesson)
                                    <option value="{{ $lesson->id }}" {{ $homework->lesson_id == $lesson->id ? 'selected' : '' }}>{{ $lesson->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.Select Questions from Bank') }}</label>
                            <input list="questions-list" id="question-bank" class="form-control" placeholder="{{ __('dashboard.Type to search question') }}">
                            <datalist id="questions-list">
                                @foreach ($questions as $question)
                                    <option value="{{ $question->id }}">{{ $question->question }}</option>
                                @endforeach
                            </datalist>
                        </div>

                        <div id="selected-questions-container" class="mt-2">
                            {{-- عرض الأسئلة المختارة مسبقًا --}}
                            @foreach ($homework->homeworkQuestions as $hq)
                                <div class="mb-2">
                                    <strong>{{ $hq->question->question }}</strong>
                                    <input type="hidden" name="question_ids[]" value="{{ $hq->question->id }}">
                                </div>
                            @endforeach
                        </div>

                        <hr>

                        <h5>{{ __('dashboard.Or Add New Questions') }}</h5>
                        <div id="new-questions-container">
                            @foreach ($homework->homeworkQuestions as $index => $hq)
                                @if($hq->question->bank == 0)
                                <div class="mb-3 border p-3 new-question-item" data-index="{{ $index }}">
                                    <label class="form-label">{{ __('dashboard.Question Text') }}</label>
                                    <input type="text" name="new_questions[{{ $index }}][question]" class="form-control" value="{{ $hq->question->question }}" required>

                                    <label class="form-label mt-2">{{ __('dashboard.Question Type') }}</label>
                                    <select name="new_questions[{{ $index }}][format]" class="form-select question-type-select" required>
                                        <option value="1" {{ $hq->question->format == 1 ? 'selected' : '' }}>{{ \App\Enums\FormatQuestionEnum::MCQ }}</option>
                                        <option value="2" {{ $hq->question->format == 2 ? 'selected' : '' }}>{{ \App\Enums\FormatQuestionEnum::TEXT }}</option>
                                        <option value="3" {{ $hq->question->format == 3 ? 'selected' : '' }}>{{ \App\Enums\FormatQuestionEnum::TRUE_FALSE }}</option>
                                        <option value="4" {{ $hq->question->format == 4 ? 'selected' : '' }}>{{ \App\Enums\FormatQuestionEnum::MATCHING }}</option>
                                    </select>

                                    <div class="question-content mt-2">
                                        {{-- يمكنك إضافة JS لملء المحتوى حسب نوع السؤال كما في create --}}
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <button type="button" class="btn btn-secondary" id="add-question-btn">{{ __('dashboard.Add Question') }}</button>
                            <button type="submit" class="btn btn-primary">{{ __('dashboard.Update') }}</button>
                            <a href="{{ route('homeworks.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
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
        let html = `<div class="mb-2"><strong>${text}</strong><input type="hidden" name="question_ids[]" value="${id}"></div>`;
        selectedContainer.insertAdjacentHTML('beforeend', html);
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
            <input type="text" name="new_questions[${index}][question]" class="form-control" required>
            <label class="form-label mt-2">{{ __('dashboard.Question Type') }}</label>
            <select name="new_questions[${index}][format]" class="form-select question-type-select" required>
                <option value="1">{{ \App\Enums\FormatQuestionEnum::MCQ }}</option>
                <option value="2">{{ \App\Enums\FormatQuestionEnum::TEXT }}</option>
                <option value="3">{{ \App\Enums\FormatQuestionEnum::TRUE_FALSE }}</option>
                <option value="4">{{ \App\Enums\FormatQuestionEnum::MATCHING }}</option>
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

        switch(type){
            case 1: html = `<label>Options</label><div class="mcq-options-container"><div class="d-flex mb-2"><input type="text" name="new_questions[${idx}][options][]" class="form-control me-2" placeholder="Option" required><input type="checkbox" name="new_questions[${idx}][correct][]" value="0"><span class="ms-1">Correct</span></div></div><button type="button" class="btn btn-sm btn-secondary mt-1 add-mcq-option">Add Option</button>`; break;
            case 2: html = `<label>Answer</label><textarea name="new_questions[${idx}][answer]" class="form-control" required></textarea>`; break;
            case 3: html = `<label>Answer</label><select name="new_questions[${idx}][answer]" class="form-select"><option value="true">True</option><option value="false">False</option></select>`; break;
            case 4: html = `<label>Pairs</label><div class="matching-pairs-container"><div class="d-flex gap-2 mb-2"><input type="text" name="new_questions[${idx}][pairs_left][]" placeholder="Left" class="form-control" required><input type="text" name="new_questions[${idx}][pairs_right][]" placeholder="Right" class="form-control" required></div></div><button type="button" class="btn btn-sm btn-secondary mt-1 add-matching-pair">Add Pair</button>`; break;
        }

        container.innerHTML = html;

        if(type===1){
            container.querySelector('.add-mcq-option').addEventListener('click', function(){
                const div = document.createElement('div');
                div.className='d-flex mb-2';
                div.innerHTML = `<input type="text" name="new_questions[${idx}][options][]" class="form-control me-2" placeholder="Option" required><input type="checkbox" name="new_questions[${idx}][correct][]" value="0"><span class="ms-1">Correct</span>`;
                container.querySelector('.mcq-options-container').appendChild(div);
            });
        }
        if(type===4){
            container.querySelector('.add-matching-pair').addEventListener('click', function(){
                const div = document.createElement('div');
                div.className='d-flex gap-2 mb-2';
                div.innerHTML=`<input type="text" name="new_questions[${idx}][pairs_left][]" placeholder="Left" class="form-control" required><input type="text" name="new_questions[${idx}][pairs_right][]" placeholder="Right" class="form-control" required>`;
                container.querySelector('.matching-pairs-container').appendChild(div);
            });
        }
    });
});
</script>
