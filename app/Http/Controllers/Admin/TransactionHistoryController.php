<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;

class TransactionHistoryController extends Controller
{
    public function index()
    {
        $transaksi = Transaction::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.transactions.index', compact('transaksi'));
    }
}
