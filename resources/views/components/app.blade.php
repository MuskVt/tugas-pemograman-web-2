<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.datatables.net/3.1.6/css/dataTables.bootstrap5.min.css">

    <style>
        body {
            background-color: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        /* Navbar */
        .navbar-industrial {
            background-color: #142b4f;
            padding: 12px 25px;
        }

        .navbar-industrial .navbar-brand {
            color: white;
            font-size: 22px;
            font-weight: bold;
        }

        .navbar-industrial .nav-link {
            color: #dce6f2;
            margin-left: 15px;
            font-weight: 500;
        }

        .navbar-industrial .nav-link:hover,
        .navbar-industrial .nav-link.active {
            color: white;
        }

        .navbar-industrial .navbar-toggler {
            border-color: #ffffff;
        }

        .navbar-industrial .navbar-toggler-icon {
            filter: brightness(0) invert(1);
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-industrial">

        <div class="container-fluid">

            <a class="navbar-brand" href="{{ route('karyawan.index') }}">
                <span class="me-2">🏭</span> Unitama
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNavAltMarkup">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">

                <div class="navbar-nav ms-auto">

                    <a class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}"
                        href="{{ route('karyawan.index') }}">
                        Karyawan
                    </a>

                    <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}"
                        href="{{ route('produk.index') }}">
                        Produk
                    </a>

                    <a class="nav-link {{ request()->routeIs('produksi.*') ? 'active' : '' }}"
                        href="{{ route('produksi.index') }}">
                        Produksi
                    </a>

                </div>
            </div>
        </div>
    </nav>

    {{-- MAIN APP --}}
    <div class="container-fluid px-3 px-md-4 py-4">
        {{ $slot }}
    </div>

    {{-- FOOTER --}}
    <footer class="text-center py-3 mt-4 text-white" style="background-color: #142b4f;">

        <small>
            © 2026 Unitama | Tehnik Informatika
        </small>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

    <script src="https://cdn.datatables.net/3.1.6/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/3.1.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        new DataTable('#example', {
            searching: false,
        });
    </script>
</body>

</html>
