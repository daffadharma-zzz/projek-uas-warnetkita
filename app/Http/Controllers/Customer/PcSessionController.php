    <?php

    namespace App\Http\Controllers\Customer;

    use App\Models\TimeWallet;
    use Illuminate\Validation\ValidationException;
    use App\Http\Controllers\Controller;
    use App\Models\PcSession;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\DB;

    class PcSessionController extends Controller
    {
        public function show()
        {
            $sesi = PcSession::with('pc')
                ->where('user_id', Auth::id())
                ->whereIn('status', ['active', 'paused'])
                ->latest()
                ->first();

            if (!$sesi) {
                return redirect()->route('customer.pcs.index')
                    ->with('error', 'Kamu belum memiliki sesi penggunaan PC.');
            }

            $sisaWaktu = (int) $sesi->remaining_seconds;

            if ($sesi->status === 'active' && $sesi->started_at) {
                $waktuBerjalan = max(
                    0,
                    now()->timestamp - $sesi->started_at->timestamp
                );

                $sisaWaktu = max(
                    0,
                    $sisaWaktu - $waktuBerjalan
                );
            }

            return view('customer.sessions.show', compact(
                'sesi',
                'sisaWaktu'
            ));
        }

        public function status()
        {
            $hasil = DB::transaction(function () {

                $sesi = PcSession::where('user_id', Auth::id())
                    ->whereIn('status', ['active', 'paused'])
                    ->lockForUpdate()
                    ->latest()
                    ->first();

                if (!$sesi) {
                    return [
                        'status' => 'none',
                        'remaining_seconds' => 0,
                    ];
                }

                $sisaWaktu = (int) $sesi->remaining_seconds;

                if ($sesi->status === 'active' && $sesi->started_at) {
                    $waktuBerjalan = max(
                        0,
                        now()->timestamp - $sesi->started_at->timestamp
                    );

                    $sisaWaktu = max(
                        0,
                        $sisaWaktu - $waktuBerjalan
                    );

                    if ($sisaWaktu <= 0) {
                        $sesi->update([
                            'remaining_seconds' => 0,
                            'status' => 'completed',
                            'ended_at' => now(),
                        ]);

                        $sesi->pc()->update([
                            'status' => 'available',
                        ]);

                        return [
                            'status' => 'completed',
                            'remaining_seconds' => 0,
                        ];
                    }
                }

                return [
                    'status' => $sesi->status,
                    'remaining_seconds' => $sisaWaktu,
                ];
            });

            return response()->json($hasil);
        }
        public function pause()
        {
            DB::transaction(function () {

                $sesi = PcSession::where('user_id', Auth::id())
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->latest()
                    ->firstOrFail();

                $waktuBerjalan = max(
                    0,
                    now()->timestamp - $sesi->started_at->timestamp
                );

                $sisaWaktu = max(
                    0,
                    $sesi->remaining_seconds - $waktuBerjalan
                );

                if ($sisaWaktu <= 0) {
                    $sesi->update([
                        'remaining_seconds' => 0,
                        'status' => 'completed',
                        'ended_at' => now(),
                    ]);

                    $sesi->pc()->update([
                        'status' => 'available',
                    ]);

                    return;
                }

                $sesi->update([
                    'remaining_seconds' => $sisaWaktu,
                    'status' => 'paused',
                    'paused_at' => now(),
                ]);

                $sesi->pc()->update([
                    'status' => 'available',
                ]);
            });

            return redirect()->route('customer.session.show')
                ->with('success', 'Sesi berhasil dijeda.');
        }
        public function resume()
        {
            DB::transaction(function () {

                $sesi = PcSession::where('user_id', Auth::id())
                    ->where('status', 'paused')
                    ->lockForUpdate()
                    ->latest()
                    ->firstOrFail();

                $pc = $sesi->pc()
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($sesi->remaining_seconds <= 0) {
                    throw new \RuntimeException(
                        'Sisa waktu sudah habis.'
                    );
                }

                if ($pc->status !== 'available') {
                    throw new \RuntimeException(
                        'PC sebelumnya sedang digunakan customer lain.'
                    );
                }

                $sesi->update([
                    'status' => 'active',
                    'started_at' => now(),
                    'paused_at' => null,
                ]);

                $pc->update([
                    'status' => 'in_use',
                ]);
            });

            return redirect()->route('customer.session.show')
                ->with('success', 'Sesi berhasil dilanjutkan.');
        }

            public function end()
        {
            DB::transaction(function () {

                $sesi = PcSession::where('user_id', Auth::id())
                    ->whereIn('status', ['active', 'paused'])
                    ->lockForUpdate()
                    ->latest()
                    ->first();

                if (!$sesi) {
                    throw ValidationException::withMessages([
                        'session' => 'Tidak ada sesi aktif yang bisa diakhiri.'
                    ]);
                }

                $sisaWaktu = (int) $sesi->remaining_seconds;

                if ($sesi->status === 'active' && $sesi->started_at) {
                    $waktuBerjalan = max(
                        0,
                        now()->timestamp - $sesi->started_at->timestamp
                    );

                    $sisaWaktu = max(
                        0,
                        $sisaWaktu - $waktuBerjalan
                    );
                }

                $wallet = TimeWallet::where('user_id', Auth::id())
                    ->lockForUpdate()
                    ->firstOrFail();

                $wallet->increment('balance_seconds', $sisaWaktu);

                $sesi->update([
                    'remaining_seconds' => 0,
                    'status' => 'completed',
                    'ended_at' => now(),
                ]);

                $sesi->pc()->update([
                    'status' => 'available',
                ]);
            });

            return redirect()->route('customer.dashboard')
                ->with('success', 'Sesi berhasil diakhiri. Sisa waktu telah dikembalikan ke saldo wallet.');
        }
    }