<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pc;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPc = Pc::count();

        $pcDigunakan = Pc::where('status', 'in_use')->count();

        $totalCustomer = User::where('role', 'customer')->count();

        return view('admin.dashboard', compact(
            'totalPc',
            'pcDigunakan',
            'totalCustomer'
        ));
    }
}