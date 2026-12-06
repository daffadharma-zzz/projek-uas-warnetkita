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
                        <p class="mb-0">Komputer dalam sistem</p>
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

        <!-- Monitoring Sesi Customer -->
        <div class="card shadow-sm mt-4">
            <div class="card-body">

                <h5>Monitoring Penggunaan PC</h5>
                <p class="text-muted">
                    Daftar customer yang sedang menggunakan atau menjeda sesi PC.
                </p>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Customer</th>
                                <th>PC</th>
                                <th>Waktu Mulai Terakhir</th>
                                <th>Sisa Waktu</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($sesiBerjalan as $index => $sesi)

                                @php
                                    $sisaWaktu = (int) $sesi->remaining_seconds;

                                    if ($sesi->status === 'active' && $sesi->started_at) {
                                        $waktuBerjalan = max(
                                            0,
                                            now()->timestamp - $sesi->started_at->timestamp
                                        );

                                        $sisaWaktu = max(
                                            0,
                                            $sisaWaktu - $waktuBerjalan
                                        );
                                    }
                                @endphp

                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        {{ $sesi->user->name ?? 'Customer tidak tersedia' }}
                                    </td>

                                    <td>
                                        {{ $sesi->pc->name ?? 'PC tidak tersedia' }}
                                    </td>

                                    <td>
                                        {{ $sesi->started_at
                                            ? $sesi->started_at->format('d-m-Y H:i:s')
                                            : '-' }}
                                    </td>

                                    <td>
                                        {{ floor($sisaWaktu / 3600) }} jam
                                        {{ floor(($sisaWaktu % 3600) / 60) }} menit
                                        {{ $sisaWaktu % 60 }} detik
                                    </td>

                                    <td>
                                        @if ($sesi->status === 'active')
                                            <span class="badge bg-success">
                                                Sedang Digunakan
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                Dijeda
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Belum ada customer yang menggunakan PC.
                                    </td>
                                </tr>

                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

        <!-- Menu Administrator -->
        <div class="card shadow-sm mt-4">
            <div class="card-body">

                <h5>Menu Administrator</h5>
                <p>Pengelolaan sistem Warnet Kita.</p>

                <div class="d-flex flex-wrap gap-2">

                    <a href="{{ route('admin.pcs.index') }}" class="btn btn-primary">
                        Manajemen PC
                    </a>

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