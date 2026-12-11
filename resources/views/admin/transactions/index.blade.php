<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Warnet Kita</title>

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

        .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
        }

        @media (max-width: 576px) {
            .card-body {
                padding: 15px;
            }

            .page-header {
                align-items: flex-start !important;
                gap: 12px;
            }

            .page-header h3 {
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

        <div class="d-flex justify-content-between align-items-center mb-4 page-header">
            <h3 class="fw-bold mb-0">Riwayat Transaksi</h3>
        </div>

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Customer</th>
                                <th>Invoice</th>
                                <th>Nominal</th>
                                <th>Waktu Dibeli</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Tanggal Pembayaran</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($transaksi as $item)
                                <tr>
                                    <td>{{ $transaksi->firstItem() + $loop->index }}</td>

                                    <td>
                                        {{ $item->user->name ?? 'Customer tidak ditemukan' }}
                                    </td>

                                    <td>{{ $item->invoice_number }}</td>

                                    <td>
                                        Rp{{ number_format($item->amount, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ floor($item->purchased_seconds / 3600) }} jam
                                        {{ floor(($item->purchased_seconds % 3600) / 60) }} menit
                                    </td>

                                    <td>{{ strtoupper($item->payment_method) }}</td>

                                    <td>
                                        @if ($item->payment_status === 'paid')
                                            <span class="badge bg-success">Lunas</span>
                                        @elseif ($item->payment_status === 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @else
                                            <span class="badge bg-danger">
                                                {{ ucfirst($item->payment_status) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $item->paid_at ? $item->paid_at->format('d-m-Y H:i') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="mt-3">
                    {{ $transaksi->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>

    </div>

</body>
</html>
