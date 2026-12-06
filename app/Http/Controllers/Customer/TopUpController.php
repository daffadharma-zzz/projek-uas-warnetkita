<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TimeWallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TopUpController extends Controller
{
    // Menampilkan halaman Top Up
    public function create()
    {
        return view('customer.topup.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1000|max:1000000',
        ]);

        $amount = (int) $validated['amount'];

        $minutes = (int) floor($amount * 60 / 7000);

        if ($minutes < 1) {
            return back()->withErrors([
                'amount' => 'Nominal terlalu kecil untuk mendapatkan waktu.'
            ])->withInput();
        }

        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'invoice_number' => 'INV-' . strtoupper(Str::random(10)),
            'amount' => $amount,
            'purchased_seconds' => $minutes * 60,
            'payment_method' => 'qris',
            'payment_status' => 'pending',
        ]);

        return redirect()->route(
            'customer.topup.payment',
            $transaction->id
        );
    }

    public function payment($id)
    {
        $transaction = Transaction::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('customer.topup.payment', compact('transaction'));
    }

    public function confirm($id)
    {
        DB::transaction(function () use ($id) {
            $transaction = Transaction::where('user_id', auth()->id())
                ->lockForUpdate()
                ->findOrFail($id);

            if ($transaction->payment_status === 'paid') {
                return;
            }

            if ($transaction->payment_status !== 'pending') {
                abort(403, 'Transaksi tidak dapat dibayar.');
            }

            $wallet = TimeWallet::where('user_id', auth()->id())
                ->lockForUpdate()
                ->firstOrFail();

            $wallet->increment(
                'balance_seconds',
                $transaction->purchased_seconds
            );

            $transaction->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);
        });

        return redirect()->route('customer.dashboard')
            ->with('success', 'Pembayaran berhasil! Saldo waktu sudah ditambahkan.');
    }
}