<?php

use App\Http\Controllers\Admin\SessionHistoryController;
use App\Http\Controllers\Admin\TransactionHistoryController;
use App\Http\Controllers\Customer\SessionHistoryController as CustomerSessionHistoryController;
use App\Http\Controllers\Customer\TransactionHistoryController as CustomerTransactionHistoryController;
use App\Http\Controllers\Customer\PcSessionController;
use App\Http\Controllers\Customer\PcSelectionController;
use App\Http\Controllers\Customer\TopUpController;
use App\Http\Controllers\Admin\PcController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

    
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

Route::middleware('auth')->group(function () {

    Route::get('/admin/sessions', function () {
    if (auth()->user()->role !== 'admin') {
        abort(403);
    }

        return app(SessionHistoryController::class)->index();
    })->name('admin.sessions.history');    

    Route::get('/admin/pcs/{id}/edit', function ($id) {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return app(PcController::class)->edit($id);
    })->name('admin.pcs.edit');

    Route::get('/admin/transactions', function () {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return app(TransactionHistoryController::class)->index();
    })->name('admin.transactions.index');

    Route::get('/customer/transactions', [CustomerTransactionHistoryController::class, 'index'])
        ->name('customer.transactions.index');

    Route::get('/customer/session-history', [CustomerSessionHistoryController::class, 'index'])
        ->name('customer.session.history');

    Route::get('/customer/session', [PcSessionController::class, 'show'])
        ->name('customer.session.show');

    Route::post('/customer/session/pause', [PcSessionController::class, 'pause'])
        ->name('customer.session.pause');
    
    Route::post('/customer/session/resume', [PcSessionController::class, 'resume'])
        ->name('customer.session.resume');

    Route::post('/customer/session/end', [PcSessionController::class, 'end'])
        ->name('customer.session.end');

    Route::get('/customer/pcs', [PcSelectionController::class, 'index'])
        ->name('customer.pcs.index');

    Route::post('/customer/pcs/{id}/start', [PcSelectionController::class, 'store'])
        ->name('customer.pcs.start');

    Route::put('/admin/pcs/{id}', function ($id) {
        if (auth()->user()->role !== 'admin') {
            abort(403);
    }

    return app(PcController::class)->update(request(), $id);
})->name('admin.pcs.update');

    Route::get('/admin/pcs/create', function () {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return app(PcController::class)->create();
    })->name('admin.pcs.create');

    Route::post('/admin/pcs', function () {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return app(PcController::class)->store(request());
    })->name('admin.pcs.store');

    Route::get('/admin/pcs', function () {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return app(PcController::class)->index();
    })->name('admin.pcs.index');

    Route::get('/admin/dashboard', function () {
    if (auth()->user()->role !== 'admin') {
        abort(403);
    }

    return app(DashboardController::class)->index();
    })->name('admin.dashboard');

    Route::get('/customer/dashboard', function () {
        if (auth()->user()->role !== 'customer') {
            abort(403);
        }

        return app(CustomerDashboardController::class)->index();
    })->name('customer.dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/customer/topup', [TopUpController::class, 'create'])
        ->name('customer.topup.create');

    Route::post('/customer/topup', [TopUpController::class, 'store'])
        ->name('customer.topup.store');

    Route::get('/customer/topup/{id}/payment', [TopUpController::class, 'payment'])
        ->name('customer.topup.payment');

    Route::post('/customer/topup/{id}/confirm', [TopUpController::class, 'confirm'])
        ->name('customer.topup.confirm');

    Route::delete('/admin/pcs/{id}', function ($id) {
    if (auth()->user()->role !== 'admin') abort(403);
    return app(PcController::class)->destroy($id);
})->name('admin.pcs.destroy');

});
