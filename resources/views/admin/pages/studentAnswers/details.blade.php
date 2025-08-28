@extends('admin.layouts.app')

@section('studentAnswers_active', 'active')

@section('content')
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold py-3 mb-4 text-center">
            تفاصيل حل الواجب
        </h4>

        <div class="card mb-4">
            <div class="card-body">
                <h5>معلومات الطالب</h5>
                <p><strong>الاسم:</strong> {{ $answer->user?->name }}</p>
                <p><strong>البريد:</strong> {{ $answer->user?->email }}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5>معلومات الواجب</h5>
                <p><strong>اسم الواجب:</strong> {{ $answer->homework?->name }}</p>
                <p><strong>الدرس:</strong> {{ $answer->homework?->lesson?->name }}</p>
                <p><strong>الدرجة الكلية:</strong> {{ $answer->homework?->degree }}</p>
                <p><strong>تاريخ التسليم:</strong> {{ $answer->homework?->dateline }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5>إجابة الطالب</h5>
                <p><strong>السؤال:</strong> {{ $answer->question?->question }}</p>
                <p>
                    <strong>الإجابة:</strong>
                    @if ($answer->option)
                        {{ $answer->option->answer }}
                    @elseif($answer->matchingOption)
                        {{ $answer->option?->answer }} → {{ $answer->matchingOption?->answer }}
                    @elseif($answer->answer)
                        {{ $answer->answer }}
                    @endif
                </p>
            </div>
        </div>

    </div>
</div>
@endsection
