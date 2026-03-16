<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\CompanyController;

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', fn() => redirect('/dashboard'));

// Protected Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Company Settings
    Route::get('/company', [CompanyController::class, 'edit'])->name('company.edit');
    Route::put('/company', [CompanyController::class, 'update'])->name('company.update');

    // Accounts (Chart of Accounts)
    Route::resource('accounts', AccountController::class);
    Route::get('/accounts/{account}/ledger', [AccountController::class, 'ledger'])->name('accounts.ledger');
    Route::get('/account-groups', [AccountController::class, 'groups'])->name('accounts.groups');
    Route::post('/account-groups', [AccountController::class, 'storeGroup'])->name('accounts.groups.store');

    // Journal Entries / Daybook
    Route::resource('journal', JournalController::class)->only(['index', 'create', 'store']);
    Route::get('/daybook', [JournalController::class, 'daybook'])->name('daybook');

    // Clients (Customers & Vendors)
    Route::resource('clients', ClientController::class);

    // Items / Inventory
    Route::resource('items', ItemController::class);
    Route::get('/stock-report', [ItemController::class, 'stockReport'])->name('items.stock_report');

    // Sales
    Route::resource('sales', SaleController::class);

    // Purchases
    Route::resource('purchases', PurchaseController::class);

    // Sales Orders
    Route::resource('sales-orders', SalesOrderController::class);

    // Purchase Orders
    Route::resource('purchase-orders', PurchaseOrderController::class);

    // Quotations
    Route::resource('quotations', QuotationController::class);

    // Collections (Receipts)
    Route::resource('collections', CollectionController::class);

    // Payments
    Route::resource('payments', PaymentController::class);

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/trial-balance', [ReportController::class, 'trialBalance'])->name('trial_balance');
        Route::get('/profit-loss', [ReportController::class, 'profitAndLoss'])->name('profit_loss');
        Route::get('/balance-sheet', [ReportController::class, 'balanceSheet'])->name('balance_sheet');
        Route::get('/sales', [ReportController::class, 'salesReport'])->name('sales');
        Route::get('/purchases', [ReportController::class, 'purchaseReport'])->name('purchases');
        Route::get('/gst', [ReportController::class, 'gstReport'])->name('gst');
        Route::get('/outstanding', [ReportController::class, 'outstandingReport'])->name('outstanding');
    });

    // API endpoints for AJAX
    Route::prefix('api')->group(function () {
        Route::get('/items/search', function (\Illuminate\Http\Request $request) {
            return \App\Models\Item::where('active', true)
                ->where(function ($q) use ($request) {
                    $q->where('name', 'like', "%{$request->q}%")
                      ->orWhere('code', 'like', "%{$request->q}%");
                })
                ->with('unit', 'taxGroup')
                ->limit(20)->get();
        });

        Route::get('/clients/search', function (\Illuminate\Http\Request $request) {
            return \App\Models\Client::where('active', true)
                ->where(function ($q) use ($request) {
                    $q->where('name', 'like', "%{$request->q}%")
                      ->orWhere('gstin', 'like', "%{$request->q}%");
                })
                ->limit(20)->get();
        });

        Route::get('/items/{item}/stock', function (\App\Models\Item $item) {
            return $item->stocks()->with('place', 'color', 'size')->get();
        });
    });
});
