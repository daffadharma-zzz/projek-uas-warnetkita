<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Warnet Kita</title>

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

        <h3>Riwayat Transaksi</h3>
        <p class="text-muted">
            Daftar pembelian waktu penggunaan Warnet Kita.
        </p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">

                @if ($transaksi->count() > 0)

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Invoice</th>
                                    <th>Nominal</th>
                                    <th>Durasi</th>
                                    <th>Metode</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($transaksi as $item)
                                    <tr>
                                        <td>
                                            {{ $transaksi->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            {{ $item->invoice_number }}
                                        </td>

                                        <td>
                                            Rp{{ number_format($item->amount, 0, ',', '.') }}
                                        </td>

                                        <td>
                                            {{ floor($item->purchased_seconds / 3600) }} jam
                                            {{ floor(($item->purchased_seconds % 3600) / 60) }} menit
                                        </td>

                                        <td>
                                            {{ strtoupper($item->payment_method) }}
                                        </td>

                                        <td>
                                            @if ($item->payment_status === 'paid')
                                                <span class="badge bg-success">
                                                    Berhasil
                                                </span>
                                            @elseif ($item->payment_status === 'pending')
                                                <span class="badge bg-warning text-dark">
                                                    Menunggu Pembayaran
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($item->payment_status) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $item->created_at->format('d-m-Y H:i') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $transaksi->links() }}
                    </div>

                @else

                    <div class="alert alert-secondary mb-0">
                        Kamu belum memiliki riwayat transaksi.
                    </div>

                @endif

            </div>
        </div>

    </div>

</body>
</html>