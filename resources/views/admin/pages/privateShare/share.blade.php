@extends('admin.layouts.app')
@section('title', __('Add Send Notification'))
@section('privateShare', 'active')
@section('content')
    @if (session()->has('Add'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <strong>{{ session()->get('Add') }}</strong>
        </div>
        <script>
            setTimeout(() => $('.alert').fadeOut('slow'), 3000);
        </script>
    @endif

    <main class="main-wrapper">
        <div class="main-content">

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4 text-white">
                <h2>{{ __('dashboard.Add Send Notification') }}</h2>
                <input type="text" id="UserSearch" class="form-control bg-dark text-white"
                    placeholder="🔍 {{ __('dashboard.Search by name') }}" style="width: 250px;">
            </div>

            <!-- Notification Form -->
            <form method="post" action="{{ route('Admin.send_notifications.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Inputs -->
                <div class="card mb-4">
                    <div class="card-body row text-center">
                        <div class="col-md-6 mb-3 text-center">
                            <label class="form-label text-center">{{ __('dashboard.Title') }}</label>
                            <input type="text" name="title" class="form-control text-center"
                                placeholder="{{ __('dashboard.Enter Title') }}">
                            @error('title')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-center">{{ __('dashboard.Body') }}</label>
                            <input type="text" name="body" class="form-control text-center"
                                placeholder="{{ __('dashboard.Enter Body') }}">
                            @error('body')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- =======================
                 جدول الصف الأول الإعدادي
                 ======================= --}}
                <div class="card mb-4">
                    <div class="card-header bg-dark d-flex justify-content-between align-items-center text-white">
                        <div class="d-flex align-items-center">
                            <label for="select_all_table1"
                                class="form-check-label mb-0 me-2">{{ __('Select All') }}</label>
                            <input type="checkbox" id="select_all_table1" class="form-check-input">
                        </div>
                        <div class="fw-bold">{{ __('الصف الاول الاعدادى') }}</div>
                    </div>
                    <div class="card-body table-responsive text-center">
                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>ID</th>
                                    <th>{{ __('dashboard.Name') }}</th>
                                    <th>{{ __('dashboard.Email') }}</th>
                                    <th>{{ __('dashboard.Phone') }}</th>
                                    <th>{{ __('dashboard.Governorate') }}</th>
                                    <th>{{ __('dashboard.Grade') }}</th>
                                    <th>{{ __('dashboard.Section') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                    <tr>
                                        <td><input type="checkbox" name="users[]" class="form-check-input user-checkbox-1"
                                                value="{{ $user->id }}"></td>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->phone }}</td>
                                        <td>{{ $user->governorate->name ?? __('N/A') }}</td>
                                        <td>{{ $user->grade->name ?? __('N/A') }}</td>
                                        <td>{{ $user->section->name ?? __('N/A') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8">{{ __('menu.There are no users') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $users->links('pagination::bootstrap-4') }}
                    </div>
                </div>

                {{-- =======================
                 جدول الصف الثاني الإعدادي
                 ======================= --}}
                <div class="card mb-4">
                    <div class="card-header bg-dark d-flex justify-content-between align-items-center text-white">
                        <div class="d-flex align-items-center">
                            <label for="select_all_table2"
                                class="form-check-label mb-0 me-2">{{ __('Select All') }}</label>
                            <input type="checkbox" id="select_all_table2" class="form-check-input">
                        </div>
                        <div class="fw-bold">{{ __('الصف الثاني الاعدادى') }}</div>
                    </div>
                    <div class="card-body table-responsive text-center">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>ID</th>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Email') }}</th>
                                    <th>{{ __('Phone') }}</th>
                                    <th>{{ __('Governorate') }}</th>
                                    <th>{{ __('Grade') }}</th>
                                    <th>{{ __('Section') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($usersSecond as $user)
                                    <tr>
                                        <td><input type="checkbox" name="users[]" class="form-check-input user-checkbox-2"
                                                value="{{ $user->id }}"></td>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->phone }}</td>
                                        <td>{{ $user->governorate->name ?? __('N/A') }}</td>
                                        <td>{{ $user->grade->name ?? __('N/A') }}</td>
                                        <td>{{ $user->section->name ?? __('N/A') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8">{{ __('لا يوجد طلاب') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $usersSecond->links('pagination::bootstrap-4') }}
                    </div>
                </div>

                {{-- =======================
                 جدول الصف الثالث الإعدادي
                 ======================= --}}
                <div class="card mb-4">
                    <div class="card-header bg-dark d-flex justify-content-between align-items-center text-white">
                        <div class="d-flex align-items-center">
                            <label for="select_all_table3"
                                class="form-check-label mb-0 me-2">{{ __('Select All') }}</label>
                            <input type="checkbox" id="select_all_table3" class="form-check-input">
                        </div>
                        <div class="fw-bold">{{ __('الصف الثالث الاعدادى') }}</div>
                    </div>
                    <div class="card-body table-responsive text-center">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>ID</th>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Email') }}</th>
                                    <th>{{ __('Phone') }}</th>
                                    <th>{{ __('Governorate') }}</th>
                                    <th>{{ __('Grade') }}</th>
                                    <th>{{ __('Section') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($usersThird as $user)
                                    <tr>
                                        <td><input type="checkbox" name="users[]" class="form-check-input user-checkbox-3"
                                                value="{{ $user->id }}"></td>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->phone }}</td>
                                        <td>{{ $user->governorate->name ?? __('N/A') }}</td>
                                        <td>{{ $user->grade->name ?? __('N/A') }}</td>
                                        <td>{{ $user->section->name ?? __('N/A') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8">{{ __('لا يوجد طلاب') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $usersThird->links('pagination::bootstrap-4') }}
                    </div>
                </div>

                {{-- =======================
                 جدول الصف الأول الثانوي
                 ======================= --}}
                <div class="card mb-4">
                    <div class="card-header bg-dark d-flex justify-content-between align-items-center text-white">
                        <div class="d-flex align-items-center">
                            <label for="select_all_table4"
                                class="form-check-label mb-0 me-2">{{ __('Select All') }}</label>
                            <input type="checkbox" id="select_all_table4" class="form-check-input">
                        </div>
                        <div class="fw-bold">{{ __('الصف الاول الثانوي') }}</div>
                    </div>
                    <div class="card-body table-responsive text-center">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>ID</th>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Email') }}</th>
                                    <th>{{ __('Phone') }}</th>
                                    <th>{{ __('Governorate') }}</th>
                                    <th>{{ __('Grade') }}</th>
                                    <th>{{ __('Section') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($usersFirstsecondary as $user)
                                    <tr>
                                        <td><input type="checkbox" name="users[]" class="form-check-input user-checkbox-4"
                                                value="{{ $user->id }}"></td>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->phone }}</td>
                                        <td>{{ $user->governorate->name ?? __('N/A') }}</td>
                                        <td>{{ $user->grade->name ?? __('N/A') }}</td>
                                        <td>{{ $user->section->name ?? __('N/A') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8">{{ __('لا يوجد طلاب') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $usersFirstsecondary->links('pagination::bootstrap-4') }}
                    </div>
                </div>

                {{-- =======================
                 جدول الصف الثاني الثانوي
                 ======================= --}}
                <div class="card mb-4">
                    <div class="card-header bg-dark d-flex justify-content-between align-items-center text-white">
                        <div class="d-flex align-items-center">
                            <label for="select_all_table5"
                                class="form-check-label mb-0 me-2">{{ __('Select All') }}</label>
                            <input type="checkbox" id="select_all_table5" class="form-check-input">
                        </div>
                        <div class="fw-bold">{{ __('الصف الثاني الثانوي') }}</div>
                    </div>
                    <div class="card-body table-responsive text-center">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>ID</th>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Email') }}</th>
                                    <th>{{ __('Phone') }}</th>
                                    <th>{{ __('Governorate') }}</th>
                                    <th>{{ __('Grade') }}</th>
                                    <th>{{ __('Section') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($usersSecondsecondary as $user)
                                    <tr>
                                        <td><input type="checkbox" name="users[]"
                                                class="form-check-input user-checkbox-5" value="{{ $user->id }}">
                                        </td>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->phone }}</td>
                                        <td>{{ $user->governorate->name ?? __('N/A') }}</td>
                                        <td>{{ $user->grade->name ?? __('N/A') }}</td>
                                        <td>{{ $user->section->name ?? __('N/A') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8">{{ __('لا يوجد طلاب') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $usersSecondsecondary->links('pagination::bootstrap-4') }}
                    </div>
                </div>

                {{-- =======================
                 جدول الصف الثالث الثانوي
                 ======================= --}}
                <div class="card mb-4">
                    <div class="card-header bg-dark d-flex justify-content-between align-items-center text-white">
                        <div class="d-flex align-items-center">
                            <label for="select_all_table6"
                                class="form-check-label mb-0 me-2">{{ __('Select All') }}</label>
                            <input type="checkbox" id="select_all_table6" class="form-check-input">
                        </div>
                        <div class="fw-bold">{{ __('الصف الثالث الثانوي') }}</div>
                    </div>
                    <div class="card-body table-responsive text-center">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>ID</th>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Email') }}</th>
                                    <th>{{ __('Phone') }}</th>
                                    <th>{{ __('Governorate') }}</th>
                                    <th>{{ __('Grade') }}</th>
                                    <th>{{ __('Section') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($usersThirdsecondary as $user)
                                    <tr>
                                        <td><input type="checkbox" name="users[]"
                                                class="form-check-input user-checkbox-6" value="{{ $user->id }}">
                                        </td>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->phone }}</td>
                                        <td>{{ $user->governorate->name ?? __('N/A') }}</td>
                                        <td>{{ $user->grade->name ?? __('N/A') }}</td>
                                        <td>{{ $user->section->name ?? __('N/A') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8">{{ __('لا يوجد طلاب') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $usersThirdsecondary->links('pagination::bootstrap-4') }}
                    </div>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-start gap-2">
                    <button type="submit" class="btn btn-success">{{ __('dashboard.Save') }}</button>
                    <a href="{{ route('Admin.send_notifications') }}"
                        class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                </div>
            </form>
        </div>
    </main>

    <!-- Scripts -->
    <script>
        // بحث مباشر
        document.getElementById("UserSearch").addEventListener("keyup", function() {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll("table tbody tr");
            tableRows.forEach(function(row) {
                const nameCell = row.querySelectorAll("td")[2]; // العمود رقم 2 هو الاسم
                const text = nameCell.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? "" : "none";
            });
        });

        // Select All لكل جدول بشكل منفصل
        const tables = [{
                checkboxId: 'select_all_table1',
                userClass: 'user-checkbox-1'
            },
            {
                checkboxId: 'select_all_table2',
                userClass: 'user-checkbox-2'
            },
            {
                checkboxId: 'select_all_table3',
                userClass: 'user-checkbox-3'
            },
            {
                checkboxId: 'select_all_table4',
                userClass: 'user-checkbox-4'
            },
            {
                checkboxId: 'select_all_table5',
                userClass: 'user-checkbox-5'
            },
            {
                checkboxId: 'select_all_table6',
                userClass: 'user-checkbox-6'
            }
        ];

        tables.forEach(table => {
            const checkbox = document.getElementById(table.checkboxId);
            if (checkbox) {
                checkbox.addEventListener('change', function() {
                    const isChecked = this.checked;
                    document.querySelectorAll(`.${table.userClass}`).forEach(cb => cb.checked = isChecked);
                });
            }
        });
    </script>

@endsection
