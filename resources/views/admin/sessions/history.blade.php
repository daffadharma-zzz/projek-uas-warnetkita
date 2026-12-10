<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Sesi - Warnet Kita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">Warnet Kita - Admin</span>
        </div>
    </nav>

    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Riwayat Sesi Penggunaan</h3>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Customer</th>
                                <th>PC</th>
                                <th>Waktu Mulai</th>
                                <th>Waktu Selesai</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($riwayat as $item)
                                <tr>
                                    <td>{{ $riwayat->firstItem() + $loop->index }}</td>

                                    <td>{{ $item->user->name ?? 'Customer tidak ditemukan' }}</td>

                                    <td>{{ $item->pc->name ?? '-' }}</td>

                                    <td>
                                        {{ $item->started_at ? $item->started_at->format('d-m-Y H:i') : '-' }}
                                    </td>

                                    <td>
                                        {{ $item->ended_at ? $item->ended_at->format('d-m-Y H:i') : '-' }}
                                    </td>

                                    <td>
                                        @if ($item->status === 'completed')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Dijeda</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        Belum ada riwayat sesi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="mt-3">
                    {{ $riwayat->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>

    </div>

</body>
</html>
