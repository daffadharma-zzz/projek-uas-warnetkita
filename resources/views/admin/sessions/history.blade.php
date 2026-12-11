<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Sesi - Warnet Kita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        .navbar {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .card-body {
            padding: 25px;
        }

        .table thead th {
            background: #1e3a8a;
            color: white;
            white-space: nowrap;
            padding: 12px;
        }

        .table tbody td {
            padding: 12px;
        }

        @media (max-width: 576px) {
            .card-body {
                padding: 15px;
            }

            .page-title {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark px-4 py-3">
        <span class="navbar-brand fw-bold">WARNET KITA | ADMIN</span>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm">
            Kembali ke Dashboard
        </a>
    </nav>

    <div class="container py-4">

        <div class="mb-4">
            <h3 class="fw-bold mb-0 page-title">Riwayat Sesi Penggunaan</h3>
        </div>

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">

                        <thead>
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
                                    <td colspan="6" class="text-center py-4">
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
