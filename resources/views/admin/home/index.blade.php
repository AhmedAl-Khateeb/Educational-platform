@extends('admin.layouts.app')
@section('dashboard_active', 'active')

@section('content')
    <div class="analytics">
        <div class="row text-center">


            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card rounded-4 custom-card bg-light text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                            <h5 class="mb-0">
                                <i class="fa-solid fa-user-graduate text-success me-2"></i>
                                {{ __('dashboard.Number of active students') }}
                            </h5>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('students.index') }}" class="btn btn-success">
                                {{ __('dashboard.Show') }}
                            </a>
                            <h2 class="fw-bold mb-0">{{ $studentApprovedCount }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card rounded-4 custom-card bg-light text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                            <h5 class="mb-0">
                                <i class="fa-solid fa-hourglass-half text-warning me-2"></i>
                                {{ __('dashboard.Number of students waiting') }}
                            </h5>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('students.waiting') }}" class="btn btn-success">
                                {{ __('dashboard.Show') }}
                            </a>
                            <h2 class="fw-bold mb-0">{{ $studentWaitingCount }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card rounded-4 custom-card bg-light text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                            <h5 class="mb-0">
                                <i class="fa-solid fa-user-times text-danger me-2"></i>
                                {{ __('dashboard.Number of rejected students') }}
                            </h5>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('students.rejected') }}" class="btn btn-success">
                                {{ __('dashboard.Show') }}
                            </a>
                            <h2 class="fw-bold mb-0">{{ $studentRejectedCount }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card rounded-4 custom-card bg-light text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                            <h5 class="mb-0">
                                <i class="fa-solid fa-user-check text-success me-2"></i>
                                {{ __('dashboard.Number of approved parents') }}
                            </h5>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('parents.index') }}" class="btn btn-success">
                                {{ __('dashboard.Show') }}
                            </a>
                            <h2 class="fw-bold mb-0">{{ $guardianApprovedCount }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card rounded-4 custom-card bg-light text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                            <h5 class="mb-0">
                                <i class="fa-solid fa-user-clock text-warning me-2"></i>
                                {{ __('dashboard.Number of waiting parents') }}
                            </h5>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('parents.waiting') }}" class="btn btn-success">
                                {{ __('dashboard.Show') }}
                            </a>
                            <h2 class="fw-bold mb-0">{{ $guardianWaitingCount }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card rounded-4 custom-card bg-light text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                            <h5 class="mb-0">
                                <i class="fa-solid fa-user-xmark text-danger me-2"></i>
                                {{ __('dashboard.Number of rejected parents') }}
                            </h5>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('parents.rejected') }}" class="btn btn-success">
                                {{ __('dashboard.Show') }}
                            </a>
                            <h2 class="fw-bold mb-0">{{ $guardianRejectedCount }}</h2>
                        </div>
                    </div>
                </div>
            </div>




            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card rounded-4 custom-card bg-light text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                            <h5 class="mb-0">
                                <i class="fa-solid fa-flag text-info me-2"></i>
                                {{ __('dashboard.Number of countries') }}
                            </h5>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('countries.index') }}" class="btn btn-success">
                                {{ __('dashboard.Show') }}
                            </a>
                            <h2 class="fw-bold mb-0">{{ $countryCount }}</h2>
                        </div>
                    </div>
                </div>
            </div>


            {{-- Governorates --}}
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card rounded-4 custom-card bg-light text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                            <h5 class="mb-0">
                                <i class="fa-solid fa-map-location-dot text-secondary me-2"></i>
                                {{ __('dashboard.Number of Governorates') }}
                            </h5>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('governorates.index') }}" class="btn btn-success">
                                {{ __('dashboard.Show') }}
                            </a>
                            <h2 class="fw-bold mb-0">{{ $governorateCount }}</h2>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
