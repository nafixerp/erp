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
use App\Http\Controllers\RateController;
use App\Http\Controllers\ItemGroupController;
use App\Http\Controllers\ItemSubGroupController;
use App\Http\Controllers\PurityTypeController;
use App\Http\Controllers\StockTypeController;
use App\Http\Controllers\BillPrefixController;
use App\Http\Controllers\MCTableController;
use App\Http\Controllers\WastageTableController;
use App\Http\Controllers\PartyMCTableController;
use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\RefineryController;
use App\Http\Controllers\ItemAdjustmentController;
use App\Http\Controllers\StockVerificationController;
use App\Http\Controllers\OtherItemController;
use App\Http\Controllers\PdcController;
use App\Http\Controllers\BillwiseReceiptController;
use App\Http\Controllers\BillwisePaymentController;
use App\Http\Controllers\AccountTransferController;
use App\Http\Controllers\ExpenseVoucherController;
use App\Http\Controllers\CampaignController;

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

    // ===== NEW MODULES =====

    // Rate Management
    Route::get('/rates', [RateController::class, 'index'])->name('rates.index');
    Route::post('/rates', [RateController::class, 'update'])->name('rates.update');
    Route::get('/rates/history', [RateController::class, 'history'])->name('rates.history');

    // Master Data - Item Classification
    Route::resource('item-groups', ItemGroupController::class);
    Route::resource('item-sub-groups', ItemSubGroupController::class);
    Route::resource('purity-types', PurityTypeController::class);
    Route::resource('stock-types', StockTypeController::class);
    Route::resource('bill-prefixes', BillPrefixController::class);

    // MC / Wastage Tables
    Route::resource('mc-table', MCTableController::class);
    Route::resource('wastage-table', WastageTableController::class);
    Route::resource('party-mc-table', PartyMCTableController::class);

    // Barcode System
    Route::resource('barcodes', BarcodeController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('/barcodes/multi-create', [BarcodeController::class, 'multiCreate'])->name('barcodes.multi-create');
    Route::post('/barcodes/multi-store', [BarcodeController::class, 'multiStore'])->name('barcodes.multi-store');

    // Repair Module
    Route::resource('repairs', RepairController::class);

    // Refinery Module
    Route::resource('refinery', RefineryController::class)->only(['index', 'create', 'store', 'show']);

    // Item Adjustments
    Route::resource('item-adjustments', ItemAdjustmentController::class)->only(['index', 'create', 'store', 'show']);

    // Stock Verification
    Route::resource('stock-verifications', StockVerificationController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/stock-verifications/{stockVerification}/approve', [StockVerificationController::class, 'approve'])->name('stock-verifications.approve');

    // Other Items
    Route::resource('other-items', OtherItemController::class);

    // PDC (Post-Dated Cheque)
    Route::resource('pdc', PdcController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/pdc/{pdc}/clear', [PdcController::class, 'clear'])->name('pdc.clear');
    Route::post('/pdc/{pdc}/bounce', [PdcController::class, 'bounce'])->name('pdc.bounce');

    // Billwise Receipts & Payments
    Route::resource('billwise-receipts', BillwiseReceiptController::class)->only(['index', 'create', 'store', 'show']);
    Route::resource('billwise-payments', BillwisePaymentController::class)->only(['index', 'create', 'store', 'show']);

    // Account Transfers
    Route::resource('account-transfers', AccountTransferController::class)->only(['index', 'create', 'store', 'show']);

    // Expense Vouchers
    Route::resource('expense-vouchers', ExpenseVoucherController::class)->only(['index', 'create', 'store', 'show']);

    // Customer Campaigns (CRM)
    Route::resource('campaigns', CampaignController::class)->only(['index', 'create', 'store', 'show']);

    // Reports (existing + new)
    Route::prefix('reports')->name('reports.')->group(function () {
        // Financial Reports
        Route::get('/trial-balance', [ReportController::class, 'trialBalance'])->name('trial_balance');
        Route::get('/profit-loss', [ReportController::class, 'profitAndLoss'])->name('profit_loss');
        Route::get('/balance-sheet', [ReportController::class, 'balanceSheet'])->name('balance_sheet');
        Route::get('/cash-flow', [ReportController::class, 'cashFlowReport'])->name('cash_flow');
        Route::get('/cash-book', [ReportController::class, 'cashBook'])->name('cash_book');
        Route::get('/account-ledger', [ReportController::class, 'accountLedger'])->name('account_ledger');
        Route::get('/daily-statement', [ReportController::class, 'dailyStatement'])->name('daily_statement');

        // Sales Reports
        Route::get('/sales', [ReportController::class, 'salesReport'])->name('sales');
        Route::get('/sales-book', [ReportController::class, 'salesBook'])->name('sales_book');
        Route::get('/sales-register', [ReportController::class, 'salesRegister'])->name('sales_register');
        Route::get('/sales-checklist', [ReportController::class, 'salesChecklist'])->name('sales_checklist');
        Route::get('/monthly-sales', [ReportController::class, 'monthlySales'])->name('monthly_sales');
        Route::get('/sales-return-register', [ReportController::class, 'salesReturnRegister'])->name('sales_return_register');

        // Purchase Reports
        Route::get('/purchases', [ReportController::class, 'purchaseReport'])->name('purchases');
        Route::get('/purchase-book', [ReportController::class, 'purchaseBook'])->name('purchase_book');
        Route::get('/purchase-register', [ReportController::class, 'purchaseRegister'])->name('purchase_register');
        Route::get('/purchase-return-register', [ReportController::class, 'purchaseReturnRegister'])->name('purchase_return_register');

        // Stock Reports
        Route::get('/stock-summary-cost', [ReportController::class, 'stockSummaryCost'])->name('stock_summary_cost');
        Route::get('/stock-summary-rate', [ReportController::class, 'stockSummaryRate'])->name('stock_summary_rate');
        Route::get('/stock-period-ledger', [ReportController::class, 'stockPeriodLedger'])->name('stock_period_ledger');

        // Tax Reports
        Route::get('/gst', [ReportController::class, 'gstReport'])->name('gst');
        Route::get('/vat', [ReportController::class, 'vatReport'])->name('vat');
        Route::get('/tds', [ReportController::class, 'tdsReport'])->name('tds');

        // Other Reports
        Route::get('/outstanding', [ReportController::class, 'outstandingReport'])->name('outstanding');
        Route::get('/aging', [ReportController::class, 'agingReport'])->name('aging');
        Route::get('/item-wise', [ReportController::class, 'itemWiseReport'])->name('item_wise');
        Route::get('/salesman-wise', [ReportController::class, 'salesmanWiseReport'])->name('salesman_wise');
        Route::get('/delivery-status', [ReportController::class, 'deliveryStatus'])->name('delivery_status');
        Route::get('/profit-analysis', [ReportController::class, 'profitAnalysis'])->name('profit_analysis');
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

        // Rate lookup
        Route::get('/rates/current', function () {
            return app(\App\Services\GeneralSettingsService::class)->getAllRates();
        });

        // Barcode lookup
        Route::get('/barcode/{barcode_no}', function (string $barcode_no) {
            return \App\Models\Barcode::where('barcode_no', $barcode_no)->first() ?? response()->json(['error' => 'Not found'], 404);
        });

        // MC/Wastage lookup
        Route::get('/mc-lookup', function (\Illuminate\Http\Request $request) {
            $service = app(\App\Services\CalculationService::class);
            return $service->findMCForItem($request->item_code, $request->weight, $request->purity_code);
        });

        Route::get('/wastage-lookup', function (\Illuminate\Http\Request $request) {
            $service = app(\App\Services\CalculationService::class);
            return $service->findWastageForItem($request->item_code, $request->weight, $request->purity_code);
        });

        // Client bills for billwise allocation
        Route::get('/clients/{client}/pending-sales', function (\App\Models\Client $client) {
            return \App\Models\Sale::where('client_id', $client->id)
                ->where('balance_amount', '>', 0)->where('status', 'confirmed')
                ->select('invoice_no', 'date', 'net_amount', 'received_amount', 'balance_amount')
                ->orderBy('date')->get();
        });

        Route::get('/clients/{client}/pending-purchases', function (\App\Models\Client $client) {
            return \App\Models\Purchase::where('client_id', $client->id)
                ->where('balance_amount', '>', 0)->where('status', 'confirmed')
                ->select('invoice_no', 'date', 'net_amount', 'paid_amount', 'balance_amount')
                ->orderBy('date')->get();
        });

        // Sale/Purchase calculation
        Route::post('/calculate/sale-item', function (\Illuminate\Http\Request $request) {
            $service = app(\App\Services\CalculationService::class);
            return $service->calculateSaleItem($request->all());
        });

        Route::post('/calculate/purchase-item', function (\Illuminate\Http\Request $request) {
            $service = app(\App\Services\CalculationService::class);
            return $service->calculatePurchaseItem($request->all());
        });

        Route::post('/calculate/bill-balance', function (\Illuminate\Http\Request $request) {
            $service = app(\App\Services\CalculationService::class);
            return $service->calculateBillBalance($request->all());
        });
    });
});
