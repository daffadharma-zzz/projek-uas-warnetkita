<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Warnet Kita</title>
    <meta http-equiv="refresh" content="5">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
        }

        .page-title {
            color: #0f172a;
            font-weight: bold;
        }

        .stat-card,
        .content-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.07);
            height: 100%;
        }

        .stat-card .card-body {
            padding: 22px;
        }

        .stat-number {
            color: #2563eb;
            font-size: 32px;
            font-weight: bold;
        }

        .stat-label {
            color: #64748b;
            font-weight: bold;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #1e3a8a;
            color: white;
            font-weight: bold;
            white-space: nowrap;
            padding: 13px;
        }

        .table tbody td {
            padding: 12px;
            vertical-align: middle;
        }

        .badge {
            padding: 7px 11px;
            border-radius: 20px;
            font-weight: 500;
        }

        .btn-primary {
            background: #2563eb;
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            font-weight: bold;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-danger {
            border-radius: 8px;
        }

        .alert {
            border-radius: 10px;
        }

        @media (max-width: 576px) {
            .navbar {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }

            .container {
                padding-left: 15px;
                padding-right: 15px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark px-4 py-3">
        <span class="navbar-brand fw-bold">
            WARNET KITA | ADMIN
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn btn-danger btn-sm">
                Logout
            </button>
        </form>
    </nav>

    <div class="container py-4">

        <h3 class="page-title">Dashboard Admin</h3>

        <p class="text-muted">
            Selamat datang, {{ auth()->user()->name }}
        </p>

        <!-- Statistik -->
        <div class="row g-3 mt-3">

            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="stat-label">Total PC</h6>

                        <div class="stat-number">
                            {{ $totalPc }}
                        </div>

                        <p class="mb-0 text-muted">
                            Komputer dalam sistem
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="stat-label">PC Digunakan</h6>

                        <div class="stat-number">
                            {{ $pcDigunakan }}
                        </div>

                        <p class="mb-0 text-muted">
                            Komputer sedang digunakan
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="stat-label">Total Customer</h6>

                        <div class="stat-number">
                            {{ $totalCustomer }}
                        </div>

                        <p class="mb-0 text-muted">
                            Pelanggan terdaftar
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Monitoring Sesi Customer -->
        <div class="card content-card mt-4">
            <div class="card-body p-4">

                <h5 class="fw-bold text-dark">
                    Monitoring Penggunaan PC
                </h5>

                <p class="text-muted">
                    Daftar customer yang sedang menggunakan atau menjeda sesi PC.
                </p>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead>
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

                                        $sisaWaktu = max(0, $sisaWaktu - $waktuBerjalan);
                                    }
                                @endphp

                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        {{ $sesi->user->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $sesi->pc->name ?? '-' }}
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
                                    <td colspan="6" class="text-center text-muted py-4">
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
        <div class="card content-card mt-4">
            <div class="card-body p-4">

                <h5 class="fw-bold text-dark">
                    Menu Administrator
                </h5>

                <p class="text-muted">
                    Pengelolaan sistem Warnet Kita.
                </p>

                <div class="d-flex flex-wrap gap-2">

                    <a href="{{ route('admin.pcs.index') }}"
                       class="btn btn-primary">
                        Manajemen PC
                    </a>

                    <a href="{{ route('admin.transactions.index') }}"
                       class="btn btn-primary">
                        Riwayat Transaksi
                    </a>

                    <a href="{{ route('admin.sessions.history') }}"
                       class="btn btn-primary">
                        Riwayat Sesi Penggunaan
                    </a>

                </div>

            </div>
        </div>

    </div>

</body>
</html>
