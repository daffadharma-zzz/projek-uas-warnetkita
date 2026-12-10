<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\PcSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\TimeWallet;

class AuthController extends Controller
{

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('customer.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.'
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = $validated['password'];
        $user->role = 'customer';
        $user->save();

        TimeWallet::create([
            'user_id' => $user->id,
            'balance_seconds' => 0,
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('customer.dashboard');
    }



    public function logout(Request $request)
    {
        DB::transaction(function () {

            $sesi = PcSession::where('user_id', Auth::id())
                ->where('status', 'active')
                ->lockForUpdate()
                ->latest()
                ->first();

            if ($sesi) {
                $waktuBerjalan = max(
                    0,
                    now()->timestamp - $sesi->started_at->timestamp
                );

                $sisaWaktu = max(
                    0,
                    $sesi->remaining_seconds - $waktuBerjalan
                );

                if ($sisaWaktu <= 0) {
                    $sesi->update([
                        'remaining_seconds' => 0,
                        'status' => 'completed',
                        'ended_at' => now(),
                    ]);
                } else {
                    $sesi->update([
                        'remaining_seconds' => $sisaWaktu,
                        'status' => 'paused',
                        'paused_at' => now(),
                    ]);
                }

                $sesi->pc()->update([
                    'status' => 'available',
                ]);
            }
        });

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu berhasil logout.');
    }

}