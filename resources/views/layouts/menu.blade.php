<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <!-- Header -->
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item">
                <span class="brand-logo"></span>
                <h2 class="brand-text">نظام الزوار</h2>
            </li>
            <li class="nav-item nav-toggle">
                <a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse">
                    <i class="d-block d-xl-none text-primary toggle-icon font-medium-4" data-feather="x"></i>
                    <i class="d-none d-xl-block collapse-toggle-icon font-medium-4 text-primary" data-feather="disc"></i>
                </a>
            </li>
        </ul>
    </div>

    <div class="shadow-bottom"></div>

    <!-- Main Menu -->
    <div class="main-menu">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">

            <!-- بيانات المسجلين -->
            <li class="br-menu-item">
                <a href="#" class="br-menu-link with-sub {{ request()->routeIs('new') ? 'active' : '' }}">
                    <i data-feather="user" class="text-primary"></i>
                    <span class="menu-item-label">بيانات المسجلين</span>
                </a>
                <ul class="br-menu-sub">
                    <li class="sub-item">
                        <a href="{{ url('admin/show/jeddha') }}" class="sub-link {{ request()->routeIs('new') ? 'active' : '' }}">
                            <i data-feather="circle" class="text-primary"></i> جدة
                        </a>
                    </li>
                    <li class="sub-item">
                        <a href="{{ url('admin/show/riyadh') }}" class="sub-link">
                            <i data-feather="user" class="text-success"></i> الرياض
                        </a>
                    </li>
                </ul>
            </li>

            <!-- تسجيل الحضور -->
            <li class="br-menu-item">
                <a href="#" class="br-menu-link with-sub">
                    <i data-feather="log-in" class="text-primary"></i>
                    <span class="menu-item-label">تسجيل الحضور جدة</span>
                </a>
                <ul class="br-menu-sub">
                    <li class="sub-item">
                        <a href="{{ url('admin/attend?type=1') }}" class="sub-link">
                            <i data-feather="circle" class="text-primary"></i> تسجيل الحضور للملتقى
                        </a>
                    </li>
                    <li class="sub-item">
                        <a href="{{ url('admin/attend&print?type=1') }}" class="sub-link">
                            <i data-feather="circle" class="text-primary"></i> تسجيل حضور مع طباعة
                        </a>
                    </li>
                </ul>
            </li>

            <li class="br-menu-item">
                <a href="#" class="br-menu-link with-sub">
                    <i data-feather="log-in" class="text-primary"></i>
                    <span class="menu-item-label">تسجيل الحضور الرياض</span>
                </a>
                <ul class="br-menu-sub">
                    <li class="sub-item">
                        <a href="{{ url('admin/attend?type=2') }}" class="sub-link">
                            <i data-feather="circle" class="text-primary"></i> تسجيل الحضور للملتقى
                        </a>
                    </li>
                    <li class="sub-item">
                        <a href="{{ url('admin/attend&print?type=2') }}" class="sub-link">
                            <i data-feather="circle" class="text-primary"></i> تسجيل حضور مع طباعة
                        </a>
                    </li>
                </ul>
            </li>

            <!-- الطباعة -->
            <li class="br-menu-item">
                <a href="{{ url('admin/print/jeddha') }}" class="br-menu-link">
                    <i data-feather="printer" class="text-primary"></i>
                    <span class="menu-item-label">طباعة البادج جدة</span>
                </a>
            </li>
            <li class="br-menu-item">
                <a href="{{ url('admin/print/riyadh') }}" class="br-menu-link">
                    <i data-feather="printer" class="text-primary"></i>
                    <span class="menu-item-label">طباعة البادج الرياض</span>
                </a>
            </li>

            <!-- الاحصائيات -->
            <li class="br-menu-item">
                <a href="#" class="br-menu-link with-sub">
                    <i data-feather="layers" class="text-primary"></i>
                    <span class="menu-item-label">الاحصائيات</span>
                </a>
                <ul class="br-menu-sub">
                    <li class="sub-item">
                        <a href="{{ url('admin/attends-per-day-jeddah') }}" class="sub-link {{ request()->routeIs('new') ? 'active' : '' }}">
                            <i data-feather="circle" class="text-primary"></i> (جدة) الحضور حسب اليوم
                        </a>
                    </li>
                    <li class="sub-item">
                        <a href="{{ url('admin/attends-per-day-riyadh') }}" class="sub-link {{ request()->routeIs('new') ? 'active' : '' }}">
                            <i data-feather="circle" class="text-primary"></i> (الرياض) الحضور حسب اليوم
                        </a>
                    </li>
                </ul>
            </li>

        </ul>
    </div>
</div>
