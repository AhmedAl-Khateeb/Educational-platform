@extends('admin.layouts.app')
@section('student_active', 'active')

@section('content')
    {{-- Edit (Update) Message --}}
    @if (session()->has('edit'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('edit') }} </strong>
        </div>
    @endif

    <script>
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 3000);
    </script>

    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center text-danger"><span class="text-muted fw-light"></span>
                {{ __('dashboard.Students Rejected') }}</h4>
            <!-- Basic Bootstrap Table -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">

                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>{{ __('dashboard.Name') }}</th>
                                    <th>{{ __('dashboard.Phone') }}</th>
                                    <th>{{ __('dashboard.Email') }}</th>
                                    <th>{{ __('dashboard.Country') }}</th>
                                    <th>{{ __('dashboard.Governorate') }}</th>
                                    <th>{{ __('dashboard.Grade') }}</th>
                                    <th>{{ __('dashboard.Section') }}</th>
                                    <th>{{ __('dashboard.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($students as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->country->name ?? '-' }}</td>
                                        <td>{{ $item->governorate->name ?? '-' }}</td>
                                        <td>{{ $item->grade->name ?? '-' }}</td>
                                        <td>{{ $item->section->name ?? '-' }}</td>

                                        <td>
                                            <form action="{{ route('students.changeStatus', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')

                                                <select name="is_active" class="form-control text-dark"
                                                    style="font-size: 15px; height: 40px; min-width: 80px;"
                                                    onchange="this.form.submit()">
                                                    <option value="" disabled>{{ __('dashboard.Change Status') }}</option>
                                                    @foreach (\App\Enums\UserStatusEnum::getAvailable() as $status)
                                                        <option value="{{ $status->value }}"
                                                            {{ $item->is_active == $status->value ? 'selected' : '' }}>
                                                            {{ $status->label() }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        </td>

                                    </tr>

                                @empty
                                    <tr>
                                        <th colspan="12" class="text-danger text-center">
                                            {{ __('dashboard.You dont have any data') }}</th>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center">
                        {{ $students->links('pagination::bootstrap-4') }}
                    </div>
                    <a href="{{ route('students.index') }}" class="btn btn-secondary mt-3">{{ __('dashboard.Back') }}</a>
                </div>
            </div>
        </div>
    </div>

@endsection
