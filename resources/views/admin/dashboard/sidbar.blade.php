<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="index.html" class="app-brand-link">
<i class="fas fa-graduation-cap fa-2x text-primary"></i> {{-- قبعة التخرج --}}
            <span class="app-brand-text demo menu-text fw-bolder ms-2">{{ __('dashboard.StudyLMS') }}</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item @yield('dashboard_active')">
            <a href="{{ route('admin.home.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">{{ __('dashboard.Dashboard') }}</div>
            </a>
        </li>

        {{--  Country --}}
        <li class="menu-item @yield('country_active')">
            <a href="{{ route('countries.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">{{ __('dashboard.Countries') }}</div>
            </a>
        </li>

        {{--  Students --}}
        <li class="menu-item @yield('student_active')">
            <a href="{{ route('students.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">{{ __('dashboard.Students') }}</div>
            </a>
        </li>

    </ul>
</aside>
