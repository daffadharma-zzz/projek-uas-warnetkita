
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran QRIS - Warnet Kita</title>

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

        .payment-card {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .payment-title {
            color: #0f172a;
            font-weight: bold;
        }

        .qris-box {
            background: #f8fafc;
            border: 2px dashed #2563eb;
            border-radius: 12px;
            padding: 24px;
        }

        .qris-demo {
            background: #e2e8f0;
            border-radius: 12px;
            padding: 25px;
            margin: 20px 0;
        }

        .qris-symbol {
            font-size: 75px;
            color: #1e3a8a;
            line-height: 1.2;
        }

        .detail-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 20px;
        }

        .detail-item {
            margin-bottom: 16px;
        }

        .detail-item:last-child {
            margin-bottom: 0;
        }

        .detail-label {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .detail-value {
            color: #0f172a;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .btn-primary {
            background: #2563eb;
            border: none;
            border-radius: 8px;
            padding: 11px;
            font-weight: bold;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            border-radius: 8px;
            padding: 11px;
        }

        .status-badge {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        @media (max-width: 576px) {
            .payment-card .card-body {
                padding: 22px !important;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark px-4 py-3">
        <span class="navbar-brand fw-bold">
            WARNET KITA | PEMBAYARAN
        </span>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">

                <div class="card payment-card">
                    <div class="card-body p-4">

                        <div class="text-center mb-4">
                            <h3 class="payment-title">Pembayaran QRIS</h3>

                            <p class="text-muted mb-0">
                                Simulasi pembayaran untuk tugas Warnet Kita.
                            </p>
                        </div>

                        <div class="qris-box text-center mb-4">
                            <h5 class="fw-bold text-primary">
                                QRIS SIMULASI
                            </h5>

                            <div class="qris-demo">
                                <div class="qris-symbol">▦</div>

                                <p class="fw-bold mb-1">
                                    QRIS DEMO
                                </p>

                                <small class="text-muted">
                                    Bukan kode pembayaran asli
                                </small>
                            </div>

                            <p class="text-muted mb-0">
                                Silakan lakukan konfirmasi pembayaran simulasi.
                            </p>
                        </div>

                        <h6 class="fw-bold mb-3">Detail Transaksi</h6>

                        <div class="detail-box mb-4">

                            <div class="detail-item">
                                <div class="detail-label">
                                    Nomor Invoice
                                </div>

                                <div class="detail-value">
                                    {{ $transaction->invoice_number }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">
                                    Total Pembayaran
                                </div>

                                <div class="detail-value text-primary fs-5">
                                    Rp{{ number_format($transaction->amount, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">
                                    Waktu yang Didapat
                                </div>

                                <div class="detail-value">
                                    {{ intdiv($transaction->purchased_seconds, 60) }} menit
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">
                                    Status Pembayaran
                                </div>

                                <span class="status-badge">
                                    {{ strtoupper($transaction->payment_status) }}
                                </span>
                            </div>

                        </div>

                        @if ($transaction->payment_status === 'pending')
                            <form action="{{ route('customer.topup.confirm', $transaction->id) }}"
                                  method="POST">
                                @csrf

                                <button type="submit" class="btn btn-primary w-100">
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
