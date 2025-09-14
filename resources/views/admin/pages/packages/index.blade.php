@extends('admin.layouts.app')
@section('packages_active', 'active')
@section('title', __('dashboard.Packages'))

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

            <h4 class="content-title mb-0 text-center mb-3">{{ __('dashboard.Packages') }}</h4>
            <div class="d-flex justify-content-end align-items-center mb-4">

                <div class="d-flex" style="gap: 10px;">
                    <a class="btn btn-success" href="{{ route('package.create') }}">{{ __('dashboard.Add Package+') }}</a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('dashboard.Name') }}</th>
                                    <th>{{ __('dashboard.Price') }}</th>
                                    <th>{{ __('dashboard.Duration') }}</th>
                                    {{-- <th>{{ __('dashboard.Grade') }}</th>
                                    <th>{{ __('dashboard.Section') }}</th> --}}
                                    <th>{{ __('dashboard.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($packages as $package)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $package->getTranslation('name', app()->getLocale()) }}</td>
                                        <td>{{ number_format($package->price, 0) }}</td>
                                        <td>{{ \App\Enums\PackagesTypeEnum::getLabel($package->duration) }}</td>
                                        {{-- <td>{{ $package->grade->name ?? '-'}}</td>
                                        <td>{{ $package->section->name ?? '-' }}</td> --}}
                                        <td>
                                            <a href="{{ route('package.edit', $package->id) }}" class="text-color mx-1">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="javascript:void(0);"
                                                onclick="confirmDelete('{{ route('package.delete', $package->id) }}')">
                                                <i class="fas fa-trash text-danger"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $packages->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ route('admin.home.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection

<script>
    function confirmDelete(url) {
        if (confirm('{{ __('dashboard.Are you sure you want to delete this item?') }}')) {
            window.location.href = url;
        }
    }
</script>
