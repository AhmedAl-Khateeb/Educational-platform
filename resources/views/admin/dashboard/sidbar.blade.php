<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <!-- شعار التطبيق -->
    <div class="app-brand demo">
        <a href="index.html" class="app-brand-link">
            <i class="fas fa-graduation-cap fa-2x text-primary"></i> <!-- قبعة التخرج -->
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
                <div>{{ __('dashboard.Dashboard') }}</div>
            </a>
        </li>

        {{-- Grades --}}
        <li class="menu-item @yield('grade_active')">
            <a href="{{ route('grade.index') }}" class="menu-link">
                <i class="fa-solid fa-school me-2"></i>
                <div>{{ __('dashboard.Grade') }}</div>
            </a>
        </li>

        {{-- Sections --}}
        <li class="menu-item @yield('section_active')">
            <a href="{{ route('section.index') }}" class="menu-link">
                <i class="fa-solid fa-layer-group me-2"></i>
                <div>{{ __('dashboard.Sections') }}</div>
            </a>
        </li>

        {{-- Students --}}
        <li class="menu-item @yield('student_active')">
            <a href="{{ route('students.index') }}" class="menu-link">
                <i class="fa-solid fa-user-graduate me-2"></i>
                <div>{{ __('dashboard.Students') }}</div>
            </a>
        </li>

        {{-- Parents --}}
        <li class="menu-item @yield('parent_active')">
            <a href="{{ route('parents.index') }}" class="menu-link">
                <i class="fa-solid fa-users me-2"></i>
                <div>{{ __('dashboard.Parents') }}</div>
            </a>
        </li>

        {{-- Countries --}}
        <li class="menu-item @yield('country_active')">
            <a href="{{ route('countries.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-flag"></i>
                <div>{{ __('dashboard.Countries') }}</div>
            </a>
        </li>

        {{-- Governorates --}}
        <li class="menu-item @yield('governorate_active')">
            <a href="{{ route('governorates.index') }}" class="menu-link">
                <i class="fa-solid fa-map-location-dot me-2"></i>
                <div>{{ __('dashboard.Governorate') }}</div>
            </a>
        </li>

        {{-- Categories --}}
        <li class="menu-item @yield('category_active')">
            <a href="{{ route('categories.index') }}" class="menu-link">
                <i class="fa-solid fa-list me-2"></i>
                <div>{{ __('dashboard.Categories') }}</div>
            </a>
        </li>

        {{-- Courses --}}
        <li class="menu-item @yield('courses_active')">
            <a href="{{ route('course.index') }}" class="menu-link">
                <i class="fa-solid fa-book-open me-2"></i>
                <div>{{ __('dashboard.Courses') }}</div>
            </a>
        </li>

        {{-- Lessons --}}
        <li class="menu-item @yield('lesson_active')">
            <a href="{{ route('lesson.index') }}" class="menu-link">
                <i class="fa-solid fa-video me-2"></i>
                <div>{{ __('dashboard.Lessons') }}</div>
            </a>
        </li>

        {{-- Lesson Files --}}
        <li class="menu-item @yield('lesson_file_active')">
            <a href="{{ route('lesson_file.index') }}" class="menu-link">
                <i class="fa-solid fa-file-video me-2"></i>
                <div>{{ __('dashboard.Lessons Files') }}</div>
            </a>
        </li>

        {{-- Questions --}}
        <li class="menu-item @yield('questions_active')">
            <a href="{{ route('question.index') }}" class="menu-link">
                <i class="fa-solid fa-question-circle me-2"></i>
                <div>{{ __('dashboard.Questions') }}</div>
            </a>
        </li>

        {{-- Homeworks --}}
        <li class="menu-item @yield('homeworks_active')">
            <a href="{{ route('homeworks.index') }}" class="menu-link">
                <i class="fa-solid fa-question-circle me-2"></i>
                <div>{{ __('dashboard.HomeWork') }}</div>
            </a>
        </li>

        {{-- Exams --}}
        <li class="menu-item @yield('exam_active')">
            <a href="{{ route('exam.index') }}" class="menu-link">
                <i class="fa-solid fa-list me-2"></i>
                <div>{{ __('dashboard.Exams') }}</div>
            </a>
        </li>

        {{-- studentAnswers --}}
        <li class="menu-item @yield('studentAnswers_active')">
            <a href="{{ route('homework.studentAnswers') }}" class="menu-link">
                <i class="fa-solid fa-clipboard-list me-2"></i>
                <div>{{ __('dashboard.Answer Homework') }}</div>
            </a>
        </li>

        {{-- studentAnswersExam --}}
        <li class="menu-item @yield('studentAnswersExam_active')">
            <a href="{{ route('homework.studentAnswers') }}" class="menu-link">
                <i class="fa-solid fa-clipboard-list me-2"></i>
                <div>{{ __('dashboard.Answers Exam') }}</div>
            </a>
        </li>

        {{-- student Reports --}}
        {{-- <li class="menu-item @yield('studentReports_active')">
            <a href="{{ route('homework.studentAnswers.report') }}" class="menu-link">
                <i class="fa-solid fa-clipboard-list me-2"></i>
                <div>{{ __('dashboard.Student Reports') }}</div>
            </a>
        </li> --}}

        {{-- Packages --}}
        <li class="menu-item @yield('packages_active')">
            <a href="{{ route('package.index') }}" class="menu-link">
                <i class="fa-solid fa-box me-2"></i>
                <div>{{ __('dashboard.Packages') }}</div>
            </a>
        </li>

        <li class="menu-item @yield('subscription_open')">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-dock-top"></i>
                <div data-i18n="Account Settings">{{ __('dashboard.Subscriptions') }}</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item @yield('subscription_active')">
                    <a href="{{ route('subscriptions.section') }}" class="menu-link">
                        <div data-i18n="Account">{{ __('dashboard.Section subscriptions') }}</div>
                    </a>
                </li>
                <li class="menu-item @yield('subscription_active_monthly')">
                    <a href="{{ route('subscriptions.monthly') }}" class="menu-link">
                        <div data-i18n="Notifications">{{ __('dashboard.Monthly subscriptions') }}</div>
                    </a>
                </li>
                <li class="menu-item @yield('subscription_active_term')">
                    <a href="{{ route('subscriptions.term') }}" class="menu-link">
                        <div data-i18n="Connections">{{ __('dashboard.Term subscriptions') }}</div>
                    </a>
                </li>
                <li class="menu-item @yield('subscription_active_waiting')">
                    <a href="{{ route('subscriptions.waiting') }}" class="menu-link">
                        <div data-i18n="Connections">{{ __('dashboard.Subscriptions Waiting') }}</div>
                    </a>
                </li>
                <li class="menu-item @yield('subscription_active_rejected')">
                    <a href="{{ route('subscriptions.rejected') }}" class="menu-link">
                        <div data-i18n="Connections">{{ __('dashboard.Rejected Subscriptions') }}</div>
                    </a>
                </li>
            </ul>
        </li>

        {{-- Notifications --}}
        <li class="menu-item @yield('notifications_active')">
            <a href="{{ route('Admin.notifications') }}" class="menu-link">
                <i class="fa-solid fa-bell me-2"></i>
                <div>{{ __('dashboard.Notifications') }}</div>
            </a>
        </li>

        {{-- Permissions --}}
        <li class="menu-item @yield('permission_active')">
            <a href="{{ route('admin.pages.roles.index') }}" class="menu-link">
                <i class="fa-solid fa-shield-halved me-2"></i> {{-- أيقونة صلاحيات/حماية --}}
                <div>{{ __('dashboard.Permissions') }}</div>
            </a>
        </li>

        {{-- Users / Assistants --}}
        <li class="menu-item @yield('users_active')">
            <a href="{{ route('admin.pages.users.index') }}" class="menu-link">
                <i class="fa-solid fa-user-gear me-2"></i> {{-- أيقونة إدارة مستخدمين --}}
                <div>{{ __('dashboard.Assistants') }}</div>
            </a>
        </li>

        {{-- privateShare --}}
        <li class="menu-item @yield('privateShare')">
            <a href="{{ route('Admin.send_notifications') }}" class="menu-link">
                <i class="fa-solid fa-envelope me-2"></i> {{-- أيقونة مشاركة/رسائل --}}
                <div>{{ __('dashboard.privateShare') }}</div>
            </a>
        </li>


        {{-- About Us --}}
        <li class="menu-item @yield('about_active')">
            <a href="{{ route('about_us.edit') }}" class="menu-link">
                <i class="fa-solid fa-info-circle me-2"></i>
                <div>{{ __('dashboard.About Us') }}</div>
            </a>
        </li>

        {{-- Privacy Policy --}}
        <li class="menu-item @yield('privacy_active')">
            <a href="{{ route('privacy_policies.edit') }}" class="menu-link">
                <i class="fa-solid fa-user-secret me-2"></i>
                <div>{{ __('dashboard.Privacy Policy') }}</div>
            </a>
        </li>

        {{-- Terms And Conditions --}}
        <li class="menu-item @yield('terms_active')">
            <a href="{{ route('terms_and_conditions.edit') }}" class="menu-link">
                <i class="fa-solid fa-file-contract me-2"></i>
                <div>{{ __('dashboard.Terms And Condition') }}</div>
            </a>
        </li>

        <li class="menu-item @yield('view_active')">
            <a href="{{ route('view.index') }}" class="menu-link">
                <i class="fa-solid fa-file-contract me-2"></i>
                <div>{{ __('dashboard.View') }}</div>
            </a>
        </li>

        {{-- <li class="menu-item @yield('Introduction_active')">
            <a href="{{ route('terms_and_conditions.edit') }}" class="menu-link">
                <i class="fa-solid fa-file-contract me-2"></i>
                <div>{{ __('dashboard.Introduction') }}</div>
            </a>
        </li> --}}

        {{-- My Profile --}}
        <li class="menu-item @yield('profile_active')">
            <a href="{{ route('admin.profile') }}" class="menu-link">
                <i class="fa-solid fa-user me-2"></i>
                <div>{{ __('dashboard.My Profile') }}</div>
            </a>
        </li>
    </ul>
</aside>
