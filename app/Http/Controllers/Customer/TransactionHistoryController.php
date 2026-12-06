<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class TransactionHistoryController extends Controller
{
    public function index()
    {
        $transaksi = Transaction::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('customer.transactions.index', compact('transaksi'));
    }
}