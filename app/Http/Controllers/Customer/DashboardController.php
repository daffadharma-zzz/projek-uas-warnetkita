<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $customer = Auth::user();

        $saldoWaktu = $customer->timeWallet
            ? $customer->timeWallet->balance_seconds
            : 0;

        $sesiAktif = $customer->pcSessions()
            ->whereIn('status', ['active', 'paused'])
            ->latest()
            ->first();

        return view('customer.dashboard', compact(
            'customer',
            'saldoWaktu',
            'sesiAktif'
        ));
    }
}