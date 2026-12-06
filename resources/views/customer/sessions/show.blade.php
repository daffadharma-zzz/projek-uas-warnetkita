<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesi Aktif - Warnet Kita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand">WARNET KITA | SESI CUSTOMER</span>

        <a href="{{ route('customer.dashboard') }}"
           class="btn btn-secondary btn-sm">
            Dashboard
        </a>
    </nav>

    <div class="container py-5">

        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-body text-center p-4">

                <h3 class="mb-4">Sesi Penggunaan PC</h3>

                <h5>{{ $sesi->pc->name }}</h5>

                <p class="text-muted">
                    Nomor PC: {{ $sesi->pc->pc_number }}
                </p>

                <span id="statusSesi"
                      class="badge {{ $sesi->status === 'active' ? 'bg-success' : 'bg-warning text-dark' }} mb-3">
                    {{ $sesi->status === 'active' ? 'Sedang Digunakan' : 'Sesi Dijeda' }}
                </span>

                <hr>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <p class="text-muted mb-2">Sisa Waktu</p>

                <h1 id="timer" class="display-3 fw-bold text-primary">
                    --:--:--
                </h1>

                <p class="text-muted mt-3">
                    Tarif penggunaan: Rp7.000 / jam
                </p>

                <div id="pesanSesi" class="alert alert-info mt-3">
                    Timer diperbarui berdasarkan waktu server.
                </div>

       

        @if ($sesi->status === 'active')
            <form action="{{ route('customer.session.pause') }}"
                method="POST"
                class="mt-3">
                @csrf

                <button type="submit" class="btn btn-warning w-100">
                    Jeda Sesi
                </button>
            </form>
        @elseif ($sesi->status === 'paused')
            <form action="{{ route('customer.session.resume') }}"
                method="POST"
                class="mt-3">
                @csrf

                <button type="submit" class="btn btn-success w-100">
                    Lanjutkan Sesi
                </button>
            </form>
        @endif

        @if (in_array($sesi->status, ['active', 'paused']))
            <form action="{{ route('customer.session.end') }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin mengakhiri sesi? Sisa waktu akan dikembalikan ke saldo wallet.')">

                @csrf

                <button type="submit" class="btn btn-danger mt-3">
                    Akhiri Sesi
                </button>

            </form>
        @endif

        <a href="{{ route('customer.dashboard') }}"
        class="btn btn-secondary mt-2">
            Kembali ke Dashboard
        </a>

            </div>
        </div>

    </div>

 
    <script>
        const statusUrl = @json(route('customer.session.status'));

        let intervalTimer = null;

        function formatWaktu(totalDetik) {
            const jam = Math.floor(totalDetik / 3600);
            const menit = Math.floor((totalDetik % 3600) / 60);
            const detik = totalDetik % 60;

            return String(jam).padStart(2, '0') + ':' +
                String(menit).padStart(2, '0') + ':' +
                String(detik).padStart(2, '0');
        }

        async function perbaruiTimer() {
            try {
                const response = await fetch(statusUrl, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    cache: 'no-store'
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil data timer.');
                }

                const data = await response.json();

                document.getElementById('timer').textContent =
                    formatWaktu(data.remaining_seconds);

                const statusElement = document.getElementById('statusSesi');
                const pesanElement = document.getElementById('pesanSesi');

                if (data.status === 'completed') {
                    statusElement.textContent = 'Sesi Selesai';
                    statusElement.className = 'badge bg-secondary mb-3';

                    pesanElement.textContent =
                        'Waktu penggunaan telah habis. PC sekarang tersedia kembali.';

                    if (intervalTimer !== null) {
                        clearInterval(intervalTimer);
                    }

                } else if (data.status === 'paused') {
                    statusElement.textContent = 'Sesi Dijeda';
                    statusElement.className = 'badge bg-warning text-dark mb-3';

                    pesanElement.textContent =
                        'Sesi sedang dijeda. Waktu tidak berkurang.';

                } else if (data.status === 'active') {
                    statusElement.textContent = 'Sedang Digunakan';
                    statusElement.className = 'badge bg-success mb-3';

                    pesanElement.textContent =
                        'Timer diperbarui berdasarkan waktu server.';

                } else {
                    pesanElement.textContent =
                        'Tidak ada sesi penggunaan aktif.';

                    if (intervalTimer !== null) {
                        clearInterval(intervalTimer);
                    }
                }

            } catch (error) {
                document.getElementById('pesanSesi').textContent =
                    'Tidak dapat memperbarui timer. Periksa koneksi.';
            }
        }

        perbaruiTimer();

        intervalTimer = setInterval(perbaruiTimer, 1000);
    </script>

</body>
</html>