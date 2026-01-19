<!-- BEGIN: Header-->
<nav
    class="header-navbar navbar navbar-expand-lg bg_theme shadow-none align-items-center floating-nav navbar-light navbar-shadow container-xxl">
    <div class="navbar-container d-flex content">
        <ul class="nav navbar-nav d-xl-none">
            <li class="nav-item"><a class="nav-link menu-toggle" href="javascript:;"><i class="ficon"
                        data-feather="menu"></i></a></li>
        </ul>
        <ul class="nav navbar-nav align-items-center ms-auto">
            <li class="nav-item dropdown dropdown-user"><a class="nav-link dropdown-toggle dropdown-user-link text-dark"
                    id="dropdown-user" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="user-nav d-sm-flex d-none"><span
                            class="user-name fw-bolder text-white">{{ Auth::user()->name }}</span></div>
                    <span class="avatar">
                        @if (Auth::user()->image)
                            <!--<img class="round" src="{{ asset('/website/images/logo2.png') }}" alt="avatar" height="40"-->
                            <!--    width="40">-->
                        @else
                            <!--<img class="round" src="{{ asset('/website/images/logo2.png') }}"-->
                            <!--    alt="avatar" height="40" width="40">-->
                        @endif
                        <!-- <span class="avatar-status-online"></span> -->
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown-user">
                    <a class="dropdown-item" href="{{ url('admin/profile') }}"><i class="me-50"
                            data-feather="settings"></i> Settings</a>
                    <a class="dropdown-item" href="{{ url('admin/logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="me-50" data-feather="power"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ url('admin/logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>
<!-- END: Header-->