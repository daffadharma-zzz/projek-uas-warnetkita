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
                    @if ($sesi->status === 'paused')
                        Sesi sedang dijeda. Waktu tidak berkurang.
                    @else
                        Timer berjalan berdasarkan waktu server.
                    @endif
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
        let sisaWaktu = {{ (int) $sisaWaktu }};
        const statusSesi = "{{ $sesi->status }}";

        const timerElement = document.getElementById('timer');
        const statusElement = document.getElementById('statusSesi');
        const pesanElement = document.getElementById('pesanSesi');

        function formatWaktu(totalDetik) {
            const jam = Math.floor(totalDetik / 3600);
            const menit = Math.floor((totalDetik % 3600) / 60);
            const detik = totalDetik % 60;

            return String(jam).padStart(2, '0') + ':' +
                   String(menit).padStart(2, '0') + ':' +
                   String(detik).padStart(2, '0');
        }

        function perbaruiTimer() {
            timerElement.textContent = formatWaktu(sisaWaktu);

            if (sisaWaktu <= 0) {
                timerElement.textContent = '00:00:00';
                statusElement.textContent = 'Memproses Sesi Selesai';
                statusElement.className = 'badge bg-secondary mb-3';

                pesanElement.textContent =
                    'Waktu habis. Sistem sedang memperbarui status sesi.';

                setTimeout(function () {
                    window.location.reload();
                }, 1000);

                return;
            }

            if (statusSesi === 'active') {
                sisaWaktu--;
            }
        }

        perbaruiTimer();

        setInterval(perbaruiTimer, 1000);
    </script>

</body>
</html>