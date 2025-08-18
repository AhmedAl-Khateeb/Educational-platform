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

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="content-title mb-0 text-white">{{ __('dashboard.Packages') }}</h4>

        <div class="d-flex" style="gap: 10px;">
            <input type="text" id="packageSearch" class="form-control bg-dark text-white"
                placeholder="Search by Package Name" style="width: 250px">
            <a class="btn btn-success" href="{{ route('Packages.create') }}">{{ __('dashboard.Add Package+') }}</a>
        </div>
    </div>

    <div class="table_wrapper">
        <div class="table-responsive text-white">
            <table class="table table-striped text-white">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('dashboard.Name') }}</th>
                        <th>{{ __('dashboard.Price') }}</th>
                        <th>{{ __('dashboard.Currency') }}</th>
                        <th>{{ __('dashboard.Duration') }}</th>
                        <th>{{ __('dashboard.Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($packages as $package)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $package->getTranslation('name', app()->getLocale()) }}</td>
                            <td>{{ number_format($package->price, 0) }}</td>
                            <td>{{ $package->currency }}</td>
                            <td>{{ \Modules\Store\Enum\DurationPackagesEnum::getLabel($package->duration_type) }}</td>
                            <td>
                                <a href="{{ route('Packages.edit', $package->id) }}" class="text-color mx-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="javascript:void(0);"
                                    onclick="confirmDelete('{{ route('Packages.delete', $package->id) }}')">
                                    <i class="fas fa-trash text-danger"></i>
                                </a>
                                <a href="{{ route('Packages.show', $package->id) }}" class="text-success mx-1">
                                    <i class="fas fa-eye"></i>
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
    </div>
@endsection
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById("packageSearch");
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
<script>
    function confirmDelete(url) {
        if (confirm('{{ __('dashboard.Are you sure you want to delete this item?') }}')) {
            window.location.href = url;
        }
    }
</script>
