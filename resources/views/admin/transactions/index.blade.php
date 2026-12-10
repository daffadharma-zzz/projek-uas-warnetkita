<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Warnet Kita</title>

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
            <h3>Riwayat Transaksi</h3>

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
                                    <td colspan="8" class="text-center">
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
