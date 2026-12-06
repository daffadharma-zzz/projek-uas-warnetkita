<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih PC - Warnet Kita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand">WARNET KITA | CUSTOMER</span>

        <a href="{{ route('customer.dashboard') }}"
           class="btn btn-secondary btn-sm">
            Kembali ke Dashboard
        </a>
    </nav>

    <div class="container py-4">

        <h3>Pilih Komputer</h3>

        <p class="text-muted">
            Pilih komputer yang tersedia untuk memulai sesi.
        </p>

                @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="alert alert-info">
            Saldo waktu:
            <strong>
                {{ floor($saldoWaktu / 3600) }} jam
                {{ floor(($saldoWaktu % 3600) / 60) }} menit
            </strong>
        </div>

        @if ($saldoWaktu <= 0)
            <div class="alert alert-warning">
                Saldo waktu kamu masih kosong. Silakan Top Up terlebih dahulu.
                <br>
                <a href="{{ route('customer.topup.create') }}"
                   class="btn btn-success btn-sm mt-2">
                    Top Up Sekarang
                </a>
            </div>
        @endif

        <div class="row g-3">

            @forelse ($pcs as $pc)
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">

                            <h5>{{ $pc->name }}</h5>

                            <p class="text-muted">
                                Nomor: {{ $pc->pc_number }}
                            </p>

                            <span class="badge bg-success">
                                Tersedia
                            </span>

                            @if ($saldoWaktu > 0)
                            <form action="{{ route('customer.pcs.start', $pc->id) }}" method="POST">
                                @csrf

                                <button type="submit" class="btn btn-primary w-100 mt-3">
                                    Pilih PC
                                </button>
                            </form>
                            @else
                                <button class="btn btn-secondary w-100 mt-3" disabled>
                                    Saldo Tidak Cukup
                                </button>
                            @endif

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning">
                        Belum ada komputer yang tersedia.
                    </div>
                </div>
            @endforelse

        </div>

    </div>

</body>
</html>