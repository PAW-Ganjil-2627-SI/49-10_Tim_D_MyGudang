
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | My Gudang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="app-layout">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="sidebar-brand">
                My Gudang
            </div>

            <div class="sidebar-menu">

                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>

                <div class="menu-label">Manajemen</div>

                <a href="{{ route('barang.index') }}"
                   class="{{ request()->routeIs('barang.*') ? 'active' : '' }}">
                    Katalog Barang
                </a>

                <a href="{{ url('/vendor') }}"
                   class="{{ request()->is('vendor*') ? 'active' : '' }}">
                    Data Vendor
                </a>

                <a href="{{ url('/zonasi-rak') }}"
                   class="{{ request()->is('zonasi-rak*') ? 'active' : '' }}">
                    Zonasi & Rak
                </a>

                <a href="{{ url('/armada') }}"
                   class="{{ request()->is('armada*') ? 'active' : '' }}">
                    Armada Gudang
                </a>

            </div>

            <div class="sidebar-footer">
                Sistem Inventaris Gudang
            </div>

        </aside>


        <!-- MAIN -->
        <div class="main-content">

            <!-- HEADER -->
            <header class="topbar">

                <h5>@yield('page-title', 'Dashboard')</h5>

                <div class="d-flex align-items-center gap-3">

                    <span>
                        Hello, {{ Auth::user()->name }} 👋
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="btn btn-sm btn-danger">
                            Logout
                        </button>
                    </form>

                </div>

            </header>


            <!-- CONTENT -->
            <main class="page-container">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                        </button>
                    </div>
                @endif

                @yield('content')

            </main>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
