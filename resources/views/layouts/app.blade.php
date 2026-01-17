<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>RBAC Admin</title>

      {{-- Font Awesome --}}
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">

    {{-- AdminLTE --}}
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">


    <!-- SweetAlert2 CSS & JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="{{ asset('css/custom.css') }}">

</head>
<body class="hold-transition sidebar-mini layout-fixed">


<div class="wrapper">

    {{-- NAVBAR --}}
    <nav class="main-header navbar navbar-expand navbar-light">

    {{-- LEFT SIDE: Sidebar Toggle --}}
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    {{-- RIGHT SIDE --}}
    <ul class="navbar-nav ml-auto">

        {{-- Fullscreen --}}
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>

       {{-- Notifications --}}
    @include('layouts.partials.navbar')


        {{-- User Dropdown --}}
<li class="nav-item dropdown">
    <a class="nav-link" data-toggle="dropdown" href="#">
        <i class="fas fa-user-circle"></i> {{ auth()->user()->name }}
    </a>
    <div class="dropdown-menu dropdown-menu-right">
        <a href="{{ route('profile.show') }}" class="dropdown-item">
            <i class="fas fa-user mr-1"></i> Profile
        </a>
        <div class="dropdown-divider"></div>

        {{-- Logout dengan tombol khusus --}}
        <button class="dropdown-item text-danger btn-logout">
            <i class="fas fa-sign-out-alt mr-1"></i> Logout
        </button>

        {{-- Form logout hidden --}}
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>
</li>


    </ul>
</nav>


    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- CONTENT --}}
    <div class="content-wrapper p-3">
        @yield('content')
    </div>

</div>

{{-- JS --}}
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@stack('scripts')

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-logout').forEach(btn => {
        btn.addEventListener('click', function() {
            Swal.fire({
                title: 'Yakin ingin logout?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        });
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
        // Toast sukses
    @if(session('success'))
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
    @endif
});
</script>
</body>
</html>
