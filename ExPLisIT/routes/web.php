<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\BoarderController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('dashboard');
        }

        if ($user->role === 'boarder') {
            return redirect()->route('boarder.dashboard');
        }

        return redirect()->route('home');
    }

    return app(PageController::class)->home();
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register-group', [PageController::class, 'registerGroup'])->name('register.group');
    Route::post('/register-group', [PageController::class, 'registerGroupSubmit'])->name('register.group.submit');

    Route::get('/register-boarder', [PageController::class, 'registerBoarder'])->name('register.boarder');
    Route::post('/register-boarder', [PageController::class, 'registerBoarderSubmit'])->name('register.boarder.submit');

    Route::get('/admin-login', [PageController::class, 'adminLogin'])->name('admin.login');
    Route::post('/admin-login', [PageController::class, 'adminLoginSubmit'])->name('admin.login.submit');
    Route::get('/boarder-login', [PageController::class, 'boarderLogin'])->name('boarder.login');
    Route::post('/boarder-login', [PageController::class, 'boarderLoginSubmit'])->name('boarder.login.submit');

    Route::get('/pending-approval', [PageController::class, 'pendingApproval'])->name('pending.approval');
    Route::get('/group-created/{group}', [PageController::class, 'groupCreated'])->name('group.created');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/boarder-dashboard', [PageController::class, 'boarderDashboard'])->name('boarder.dashboard');

    // Boarder approval routes (admin-only, protected in controller)
    Route::post('boarders/{boarder}/approve', [BoarderController::class, 'approve'])->name('boarder.approve');
    Route::delete('boarders/{boarder}/reject', [BoarderController::class, 'reject'])->name('boarder.reject');

    // Optional: admin views for boarders
    Route::get('boarders', [BoarderController::class, 'index'])->name('boarders.index');
    Route::get('boarders/pending', [BoarderController::class, 'pending'])->name('boarders.pending');

    // Admin resources (protected in controller)
    Route::resource('groups', GroupController::class);
    Route::resource('expenses', ExpenseController::class);

    // Transactions
    Route::get('transactions', [\App\Http\Controllers\TransactionController::class, 'index'])
        ->name('transactions.index');

    // Transactions actions (mark complete / cancel)
    Route::post('transactions/{transaction}/complete', [\App\Http\Controllers\TransactionController::class, 'complete'])
        ->name('transactions.complete');

    Route::post('transactions/{transaction}/cancel', [\App\Http\Controllers\TransactionController::class, 'cancel'])
        ->name('transactions.cancel');

    // Reports
    Route::get('reports', [\App\Http\Controllers\ReportController::class, 'index'])
        ->name('reports.index');
});