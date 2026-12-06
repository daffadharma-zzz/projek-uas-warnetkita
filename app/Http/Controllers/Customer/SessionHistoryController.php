<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PcSession;
use Illuminate\Support\Facades\Auth;

class SessionHistoryController extends Controller
{
    public function index()
    {
        $riwayat = PcSession::with('pc')
            ->where('user_id', Auth::id())
            ->whereIn('status', ['completed', 'paused'])
            ->latest()
            ->paginate(10);

        return view('customer.sessions.history', compact('riwayat'));
    }
}