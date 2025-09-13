<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberSubscriptionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReceiptController;
use App\Livewire\Member\ExtendSubscriptionComponent;
use App\Http\Controllers\InvoiceController;
use App\Livewire\Member\RegistrationComponent;
use App\Livewire\Pos\PosComponent;
use App\Livewire\Stock\OpnameComponent;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Rute default yang mengarahkan ke halaman login
Route::get('/', function () {
    return view('auth.login');
});

// Grup rute yang memerlukan otentikasi
Route::middleware('auth')->group(function () {

    // --- RUTE 'PINTU GERBANG' SETELAH LOGIN ---
    Route::get('/home', function () {
        $role = Auth::user()->role;
        if ($role == 'admin') {
            return redirect()->route('dashboard');
        } elseif ($role == 'cashier') {
            return redirect()->route('pos.index');
        }
    })->name('home');


    // Rute profil yang bisa diakses semua peran
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- GRUP RUTE HANYA UNTUK ADMIN ---
    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('products', ProductController::class);
        Route::get('/stock-opname', OpnameComponent::class)->name('stock.opname');
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/sales', [ReportController::class, 'salesReport'])->name('sales');
            Route::get('/memberships', [ReportController::class, 'membershipsReport'])->name('memberships');
            Route::get('/stock', [ReportController::class, 'stockReport'])->name('stock');
            // Rute untuk mengekspor laporan
            Route::get('/sales/export/{type}', [ReportController::class, 'exportSales'])->name('sales.export');
            Route::get('/memberships/export/{type}', [ReportController::class, 'exportMemberships'])->name('memberships.export');
            Route::get('/stock/export/{type}', [ReportController::class, 'exportStock'])->name('stock.export');
        });
    });

    // --- GRUP RUTE UNTUK ADMIN DAN KASIR ---
    Route::middleware('role:admin,cashier')->group(function () {
        Route::get('/members/create', RegistrationComponent::class)->name('members.create');
        Route::resource('members', MemberController::class)->except(['create']);
        Route::get('/members/{member}/extend', ExtendSubscriptionComponent::class)->name('subscriptions.extend');
        Route::get('/members/{member}/subscribe', [MemberSubscriptionController::class, 'create'])->name('subscriptions.create');
        Route::post('/members/{member}/subscribe', [MemberSubscriptionController::class, 'store'])->name('subscriptions.store');
        Route::get('/invoice/{sale}', [InvoiceController::class, 'show'])->name('invoice.show');
        Route::get('/pos', PosComponent::class)->name('pos.index');
        Route::get('/receipt/membership/{subscription}', [ReceiptController::class, 'showMembershipReceipt'])->name('receipt.membership');
    });
});

// Memuat rute otentikasi (login, register, logout, etc.) yang dibuat oleh Laravel Breeze
require __DIR__ . '/auth.php';
