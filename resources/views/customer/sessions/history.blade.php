<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penggunaan PC - Warnet Kita</title>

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

        .history-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.07);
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

        .alert {
            border-radius: 10px;
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            color: #2563eb;
        }

        .pagination .active .page-link {
            background: #2563eb;
            border-color: #2563eb;
            color: white;
        }

        @media (max-width: 576px) {
            .container {
                padding-left: 15px;
                padding-right: 15px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark px-4 py-3">
        <a href="{{ route('customer.dashboard') }}" class="navbar-brand fw-bold">
            WARNET KITA | CUSTOMER
        </a>

        <a href="{{ route('customer.dashboard') }}"
           class="btn btn-outline-light btn-sm">
            Kembali ke Dashboard
        </a>
    </nav>

    <div class="container py-4">

        <h3 class="page-title">Riwayat Penggunaan PC</h3>

        <p class="text-muted mb-4">
            Daftar sesi penggunaan PC yang pernah kamu lakukan.
        </p>

        <div class="card history-card">
            <div class="card-body p-4">

                @if ($riwayat->count() > 0)

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">

                            <thead>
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
                                        <td>
                                            {{ $riwayat->firstItem() + $loop->index }}
                                        </td>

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
