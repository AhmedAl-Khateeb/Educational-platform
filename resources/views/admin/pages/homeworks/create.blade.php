@extends('admin.layouts.app')

@section('homeworks_active', 'active')

@section('content')
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4 text-center">{{ __('dashboard.Add Homework') }}</h4>

        <div class="col">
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
                            <label class="form-label">{{ __('dashboard.Homework Name') }}</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.Homework Description') }}</label>
                            <textarea name="description" class="form-control" placeholder="{{ __('dashboard.Optional') }}"></textarea>
                        </div>
                          <div class="mb-3">
                                <label class="form-label">موعد التسليم</label>
                                <input type="datetime-local" name="dateline"
                                    class="form-control">
                            </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.Homework Degree') }}</label>
                            <input type="number" name="degree" class="form-control" value="1" min="1" required>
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

                        <hr>
                        <h5>{{ __('dashboard.Add New Questions') }}</h5>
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
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const newQuestionsContainer = document.getElementById('new-questions-container');
    let newIndex = 0;

    document.getElementById('add-question-btn').addEventListener('click', function() {
        const idx = newIndex++;
        const div = document.createElement('div');
        div.classList.add('question-block', 'border', 'rounded', 'p-3', 'mb-3');
        div.dataset.index = idx;
        div.innerHTML = `
            <label>السؤال</label>
            <input type="text" name="new_questions[${idx}][question]" class="form-control" required>

            <label class="mt-2">نوع السؤال</label>
            <select name="new_questions[${idx}][format]" class="form-select new-question-format" data-index="${idx}" required>
                <option value="">اختر النوع</option>
                <option value="1">MCQ</option>
                <option value="2">True/False</option>
                <option value="3">Matching</option>
            </select>

            <div class="answers-wrapper mt-2" id="answers-wrapper-${idx}"></div>
            <button type="button" class="btn btn-danger btn-sm remove-new-question mt-2">حذف السؤال</button>
        `;
        newQuestionsContainer.appendChild(div);
    });

    // حذف أسئلة جديدة
    newQuestionsContainer.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-new-question')) {
            e.target.closest('.question-block').remove();
        }
    });

    // تغيير نوع السؤال وإضافة خيارات أو أزواج
    newQuestionsContainer.addEventListener('change', function(e) {
        if (!e.target.classList.contains('new-question-format')) return;
        const idx = e.target.dataset.index;
        const wrapper = document.getElementById('answers-wrapper-' + idx);
        wrapper.innerHTML = '';
        const type = parseInt(e.target.value);

        if (type === 1) { // MCQ
            wrapper.innerHTML = `
                <div class="d-flex mb-2">
                    <input type="text" name="new_questions[${idx}][options][]" class="form-control me-2" placeholder="Option" required>
                    <input type="checkbox" name="new_questions[${idx}][correct][]" value="0"> Correct
                </div>
                <button type="button" class="btn btn-sm btn-secondary mt-1 add-mcq-option">Add Option</button>
            `;
        } else if (type === 2) { // True/False
            wrapper.innerHTML = `
                <select name="new_questions[${idx}][answer]" class="form-select">
                    <option value="true">True</option>
                    <option value="false">False</option>
                </select>
            `;
        } else if (type === 3) { // Matching
            wrapper.innerHTML = `
                <div class="matching-pairs-container">
                    <div class="d-flex gap-2 mb-2">
                        <input type="text" name="new_questions[${idx}][pairs_left][]" placeholder="Left" class="form-control" required>
                        <input type="text" name="new_questions[${idx}][pairs_right][]" placeholder="Right" class="form-control" required>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-secondary mt-1 add-matching-pair">Add Pair</button>
            `;
        }
    });

    // إضافة خيار جديد MCQ
    document.body.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-mcq-option')) {
            const container = e.target.previousElementSibling.parentElement;
            const idx = container.id.split('-').pop();
            const div = document.createElement('div');
            div.className = 'd-flex mb-2';
            div.innerHTML = `
                <input type="text" name="new_questions[${idx}][options][]" class="form-control me-2" placeholder="Option" required>
                <input type="checkbox" name="new_questions[${idx}][correct][]" value="0"> Correct
            `;
            container.insertBefore(div, e.target);
        } else if (e.target.classList.contains('add-matching-pair')) {
            const container = e.target.previousElementSibling;
            const idx = container.closest('.question-block').dataset.index;
            const div = document.createElement('div');
            div.className = 'd-flex gap-2 mb-2';
            div.innerHTML = `
                <input type="text" name="new_questions[${idx}][pairs_left][]" placeholder="Left" class="form-control" required>
                <input type="text" name="new_questions[${idx}][pairs_right][]" placeholder="Right" class="form-control" required>
            `;
            container.appendChild(div);
        }
    });
});
</script>
@endpush
