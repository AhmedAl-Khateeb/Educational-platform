@extends('Admin.layouts.app')
@section('title', __('Notifications'))
@section('notifications_active', 'active')
@section('content')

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
                                <th>#</th>
                                <th>{{ __('dashboard.Message') }}</th>
                                <th>{{ __('dashboard.Created_at') }}</th>
                                <th>{{ __('dashboard.Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($notifications as $notification)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    {{-- <td>{{ $notification->data['message'] ?? __('No message') }}</td> --}}

                                    <td>
                                        {{ $notification->data['message'] ?? '—' }}
                                        <br>
                                        @php
                                            $type = '';
                                            if (!empty($notification->data['subscription_id'])) {
                                                $type = '<i class="fas fa-globe-americas text-primary"></i> اشتراك';
                                            } elseif (!empty($notification->data['product_id'])) {
                                                $type = '<i class="fas fa-box-open text-success"></i> منتج';
                                            } elseif (!empty($notification->data['order_id'])) {
                                                $type = '<i class="fas fa-shopping-cart text-warning"></i> طلب';
                                            } else {
                                                $type = '<i class="fas fa-bell text-muted"></i> عام';
                                            }
                                        @endphp
                                        <span class="badge bg-light text-dark">{!! $type !!}</span>
                                    </td>


                                    <td>{{ $notification->created_at->diffForHumans() }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-danger delete-notification-btn"
                                            data-id="{{ $notification->id }}">
                                            <i class="far fa-trash-alt"></i>
                                        </button>
                                        @if (isset($notification->data['url']))
                                            <a href="{{ $notification->data['url'] }}?notification_id={{ $notification->id }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="far fa-eye"></i> {{ __('Open') }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">{{ __('No notifications found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div>{!! $notifications->links('pagination::bootstrap-5') !!}</div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
    
@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll('.delete-notification-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    Swal.fire({
                        title: '{{ __('Are you sure?') }}',
                        text: '{{ __('Do you want to delete this item') }}',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: '{{ __('Yes, delete it!') }}',
                        cancelButtonText: '{{ __('Cancel') }}',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.createElement('form');
                            form.action =
                                '{{ route('Admin.notifications.delete', ':id') }}'.replace(
                                    ':id', id);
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
                });
            });
        });
    </script>
@endpush
