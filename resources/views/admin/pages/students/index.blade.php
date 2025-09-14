@extends('admin.layouts.app')

@section('student_active', 'active')

@section('content')
    <!-- Create Post Form -->

    @if (session()->has('Add'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('Add') }} </strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- General Error Message --}}
    @if (session()->has('Error'))
        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('Error') }} </strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="close">
                <span aria-hidden="true">&times;</span>
            </button>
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
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center"><span class="text-muted fw-light"></span>
                {{ __('dashboard.Students') }}</h4>

            <!-- Basic Bootstrap Table -->
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <!-- Left: Search -->
                        <form method="GET" action="{{ route('students.index') }}" id="searchForm" class="d-flex"
                            style="gap: 10px;">
                            <input type="text" name="search" id="searchInput" class="form-control bg-light text-dark"
                                placeholder="{{ __('dashboard.Search by Students Name') }}" value="{{ request('search') }}"
                                style="width: 250px;">
                        </form>

                        <!-- Right: Buttons -->
                        <div class="d-flex" style="gap: 10px;">
                            <a href="{{ route('students.waiting') }}"
                                class="btn btn-outline-warning d-flex align-items-center gap-1">
                                <i class="fa fa-clock"></i>
                                {{ __('dashboard.Students Waiting') }}
                            </a>
                            <a href="{{ route('students.rejected') }}"
                                class="btn btn-outline-danger d-flex align-items-center gap-1">
                                <i class="fa fa-times-circle"></i>
                                {{ __('dashboard.Rejected Students') }}
                            </a>
                        </div>
                    </div>



                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">

                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>{{ __('dashboard.Name') }}</th>
                                    <th>{{ __('dashboard.Phone') }}</th>
                                    <th>{{ __('dashboard.Email') }}</th>
                                    <th>{{ __('dashboard.Country') }}</th>
                                    <th>{{ __('dashboard.Governorate') }}</th>
                                    <th>{{ __('dashboard.Grade') }}</th>
                                    <th>{{ __('dashboard.Section') }}</th>
                                    <th>{{ __('dashboard.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($students as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->country->name ?? '-' }}</td>
                                        <td>{{ $item->governorate->name ?? '-' }}</td>
                                        <td>{{ $item->grade->name ?? '-' }}</td>
                                        <td>{{ $item->section->name ?? '-' }}</td>

                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('students.edit', $item->id) }}"
                                                    class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <button type="button" onclick="deleteId({{ $item->id }})"
                                                    class="btn btn-outline-danger btn-sm">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>
                                            </div>
                                        </td>

                                    </tr>

                                @empty
                                    <tr>
                                        <th colspan="6" class="text-danger text-center">
                                            {{ __('menu.You dont have any data') }}</th>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                    <a href="{{ route('admin.home.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                </div>
                <div class="d-flex justify-content-center">
                    {{ $students->links('pagination::bootstrap-4') }}
                </div><br>
            </div>
        </div>
    </div>
@endsection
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
                form.action = "{{ route('students.delete', '') }}/" + id;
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
    $('.modal-effect').on('click', function(e) {
        e.preventDefault();
        $($(this).attr('href')).modal('show');
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById("searchInput");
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
