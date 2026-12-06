
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penggunaan PC - Warnet Kita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark px-4">
        <a href="{{ route('customer.dashboard') }}" class="navbar-brand">
            WARNET KITA | CUSTOMER
        </a>

        <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-light btn-sm">
            Kembali ke Dashboard
        </a>
    </nav>

    <div class="container py-4">

        <h3>Riwayat Penggunaan PC</h3>
        <p class="text-muted">
            Daftar sesi penggunaan PC yang pernah kamu lakukan.
        </p>

        <div class="card shadow-sm">
            <div class="card-body">

                @if ($riwayat->count() > 0)

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama PC</th>
                                    <th>Waktu Mulai</th>
                                    <th>Waktu Selesai</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($riwayat as $item)
                                    <tr>
                                        <td>{{ $riwayat->firstItem() + $loop->index }}</td>

                                        <td>
                                            {{ $item->pc->name ?? 'PC tidak tersedia' }}
                                        </td>

                                        <td>
                                            {{ $item->started_at
                                                ? $item->started_at->format('d-m-Y H:i:s')
                                                : '-' }}
                                        </td>

                                        <td>
                                            {{ $item->ended_at
                                                ? $item->ended_at->format('d-m-Y H:i:s')
                                                : '-' }}
                                        </td>

                                        <td>
                                            @if ($item->status === 'completed')
                                                <span class="badge bg-success">
                                                    Selesai
                                                </span>
                                            @elseif ($item->status === 'paused')
                                                <span class="badge bg-warning text-dark">
                                                    Dijeda
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $riwayat->links() }}
                    </div>

                @else

                    <div class="alert alert-secondary mb-0">
                        Kamu belum memiliki riwayat penggunaan PC.
                    </div>

                @endif

            </div>
        </div>

    </div>

</body>
</html>