@extends('admin.layouts.app')

@section('title', __('تعديل الواجب'))

@section('content')
    <div class="content-wrapper">

        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center">{{ __('dashboard.Edit Homework') }}</h4>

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
                        <form action="{{ route('homeworks.update', $homework->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            {{-- بيانات الواجب --}}
                            <div class="mb-3">
                                <label class="form-label">اسم الواجب</label>
                                <input type="text" name="name" value="{{ $homework->name }}" class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">الوصف</label>
                                <textarea name="description" class="form-control">{{ $homework->description }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Homework Degree') }}</label>
                                <input type="number" name="degree" class="form-control" value="{{ $homework->degree }}"
                                    min="1" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.Select Lesson') }}</label>
                                <select name="lesson_id" class="form-select" required>
                                    <option value="">{{ __('dashboard.Choose') }}</option>
                                    @foreach ($lessons as $lesson)
                                        <option value="{{ $lesson->id }}" @selected($homework->lesson_id == $lesson->id)>
                                            {{ $lesson->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">موعد التسليم</label>
                                <input type="datetime-local" name="dateline"
                                    value="{{ $homework->dateline ? date('Y-m-d\TH:i', strtotime($homework->dateline)) : '' }}"
                                    class="form-control">
                            </div>

                            <hr>

                            {{-- الأسئلة القديمة --}}
                            <h5>الأسئلة الحالية</h5>
                            <div id="old-questions-container">
                                @foreach ($homework->questions as $i => $question)
                                    <div class="question-block border rounded p-3 mb-4 old-question"
                                        data-id="{{ $question->id }}">
                                        <input type="hidden" name="old_questions[{{ $i }}][id]"
                                            value="{{ $question->id }}">

                                        <div class="mb-2">
                                            <label>السؤال</label>
                                            <input type="text" name="old_questions[{{ $i }}][question]"
                                                class="form-control" value="{{ $question->question }}">
                                        </div>

                                        <div class="mb-2">
                                            <label>نوع السؤال</label>
                                            <select name="old_questions[{{ $i }}][format]"
                                                class="form-control question-format" data-index="{{ $i }}">
                                                <option value="1" @selected($question->format == 1)>MCQ</option>
                                                <option value="2" @selected($question->format == 2)>True/False</option>
                                                <option value="3" @selected($question->format == 3)>Matching</option>
                                            </select>
                                        </div>

                                        <div class="answers-wrapper" id="answers-wrapper-{{ $i }}">
                                            @foreach ($question->answers as $j => $answer)
                                                <div class="d-flex mb-2 answer-item">
                                                    <input type="hidden"
                                                        name="old_questions[{{ $i }}][answers][{{ $j }}][id]"
                                                        value="{{ $answer->id }}">
                                                    @if ($question->format == 1 || $question->format == 2)
                                                        <input type="text" class="form-control me-2"
                                                            name="old_questions[{{ $i }}][answers][{{ $j }}][text]"
                                                            value="{{ $answer->answer }}">
                                                        <input type="checkbox"
                                                            name="old_questions[{{ $i }}][answers][{{ $j }}][is_correct]"
                                                            value="1" @checked($answer->is_correct)>
                                                    @elseif ($question->format == 3)
                                                        <input type="text" class="form-control me-2"
                                                            name="old_questions[{{ $i }}][answers][{{ $j }}][left]"
                                                            value="{{ $answer->answer }}" placeholder="اليسار">
                                                        <input type="text" class="form-control"
                                                            name="old_questions[{{ $i }}][answers][{{ $j }}][right]"
                                                            value="{{ $answer->options }}" placeholder="اليمين">
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>

                                        <button type="button" class="btn btn-danger btn-sm remove-old-question mt-2">حذف
                                            السؤال</button>
                                    </div>
                                @endforeach
                            </div>

                            <hr>

                            {{-- إضافة أسئلة جديدة --}}
                            <h5>إضافة أسئلة جديدة</h5>
                            <div id="new-questions-container"></div>
                            <div class="d-flex gap-2 mb-3">
                                <button type="button" class="btn btn-secondary" id="add-question-btn">إضافة سؤال
                                    جديد</button>
                                <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                                <a href="{{ route('homeworks.index') }}"
                                    class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", function() {

                function addAnswerInput(wrapper, index, isOld = false, type = 'mcq') {
                    const fieldName = isOld ? 'old_questions' : 'new_questions';
                    let html = '';
                    if (type === 'mcq') {
                        html = `
        <div class="d-flex mb-2 answer-item">
            <input type="text" name="${fieldName}[${index}][answers][][text]" class="form-control me-2" placeholder="إجابة">
            <input type="checkbox" name="${fieldName}[${index}][answers][][is_correct]" value="1"> صحيح
            <button type="button" class="btn btn-sm btn-danger ms-2 remove-answer">حذف</button>
        </div>`;
                    } else if (type === 'matching') {
                        html = `
        <div class="d-flex mb-2 answer-item">
            <input type="text" name="${fieldName}[${index}][answers][][left]" class="form-control me-2" placeholder="اليسار">
            <input type="text" name="${fieldName}[${index}][answers][][right]" class="form-control" placeholder="اليمين">
            <button type="button" class="btn btn-sm btn-danger ms-2 remove-answer">حذف</button>
        </div>`;
                    }
                    wrapper.insertAdjacentHTML('beforeend', html);
                }


                // حذف أي إجابة
                document.body.addEventListener('click', function(e) {
                    if (e.target.classList.contains('remove-answer')) {
                        e.target.closest('.answer-item').remove();
                    }
                });

                // حذف الأسئلة القديمة
                const oldContainer = document.getElementById('old-questions-container');
                oldContainer.addEventListener('click', function(e) {
                    if (e.target.classList.contains('remove-old-question')) {
                        const questionBlock = e.target.closest('.old-question');
                        const questionId = questionBlock.dataset.id;

                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'delete_old_questions[]';
                        input.value = questionId;
                        oldContainer.appendChild(input);

                        questionBlock.remove();
                    }
                });

                // إضافة أسئلة جديدة
                let newIndex = 0;
                const addBtn = document.getElementById('add-question-btn');
                const newContainer = document.getElementById('new-questions-container');

                addBtn.addEventListener('click', function() {
                    const qIndex = newIndex++;
                    const div = document.createElement('div');
                    div.classList.add('question-block', 'border', 'rounded', 'p-3', 'mb-4');
                    div.innerHTML = `
            <div class="mb-2">
                <label>السؤال</label>
                <input type="text" name="new_questions[${qIndex}][question]" class="form-control">
            </div>
            <div class="mb-2">
                <label>نوع السؤال</label>
                <select name="new_questions[${qIndex}][format]" class="form-control new-question-format" data-index="${qIndex}">
                    <option value="">اختر النوع</option>
                    <option value="1">MCQ</option>
                    <option value="2">True/False</option>
                    <option value="3">Matching</option>
                </select>
            </div>
            <div class="answers-wrapper" id="new-answers-wrapper-${qIndex}"></div>
            <button type="button" class="btn btn-danger btn-sm remove-new-question mt-2">حذف السؤال</button>
        `;
                    newContainer.appendChild(div);
                });

                // حذف أسئلة جديدة
                newContainer.addEventListener('click', function(e) {
                    if (e.target.classList.contains('remove-new-question')) {
                        e.target.closest('.question-block').remove();
                    }
                });

                // تغيير نوع السؤال
                function handleFormatChange(select, isOld = true) {
                    const index = select.dataset.index;
                    const wrapperId = isOld ? 'answers-wrapper-' + index : 'new-answers-wrapper-' + index;
                    const wrapper = document.getElementById(wrapperId);
                    wrapper.innerHTML = '';

                    if (select.value == 1) { // MCQ
                        addAnswerInput(wrapper, index, isOld, 'mcq');
                        wrapper.insertAdjacentHTML('beforeend',
                            `<button type="button" class="btn btn-sm btn-secondary mb-2 add-answer-btn">إضافة خيار</button>`
                            );
                    } else if (select.value == 2) { // True/False
                        addAnswerInput(wrapper, index, isOld, 'mcq');
                        addAnswerInput(wrapper, index, isOld, 'mcq');
                    } else if (select.value == 3) { // Matching
                        addAnswerInput(wrapper, index, isOld, 'matching');
                        wrapper.insertAdjacentHTML('beforeend',
                            `<button type="button" class="btn btn-sm btn-secondary mb-2 add-answer-btn">إضافة زوج جديد</button>`
                            );
                    }
                }

                document.querySelectorAll('.question-format').forEach(select => {
                    select.addEventListener('change', function() {
                        handleFormatChange(this, true);
                    });
                });

                newContainer.addEventListener('change', function(e) {
                    if (e.target.classList.contains('new-question-format')) {
                        handleFormatChange(e.target, false);
                    }
                });

                // إضافة إجابة جديدة عند الضغط على زر "إضافة خيار" أو "إضافة زوج جديد"
                document.body.addEventListener('click', function(e) {
                    if (e.target.classList.contains('add-answer-btn')) {
                        const wrapper = e.target.parentElement;
                        const index = wrapper.id.split('-').pop();
                        const type = wrapper.querySelector('input[type=text]').name.includes('[left]') ?
                            'matching' : 'mcq';
                        addAnswerInput(wrapper, index, wrapper.id.includes('answers-wrapper') ? true : false,
                            type);
                    }
                });

            });
        </script>
    @endpush
