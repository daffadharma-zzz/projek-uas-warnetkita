
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih PC - Warnet Kita</title>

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

        .pc-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.07);
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
        }

        .pc-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 22px rgba(0, 0, 0, 0.10);
        }

        .pc-number {
            color: #64748b;
            font-size: 14px;
        }

        .balance-box {
            background: #dbeafe;
            color: #1e40af;
            border: none;
            border-radius: 10px;
            padding: 15px 18px;
        }

        .btn-primary {
            background: #2563eb;
            border: none;
            border-radius: 8px;
            padding: 10px;
            font-weight: bold;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            border-radius: 8px;
        }

        .btn-success {
            border-radius: 8px;
        }

        .badge {
            padding: 7px 12px;
            border-radius: 20px;
        }

        .alert {
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark px-4 py-3">
        <span class="navbar-brand fw-bold">
            WARNET KITA | CUSTOMER
        </span>

        <a href="{{ route('customer.dashboard') }}"
           class="btn btn-outline-light btn-sm">
            Kembali ke Dashboard
        </a>
    </nav>

    <div class="container py-4">

        <h3 class="page-title">Pilih Komputer</h3>

        <p class="text-muted mb-4">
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

        <div class="balance-box mb-4">
            Saldo waktu kamu:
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

        <div class="row g-4">

            @forelse ($pcs as $pc)
                <div class="col-md-4">
                    <div class="card pc-card">
                        <div class="card-body p-4">

                            <h5 class="fw-bold text-dark">
                                {{ $pc->name }}
                            </h5>

                            <p class="pc-number mb-3">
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
