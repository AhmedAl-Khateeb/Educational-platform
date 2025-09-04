@component('mail::message')
<h3>📊 تقرير الطالب: {{ $student->name }}</h3>
<p>🏷️ الصف الدراسي: {{ $student->section?->name }}</p>

<h4>📚 الواجبات:</h4>
@if($homeworks->count())
<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">
    <thead>
        <tr style="background-color: #ddd;">
            <th>#</th>
            <th>الواجب</th>
            <th>النسبة</th>
        </tr>
    </thead>
    <tbody class="text-center">
        @foreach($homeworks as $answers)
            @php
                $totalQuestions = $answers->count();
                $correctCount = $answers->where('degree', 1)->count();
                $percent = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 2) . '%' : '0%';
                $homework = $answers->first()->homework;
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $homework?->name }}</td>
                <td>{{ $percent }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@else
<p>- لا يوجد واجبات محلولة</p>
@endif

<h4>📝 الامتحانات:</h4>
@if($tests->count())
<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">
    <thead>
        <tr style="background-color: #ddd;">
            <th>#</th>
            <th>الامتحان</th>
            <th>النسبة</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tests as $answers)
            @php
                $totalQuestions = $answers->count();
                $correctCount = $answers->where('degree', 1)->count();
                $percent = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 2) . '%' : '0%';
                $test = $answers->first()->test;
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $test?->name }}</td>
                <td>{{ $percent }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@else
<p>- لا يوجد امتحانات محلولة</p>
@endif

<p>شكرًا لاستخدامك منصتنا!<br>Regards,</p>
@endcomponent
