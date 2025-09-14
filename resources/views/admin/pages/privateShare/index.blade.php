@extends('admin.layouts.app')
@section('title', __('Send Notification'))
@section('privateShare', 'active')
@section('content')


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
        setTimeout(() => $('.alert').fadeOut('slow'), 3000);
    </script>
    <br>

    <!--start main wrapper-->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-end align-items-center mb-3">


                        <a href="{{ route('Admin.send_notifications.create') }}" class="btn btn-primary"> <i
                                class="fas fa-add"></i> {{ __('dashboard.Add Send Notification') }}</a>
                    </div>



                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('dashboard.Title') }}</th>
                                    <th>{{ __('dashboard.Body') }}</th>
                                    <th>{{ __('dashboard.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $notification)
                                    <tr>
                                        <td>{{ $notification->id }}</td>
                                        <td>{{ $notification->title }}</td>
                                        <td>{{ $notification->body }}</td>
                                        <td>
                                            <form
                                                action="{{ route('Admin.send_notifications.delete', $notification->id) }}"
                                                method="POST" class="d-inline-block">
                                                @csrf @method('DELETE')
                                                <button onclick="return confirm('{{ __('dashboard.confirm_delete') }}')"
                                                    class="btn btn-sm btn-danger">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">{{ __('dashboard.No data available') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                {!! $data->withQueryString()->links('pagination::bootstrap-5') !!}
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
    </div>
    </div>
    </div>
    </main>
    <!--end main wrapper-->
@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll('.delete-country-btn').forEach(button => {
                button.addEventListener('click', function() {
                    let id = this.getAttribute('data-id');

                    Swal.fire({
                        title: '{{ __('Are you sure?') }}',
                        text: "{{ __('Do you want to delete this item') }}",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#DC143C',
                        cancelButtonColor: '#696969',
                        cancelButtonText: "{{ __('Cancel') }}",
                        confirmButtonText: '{{ __('Yes, delete it!') }}'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            let form = document.createElement('form');
                            form.action =
                                '{{ route('Admin.send_notifications.delete', ':id') }}'
                                .replace(':id', id);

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
@endpush
