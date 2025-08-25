@extends('admin.layouts.app')

@section('exam_active', 'active')

@section('content')

    @if (session()->has('Add'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('Add') }} </strong>
        </div>
    @endif

    @if (session()->has('edit'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('edit') }} </strong>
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

    <br>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center">{{ __('dashboard.Tests List') }}</h4>

            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <form method="GET" action="{{ route('exam.index') }}" id="searchForm" class="d-flex"
                            style="gap: 10px;">
                            <input type="text" name="search" id="searchInput"
                                class="form-control bg-light text-dark text-center"
                                placeholder="{{ __('dashboard.Search by Exam Name') }}" value="{{ request('search') }}"
                                style="width: 250px;">
                        </form>


                        <div>
                            <a href="{{ route('exam.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> {{ __('dashboard.Add Test+') }}
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>{{ __('dashboard.Test Name') }}</th>
                                    <th>{{ __('dashboard.Lesson') }}</th>
                                    <th>{{ __('dashboard.Questions Count') }}</th>
                                    <th>{{ __('dashboard.Status') }}</th>
                                    <th>{{ __('dashboard.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($exams as $exam)
                                    <tr>
                                        <td>{{ $exam->id }}</td>
                                        <td>{{ $exam->name }}</td>
                                        <td>{{ $exam->lesson->title ?? '-' }}</td>
                                        <td>{{ $exam->tests->count() }}</td>
                                        <td>
                                            <form action="{{ route('exam.toggleStatus', $exam->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('POST')
                                                <button type="submit"
                                                    class="badge {{ $exam->status ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $exam->status ? __('dashboard.Active') : __('dashboard.Inactive') }}
                                                </button>
                                            </form>
                                        </td>

                                        <td>
                                            <a href="{{ route('exam.show', $exam->id) }}" class="btn btn-sm btn-info">
                                                {{ __('dashboard.Show') }}
                                            </a>
                                            <a href="{{ route('exam.edit', $exam->id) }}" class="btn btn-sm btn-warning">
                                                {{ __('dashboard.Edit') }}
                                            </a>
                                            <form action="{{ route('exam.delete', $exam->id) }}" method="POST"
                                                style="display:inline;">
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
                    <div class="d-flex justify-content-center mt-3">
                        {{ $exams->links('pagination::bootstrap-4') }}
                    </div>
                    <a href="{{ route('admin.home.index') }}"
                        class="btn btn-secondary mt-3">{{ __('dashboard.Back') }}</a>
                </div>
            </div>
        </div>
    </div>

@endsection
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById("searchInput");
        const tableRows = document.querySelectorAll("table tbody tr");

        searchInput.addEventListener("keyup", function() {
            const searchTerm = this.value.toLowerCase();

            tableRows.forEach(function(row) {
                const nameCell = row.querySelectorAll("td")[1];
                if (nameCell) {
                    const text = nameCell.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? "" : "none";
                }
            });
        });
    });
</script>
