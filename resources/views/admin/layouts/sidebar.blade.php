<!-- BEGIN: Main Menu-->
<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item me-auto"><a class="navbar-brand" href="{{ url('admin/dashboard') }}">
                    <span class="brand-logo">
                        <img src="{{ asset('uploads/admin-logo.jpeg') }}" alt="Arya Logo"
                            style="max-width: 150px; height: auto; object-fit: contain;">
                    </span>
                    <!--<h2 class="brand-text text-dark">{{ __('Arya') }}</h2>-->
                </a>
            </li>
            <li class="nav-item nav-toggle">
                <a class="nav-link modern-nav-toggle pe-0" data-bs-toggle="collapse"><i
                        class="d-block d-xl-none text-primary toggle-icon font-medium-4" data-feather="x"></i><i
                        class="d-none d-xl-block collapse-toggle-icon font-medium-4  text-primary" data-feather="disc"
                        data-ticon="disc"></i></a>
            </li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>

    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">

            <li class="{{ request()->is('admin/contact*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ url('admin/contact') }}">
                    <i class="ph-duotone ph-users-three"></i>
                    <span class="menu-item text-truncate" data-i18n="List">{{ __('Contact Us') }}</span>
                </a>
            </li>

            <li class="{{ request()->is('admin/services*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ url('admin/services') }}">
                    <i class="ph-duotone ph-users-three"></i>
                    <span class="menu-item text-truncate" data-i18n="List">{{ __('Services') }}</span>
                </a>
            </li>

            <li class="{{ request()->is('admin/testimonials*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ url('admin/testimonials') }}">
                    <i class="ph-duotone ph-users-three"></i>
                    <span class="menu-item text-truncate" data-i18n="List">{{ __('Testimonials') }}</span>
                </a>
            </li>
        </ul>
    </div>
</div>
<!-- END: Main Menu-->