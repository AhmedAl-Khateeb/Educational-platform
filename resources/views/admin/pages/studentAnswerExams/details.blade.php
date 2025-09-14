@extends('admin.layouts.app')
@section('studentAnswers_active', 'active')
@section('studentAnswerstest_open','open')
@section('content')
    <div class="content-wrapper" dir="rtl">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4 text-center">{{ __('dashboard.Exam List') }}</h4>

            {{-- معلومات الطالب --}}
            <div class="card mb-4 text-end shadow border-primary rounded-3">
                <div class="card-header bg-secondary text-white fw-bold">
                    معلومات الطالب
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <i class="fas fa-user me-2 text-primary"></i>
                        <strong>الاسم:</strong> {{ $student->name }}
                    </p>
                    <p class="mb-2">
                        <i class="fas fa-envelope me-2 text-primary"></i>
                        <strong>البريد:</strong> {{ $student->email }}
                    </p>
                    <p class="mb-2">
                        <i class="fas fa-phone me-2 text-primary"></i>
                        <strong>التليفون:</strong> {{ $student->phone }}
                    </p>
                    <p class="mb-2">
                        <i class="fas fa-flag me-2 text-primary"></i>
                        <strong>البلد:</strong> {{ $student->country->name }}
                    </p>
                    <p class="mb-2">
                        <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                        <strong>المحافظة:</strong> {{ $student->governorate->name }}
                    </p>
                    <p class="mb-2">
                        <i class="fas fa-graduation-cap me-2 text-primary"></i>
                        <strong>المستوى:</strong> {{ $student->grade->name }}
                    </p>
                    <p class="mb-2">
                        <i class="fas fa-chalkboard me-2 text-primary"></i>
                        <strong>الفصل:</strong> {{ $student->section->name }}
                    </p>
                </div>
            </div>


            {{-- كل الواجبات --}}
            @foreach ($tests as $homeworkId => $answers)
                <div class="card mb-4 shadow-sm text-end">
                    <div class="card-header d-flex justify-content-between align-items-center bg-secondary text-white">
                        <span>معلومات الواجب</span>
                        {{-- زر حذف كارت الواجب --}}
                        <form
                            action="{{ route('homework.studentAnswers.deleteHomeworkCard', ['user' => $student->id, 'homework' => $homeworkId]) }}"
                            method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الواجب؟');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">حذف هذا الواجب</button>
                        </form>
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>اسم الامتحان:</strong> {{ $answers->first()->test->name }}</p>
                        <p class="mb-1"><strong>الدرس:</strong> {{ $answers->first()->test->lesson->title }}</p>
                        @php
                            $studentDegree = $answers->sum('degree'); // مجموع درجات الطالب
                            $maxDegree = $answers->count(); // لو كل سؤال درجته = 1
                            // لو كل سؤال له درجة مختلفة لازم تجمع درجات الأسئلة من جدول الأسئلة
                            $percentage = $maxDegree > 0 ? round(($studentDegree / $maxDegree) * 100, 2) : 0;
                        @endphp

                        <p class="mb-1"><strong>الدرجة الكلية:</strong> {{ $studentDegree }} / {{ $maxDegree }}</p>
                        <p class="mb-1"><strong>النسبة:</strong> {{ $percentage }}%</p>
                        <p class="mb-3"><strong>تاريخ البدايه:</strong> {{ $answers->first()->test->start_time }}</p>
                        <p class="mb-3"><strong>تاريخ النهايه:</strong> {{ $answers->first()->test->end_time }}</p>

                        <hr>
                        <h6 class="text-end mb-3">إجابات الطالب</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-center align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>السؤال</th>
                                        <th>إجابة الطالب</th>
                                        <th>درجة السؤال</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($answers as $i => $answer)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td class="text-end">{{ $answer->question?->question }}</td>
                                            <td class="text-end">
                                                @if ($answer->answer)
                                                    {{ $answer->answer->answer ?? $answer->answer }}
                                                @elseif($answer->option)
                                                    {{ $answer->option->answer }}
                                                @elseif($answer->matchingOption)
                                                    {{ $answer->option?->answer }} →
                                                    {{ $answer->matchingOption?->answer }}
                                                @endif
                                            </td>
                                            <td>{{ $answer->degree ?? 0 }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex  mt-3">
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                                {{ __('dashboard.Back') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
@endsection
