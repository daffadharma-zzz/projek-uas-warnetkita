
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran QRIS - Warnet Kita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand">WARNET KITA | PEMBAYARAN</span>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-sm">
                    <div class="card-body p-4 text-center">

                        <h3>Pembayaran QRIS</h3>

                        <p class="text-muted">
                            Simulasi pembayaran untuk tugas Warnet Kita.
                        </p>

                        <div class="border rounded p-3 my-4">
                            <h5>QRIS SIMULASI</h5>

                            <div class="bg-light p-4 my-3">
                                <h1>▦</h1>
                                <p class="mb-0">QRIS DEMO</p>
                                <small class="text-muted">
                                    Bukan kode pembayaran asli
                                </small>
                            </div>

                            <p class="text-muted mb-0">
                                Silakan lakukan konfirmasi pembayaran simulasi.
                            </p>
                        </div>

                        <div class="text-start">
                            <p>
                                <strong>Nomor Invoice:</strong><br>
                                {{ $transaction->invoice_number }}
                            </p>

                            <p>
                                <strong>Total Pembayaran:</strong><br>
                                Rp{{ number_format($transaction->amount, 0, ',', '.') }}
                            </p>

                            <p>
                                <strong>Waktu yang Didapat:</strong><br>
                                {{ intdiv($transaction->purchased_seconds, 60) }} menit
                            </p>

                            <p>
                                <strong>Status:</strong>
                                <span class="badge bg-warning text-dark">
                                    {{ strtoupper($transaction->payment_status) }}
                                </span>
                            </p>
                        </div>

                        @if ($transaction->payment_status === 'pending')
                            <form action="{{ route('customer.topup.confirm', $transaction->id) }}"
                                  method="POST">
                                @csrf

                                <button type="submit" class="btn btn-success w-100">
                                    Konfirmasi Pembayaran Simulasi
                                </button>
                            </form>
                        @else
                            <div class="alert alert-success">
                                Transaksi ini sudah dibayar.
                            </div>
                        @endif

                        <a href="{{ route('customer.dashboard') }}"
                           class="btn btn-secondary w-100 mt-2">
                            Kembali ke Dashboard
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>