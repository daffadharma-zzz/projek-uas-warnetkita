<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Up Waktu - Warnet-Kita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background-color: #f1f5f9;
            color: #1e293b;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            padding: 15px 30px;
        }

        .navbar-brand {
            color: white;
            font-weight: 700;
        }

        .container {
            max-width: 1100px;
        }

        .topup-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .card-body {
            padding: 30px;
        }

        .page-title {
            font-weight: 700;
            color: #1e293b;
        }

        .description {
            color: #64748b;
        }

        .form-label {
            color: #334155;
            font-weight: 600;
        }

        .form-control {
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .alert {
            border: none;
            border-radius: 9px;
        }

        .btn {
            border-radius: 8px;
            padding: 10px 16px;
            font-weight: 600;
        }

        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }

        .btn-back {
            background-color: #334155;
            color: white;
        }

        .btn-back:hover {
            background-color: #475569;
            color: white;
        }

        @media (max-width: 576px) {
            .navbar {
                padding: 12px 16px;
            }

            .card-body {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark">
        <div class="container-fluid px-0">
            <span class="navbar-brand">
                WARNET-KITA | CUSTOMER
            </span>

            <a href="{{ route('customer.dashboard') }}"
                class="btn btn-outline-light btn-sm">
                Kembali ke Dashboard
            </a>
        </div>
    </nav>

    <!-- Form Top Up -->
    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">

                <div class="card topup-card">
                    <div class="card-body">

                        <h3 class="page-title mb-2">
                            Top Up Saldo Waktu
                        </h3>

                        <p class="description mb-4">
                            Tambahkan saldo waktu untuk menggunakan komputer di Warnet-Kita.
                        </p>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('customer.topup.store') }}"
                              method="POST">

                            @csrf

                            <div class="mb-4">
                                <label class="form-label">
                                    Nominal Top Up (Rp)
                                </label>

                                <input
                                    type="number"
                                    name="amount"
                                    class="form-control"
                                    min="1000"
                                    max="1000000"
                                    step="1000"
                                    value="{{ old('amount') }}"
                                    placeholder="Contoh: 14000"
                                    required
                                >

                                <small class="text-muted">
                                    Minimal Rp1.000 dan maksimal Rp1.000.000.
                                </small>
                            </div>

                            <div class="alert alert-info mb-4">
                                <strong>Informasi Tarif</strong>

                                <hr>

                                <div class="d-flex justify-content-between">
                                    <span>Rp7.000</span>
                                    <strong>60 menit</strong>
                                </div>

                                <div class="d-flex justify-content-between mt-2">
                                    <span>Rp14.000</span>
                                    <strong>120 menit</strong>
                                </div>

                                <small class="d-block mt-3">
                                    Tarif penggunaan PC adalah Rp7.000 per jam.
                                </small>
                            </div>

                            <button type="submit"
                                    class="btn btn-primary w-100">
                                Lanjut ke Pembayaran QRIS
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>

</body>
</html>
