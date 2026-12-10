
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::where('role', 'customer')
            ->with([
                'timeWallet',
                'pcSessions' => function ($query) {
                    $query->with('pc')
                        ->whereIn('status', ['active', 'paused'])
                        ->latest();
                }
            ])
            ->orderBy('name', 'asc')
            ->get();

        $totalCustomer = $customers->count();

        return view('admin.customers.index', compact(
            'customers',
            'totalCustomer'
        ));
    }
}
