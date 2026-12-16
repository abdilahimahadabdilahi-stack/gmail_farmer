<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\WithdrawalController;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing', [
        'socialLinks' => SocialLink::displayLinks(),
    ]);
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');

    Route::get('/forgot-password', [PasswordResetController::class, 'showRequestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendCode'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/forgot-password/verify', [PasswordResetController::class, 'showVerifyForm'])->name('password.verify.form');
    Route::post('/forgot-password/verify', [PasswordResetController::class, 'reset'])->middleware('throttle:5,1')->name('password.verify');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function (Request $request) {
        $user = $request->user();

        if (! $user instanceof User) {
            abort(401);
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('dashboard.index', [
            'holdBalance' => $user->hold_balance,
            'recentTasks' => $user->tasks()->latest()->take(5)->get(),
            'recentWithdrawals' => $user->withdrawals()->latest()->take(5)->get(),
        ]);
    })->name('dashboard');

    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::get('/', [TaskController::class, 'index'])->name('index');
        Route::post('/', [TaskController::class, 'store'])->name('store');
        Route::get('/{task}/edit', [TaskController::class, 'edit'])->name('edit');
        Route::put('/{task}', [TaskController::class, 'update'])->name('update');
        Route::delete('/{task}', [TaskController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('withdrawals')->name('withdrawals.')->group(function () {
        Route::get('/', [WithdrawalController::class, 'index'])->name('index');
        Route::post('/', [WithdrawalController::class, 'store'])->name('store');
        Route::get('/{withdrawal}/edit', [WithdrawalController::class, 'edit'])->name('edit');
        Route::put('/{withdrawal}', [WithdrawalController::class, 'update'])->name('update');
        Route::delete('/{withdrawal}', [WithdrawalController::class, 'destroy'])->name('destroy');
    });
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/report', [AdminController::class, 'report'])->name('report');

    Route::prefix('social-links')->name('social-links.')->group(function () {
        Route::get('/', [AdminController::class, 'socialLinks'])->name('index');
        Route::post('/', [AdminController::class, 'storeSocialLink'])->name('store');
        Route::put('/{socialLink}', [AdminController::class, 'updateSocialLink'])->name('update');
        Route::delete('/{socialLink}', [AdminController::class, 'destroySocialLink'])->name('destroy');
    });

    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::get('/', [AdminController::class, 'showTasks'])->name('index');
        Route::post('/{task}/approve', [AdminController::class, 'approveTask'])->name('approve');
        Route::post('/{task}/reject', [AdminController::class, 'rejectTask'])->name('reject');
        Route::get('/{task}/edit', [AdminController::class, 'editTask'])->name('edit');
        Route::put('/{task}', [AdminController::class, 'updateTask'])->name('update');
        Route::delete('/{task}', [AdminController::class, 'destroyTask'])->name('destroy');
    });

    Route::prefix('withdrawals')->name('withdrawals.')->group(function () {
        Route::get('/', [AdminController::class, 'showWithdrawals'])->name('index');
        Route::post('/{withdrawal}/paid', [AdminController::class, 'markAsPaid'])->name('paid');
        Route::get('/{withdrawal}/edit', [AdminController::class, 'editWithdrawal'])->name('edit');
        Route::put('/{withdrawal}', [AdminController::class, 'updateWithdrawal'])->name('update');
        Route::delete('/{withdrawal}', [AdminController::class, 'destroyWithdrawal'])->name('destroy');
    });

    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [AdminController::class, 'showUsers'])->name('index');
        Route::get('/create', [AdminController::class, 'createUser'])->name('create');
        Route::post('/', [AdminController::class, 'storeUser'])->name('store');
        Route::post('/{user}/approve', [AdminController::class, 'approveUser'])->name('approve');
        Route::get('/{user}/edit', [AdminController::class, 'editUser'])->name('edit');
        Route::put('/{user}', [AdminController::class, 'updateUser'])->name('update');
        Route::delete('/{user}', [AdminController::class, 'destroyUser'])->name('destroy');
    });
});
