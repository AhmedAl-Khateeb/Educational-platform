@extends('admin.layouts.app')
@section('dashboard_active', 'active')

@section('content')
    @can('home')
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

                <!-- First Middle -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card rounded-4 custom-card bg-light text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-user-graduate text-primary me-2"></i>
                                    {{ __('dashboard.Number of First Middle Student') }}
                                </h5>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <h2 class="fw-bold mb-0">{{ $firstMiddel }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Second Middle -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card rounded-4 custom-card bg-light text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-chalkboard text-warning me-2"></i>
                                    {{ __('dashboard.Number of Second Middle Student') }}
                                </h5>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <h2 class="fw-bold mb-0">{{ $secodeMiddel }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Third Middle -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card rounded-4 custom-card bg-light text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-user-tie text-success me-2"></i>
                                    {{ __('dashboard.Number of Third Middle Student') }}
                                </h5>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <h2 class="fw-bold mb-0">{{ $thirdMiddel }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- First High -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card rounded-4 custom-card bg-light text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-graduation-cap text-primary me-2"></i>
                                    {{ __('dashboard.Number of First High Student') }}
                                </h5>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <h2 class="fw-bold mb-0">{{ $firstHigh }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Second High -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card rounded-4 custom-card bg-light text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-chalkboard-user text-warning me-2"></i>
                                    {{ __('dashboard.Number of Second High Student') }}
                                </h5>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <h2 class="fw-bold mb-0">{{ $secodeHigh }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Third High -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card rounded-4 custom-card bg-light text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-user-astronaut text-success me-2"></i>
                                    {{ __('dashboard.Number of Third High Student') }}
                                </h5>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <h2 class="fw-bold mb-0">{{ $thirdHigh }}</h2>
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

                {{-- Courses --}}
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card rounded-4 custom-card bg-light text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-book-open text-primary me-2"></i>
                                    {{ __('dashboard.Number of Courses') }}
                                </h5>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('course.index') }}" class="btn btn-success">
                                    {{ __('dashboard.Show') }}
                                </a>
                                <h2 class="fw-bold mb-0">{{ $coursesCount }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Lessons --}}
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card rounded-4 custom-card bg-light text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-chalkboard-user text-primary me-2"></i>
                                    {{ __('dashboard.Number of Lessons') }}
                                </h5>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('lesson.index') }}" class="btn btn-success">
                                    {{ __('dashboard.Show') }}
                                </a>
                                <h2 class="fw-bold mb-0">{{ $lessonsCount }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- subscription_sections --}}
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card rounded-4 custom-card bg-light text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-layer-group text-info me-2"></i>
                                    {{ __('dashboard.Number of Subscription Sections') }}
                                </h5>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('subscriptions.section') }}" class="btn btn-success">
                                    {{ __('dashboard.Show') }}
                                </a>
                                <h2 class="fw-bold mb-0">{{ $subscription_sections }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- subscription_monthly --}}
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card rounded-4 custom-card bg-light text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-calendar-alt text-warning me-2"></i>
                                    {{ __('dashboard.Number of Subscription Monthly') }}
                                </h5>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('subscriptions.monthly') }}" class="btn btn-success">
                                    {{ __('dashboard.Show') }}
                                </a>
                                <h2 class="fw-bold mb-0">{{ $subscription_monthly }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- subscription_term --}}
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card rounded-4 custom-card bg-light text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-calendar-alt text-warning me-2"></i>
                                    {{ __('dashboard.Number of Subscription Term') }}
                                </h5>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('subscriptions.term') }}" class="btn btn-success">
                                    {{ __('dashboard.Show') }}
                                </a>
                                <h2 class="fw-bold mb-0">{{ $subscription_term }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- subscriptionWaitingCount --}}
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card rounded-4 custom-card bg-light text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-clock text-warning me-2"></i>
                                    {{ __('dashboard.Number of Subscription Waiting') }}
                                </h5>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('subscriptions.waiting') }}" class="btn btn-success">
                                    {{ __('dashboard.Show') }}
                                </a>
                                <h2 class="fw-bold mb-0">{{ $subscriptionWaitingCount }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- subscriptionRejectedCount --}}
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card rounded-4 custom-card bg-light text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-ban text-danger me-2"></i>
                                    {{ __('dashboard.Number of Subscription Rejected') }}
                                </h5>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('subscriptions.rejected') }}" class="btn btn-success">
                                    {{ __('dashboard.Show') }}
                                </a>
                                <h2 class="fw-bold mb-0">{{ $subscriptionRejectedCount }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-6 mb-4">
                <div class="card p-3">
                    <h5 class="text-center mb-3">نسبة الطلاب في الصفوف الإعدادية</h5>
                    <canvas id="preparatoryChart"></canvas>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card p-3">
                    <h5 class="text-center mb-3">نسبة الطلاب في الصفوف الثانوية</h5>
                    <canvas id="secondaryChart"></canvas>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card p-3">
                    <h5 class="text-center mb-3">عدد الاشتراكات لكل باقة</h5>
                    <div class="chart-wrapper" style="position: relative; width: 100%; aspect-ratio: 1/1;">
                        <canvas id="subscriptionsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // بيانات الطلاب
            const preparatoryLabels = @json(array_keys($studentsPerSectionPreparatory));
            const preparatoryData = @json(array_values($studentsPerSectionPreparatory));

            const secondaryLabels = @json(array_keys($studentsPerSectionSecondary));
            const secondaryData = @json(array_values($studentsPerSectionSecondary));

            // رسم بياني للصفوف الإعدادية
            new Chart(document.getElementById('preparatoryChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: preparatoryLabels,
                    datasets: [{
                        data: preparatoryData,
                        backgroundColor: ['#007bff', '#28a745', '#ffc107']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // رسم بياني للصفوف الثانوية
            new Chart(document.getElementById('secondaryChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: secondaryLabels,
                    datasets: [{
                        data: secondaryData,
                        backgroundColor: ['#dc3545', '#17a2b8', '#6f42c1']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // بيانات الاشتراكات
            const subscriptionsLabels = @json(array_keys($subscriptionsCount));
            const subscriptionsData = @json(array_values($subscriptionsCount));

            const ctxSubscriptions = document.getElementById('subscriptionsChart').getContext('2d');
            new Chart(ctxSubscriptions, {
                type: 'bar',
                data: {
                    labels: subscriptionsLabels,
                    datasets: [{
                        label: 'عدد الاشتراكات',
                        data: subscriptionsData,
                        backgroundColor: ['#ffc107', '#17a2b8', '#6f42c1']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true
                }
            });
        </script>
    @endcan
@endsection
