@extends('admin.layouts.app')

@section('subscription_open','open')
@section('subscription_active_term','active')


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
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 3000);
    </script>

    <br>



    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center"><span class="text-muted fw-light"></span>
                {{ __('dashboard.Term subscriptions') }}</h4>

            <!-- Basic Bootstrap Table -->
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-center align-items-center mb-3">

                        <!-- Right: Buttons -->
                        <div class="d-flex" style="gap: 10px;">
                            <a href="{{ route('subscriptions.waiting') }}"
                                class="btn btn-outline-warning d-flex align-items-center gap-1">
                                <i class="fa fa-clock"></i>
                                {{ __('dashboard.Subscriptions Waiting') }}
                            </a>
                            <a href="{{ route('subscriptions.rejected') }}"
                                class="btn btn-outline-danger d-flex align-items-center gap-1">
                                <i class="fa fa-times-circle"></i>
                                {{ __('dashboard.Rejected Subscriptions') }}
                            </a>
                        </div>
                    </div>



                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('dashboard.User Name') }}</th>
                                    <th>{{ __('dashboard.User Email') }}</th>
                                    <th>{{ __('dashboard.Package') }}</th>
                                    <th>{{ __('dashboard.Semester') }}</th>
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
                                        <td>{{ $subscription->semester ?? '-' }}</td>
                                        <td>{{ $subscription->start_date ? $subscription->start_date->format('Y-m-d') : '-' }}
                                        </td>
                                        <td>{{ $subscription->end_date ? $subscription->end_date->format('Y-m-d') : '-' }}
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);"
                                                onclick="confirmDelete('{{ route('subscriptions.delete', $subscription->id) }}')">
                                                <i class="fas fa-trash text-danger"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">{{ __('dashboard.No subscriptions') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{ $subscriptions->links() }}
                    </div>
                    <a href="{{ route('admin.home.index') }}"
                        class="btn btn-secondary mt-3">{{ __('dashboard.Back') }}</a>
                </div>
            </div>
        </div>
    </div>

@endsection
<script>
    function confirmDelete(url) {
        if (confirm('{{ __('menu.Are you sure you want to delete this item?') }}')) {
            window.location.href = url;
        }
    }
</script>
