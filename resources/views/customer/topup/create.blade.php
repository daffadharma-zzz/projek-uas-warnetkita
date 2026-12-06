
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Up - Warnet Kita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand">WARNET KITA | CUSTOMER</span>

        <a href="{{ route('customer.dashboard') }}"
           class="btn btn-secondary btn-sm">
            Kembali
        </a>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-sm">
                    <div class="card-body p-4">

                        <h3 class="mb-3">Top Up Saldo Waktu</h3>

                        <p class="text-muted">
                            Tarif penggunaan PC adalah Rp7.000 per jam.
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

                            <div class="mb-3">
                                <label class="form-label">
                                    Nominal Top Up (Rp)
                                </label>

                                <input type="number"
                                       name="amount"
                                       class="form-control"
                                       min="1000"
                                       max="1000000"
                                       step="1000"
                                       value="{{ old('amount') }}"
                                       placeholder="Contoh: 14000"
                                       required>
                            </div>

                            <div class="alert alert-info">
                                <strong>Contoh perhitungan:</strong>
                                <br>
                                Rp7.000 = 60 menit
                                <br>
                                Rp14.000 = 120 menit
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