@extends('admin.layouts.app')

@section('homeworks_active', 'active')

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
            <h4 class="fw-bold py-3 mb-4 text-center">{{ __('dashboard.Homeworks List') }}</h4>

            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-end align-items-center mb-3">
                        <div>
                            <a href="{{ route('homeworks.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> {{ __('dashboard.Add Homework+') }}
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>{{ __('dashboard.Name') }}</th>
                                    <th>{{ __('dashboard.Lesson') }}</th>
                                    <th>{{ __('dashboard.Degree') }}</th>
                                    <th>{{ __('dashboard.Status') }}</th>
                                    <th>{{ __('dashboard.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($homeworks as $homework)
                                    <tr>
                                        <td>{{ $homework->id }}</td>
                                        <td>{{ $homework->name }}</td>
                                        <td>{{ $homework->lesson->title }}</td>
                                        <td>{{ $homework->degree }}</td>
                                        <td>
                                            <form action="{{ route('homework.toggleStatus', $homework) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('POST')
                                                <button type="submit"
                                                    class="badge {{ $homework->status ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $homework->status ? __('dashboard.Active') : __('dashboard.Inactive') }}
                                                </button>
                                            </form>
                                        </td>

                                        <td>
                                            <a href="{{ route('homeworks.show', $homework->id) }}"
                                                class="btn btn-sm btn-info">
                                                {{ __('dashboard.Show') }}
                                            </a>
                                            <a href="{{ route('homeworks.edit', $homework->id) }}"
                                                class="btn btn-sm btn-warning">
                                                {{ __('dashboard.Edit') }}
                                            </a>
                                            <form action="{{ route('homeworks.delete', $homework->id) }}" method="POST"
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
                    {{-- {{ $homeworks->links() }} --}}
                     <div class="d-flex justify-content-center mt-3">
                                {{ $homeworks->links('pagination::bootstrap-4') }}
                            </div>
                    <a href="{{ route('admin.home.index') }}" class="btn btn-secondary mt-3">{{ __('dashboard.Back') }}</a>
                </div>
            </div>
        </div>
    </div>
    </div>

@endsection
