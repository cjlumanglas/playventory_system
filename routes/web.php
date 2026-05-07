<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\RequestController as AdminRequestController;
use App\Http\Controllers\Admin\PenaltyController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Borrower\CatalogController;
use App\Http\Controllers\Borrower\BorrowerRequestController;
use Illuminate\Support\Facades\Route;

// ============================================
// PUBLIC ROUTES
// ============================================

Route::get('/', function () {
    return view('landing');
})->name('home');


// ============================================
// AUTHENTICATED ROUTES
// ============================================

Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ============================================
// ADMIN ROUTES
// ============================================

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Items CRUD
    Route::get('/items', [ItemController::class, 'index'])->name('items');
    Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');
    Route::get('/items/{item}/show', [ItemController::class, 'show'])->name('items.show');
    Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
    Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
    
    // Borrow Requests
    Route::get('/requests', [AdminRequestController::class, 'index'])->name('requests');
    Route::post('/requests/{id}/approve', [AdminRequestController::class, 'approve'])->name('requests.approve');
    Route::post('/requests/{id}/reject', [AdminRequestController::class, 'reject'])->name('requests.reject');
    Route::post('/requests/{id}/overdue', [AdminRequestController::class, 'markOverdue'])->name('requests.overdue');
    Route::post('/requests/{id}/return', [AdminRequestController::class, 'markReturned'])->name('requests.return');
    
    // Penalties
    Route::get('/penalties', [PenaltyController::class, 'index'])->name('penalties');
    Route::post('/penalties', [PenaltyController::class, 'store'])->name('penalties.store');
    Route::post('/penalties/{id}/pay', [PenaltyController::class, 'markPaid'])->name('penalties.pay');
    Route::post('/penalties/{id}/waive', [PenaltyController::class, 'waive'])->name('penalties.waive');
    
    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::post('/users/{id}/toggle-restriction', [UserController::class, 'toggleRestriction'])->name('users.toggle-restriction');
    Route::post('/users/{id}/change-role', [UserController::class, 'changeRole'])->name('users.change-role');
    
    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');

    // POS Counter
    Route::get('/pos', [App\Http\Controllers\Admin\PosController::class, 'index'])->name('pos');
    Route::post('/pos/quick-borrow', [App\Http\Controllers\Admin\PosController::class, 'quickBorrow'])->name('pos.quick-borrow');
    Route::post('/pos/quick-return', [App\Http\Controllers\Admin\PosController::class, 'quickReturn'])->name('pos.quick-return');
    Route::post('/pos/pay-penalty', [App\Http\Controllers\Admin\PosController::class, 'payPenalty'])->name('pos.pay-penalty');
    Route::get('/pos/receipt/{type}/{id}', [App\Http\Controllers\Admin\PosController::class, 'receipt'])->name('pos.receipt');
    Route::get('/pos/search-items', [App\Http\Controllers\Admin\PosController::class, 'searchItems'])->name('pos.search-items');
    Route::get('/pos/search-users', [App\Http\Controllers\Admin\PosController::class, 'searchUsers'])->name('pos.search-users');

    // POS Counter
    Route::get('/pos', [App\Http\Controllers\Admin\PosController::class, 'index'])->name('pos');
    Route::post('/pos/quick-borrow', [App\Http\Controllers\Admin\PosController::class, 'quickBorrow'])->name('pos.quick-borrow');
    Route::post('/pos/quick-return', [App\Http\Controllers\Admin\PosController::class, 'quickReturn'])->name('pos.quick-return');
    Route::post('/pos/pay-penalty', [App\Http\Controllers\Admin\PosController::class, 'payPenalty'])->name('pos.pay-penalty');
    Route::post('/pos/report-lost', [App\Http\Controllers\Admin\PosController::class, 'reportLost'])->name('pos.report-lost');
    Route::post('/pos/mark-replaced', [App\Http\Controllers\Admin\PosController::class, 'markReplaced'])->name('pos.mark-replaced');
    Route::get('/pos/lost-items', [App\Http\Controllers\Admin\PosController::class, 'lostItems'])->name('pos.lost-items');
    Route::get('/pos/receipt/{type}/{id}', [App\Http\Controllers\Admin\PosController::class, 'receipt'])->name('pos.receipt');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{id}/details', [UserController::class, 'getUserDetails'])->name('users.details');
    Route::post('/users/{id}/toggle-restriction', [UserController::class, 'toggleRestriction'])->name('users.toggle-restriction');
    Route::post('/users/{id}/change-role', [UserController::class, 'changeRole'])->name('users.change-role');

// Reports
Route::get('/reports', [ReportController::class, 'index'])->name('reports');


});


// ============================================
// BORROWER ROUTES
// ============================================

Route::middleware(['auth', 'verified'])->prefix('borrower')->name('borrower.')->group(function () {
    
    // Catalog
    Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
    Route::get('/item/{id}', [CatalogController::class, 'show'])->name('item-detail');
    Route::post('/borrow/{item}', [CatalogController::class, 'borrow'])->name('borrow');
    
    // My Requests
    Route::get('/my-requests', [BorrowerRequestController::class, 'index'])->name('my-requests');
    Route::post('/cancel/{id}', [BorrowerRequestController::class, 'cancel'])->name('cancel');
    Route::post('/return/{id}', [BorrowerRequestController::class, 'return'])->name('return');

    // Export
    Route::get('/export/history', [App\Http\Controllers\Borrower\ExportController::class, 'history'])->name('export.history');
    Route::get('/export/pdf', [App\Http\Controllers\Borrower\ExportController::class, 'pdf'])->name('export.pdf');
});


// ============================================
// AUTH ROUTES
// ============================================

require __DIR__.'/auth.php';