@extends('admin.layouts.app')
<style>
    .badge {
        text-transform: none !important;
    }
</style>
@section('studentAnswers_active', 'active')

@section('content')

    @if (session()->has('Add'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('Add') }} </strong>
        </div>
    @endif

    @if (session()->has('delete'))
        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('delete') }} </strong>
        </div>
    @endif

    <script>
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 3000);
    </script>


    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4 text-center">{{ $user->name }}</h4>
            <h4 class="fw-bold text-center">{{ $user->section->name }}</h4>

            <div class="card mb-4 text-end shadow-lg border-0 rounded-3">
                <div class="card-header bg-secondary text-white fw-bold d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-user-shield me-2"></i>معلومات ولي الأمر</span>
                </div>
                <div class="card-body">
                    @if ($guardian)
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-secondary">
                                <i class="fas fa-user text-primary me-2"></i> الاسم
                            </span>
                            <span class="badge bg-light text-dark fs-6 px-3 py-2">{{ $guardian->name }}</span>
                        </div>

                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-secondary">
                                <i class="fas fa-phone text-success me-2"></i> الفون
                            </span>
                            <span class="badge bg-light text-dark fs-6 px-3 py-2">{{ $guardian->phone }}</span>
                        </div>
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-secondary">
                                <i class="fas fa-envelope text-primary me-2"></i> الأميل
                            </span>
                            <span class="badge bg-light text-dark fs-6 px-3 py-2">{{ $guardian->email }}</span>
                        </div>
                    @else
                        <p class="text-muted text-center py-3">
                            <i class="fas fa-info-circle me-2"></i> لا يوجد بيانات لولي الأمر
                        </p>
                    @endif
                </div>
            </div>



            <div class="card mb-4">
                <div class="card-header bg-dark text-white text-center">الواجبات</div>
                <div class="card-body table-responsive">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الواجب</th>
                                    <th>النسبة</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($homeworks as $i => $homework)
                                    @php
                                        $totalQuestions = $homework->answers->count(); // عدد الأسئلة اللي الطالب جاوبها
                                        $correctCount = 0;

                                        foreach ($homework->answers as $ans) {
                                            $correctAnswerIds = $ans->question->answers
                                                ->where('is_correct', 1)
                                                ->pluck('id')
                                                ->toArray();

                                            if (in_array($ans->answer_id, $correctAnswerIds)) {
                                                $correctCount++;
                                            }
                                        }

                                        $percentage =
                                            $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 2) : 0;
                                    @endphp

                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $homework->name }}</td>
                                        <td>{{ $percentage }}%</td>
                                        <td>
                                            <form
                                                action="{{ route('homework.studentAnswers.deleteHomework', [$user->id, $homework->id]) }}"
                                                method="POST"
                                                onsubmit="return confirm('هل أنت متأكد من حذف هذا الواجب؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">حذف الواجب</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach


                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <hr class="text-secondary">
            <hr class="text-secondary">

            <div class="card mb-4">
                <div class="card-header bg-dark text-white text-center">الامتحانات</div>
                <div class="card-body table-responsive">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الامتحان</th>
                                    <th>النسبة</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tests as $i => $test)
                                    @php
                                        $totalQuestions = $test->answers->count(); // عدد الأسئلة اللي الطالب جاوبها
                                        $correctCount = 0;

                                        foreach ($test->answers as $ans) {
                                            $correctAnswerIds = $ans->question->answers
                                                ->where('is_correct', 1)
                                                ->pluck('id')
                                                ->toArray();

                                            if (in_array($ans->answer_id, $correctAnswerIds)) {
                                                $correctCount++;
                                            }
                                        }

                                        $percentage =
                                            $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 2) : 0;
                                    @endphp

                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $test->name }}</td>
                                        <td>{{ $percentage }}%</td>
                                        <td>
                                            <form
                                                action="{{ route('homework.studentAnswers.deleteTest', [$user->id, $test->id]) }}"
                                                method="POST"
                                                onsubmit="return confirm('هل أنت متأكد من حذف هذا الامتحان؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">حذف
                                                    الامتحان</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

            {{-- زر لإرسال التقرير لولي الأمر --}}
            <div class="d-flex gap-2 flex-wrap align-items-center">
                @if ($guardian)
                    <form action="{{ route('homework.studentAnswers.sendReport', [$user->id, $guardian->id]) }}"
                        method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">
                            إرسال التقرير لولي الأمر
                        </button>
                    </form>
                @endif

                <a href="{{ route('homework.studentAnswers') }}" class="btn btn-secondary btn-sm">
                    {{ __('dashboard.Back') }}
                </a>
            </div>

        </div>
    </div>
@endsection
