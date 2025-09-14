<style>
    .dropdown-menu {
        max-height: 450px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .dropdown-menu .list-group-item p {
        white-space: normal !important;
        word-wrap: break-word !important;
    }
</style>
<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
    id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
            <i class="bx bx-menu bx-sm"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
        <!-- Search -->
        <div class="navbar-nav align-items-center">
            <div class="nav-item d-flex align-items-center">

            </div>
        </div>
        <!-- /Search -->

        <ul class="navbar-nav flex-row align-items-center ms-auto">

            <li class="nav-item dropdown me-3">
                <button class="btn bg-transparent border-0 text-dark" data-bs-toggle="dropdown" aria-expanded="false"
                    aria-label="Language Menu">
                    <i class="bi bi-globe fs-5" title="{{ __('dashboard.Languages') }}"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item d-flex align-items-center"
                            href="{{ LaravelLocalization::getLocalizedURL('en') }}">
                            <img src="{{ asset('assets/img/flags/us_flag.jpg') }}" alt="English" width="20"
                                class="me-2">
                            {{ __('dashboard.English') }}
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center"
                            href="{{ LaravelLocalization::getLocalizedURL('ar') }}">
                            <img src="{{ asset('assets/img/flags/egypt_flag.jpg') }}" alt="Arabic" width="20"
                                class="me-2">
                            {{ __('dashboard.Arabic') }}
                        </a>
                    </li>
                </ul>
            </li>

            {{-- الإشعارات --}}
            <li class="nav-item dropdown me-4">
                @if (Auth::check()) {{-- تأكد أن المستخدم مسجل الدخول --}}
                    <a href="javascript:;"
                        class="dropdown-toggle position-relative d-flex align-items-center notificationsIcon"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell fs-5"></i>
                        @if (Auth::user()->unreadNotifications()->count())
                            <span
                                class="badge rounded-pill bg-danger position-absolute top-0 start-100 translate-middle"
                                id="notificationsIconCounter">
                                {{ Auth::user()->unreadNotifications()->count() }}
                            </span>
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-{{ in_array(App::getLocale(), ['en', 'ar']) ? 'end' : 'start' }} shadow-lg"
                        style="width: 380px; max-height: 450px; overflow-y: auto; border-radius: 8px;">
                        <div class="dropdown-header bg-primary text-white text-center py-2">
                            <strong>{{ __('Notifications') }}</strong>
                        </div>
                        <div class="list-group" id="notificationsModal">
                            @forelse(auth()->user()->notifications()->orderBy('created_at', 'desc')->take(5)->get() as $notification)
                                @php
                                    $url = $notification->data['url'] ?? '#';
                                    $message = $notification->data['message'] ?? 'رسالة غير متوفرة';
                                @endphp
                                <a href="{{ $url . '?notification_id=' . $notification->id }}"
                                    class="list-group-item list-group-item-action d-flex gap-3 align-items-start mark-as-read"
                                    data-id="{{ $notification->id }}">
                                    <i class="fas fa-user-circle text-primary fs-4"></i>
                                    <div class="w-100">
                                        <div class="d-flex justify-content-between">
                                            <p
                                                class="mb-1 {{ !$notification->read_at ? 'text-dark fw-bold' : 'text-muted' }}">
                                                {{ $message }}
                                            </p>
                                            <small class="text-muted">
                                                {{ $notification->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="text-center text-muted py-3">
                                    {{ __('No new notifications') }}
                                </div>
                            @endforelse
                        </div>

                        @php
                            $notificationsCount = auth()->user()->notifications()->count();
                        @endphp

                        @if ($notificationsCount)
                            <div class="text-center p-2 border-top">
                                <a href="{{ route('Admin.notifications.markAllRead') }}"
                                    class="btn btn-sm btn-outline-primary me-2">{{ __('Read All') }}</a>
                                <a href="{{ route('Admin.notifications') }}"
                                    class="btn btn-sm btn-primary">{{ __('Index All') }}</a>
                            </div>
                        @endif
                    </div>
                @endif
            </li>




            <!-- Place this tag where you want the button to render. -->
            <li class="nav-item lh-1 me-3">

            </li>

            <!-- User -->
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                        @if (Auth::check() && Auth::user()->image)
                            <img src="{{ asset('storage/' . Auth::user()->image) }}" alt="Admin"
                                class="rounded-circle" width="40" height="40">
                        @else
                            <i class="bx bx-user-circle fs-3"></i>
                        @endif
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <!-- رابط الصفحة الآن -->
                        <a class="dropdown-item" href="{{ route('admin.profile') }}">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-online">
                                        @if (Auth::check() && Auth::user()->image)
                                            <img src="{{ asset('storage/' . Auth::user()->image) }}" alt="Admin"
                                                class="rounded-circle" width="40" height="40">
                                        @else
                                            <i class="bx bx-user-circle fs-3"></i>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    @if (Auth::check())
                                        <span class="fw-semibold d-block">{{ Auth::user()->name }}</span>
                                        <small class="text-muted">{{ Auth::user()->email }}</small>
                                    @else
                                        <span class="fw-semibold d-block">Guest</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </li>

                    <li>
                        <div class="dropdown-divider"></div>
                    </li>

                    <li>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item bg-transparent border-0">
                                <i class="bx bx-power-off me-2"></i>
                                {{ __('dashboard.LogOut') }}
                            </button>
                        </form>
                    </li>
                </ul>
            </li>

            <!--/ User -->
        </ul>
    </div>
</nav>
