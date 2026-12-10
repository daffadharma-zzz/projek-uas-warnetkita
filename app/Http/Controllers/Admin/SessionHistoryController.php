<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PcSession;

class SessionHistoryController extends Controller
{
    public function index()
    {
        $riwayat = PcSession::with(['user', 'pc'])
            ->whereIn('status', ['completed', 'paused'])
            ->latest()
            ->paginate(10);

        return view('admin.sessions.history', compact('riwayat'));
    }
}
