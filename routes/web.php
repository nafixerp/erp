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
use App\Http\Controllers\SalesReturnController;
use App\Http\Controllers\PurchaseReturnController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\CreditDebitNoteController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\BankReconciliationController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\DeliveryChallanController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ActivityLogController;

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', fn() => redirect('/dashboard'));

// Language Switch
Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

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

    // Sales Returns
    Route::resource('sales-returns', SalesReturnController::class);

    // Purchase Returns
    Route::resource('purchase-returns', PurchaseReturnController::class);

    // Stock Transfers
    Route::resource('transfers', TransferController::class);

    // Credit/Debit Notes
    Route::resource('credit-debit-notes', CreditDebitNoteController::class);

    // Sales Orders
    Route::resource('sales-orders', SalesOrderController::class);

    // Purchase Orders
    Route::resource('purchase-orders', PurchaseOrderController::class);

    // Quotations
    Route::resource('quotations', QuotationController::class);

    // Delivery Challans
    Route::resource('delivery-challans', DeliveryChallanController::class);

    // Collections (Receipts)
    Route::resource('collections', CollectionController::class);

    // Payments
    Route::resource('payments', PaymentController::class);

    // Expenses
    Route::resource('expenses', ExpenseController::class);
    Route::resource('expense-categories', ExpenseCategoryController::class)->except(['show']);

    // Payroll
    Route::resource('payroll', PayrollController::class);
    Route::post('/payroll/{payroll}/approve', [PayrollController::class, 'approve'])->name('payroll.approve');
    Route::post('/payroll/{payroll}/pay', [PayrollController::class, 'markPaid'])->name('payroll.pay');

    // Bank Reconciliation
    Route::resource('bank-reconciliation', BankReconciliationController::class);
    Route::post('/bank-reconciliation/{bank_reconciliation}/reconcile', [BankReconciliationController::class, 'reconcile'])->name('bank-reconciliation.reconcile');

    // Budgets
    Route::resource('budgets', BudgetController::class);

    // Projects & Tasks
    Route::resource('projects', ProjectController::class);
    Route::resource('projects.tasks', TaskController::class)->shallow();
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.status');

    // Staff / HR
    Route::resource('staff', StaffController::class);
    Route::get('/staff/{staff}/attendance', [StaffController::class, 'attendance'])->name('staff.attendance');
    Route::get('/staff/{staff}/leaves', [StaffController::class, 'leaves'])->name('staff.leaves');

    // User Management
    Route::resource('users', UserController::class);

    // Currencies
    Route::resource('currencies', CurrencyController::class)->except(['show']);
    Route::post('/currencies/{currency}/set-base', [CurrencyController::class, 'setBase'])->name('currencies.set_base');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/{notification}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read_all');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');

    // Activity Log
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/trial-balance', [ReportController::class, 'trialBalance'])->name('trial_balance');
        Route::get('/profit-loss', [ReportController::class, 'profitAndLoss'])->name('profit_loss');
        Route::get('/balance-sheet', [ReportController::class, 'balanceSheet'])->name('balance_sheet');
        Route::get('/sales', [ReportController::class, 'salesReport'])->name('sales');
        Route::get('/purchases', [ReportController::class, 'purchaseReport'])->name('purchases');
        Route::get('/gst', [ReportController::class, 'gstReport'])->name('gst');
        Route::get('/outstanding', [ReportController::class, 'outstandingReport'])->name('outstanding');
        Route::get('/aging', [ReportController::class, 'agingReport'])->name('aging');
        Route::get('/item-wise', [ReportController::class, 'itemWiseReport'])->name('item_wise');
        Route::get('/salesman-wise', [ReportController::class, 'salesmanWiseReport'])->name('salesman_wise');
        Route::get('/vat', [ReportController::class, 'vatReport'])->name('vat');
        Route::get('/cash-flow', [ReportController::class, 'cashFlowReport'])->name('cash_flow');
    });

    // Print / PDF
    Route::get('/print/sale/{sale}', [SaleController::class, 'print'])->name('sales.print');
    Route::get('/print/purchase/{purchase}', [PurchaseController::class, 'print'])->name('purchases.print');
    Route::get('/print/quotation/{quotation}', [QuotationController::class, 'print'])->name('quotations.print');
    Route::get('/print/collection/{collection}', [CollectionController::class, 'print'])->name('collections.print');
    Route::get('/print/payment/{payment}', [PaymentController::class, 'print'])->name('payments.print');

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

        Route::get('/accounts/search', function (\Illuminate\Http\Request $request) {
            return \App\Models\Account::where('active', true)
                ->where('name', 'like', "%{$request->q}%")
                ->with('group')
                ->limit(20)->get();
        });

        Route::get('/currency/convert', function (\Illuminate\Http\Request $request) {
            $service = app(\App\Services\CurrencyService::class);
            return ['result' => $service->convert($request->amount, $request->from, $request->to)];
        });
    });
});
