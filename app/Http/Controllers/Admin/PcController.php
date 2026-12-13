<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Pc;
use App\Models\PcSession;
use App\Models\TimeWallet;
use Illuminate\Support\Facades\DB;

class PcController extends Controller
{
    public function index()
    {
        $pcs = Pc::orderBy('pc_number', 'asc')->get();

        return view('admin.pcs.index', compact('pcs'));
    }

    public function create()
    {
        return view('admin.pcs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pc_number' => 'required|string|max:50|unique:pcs,pc_number',
            'name' => 'required|string|max:255',
            'status' => 'required|in:available,maintenance,inactive',
            'description' => 'nullable|string',
        ]);

        Pc::create($validated);

        return redirect()
            ->route('admin.pcs.index')
            ->with('success', 'PC berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pc = Pc::findOrFail($id);

        return view('admin.pcs.edit', compact('pc'));
    }

    public function update(Request $request, $id)
    {
        $pc = Pc::findOrFail($id);

        $validated = $request->validate([
            'pc_number' => 'required|string|max:50|unique:pcs,pc_number,' . $pc->id,
            'name' => 'required|string|max:255',
            'status' => 'required|in:available,in_use,maintenance,inactive',
            'description' => 'nullable|string',
        ]);

        DB::transaction(function () use ($pc, $validated) {

            $pc = Pc::where('id', $pc->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $pc->status === 'in_use' &&
                $validated['status'] === 'available'
            ) {
                $sesi = PcSession::where('pc_id', $pc->id)
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->latest()
                    ->first();

                if ($sesi) {
                    $sisaWaktu = (int) $sesi->remaining_seconds;

                    if ($sesi->started_at) {
                        $waktuBerjalan = max(
                            0,
                            now()->timestamp - $sesi->started_at->timestamp
                        );

                        $sisaWaktu = max(
                            0,
                            $sisaWaktu - $waktuBerjalan
                        );
                    }

                    if ($sisaWaktu > 0) {
                        $wallet = TimeWallet::where('user_id', $sesi->user_id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        $wallet->increment('balance_seconds', $sisaWaktu);
                    }

                    $sesi->update([
                        'remaining_seconds' => 0,
                        'status' => 'completed',
                        'ended_at' => now(),
                    ]);
                }
            }

            $pc->update($validated);
        });

        return redirect()
            ->route('admin.pcs.index')
            ->with('success', 'Data PC berhasil diperbarui. Jika ada sesi aktif, sesi telah diakhiri dan sisa waktu dikembalikan ke wallet.');
    }

    public function destroy($id)
    {
        $pc = Pc::findOrFail($id);

        if ($pc->sessions()->exists()) {
            return redirect()->route('admin.pcs.index')
                ->with('error', 'PC tidak bisa dihapus karena memiliki riwayat sesi. Ubah statusnya menjadi inactive.');
        }

        $pc->delete();

        return redirect()->route('admin.pcs.index')
            ->with('success', 'PC berhasil dihapus.');
    }
}
