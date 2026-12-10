<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pc;
use App\Models\PcSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PcSelectionController extends Controller
{
    public function index()
    {
        $pcs = Pc::where('status', 'available')
            ->orderBy('pc_number', 'asc')
            ->get();

        $customer = Auth::user();

        $saldoWaktu = $customer->timeWallet
            ? $customer->timeWallet->balance_seconds
            : 0;

        return view('customer.pcs.index', compact(
            'pcs',
            'saldoWaktu'
        ));
    }


    public function store($id)
    {
        DB::transaction(function () use ($id) {

            $sesiLama = PcSession::where('user_id', Auth::id())
                ->whereIn('status', ['active', 'paused'])
                ->lockForUpdate()
                ->exists();

            if ($sesiLama) {
                throw ValidationException::withMessages([
                    'pc' => 'Kamu masih memiliki sesi sebelumnya. Selesaikan atau lanjutkan sesi tersebut terlebih dahulu.'
                ]);
            }

            $wallet = Auth::user()
                ->timeWallet()
                ->lockForUpdate()
                ->firstOrFail();

            if ($wallet->balance_seconds <= 0) {
                throw ValidationException::withMessages([
                    'pc' => 'Saldo waktu kamu kosong. Silakan Top Up terlebih dahulu.'
                ]);
            }

            $pc = Pc::where('status', 'available')
                ->lockForUpdate()
                ->findOrFail($id);

            $sisaWaktu = $wallet->balance_seconds;

            $wallet->update([
                'balance_seconds' => 0,
            ]);

            PcSession::create([
                'user_id' => Auth::id(),
                'pc_id' => $pc->id,
                'started_at' => now(),
                'paused_at' => null,
                'ended_at' => null,
                'remaining_seconds' => $sisaWaktu,
                'status' => 'active',
            ]);

            $pc->update([
                'status' => 'in_use',
            ]);
        });

        return redirect()->route('customer.session.show')
            ->with('success', 'Sesi berhasil dimulai. Selamat menggunakan PC!');
    }

}