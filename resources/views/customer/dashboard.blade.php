<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - Warnet Kita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand">WARNET KITA | CUSTOMER</span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">
                Logout
            </button>
        </form>
    </nav>

    <div class="container py-4">

        <h3>Dashboard Customer</h3>

        <p class="text-muted">
            Selamat datang, {{ $customer->name }}
        </p>

        <div class="row g-3 mt-3">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted">Saldo Waktu</h6>

                        <h2>
                            {{ floor($saldoWaktu / 3600) }} jam
                            {{ floor(($saldoWaktu % 3600) / 60) }} menit
                        </h2>

                        <p class="mb-0">
                            Saldo waktu penggunaan warnet
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <h6 class="text-muted">Status Sesi</h6>

                        @if ($sesiAktif)

                            <div class="alert alert-info mt-3">

                                <strong>Sesi PC kamu:</strong>
                                {{ $sesiAktif->pc->name }}

                                <br>

                                <strong>Status:</strong>

                                {{ $sesiAktif->status == 'paused'
                                    ? 'Dijeda'
                                    : 'Sedang Berjalan' }}

                                <br>

                                <a href="{{ route('customer.session.show') }}"
                                   class="btn btn-primary mt-2">

                                    {{ $sesiAktif->status == 'paused'
                                        ? 'Lanjutkan Sesi'
                                        : 'Lihat Sesi' }}

                                </a>

                            </div>

                        @else

                            <div class="alert alert-secondary mt-3">
                                Kamu belum memiliki sesi PC aktif.
                            </div>

                        @endif

                    </div>
                </div>
            </div>

        </div>
        <div class="card shadow-sm mt-4">
            <div class="card-body">

                <h5>Menu Customer</h5>

                <p>
                    Pilih menu untuk menggunakan layanan Warnet Kita.
                </p>

                <div class="d-flex gap-2 flex-wrap">

                    <a href="{{ route('customer.topup.create') }}"
                       class="btn btn-success">
                        Top Up Waktu
                    </a>

                    <a href="{{ route('customer.pcs.index') }}"
                       class="btn btn-primary">
                        Pilih PC
                    </a>

                    <a href="{{ route('customer.transactions.index') }}" 
                        class="btn btn-dark">
                        Riwayat Transaksi
                    </a>

                    <a href="{{ route('customer.session.history') }}" 
                        class="btn btn-secondary">
                        Riwayat Penggunaan PC
                    </a>

                </div>

                <small class="text-muted d-block mt-2">
                    Fitur Top Up dan pemilihan PC sudah tersedia.
                </small>

            </div>
        </div>

    </div>

</body>
</html>