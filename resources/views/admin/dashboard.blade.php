
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Warnet Kita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand">WARNET KITA | ADMIN</span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">
                Logout
            </button>
        </form>
    </nav>

    <div class="container py-4">

        <h3>Dashboard Admin</h3>

        <p class="text-muted">
            Selamat datang, {{ auth()->user()->name }}
        </p>

        <div class="row g-3 mt-3">

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted">Total PC</h6>
                        <h2>{{ $totalPc }}</h2>
                        <p class="mb-0">Komputer tersedia dalam sistem</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted">PC Digunakan</h6>
                        <h2>{{ $pcDigunakan }}</h2>
                        <p class="mb-0">Komputer sedang digunakan</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted">Total Customer</h6>
                        <h2>{{ $totalCustomer }}</h2>
                        <p class="mb-0">Pelanggan terdaftar</p>
                    </div>
                </div>
            </div>

        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <h5>Menu Administrator</h5>

                <p>Pengelolaan sistem Warnet Kita.</p>

                <div class="d-flex flex-wrap gap-2">

        <a href="{{ route('admin.pcs.index') }}" class="btn btn-primary">
            Manajemen PC
        </a>

        <button class="btn btn-secondary" disabled>
            Monitoring penggunaan PC
        </button>

        <button class="btn btn-secondary" disabled>
            Manajemen customer
        </button>

        <button class="btn btn-secondary" disabled>
            Manajemen saldo waktu
        </button>

        <button class="btn btn-secondary" disabled>
            Riwayat transaksi
        </button>

        <button class="btn btn-secondary" disabled>
            Riwayat sesi penggunaan
        </button>

    </div>
            </div>
        </div>

    </div>

</body>
</html>
