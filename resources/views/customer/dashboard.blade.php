<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - Warnet-Kita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background-color: #f1f5f9;
            color: #1e293b;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            padding: 15px 30px;
        }

        .navbar-brand {
            color: white;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .container {
            max-width: 1100px;
        }

        .page-title {
            font-weight: 700;
            color: #1e293b;
        }

        .welcome-text {
            color: #64748b;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .card-body {
            padding: 25px;
        }

        .info-title {
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .balance-value {
            color: #2563eb;
            font-size: 30px;
            font-weight: 700;
        }

        .session-box {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 15px;
        }

        .no-session {
            background-color: #f1f5f9;
            border-radius: 10px;
            padding: 15px;
            color: #64748b;
        }

        .btn {
            border-radius: 8px;
            padding: 10px 16px;
            font-weight: 600;
        }

        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }

        .menu-title {
            font-weight: 700;
            margin-bottom: 8px;
        }

        .menu-description {
            color: #64748b;
        }

        .btn-menu {
            background-color: #2563eb;
            color: white;
        }

        .btn-menu:hover {
            background-color: #1d4ed8;
            color: white;
        }

        @media (max-width: 576px) {
            .navbar {
                padding: 12px 16px;
            }

            .card-body {
                padding: 20px;
            }

            .balance-value {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark">
        <div class="container-fluid px-0">
            <span class="navbar-brand">
                WARNET-KITA | CUSTOMER
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <div class="container py-4">

        <div class="mb-4">
            <h3 class="page-title">Dashboard Customer</h3>

            <p class="welcome-text mb-0">
                Selamat datang, {{ $customer->name }}.
                Selamat menggunakan layanan Warnet-Kita!
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">

                        <p class="info-title">SALDO WAKTU</p>

                        <h2 class="balance-value">
                            {{ floor($saldoWaktu / 3600) }} jam
                            {{ floor(($saldoWaktu % 3600) / 60) }} menit
                        </h2>

                        <p class="text-muted mb-0">
                            Saldo waktu penggunaan warnet
                        </p>

                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">

                        <p class="info-title">STATUS SESI</p>

                        @if ($sesiAktif)

                            <div class="session-box">

                                <p class="mb-2">
                                    <strong>Komputer:</strong>
                                    {{ $sesiAktif->pc->name }}
                                </p>

                                <p class="mb-3">
                                    <strong>Status:</strong>

                                    @if ($sesiAktif->status == 'paused')
                                        <span class="badge bg-warning text-dark">
                                            Dijeda
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            Sedang Berjalan
                                        </span>
                                    @endif
                                </p>

                                <a href="{{ route('customer.session.show') }}"
                                   class="btn btn-primary">

                                    {{ $sesiAktif->status == 'paused'
                                        ? 'Lanjutkan Sesi'
                                        : 'Lihat Sesi' }}

                                </a>

                            </div>

                        @else

                            <div class="no-session">
                                Kamu belum memiliki sesi PC aktif.
                            </div>

                        @endif

                    </div>
                </div>
            </div>

        </div>

        <div class="card mt-4">
            <div class="card-body">

                <h5 class="menu-title">Menu Customer</h5>

                <p class="menu-description">
                    Pilih menu berikut untuk menggunakan layanan Warnet-Kita.
                </p>

                <div class="d-flex gap-2 flex-wrap">

                    <a href="{{ route('customer.topup.create') }}"
                       class="btn btn-menu">
                        Top Up Waktu
                    </a>

                    <a href="{{ route('customer.pcs.index') }}"
                       class="btn btn-menu">
                        Pilih PC
                    </a>

                    <a href="{{ route('customer.transactions.index') }}"
                       class="btn btn-menu">
                        Riwayat Transaksi
                    </a>

                    <a href="{{ route('customer.session.history') }}"
                       class="btn btn-menu">
                        Riwayat Penggunaan PC
                    </a>

                </div>

                <small class="text-muted d-block mt-3">
                    Gunakan menu di atas untuk mengakses fitur Warnet-Kita.
                </small>

            </div>
        </div>

    </div>

</body>
</html>
