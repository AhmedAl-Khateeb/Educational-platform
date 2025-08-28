@extends('admin.layouts.app')
@section('studentAnswers_active', 'active')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center">
                {{ __('dashboard.Homeworks Answer') }}
            </h4>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الطالب</th>
                                    <th>الواجب</th>
                                    <th>الدرس</th>
                                    <th>تاريخ الحل</th>
                                    <th>{{ __('dashboard.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($answers as $answer)
                                    <tr>
                                        <td>{{ $answer->id }}</td>
                                        <td>{{ $answer->user?->name }}</td>
                                        <td>{{ $answer->homework?->name }}</td>
                                        <td>{{ $answer->homework?->lesson?->title }}</td>
                                        <td>{{ $answer->homework?->dateline }}</td>
                                        <td>
                                            <a href="{{ route('homework.studentAnswers.show', $answer->id) }}"
                                                class="btn btn-sm btn-info">
                                                {{ __('dashboard.Show') }}
                                            </a>
                                            <form action="{{ route('homework.studentAnswers.delete', $answer->id) }}"
                                                method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger"
                                                    onclick="return confirm('{{ __('dashboard.Are you sure?') }}')">
                                                    {{ __('dashboard.Delete') }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
