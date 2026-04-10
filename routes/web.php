<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RequestController::class, 'index'])->name('home');
Route::get('/cases', [RequestController::class, 'cases'])->name('cases.index');
Route::get('/cases/{helpRequest}', [RequestController::class, 'show'])->name('cases.show');

// Shared Auth Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Feedback Route
    Route::post('/feedbacks', [\App\Http\Controllers\FeedbackController::class, 'store'])->name('feedbacks.store');
    
    // Dynamic Dashboard Route
    Route::get('/dashboard', function () {
        $role = request()->user()->role;
        if ($role === 'admin') return redirect()->route('admin.dashboard');
        if ($role === 'donor') return redirect()->route('donor.dashboard');
        if ($role === 'organization') return redirect()->route('organization.dashboard');
        return redirect()->route('requester.dashboard');
    })->name('dashboard');
});

// Requester Routes
Route::middleware(['auth', 'role:requester'])->prefix('requester')->name('requester.')->group(function () {
    Route::get('/dashboard', [RequestController::class, 'dashboard'])->name('dashboard');
    Route::get('/cases/create', [RequestController::class, 'create'])->name('cases.create');
    Route::post('/cases', [RequestController::class, 'store'])->name('cases.store');
});

// Donor Routes
Route::middleware(['auth', 'role:donor'])->prefix('donor')->name('donor.')->group(function () {
    Route::get('/dashboard', [DonationController::class, 'dashboard'])->name('dashboard');
    Route::post('/donate/{helpRequest}', [DonationController::class, 'donate'])->name('donate');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::patch('/cases/{helpRequest}/approve', [AdminController::class, 'approveCase'])->name('cases.approve');
    Route::patch('/cases/{helpRequest}/reject', [AdminController::class, 'rejectCase'])->name('cases.reject');
});

// Organization Routes
Route::middleware(['auth', 'role:organization'])->prefix('organization')->name('organization.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\OrganizationController::class, 'dashboard'])->name('dashboard');
    Route::patch('/cases/{helpRequest}/approve', [\App\Http\Controllers\OrganizationController::class, 'approveCase'])->name('cases.approve');
    Route::patch('/cases/{helpRequest}/reject', [\App\Http\Controllers\OrganizationController::class, 'rejectCase'])->name('cases.reject');
    Route::patch('/requesters/{requesterUser}/approve', [\App\Http\Controllers\OrganizationController::class, 'approveRequester'])->name('requesters.approve');
});

require __DIR__.'/auth.php';
