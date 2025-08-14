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
                                <i class="fa-solid fa-user-group text-primary me-2"></i>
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
                                <i class="fa-solid fa-user-tie text-primary me-2"></i>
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


            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card rounded-4 custom-card bg-light text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                            <h5 class="mb-0">
                                <i class="fa-solid fa-user-shield text-primary me-2"></i>
                                {{ __('dashboard.Number of students') }}
                            </h5>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('students.index') }}" class="btn btn-success">
                                    {{ __('dashboard.Show') }}
                                </a>
                            <h2 class="fw-bold mb-0">{{ $studentCount }}</h2>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card rounded-4 custom-card bg-light text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                            <h5 class="mb-0">
                                <i class="fa-solid fa-user-shield text-primary me-2"></i>
                                {{ __('dashboard.Number of parents') }}
                            </h5>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('parents.index') }}" class="btn btn-success">
                                    {{ __('dashboard.Show') }}
                                </a>
                            <h2 class="fw-bold mb-0">{{ $guardianCount }}</h2>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
