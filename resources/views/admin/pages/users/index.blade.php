@extends('admin.layouts.app')
@section('title', __('Users'))
@section('users_active', 'active')
@section('content')

    {{-- Flash Messages --}}
    @foreach (['Add' => 'success', 'Error' => 'danger', 'edit' => 'success', 'delete' => 'danger'] as $key => $type)
        @if (session()->has($key))
            <div class="alert alert-{{ $type }} alert-dismissible fade show text-center" role="alert">
                <strong>{{ session()->get($key) }}</strong>
            </div>
        @endif
    @endforeach

    <script>
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 3000);
    </script>

    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center"><span class="text-muted fw-light"></span>
                {{ __('dashboard.Users') }}</h4>

            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        {{-- Search & Add --}}
                        <form method="GET" action="{{ route('admin.pages.users.index') }}" id="searchForm" class="d-flex"
                            style="gap: 10px;">
                            <input type="text" name="search" id="UserSearch" class="form-control bg-dark text-white"
                                placeholder="{{ __('Search by user name') }}" value="{{ request('search') }}"
                                style="width: 250px;">

                        </form>
                        <div>
                            <a href="{{ route('admin.pages.users.create') }}" class="btn btn-primary">
                                <i class="fas fa-add"></i> {{ __('Add User') }}
                            </a>
                        </div>
                    </div>


                    {{-- Table --}}
                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('dashboard.Name') }}</th>
                                    <th>{{ __('dashboard.Email') }}</th>
                                    <th>{{ __('dashboard.Image') }}</th>
                                    <th>{{ __('dashboard.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($admins as $admin)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $admin->name }}</td>
                                        <td>{{ $admin->email }}</td>
                                        <td>
                                            @if ($admin->image)
                                                <img src="{{ asset('storage/' . $admin->image) }}" width="50"
                                                    height="50" alt="{{ $admin->name }}">
                                            @else
                                                {{ __('No image') }}
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.pages.users.edit', $admin) }}" class="btn btn-info">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" onclick="deleteId({{ $admin->id }})"
                                                class="btn btn-danger">
                                                <i class="far fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">{{ __('Nothing!') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>


                        <div class="p-2 text-end">
                            {!! $admins->withQueryString()->links('pagination::bootstrap-5') !!}
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="{{ route('admin.home.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right me-1"></i> {{ __('dashboard.Back') }}
                        </a>

                    </div>
                </div>
            </div>
        </div>
    @endsection

    @push('scripts')
        <script>
            function deleteId(id) {
                Swal.fire({
                    title: '{{ __('dashboard.Are you sure?') }}',
                    text: "{{ __('dashboard.Do you want to delete this item') }}",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#DC143C',
                    cancelButtonColor: '#696969',
                    cancelButtonText: "{{ __('Cancel') }}",
                    confirmButtonText: '{{ __('Yes, delete it!') }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const form = document.createElement('form');
                        form.action = "{{ route('admin.pages.users.delete', '') }}/" + id;
                        form.method = 'POST';

                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = '{{ csrf_token() }}';

                        const methodInput = document.createElement('input');
                        methodInput.type = 'hidden';
                        methodInput.name = '_method';
                        methodInput.value = 'DELETE';

                        form.appendChild(csrfInput);
                        form.appendChild(methodInput);

                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const input = document.getElementById("UserSearch");
                const form = document.getElementById("searchForm");
                let timeout = null;

                input.addEventListener("input", function() {
                    clearTimeout(timeout);
                    timeout = setTimeout(function() {
                        form.submit();
                    }, 500); // ينتظر نصف ثانية بعد آخر كتابة
                });
            });
        </script>
    @endpush
