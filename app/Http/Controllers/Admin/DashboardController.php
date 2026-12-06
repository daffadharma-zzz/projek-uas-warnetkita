<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pc;
use App\Models\User;
use App\Models\PcSession;

class DashboardController extends Controller
{

    public function index()
    {
        $totalPc = Pc::count();

        $pcDigunakan = Pc::where('status', 'in_use')->count();

        $totalCustomer = User::where('role', 'customer')->count();

        $sesiBerjalan = PcSession::with(['user', 'pc'])
            ->whereIn('status', ['active', 'paused'])
            ->latest()
            ->get();

        return view('admin.dashboard', compact(
            'totalPc',
            'pcDigunakan',
            'totalCustomer',
            'sesiBerjalan'
        ));
    }
}