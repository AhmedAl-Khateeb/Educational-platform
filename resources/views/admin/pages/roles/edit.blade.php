@extends('Admin.layouts.app')
@section('title', __('Edit Role'))

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="col">
                <div class="card">


                    <div class="breadcrumb-header text-center">
                        <h4 class="content-title mb-0 text-white">{{ __('dashboard.Roles') }} {{ $role->id }}</h4>
                    </div>
                    <div class="col-12 col-xl-10 mx-auto">
                        <form method="post" action="{{ route('admin.pages.roles.update', ['id' => $role->id]) }}">
                            @csrf
                            @method('PUT')

                            <!-- Role Name -->
                            <div class="card shadow-sm rounded-3 border-0">
                                <div class="card-body">
                                    <h5 class="fw-bold text-primary mb-3">
                                        <i class="fas fa-user-tag me-2"></i> {{ __('dashboard.Role Name') }}
                                    </h5>
                                    <input type="text" name="name" class="form-control rounded-pill shadow-sm"
                                        value="{{ old('name', $role->name) }}"
                                        placeholder="{{ __('dashboard.Enter role name') }}" required>
                                    @error('name')
                                        <div class="alert alert-danger mt-2 text-center">
                                            <i class="fas fa-exclamation-triangle me-2"></i> {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Permissions -->
                            <div class="card shadow-sm rounded-3 border-0 mt-4">
                                <div class="card-body">
                                    <h5 class="fw-bold text-primary mb-3">
                                        <i class="fas fa-shield-alt me-2"></i> {{ __('dashboard.Assign Permissions') }}
                                        {{-- <i class="fas fa-shield-alt me-2"></i> تحديد الصلاحيات --}}
                                    </h5>

                                    <!-- Select All -->
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <input type="checkbox" id="check-all" class="form-check-input"
                                            style="transform: scale(1.3); cursor: pointer;"
                                            {{ $permissionNum == count($permissions) ? 'checked' : '' }}>
                                        <label for="check-all"
                                            class="form-check-label fw-bold text-danger">{{ __('dashboard.Select All') }}</label>
                                    </div>

                                    <!-- Permissions Accordion -->
                                    <div class="accordion" id="permissionsAccordion">
                                        @php
                                            $groupedPermissions = $permissions->groupBy(function ($perm) {
                                                return explode('-', $perm->name)[0];
                                            });
                                        @endphp

                                        @foreach ($groupedPermissions as $group => $perms)
                                            <div class="accordion-item border-0 mb-2 shadow-sm">
                                                <h2 class="accordion-header" id="heading-{{ $group }}">
                                                    <button class="accordion-button bg-light text-dark fw-bold shadow-none"
                                                        type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#collapse-{{ $group }}" aria-expanded="true"
                                                        aria-controls="collapse-{{ $group }}">
                                                        <i class="fas fa-folder me-2 text-primary"></i>
                                                        {{ __('dashboard.Manage') }} {{ __('dashboard.' . $group) }}
                                                    </button>
                                                </h2>
                                                <div id="collapse-{{ $group }}"
                                                    class="accordion-collapse collapse show"
                                                    aria-labelledby="heading-{{ $group }}"
                                                    data-bs-parent="#permissionsAccordion">
                                                    <div class="accordion-body">
                                                        <div class="row">
                                                            @foreach ($perms as $permission)
                                                                <div class="col-md-4 col-sm-6 mb-2">
                                                                    <div
                                                                        class="form-check bg-white p-2 rounded shadow-sm border">
                                                                        <input type="checkbox"
                                                                            class="form-check-input permission-checkbox"
                                                                            name="permission_name[]"
                                                                            value="{{ $permission->name }}"
                                                                            {{ in_array($permission->id, $ids) ? 'checked' : '' }}>
                                                                        <label class="form-check-label text-dark ms-2">
                                                                            {{ ucfirst(str_replace('-', ' ', __($permission->name))) }}
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Save Button -->
                            <button type="submit" class="btn btn-primary mt-4 w-100 shadow-sm rounded-pill">
                                <i class="fas fa-save me-2"></i> {{ __('dashboard.Update') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('admin.pages.roles.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkAll = document.getElementById('check-all');
            const checkboxes = document.querySelectorAll('.permission-checkbox');
            checkAll.addEventListener('change', function() {
                checkboxes.forEach(cb => {
                    cb.checked = this.checked;
                });
            });
            checkboxes.forEach(cb => {
                cb.addEventListener('change', function() {
                    checkAll.checked = Array.from(checkboxes).every(c => c.checked);
                });
            });
        });
    </script>
@endpush
