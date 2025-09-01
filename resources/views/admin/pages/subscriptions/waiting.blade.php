@extends('admin.layouts.app')
@section('subscription_active_waiting', 'active')
@section('subscription_open', 'open')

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
            <h4 class="fw-bold py-3 mb-4 text-center text-warning"><span class="text-muted fw-light"></span>
                {{ __('dashboard.Subscriptions Waiting') }}</h4>
            <!-- Basic Bootstrap Table -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">

                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>{{ __('dashboard.User Name') }}</th>
                                    <th>{{ __('dashboard.User Email') }}</th>
                                    <th>{{ __('dashboard.Package') }}</th>
                                    <th>{{ __('dashboard.Month') }}</th>
                                    <th>{{ __('dashboard.Semester') }}</th>
                                    <th>{{ __('dashboard.Lesson') }}</th>
                                    <th>{{ __('dashboard.Start Date') }}</th>
                                    <th>{{ __('dashboard.End Date') }}</th>
                                    <th>{{ __('dashboard.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($subscriptions as $subscription)
                                    <tr>
                                        <td>{{ $subscription->id }}</td>
                                        <td>{{ $subscription->user->name ?? 'غير موجود' }}</td>
                                        <td>{{ $subscription->user->email ?? 'غير موجود' }}</td>
                                        <td>{{ $subscription->package->name ?? 'غير محددة' }}</td>
                                        <td>{{ $subscription->month ?? '-' }}</td>
                                        <td>{{ $subscription->semester ?? '-' }}</td>
                                        <td>{{ $subscription->lesson->title ?? '-' }}</td>
                                        <td>{{ $subscription->start_date ? $subscription->start_date->format('Y-m-d') : '-' }}
                                        </td>
                                        <td>{{ $subscription->end_date ? $subscription->end_date->format('Y-m-d') : '-' }}
                                        </td>

                                        <td>
                                            <form action="{{ route('subscriptions.changeStatus', $subscription->id) }}"
                                                method="POST"
                                                class="d-flex align-items-center justify-content-center gap-3"
                                                style="gap: 10px">
                                                @csrf
                                                @method('PUT')
                                                <select name="status"
                                                    class="form-select form-select-sm bg-white text-dark border-primary rounded-3 text-center"
                                                    style="width: 150px;">
                                                    @foreach (\App\Enums\SubScriptionEnum::getAvailable() as $status)
                                                        <option value="{{ $status }}"
                                                            {{ $subscription->status == $status ? 'selected' : '' }}>
                                                            {{ \App\Enums\SubScriptionEnum::getLabel($status) }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                                <button class="btn btn-sm btn-outline-primary px-3 rounded-pill">
                                                    <i class="fas fa-sync-alt me-1"></i> {{ __('dashboard.Update') }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <th colspan="11" class="text-danger text-center">
                                            {{ __('dashboard.You dont have any data') }}</th>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center">
                        {{ $subscriptions->links('pagination::bootstrap-4') }}
                    </div>
                    {{-- <a href="{{ route('subscriptions.index') }}"
                        class="btn btn-secondary mt-3">{{ __('dashboard.Back') }}</a> --}}
                </div>
            </div>
        </div>
    </div>

@endsection
