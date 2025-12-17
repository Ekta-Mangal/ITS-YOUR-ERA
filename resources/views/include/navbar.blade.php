<body class="hold-transition sidebar-mini sidebar-collapse text-sm">
    <div class="wrapper">
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <img class="" src="{{ asset('images/usericonupdate.svg') }}" alt="user image"
                            style="width: 30px; height: 26px; border-radius: .475rem;">
                        {{-- <span>{{ Auth::user()->name }}</span> --}}
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <form method="POST" action="{{ route('logout') }}" x-data>
                            @csrf
                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                                this.closest('form').submit(); "
                                class="dropdown-item"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
                        </form>
                    </div>
                </li>
            </ul>
        </nav>
        @php
            use App\Enums\UserType;
        @endphp
        <aside class="main-sidebar custom-sidebar elevation-4">
            <div class="sidebar">
                <div class="user-panel d-flex" style="height: 3rem; width: 20.2rem; margin-left: -0.5rem; ">
                </div>
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <li class="nav-item">
                            <a href="{{ url('/') }}" class="nav-link {{ Request::is('/') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-home"></i>
                                <p>Home</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}"
                                class="nav-link {{ Request::segment(1) == 'dashboard' || Request::segment(1) == '' ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chart-pie"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                       
                        @if (Auth::user()->type->value == UserType::Superadmin->value)
                            <li class="nav-item">
                                <a href="{{ route('users.list') }}"
                                    class="nav-link {{ Request::segment(1) == 'users' ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-user-circle"></i>
                                    <p>User Management</p>
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a href="{{ route('attachments.list') }}"
                                class="nav-link {{ Request::segment(1) == 'attachments' ? 'active' : '' }}">
                                <i class="nav-icon fas fa-archive"></i>
                                <p>Document Management</p>
                            </a>
                        </li>
                        
                    </ul>
                </nav>
            </div>
        </aside>
       
