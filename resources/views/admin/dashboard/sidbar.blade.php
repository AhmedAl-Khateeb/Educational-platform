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
        {{-- Dashboard --}}
        <li class="menu-item @yield('dashboard_active')">
            <a href="{{ route('admin.home.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home"></i>
                <div data-i18n="Analytics">{{ __('dashboard.Dashboard') }}</div>
            </a>
        </li>

        {{-- Students --}}
        <li class="menu-item @yield('student_active')">
            <a href="{{ route('students.index') }}" class="menu-link">
                <i class="fa-solid fa-user-graduate  me-2"></i>
                <div data-i18n="Analytics">{{ __('dashboard.Students') }}</div>
            </a>
        </li>

        {{-- Parents --}}
        <li class="menu-item @yield('parent_active')">
            <a href="{{ route('parents.index') }}" class="menu-link">
                <i class="fa-solid fa-users me-2"></i>
                <div data-i18n="Analytics">{{ __('dashboard.Parents') }}</div>
            </a>
        </li>

        {{-- Country --}}
        <li class="menu-item @yield('country_active')">
            <a href="{{ route('countries.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-flag"></i>
                <div data-i18n="Analytics">{{ __('dashboard.Countries') }}</div>
            </a>
        </li>

        {{-- Governorate --}}
        <li class="menu-item @yield('governorate_active')">
            <a href="{{ route('governorates.index') }}" class="menu-link">
                <i class="fa-solid fa-map-location-dot text-secondary me-2"></i>
                <div data-i18n="Analytics">{{ __('dashboard.Governorate') }}</div>
            </a>
        </li>

        {{-- Categories --}}
        <li class="menu-item @yield('category_active')">
            <a href="{{ route('categories.index') }}" class="menu-link">
                <i class="fa-solid fa-list text-secondary me-2"></i> {{-- أيقونة قائمة --}}
                <div data-i18n="Analytics">{{ __('dashboard.Categories') }}</div>
            </a>
        </li>

        {{-- Courses --}}
        <li class="menu-item @yield('courses_active')">
            <a href="{{ route('course.index') }}" class="menu-link">
                <i class="fa-solid fa-list text-secondary me-2"></i> {{-- أيقونة قائمة --}}
                <div data-i18n="Analytics">{{ __('dashboard.Courses') }}</div>
            </a>
        </li>

        {{-- Notifications --}}
        <li class="menu-item @yield('notifications_active')">
            <a href="{{ route('Admin.notifications') }}" class="menu-link">
                <i class="fa-solid fa-bell text-secondary me-2"></i> {{-- أيقونة جرس --}}
                <div data-i18n="Analytics">{{ __('dashboard.Notifications') }}</div>
            </a>
        </li>


        {{-- About Us --}}
        <li class="menu-item @yield('about_active')">
            <a href="{{ route('about_us.edit') }}" class="menu-link">
                <i class="fa-solid fa-info-circle text-secondary me-2"></i>
                <div data-i18n="Analytics">{{ __('dashboard.About Us') }}</div>
            </a>
        </li>

        {{-- Privacy Policy --}}
        <li class="menu-item @yield('privacy_active')">
            <a href="{{ route('privacy_policies.edit') }}" class="menu-link">
                <i class="fa-solid fa-user-secret text-secondary me-2"></i>
                <div data-i18n="Analytics">{{ __('dashboard.Privacy Policy') }}</div>
            </a>
        </li>

        {{-- Terms And Conditions --}}
        <li class="menu-item @yield('terms_active')">
            <a href="{{ route('terms_and_conditions.edit') }}" class="menu-link">
                <i class="fa-solid fa-file-contract text-secondary me-2"></i>
                <div data-i18n="Analytics">{{ __('dashboard.Terms And Condition') }}</div>
            </a>
        </li>

        {{-- My Profile --}}
        <li class="menu-item @yield('profile_active')">
            <a href="{{ route('admin.profile') }}" class="menu-link">
                <i class="fa-solid fa-file-contract text-secondary me-2"></i>
                <div data-i18n="Analytics">{{ __('dashboard.My Profile') }}</div>
            </a>
        </li>



    </ul>
</aside>
