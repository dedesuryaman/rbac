<!-- Sidebar -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link">
        <span class="brand-text font-weight-light">RBAC Admin</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
          
            @if(auth()->check() && auth()->user()->avatar)
            <img src="{{ asset('storage/avatars/' . auth()->user()->avatar) }}" 
                 alt="Avatar" 
                 class="img-circle elevation-2">
            @else
                {{-- Default avatar jika belum upload --}}
                <img src="{{ asset('images/default-avatar.png') }}" 
                    alt="Avatar" 
                    class="img-circle elevation-2">
            @endif

        </div>
            <div class="info">
                <a href="#" class="d-block">
                    {{ auth()->user()->name }}
                </a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu">

                {{-- ================= DASHBOARD ================= --}}
                @can('dashboard.view')
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ menuActive('dashboard') }}">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                @endcan


                {{-- ================= MASTER DATA ================= --}}
                @if(
                    auth()->user()->can('user.view') ||
                    auth()->user()->can('role.view') ||
                    auth()->user()->can('permission.view')
                )
                <li class="nav-item has-treeview {{ menuOpen(['users.*','roles.*','permissions.*','opds.*']) }}">
                    <a href="#" class="nav-link {{ menuActive(['users.*','roles.*','permissions.*','opds.*']) }}">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>
                            Master Data
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">

                        @can('opd.view')
                        <li class="nav-item">
                            <a href="{{ route('opds.index') }}" class="nav-link {{ menuActive('opds.*') }}">
                                <i class="nav-icon far fa-circle"></i>
                                <p>Master OPD</p>
                            </a>
                        </li>
                       @endcan

                        @can('user.view')
                        <li class="nav-item">
                            <a href="{{ route('users.index') }}"
                               class="nav-link {{ menuActive('users.*') }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>User</p>
                            </a>
                        </li>
                        @endcan

                        @can('role.view')
                        <li class="nav-item">
                            <a href="{{ route('roles.index') }}"
                               class="nav-link {{ menuActive('roles.*') }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Role</p>
                            </a>
                        </li>
                        @endcan

                        @can('permission.view')
                        <li class="nav-item">
                            <a href="{{ route('permissions.index') }}"
                               class="nav-link {{ menuActive('permissions.*') }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Permission</p>
                            </a>
                        </li>
                        @endcan

                    </ul>
                </li>
                @endif


                {{-- ================= PROYEK ================= --}}
                @can('project.view')
                <li class="nav-item">
                    <a href="{{ route('projects.index') }}"
                       class="nav-link {{ menuActive('projects.*') }}">
                        <i class="nav-icon fas fa-building"></i>
                        <p>Proyek</p>
                    </a>
                </li>
                @endcan


                {{-- ================= LAPORAN ================= --}}
                @can('report.view')
                <li class="nav-item">
                    <a href="{{ route('reports.index') }}"
                       class="nav-link {{ menuActive('reports.*') }}">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>Laporan</p>
                    </a>
                </li>
                @endcan


                {{-- ================= SETTINGS ================= --}}
                @can('setting.manage')
                <li class="nav-item">
                    <a href="{{ route('settings.index') }}"
                       class="nav-link {{ menuActive('settings.*') }}">
                        <i class="nav-icon fas fa-cogs"></i>
                        <p>Pengaturan</p>
                    </a>
                </li>
                @endcan

            </ul>
        </nav>

    </div>
</aside>
