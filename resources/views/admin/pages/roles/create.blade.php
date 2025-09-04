@extends('admin.layouts.app')
@section('title', __('Add Role'))
@section('permission_active', 'active')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="col">
                <div class="card">


                    <form method="post" action="{{ route('admin.pages.roles.store') }}">
                        @csrf
                        <!-- Card for Role Name -->
                        <div class="card shadow-sm rounded-3 border-0">
                            <div class="card-body">
                                <h5 class="fw-bold text-primary mb-3">
                                    <i class="fas fa-user-tag me-2"></i> {{ __('dashboard.Role Name') }}
                                </h5>
                                <input type="text" name="name" class="form-control rounded-pill shadow-sm"
                                    placeholder="{{ __('dashboard.Enter Role Name') }}">
                                @error('name')
                                    <div class="alert alert-danger mt-2 fw-bold fs-6 text-center">
                                        <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                    </div>
                                @enderror

                            </div>
                        </div>
                        <!-- Permissions Section -->
                        <div class="card shadow-sm rounded-3 border-0 mt-4">
                            <div class="card-body">
                                <h5 class="fw-bold text-primary mb-3">
                                    <i class="fas fa-shield-alt me-2"></i> {{ __('dashboard.Assign Permissions') }}
                                </h5>

                                <!-- Select All Checkbox -->
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <input type="checkbox" id="check" class="form-check-input"
                                        style="transform: scale(1.3); cursor: pointer;">
                                    <label for="check"
                                        class="form-check-label fw-bold text-danger">{{ __('dashboard.Select All') }}</label>
                                </div>

                                <!-- Permissions Grid in Accordion -->
                                <div class="accordion" id="permissionsAccordion">
                                    @php
                                        $groupedPermissions = $permissions->groupBy(function ($perm) {
                                            return explode('-', $perm->name)[0]; // Group by first part before "-"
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
                                                    {{ __('Manage') }} {{ __(ucfirst($group)) }}
                                                </button>
                                            </h2>
                                            <div id="collapse-{{ $group }}" class="accordion-collapse collapse show"
                                                aria-labelledby="heading-{{ $group }}"
                                                data-bs-parent="#permissionsAccordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        @foreach ($perms as $permission)
                                                            <div class="col-md-4 col-sm-6 mb-2">
                                                                <div
                                                                    class="form-check bg-white p-2 rounded shadow-sm border">
                                                                    <input type="checkbox" class="form-check-input checkbox"
                                                                        name="permission_name[]"
                                                                        value="{{ $permission->name }}">
                                                                    <label class="form-check-label text-dark ms-2">
                                                                        {{ __(ucfirst(str_replace('-', ' ', __($permission->name)))) }}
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
                            <i class="fas fa-save me-2"></i> {{ __('dashboard.Save') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <a href="{{ route('admin.pages.roles.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
@endsection

@push('scripts')
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            const checkAll = document.getElementById('check');
            const checkboxes = document.querySelectorAll('.checkbox');

            // عندما يتغير Select All
            checkAll.addEventListener('change', function() {
                checkboxes.forEach(cb => cb.checked = this.checked);
            });

            // عندما يتغير أي checkbox فردي
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    checkAll.checked = [...checkboxes].every(cb => cb.checked);
                });
            });

            // ضبط الحالة الابتدائية ل Select All بناءً على كل checkboxes
            checkAll.checked = [...checkboxes].length > 0 && [...checkboxes].every(cb => cb.checked);
        });
    </script>
@endpush
