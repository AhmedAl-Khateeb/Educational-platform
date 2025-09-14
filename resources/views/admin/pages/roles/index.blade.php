@extends('admin.layouts.app')
@section('permission_active', 'active')
@section('title', __('Roles'))
<style>
    table#example2 td,
    table#example2 th {
        color: white !important;
    }
</style>

@section('content')
    <!--start main wrapper-->

    @if (session()->has('Add'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('Add') }} </strong>

        </div>
    @endif

    {{-- General Error Message --}}
    @if (session()->has('Error'))
        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('Error') }} </strong>
        </div>
    @endif

    {{-- Edit (Update) Message --}}
    @if (session()->has('edit'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('edit') }} </strong>
        </div>
    @endif

    {{-- Delete Message --}}
    @if (session()->has('delete'))
        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('delete') }} </strong>
        </div>
    @endif


    <script>
        // الانتظار لمدة 3 ثواني (3000 مللي ثانية) قبل إخفاء الرسالة
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 3000);
    </script>
    <br>
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center"><span class="text-muted fw-light"></span>
                {{ __('dashboard.Permissions') }}</h4>

            <div class="card">
                <div class="card-body">


                    <div class="d-flex justify-content-end align-items-center mb-3">

                        <!-- Right: Add Button -->
                        <div>
                            <a href="{{ route('admin.pages.roles.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> {{ __('dashboard.Add Role+') }}
                            </a>
                        </div>
                    </div>


                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('dashboard.Name') }}</th>
                                    <th>{{ __('dashboard.Permissions Count') }}</th>
                                    <th>{{ __('dashboard.Users Count') }}</th>
                                    <th>{{ __('dashboard.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($roles as $role)
                                    <tr>
                                        <td>{{ $role->id }}</td>
                                        <td>{{ $role->name }}</td>
                                        <td>{{ count($role->permissions) }}</td>
                                        {{-- <td>{{ $role->permissions_count }}</td> --}}
                                        <td>{{ $role->admins_count }}</td>
                                        <td>
                                            {{-- @if (strtolower($role->name) !== 'admin') --}}
                                            <button type="button" class="btn btn-danger btn-sm delete-country-btn"
                                                data-id="{{ $role->id }}">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                            {{-- @endif --}}

                                            {{-- @if (strtolower($role->name) != 'admin') --}}
                                            <a href="{{ route('admin.pages.roles.edit', $role->id) }}"
                                                class="btn btn-info btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            {{-- @endif --}}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">{{ __('No data available!') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                {!! $roles->withQueryString()->links('pagination::bootstrap-5') !!}
                            </div>
                            <div>
                                <a href="{{ route('admin.home.index') }}" class="btn btn-secondary">
                                    {{ __('dashboard.Back') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!--end main wrapper-->
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll('.delete-country-btn').forEach(button => {
                button.addEventListener('click', function() {
                    let id = this.getAttribute('data-id');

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
                            let form = document.createElement('form');
                            form.action = "{{ url('roles/delete') }}/" + id;
                            form.method = 'POST';
                            form.style.display = 'none';

                            let csrfInput = document.createElement('input');
                            csrfInput.type = 'hidden';
                            csrfInput.name = '_token';
                            csrfInput.value = '{{ csrf_token() }}';

                            let methodInput = document.createElement('input');
                            methodInput.type = 'hidden';
                            methodInput.name = '_method';
                            methodInput.value = 'DELETE';

                            form.appendChild(csrfInput);
                            form.appendChild(methodInput);
                            document.body.appendChild(form);
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>

    <script>
        function confirmDelete(url) {
            if (confirm(' هل انت متأكد من عملية الحذف?')) {
                window.location.href = url;
            }
        }
    </script>
    <script>
        $('.modal-effect').on('click', function(e) {
            e.preventDefault();
            $($(this).attr('href')).modal('show');
        });
    </script>
@endpush
