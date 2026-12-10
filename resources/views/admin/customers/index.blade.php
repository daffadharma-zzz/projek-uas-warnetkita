
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Customer - Warnet Kita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand">WARNET KITA | ADMIN</span>

        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-secondary btn-sm">
            Kembali ke Dashboard
        </a>
    </nav>

    <div class="container py-4">

        <h3>Manajemen Customer</h3>

        <p class="text-muted">
            Daftar seluruh customer yang terdaftar di Warnet Kita.
        </p>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h6 class="text-muted">Total Customer</h6>
                <h2>{{ $totalCustomer }} Customer</h2>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Saldo Waktu</th>
                                <th>Status Sesi</th>
                                <th>PC</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($customers as $index => $customer)

                                @php
                                    $saldo = $customer->timeWallet
                                        ? $customer->timeWallet->balance_seconds
                                        : 0;

                                    $sesi = $customer->pcSessions->first();
                                @endphp

                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>{{ $customer->name }}</td>

                                    <td>{{ $customer->email }}</td>

                                    <td>
                                        {{ floor($saldo / 3600) }} jam
                                        {{ floor(($saldo % 3600) / 60) }} menit
                                    </td>

                                    <td>
                                        @if ($sesi && $sesi->status === 'active')
                                            <span class="badge bg-success">
                                                Sedang Berjalan
                                            </span>
                                        @elseif ($sesi && $sesi->status === 'paused')
                                            <span class="badge bg-warning text-dark">
                                                Dijeda
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Tidak Ada Sesi
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $sesi && $sesi->pc
                                            ? $sesi->pc->name
                                            : '-' }}
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        Belum ada customer terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>

</body>
</html>
