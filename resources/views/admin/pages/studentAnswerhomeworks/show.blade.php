@extends('admin.layouts.app')
@section('studentAnswers_active', 'active')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center">إجابات الطلاب على الواجبات</h4>
            <div class="d-flex  mt-3">
                <a href="{{ route('admin.home.index') }}" class="btn btn-secondary">
                    {{ __('dashboard.Back') }}
                </a>
            </div><br>
            <div class="card">
                {{-- جدول الصف الأول الإعدادي --}}
                <div class="card mb-4">
                    <div class="card-header fw-bold bg-dark text-white">الصف الأول الإعدادي</div>
                    <div class="card-body table-responsive text-center">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>اسم الطالب</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($studentsFirst as $studentAnswer)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $studentAnswer->user?->name }}</td>
                                        <td>{{ $studentAnswer->user?->email }}</td>
                                        <td>
                                            <a href="{{ route('homework.studentAnswers.show', $studentAnswer->user_id) }}"
                                                class="btn btn-sm btn-info">عرض التفاصيل</a>
                                            <a href="{{ route('homework.studentAnswers.report', $studentAnswer->user_id) }}"
                                                class="btn btn-sm btn-warning">التقارير</a>

                                            <form
                                                action="{{ route('homework.studentAnswers.deleteAll', $studentAnswer->user_id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('هل أنت متأكد من حذف كل إجابات هذا الطالب؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">حذف كل
                                                    الإجابات</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div style="padding:5px;direction: ltr;">
                            {!! $studentsFirst->withQueryString()->links('pagination::bootstrap-5') !!}
                        </div>
                    </div>
                </div>

                {{-- جدول الصف الثاني الإعدادي --}}
                <div class="card mb-4">
                    <div class="card-header fw-bold bg-dark text-white">الصف الثاني الإعدادي</div>
                    <div class="card-body table-responsive text-center">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>اسم الطالب</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($studentsSecond as $studentAnswer)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $studentAnswer->user?->name }}</td>
                                        <td>{{ $studentAnswer->user?->email }}</td>
                                        <td>
                                            <a href="{{ route('homework.studentAnswers.show', $studentAnswer->user_id) }}"
                                                class="btn btn-sm btn-info">عرض التفاصيل</a>
                                            <a href="{{ route('homework.studentAnswers.report', $studentAnswer->user_id) }}"
                                                class="btn btn-sm btn-warning">التقارير</a>
                                            <form
                                                action="{{ route('homework.studentAnswers.deleteAll', $studentAnswer->user_id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('هل أنت متأكد من حذف كل إجابات هذا الطالب؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">حذف كل
                                                    الإجابات</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div style="padding:5px;direction: ltr;">
                            {!! $studentsSecond->withQueryString()->links('pagination::bootstrap-5') !!}
                        </div>
                    </div>
                </div>

                {{-- جدول الصف الثالث الإعدادي --}}
                <div class="card mb-4">
                    <div class="card-header fw-bold bg-dark text-white">الصف الثالث الإعدادي</div>
                    <div class="card-body table-responsive text-center">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>اسم الطالب</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($studentsThird as $studentAnswer)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $studentAnswer->user?->name }}</td>
                                        <td>{{ $studentAnswer->user?->email }}</td>
                                        <td>
                                            <a href="{{ route('homework.studentAnswers.show', $studentAnswer->user_id) }}"
                                                class="btn btn-sm btn-info">عرض التفاصيل</a>
                                            <a href="{{ route('homework.studentAnswers.report', $studentAnswer->user_id) }}"
                                                class="btn btn-sm btn-warning">التقارير</a>
                                            <form
                                                action="{{ route('homework.studentAnswers.deleteAll', $studentAnswer->user_id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('هل أنت متأكد من حذف كل إجابات هذا الطالب؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">حذف كل
                                                    الإجابات</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div style="padding:5px;direction: ltr;">
                            {!! $studentsThird->withQueryString()->links('pagination::bootstrap-5') !!}
                        </div>
                    </div>
                </div>

                {{-- جدول الصف الأول الثانوي --}}
                <div class="card mb-4">
                    <div class="card-header fw-bold bg-dark text-white">الصف الأول الثانوي</div>
                    <div class="card-body table-responsive text-center">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>اسم الطالب</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($studentsFirstSecondary as $studentAnswer)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $studentAnswer->user?->name }}</td>
                                        <td>{{ $studentAnswer->user?->email }}</td>
                                        <td>
                                            <a href="{{ route('homework.studentAnswers.show', $studentAnswer->user_id) }}"
                                                class="btn btn-sm btn-info">عرض التفاصيل</a>
                                            <a href="{{ route('homework.studentAnswers.report', $studentAnswer->user_id) }}"
                                                class="btn btn-sm btn-warning">التقارير</a>
                                            <form
                                                action="{{ route('homework.studentAnswers.deleteAll', $studentAnswer->user_id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('هل أنت متأكد من حذف كل إجابات هذا الطالب؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">حذف كل
                                                    الإجابات</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div style="padding:5px;direction: ltr;">
                            {!! $studentsFirstSecondary->withQueryString()->links('pagination::bootstrap-5') !!}
                        </div>
                    </div>
                </div>

                {{-- جدول الصف الثاني الثانوي --}}
                <div class="card mb-4">
                    <div class="card-header fw-bold bg-dark text-white">الصف الثاني الثانوي</div>
                    <div class="card-body table-responsive text-center">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>اسم الطالب</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($studentsSecondSecondary as $studentAnswer)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $studentAnswer->user?->name }}</td>
                                        <td>{{ $studentAnswer->user?->email }}</td>
                                        <td>
                                            <a href="{{ route('homework.studentAnswers.show', $studentAnswer->user_id) }}"
                                                class="btn btn-sm btn-info">عرض التفاصيل</a>
                                            <a href="{{ route('homework.studentAnswers.report', $studentAnswer->user_id) }}"
                                                class="btn btn-sm btn-warning">التقارير</a>
                                            <form
                                                action="{{ route('homework.studentAnswers.deleteAll', $studentAnswer->user_id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('هل أنت متأكد من حذف كل إجابات هذا الطالب؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">حذف كل
                                                    الإجابات</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div style="padding:5px;direction: ltr;">
                            {!! $studentsSecondSecondary->withQueryString()->links('pagination::bootstrap-5') !!}
                        </div>
                    </div>
                </div>

                {{-- جدول الصف الثالث الثانوي --}}
                <div class="card mb-4">
                    <div class="card-header fw-bold bg-dark text-white">الصف الثالث الثانوي</div>
                    <div class="card-body table-responsive text-center">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>اسم الطالب</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($studentsThirdSecondary as $studentAnswer)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $studentAnswer->user?->name }}</td>
                                        <td>{{ $studentAnswer->user?->email }}</td>
                                        <td>
                                            <a href="{{ route('homework.studentAnswers.show', $studentAnswer->user_id) }}"
                                                class="btn btn-sm btn-info">عرض التفاصيل</a>
                                            <a href="{{ route('homework.studentAnswers.report', $studentAnswer->user_id) }}"
                                                class="btn btn-sm btn-warning">التقارير</a>
                                            <form
                                                action="{{ route('homework.studentAnswers.deleteAll', $studentAnswer->user_id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('هل أنت متأكد من حذف كل إجابات هذا الطالب؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">حذف كل
                                                    الإجابات</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div style="padding:5px;direction: ltr;">
                            {!! $studentsThirdSecondary->withQueryString()->links('pagination::bootstrap-5') !!}
                        </div>
                    </div>
                </div>
                <a href="{{ route('admin.home.index') }}" class="btn btn-secondary">
                    {{ __('dashboard.Back') }}
                </a>
            </div>
        </div>
    </div>
@endsection
