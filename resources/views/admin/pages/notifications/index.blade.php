@extends('admin.layouts.app')
@section('title', __('Notifications'))
@section('notifications_active', 'active')
@section('content')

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
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center"><span class="text-muted fw-light"></span>
                {{ __('dashboard.Notifications') }}</h4>

            <!-- Basic Bootstrap Table -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="content-title mb-0 text-white">{{ __('dashboard.Notifications') }}</h4>
                    </div>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table table-striped text-black text-center">
                        <thead>
                            <tr>
                                <th>NU</th>
                                <th>{{ __('dashboard.Message') }}</th>
                                <th>{{ __('dashboard.Created_at') }}</th>
                                <th>{{ __('dashboard.Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($notifications as $notification)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $notification->data['message'] ?? '—' }}</td>
                                    <td>{{ $notification->created_at->format('Y-m-d h:i A') }}</td>
                                    <td>
                                        <form action="{{ route('Admin.notifications.delete', $notification->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('هل أنت متأكد من الحذف؟')">{{ __('dashboard.Delete') }}</button>
                                        </form>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">{{ __('No notifications found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        {{ $notifications->links('pagination::bootstrap-4') }}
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


@endsection

@push('scripts')
    <script>
        function confirmDelete(id) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: '{{ __('Are you sure?') }}',
                    text: '{{ __('Do you want to delete this item') }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: '{{ __('Yes, delete it!') }}',
                    cancelButtonText: '{{ __('Cancel') }}',
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-' + id).submit();
                    }
                });
            } else {
                if (confirm('{{ __('Are you sure?') }}')) {
                    document.getElementById('delete-form-' + id).submit();
                }
            }
        }
    </script>
@endpush
