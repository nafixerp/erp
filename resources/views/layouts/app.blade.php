<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ERP System')</title>
    @if(app()->getLocale() === 'ar')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 260px; }
        body { font-size: 0.9rem; background: #f4f6f9; }
        .sidebar {
            width: var(--sidebar-width); position: fixed; top: 0; height: 100vh;
            background: #1e293b; color: #fff; overflow-y: auto; z-index: 1000;
            transition: transform 0.3s;
        }
        [dir="ltr"] .sidebar { left: 0; }
        [dir="rtl"] .sidebar { right: 0; }
        .sidebar .brand { padding: 1rem; font-size: 1.1rem; font-weight: 700; border-bottom: 1px solid #334155; }
        .sidebar .nav-link { color: #94a3b8; padding: 0.5rem 1rem; font-size: 0.85rem; border-radius: 0; display: block; text-decoration: none; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: #334155; }
        .sidebar .nav-link i { width: 20px; margin-right: 8px; }
        [dir="rtl"] .sidebar .nav-link i { margin-right: 0; margin-left: 8px; }
        .sidebar .nav-section { padding: 0.75rem 1rem 0.25rem; font-size: 0.7rem; text-transform: uppercase;
            letter-spacing: 1px; color: #64748b; font-weight: 600; }
        [dir="ltr"] .main-content { margin-left: var(--sidebar-width); }
        [dir="rtl"] .main-content { margin-right: var(--sidebar-width); }
        .main-content { min-height: 100vh; }
        .top-bar {
            background: #fff; padding: 0.75rem 1.5rem; border-bottom: 1px solid #e2e8f0;
            display: flex; justify-content: space-between; align-items: center;
        }
        .content-area { padding: 1.5rem; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.08); border-radius: 0.5rem; }
        .card-header { background: #fff; border-bottom: 1px solid #e2e8f0; font-weight: 600; }
        .stat-card { border-left: 4px solid; }
        [dir="rtl"] .stat-card { border-left: none; border-right: 4px solid; }
        .stat-card.blue { border-left-color: #3b82f6; }
        .stat-card.green { border-left-color: #10b981; }
        .stat-card.orange { border-left-color: #f59e0b; }
        .stat-card.red { border-left-color: #ef4444; }
        .stat-card.purple { border-left-color: #8b5cf6; }
        [dir="rtl"] .stat-card.blue { border-right-color: #3b82f6; }
        [dir="rtl"] .stat-card.green { border-right-color: #10b981; }
        [dir="rtl"] .stat-card.orange { border-right-color: #f59e0b; }
        [dir="rtl"] .stat-card.red { border-right-color: #ef4444; }
        [dir="rtl"] .stat-card.purple { border-right-color: #8b5cf6; }
        .table th { font-size: 0.8rem; text-transform: uppercase; color: #64748b; font-weight: 600; }
        .btn-sm { font-size: 0.8rem; }
        .amount { font-family: 'Courier New', monospace; text-align: right; }
        [dir="rtl"] .amount { text-align: left; }
        .sidebar-collapsed { --sidebar-width: 0px; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            [dir="rtl"] .sidebar { transform: translateX(100%); }
            .sidebar.show { transform: translateX(0) !important; }
            .main-content { margin-left: 0 !important; margin-right: 0 !important; }
        }
        @media print {
            .sidebar, .top-bar { display: none !important; }
            .main-content { margin: 0 !important; }
            .no-print { display: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="sidebar" id="sidebar">
        <div class="brand">
            <i class="bi bi-building"></i> {{ \App\Models\Setting::getValue('app_name', 'general') ?? 'ERP System' }}
        </div>

        <div class="nav-section">{{ __('messages.dashboard') }}</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> {{ __('messages.dashboard') }}
        </a>

        <div class="nav-section">{{ __('messages.accounting') }}</div>
        <a href="{{ route('accounts.index') }}" class="nav-link {{ request()->routeIs('accounts.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i> {{ __('messages.chart_of_accounts') }}
        </a>
        <a href="{{ route('journal.index') }}" class="nav-link {{ request()->routeIs('journal.*') ? 'active' : '' }}">
            <i class="bi bi-journal-bookmark"></i> {{ __('messages.journal_entries') }}
        </a>
        <a href="{{ route('daybook') }}" class="nav-link {{ request()->routeIs('daybook') ? 'active' : '' }}">
            <i class="bi bi-calendar-day"></i> {{ __('messages.daybook') }}
        </a>
        <a href="{{ route('bank-reconciliation.index') }}" class="nav-link {{ request()->routeIs('bank-reconciliation.*') ? 'active' : '' }}">
            <i class="bi bi-bank2"></i> {{ __('messages.bank_reconciliation') }}
        </a>

        <div class="nav-section">{{ __('messages.transactions') }}</div>
        <a href="{{ route('sales.index') }}" class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> {{ __('messages.sales') }}
        </a>
        <a href="{{ route('purchases.index') }}" class="nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
            <i class="bi bi-cart"></i> {{ __('messages.purchases') }}
        </a>
        <a href="{{ route('sales-returns.index') }}" class="nav-link {{ request()->routeIs('sales-returns.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-return-left"></i> {{ __('messages.sales_returns') }}
        </a>
        <a href="{{ route('purchase-returns.index') }}" class="nav-link {{ request()->routeIs('purchase-returns.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-return-right"></i> {{ __('messages.purchase_returns') }}
        </a>
        <a href="{{ route('collections.index') }}" class="nav-link {{ request()->routeIs('collections.*') ? 'active' : '' }}">
            <i class="bi bi-cash-stack"></i> {{ __('messages.receipts') }}
        </a>
        <a href="{{ route('payments.index') }}" class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
            <i class="bi bi-wallet2"></i> {{ __('messages.payments') }}
        </a>
        <a href="{{ route('credit-debit-notes.index') }}" class="nav-link {{ request()->routeIs('credit-debit-notes.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-diff"></i> {{ __('messages.credit_debit_notes') }}
        </a>
        <a href="{{ route('expenses.index') }}" class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
            <i class="bi bi-cash-coin"></i> {{ __('messages.expenses') }}
        </a>

        <div class="nav-section">{{ __('messages.orders') }}</div>
        <a href="{{ route('quotations.index') }}" class="nav-link {{ request()->routeIs('quotations.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> {{ __('messages.quotations') }}
        </a>
        <a href="{{ route('sales-orders.index') }}" class="nav-link {{ request()->routeIs('sales-orders.*') ? 'active' : '' }}">
            <i class="bi bi-bag-check"></i> {{ __('messages.sales_orders') }}
        </a>
        <a href="{{ route('purchase-orders.index') }}" class="nav-link {{ request()->routeIs('purchase-orders.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> {{ __('messages.purchase_orders') }}
        </a>
        <a href="{{ route('delivery-challans.index') }}" class="nav-link {{ request()->routeIs('delivery-challans.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i> {{ __('messages.delivery_challans') }}
        </a>

        <div class="nav-section">{{ __('messages.master_data') }}</div>
        <a href="{{ route('clients.index') }}" class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> {{ __('messages.clients') }}
        </a>
        <a href="{{ route('items.index') }}" class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
            <i class="bi bi-box"></i> {{ __('messages.items_inventory') }}
        </a>
        <a href="{{ route('items.stock_report') }}" class="nav-link {{ request()->routeIs('items.stock_report') ? 'active' : '' }}">
            <i class="bi bi-clipboard-data"></i> {{ __('messages.stock_report') }}
        </a>
        <a href="{{ route('transfers.index') }}" class="nav-link {{ request()->routeIs('transfers.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i> {{ __('messages.stock_transfers') }}
        </a>

        <div class="nav-section">{{ __('messages.reports') }}</div>
        <a href="{{ route('reports.trial_balance') }}" class="nav-link"><i class="bi bi-list-columns"></i> {{ __('messages.trial_balance') }}</a>
        <a href="{{ route('reports.profit_loss') }}" class="nav-link"><i class="bi bi-graph-up"></i> {{ __('messages.profit_loss') }}</a>
        <a href="{{ route('reports.balance_sheet') }}" class="nav-link"><i class="bi bi-file-spreadsheet"></i> {{ __('messages.balance_sheet') }}</a>
        <a href="{{ route('reports.sales') }}" class="nav-link"><i class="bi bi-bar-chart"></i> Sales Report</a>
        <a href="{{ route('reports.purchases') }}" class="nav-link"><i class="bi bi-bar-chart-line"></i> Purchase Report</a>
        <a href="{{ route('reports.gst') }}" class="nav-link"><i class="bi bi-percent"></i> Tax / VAT Report</a>
        <a href="{{ route('reports.outstanding') }}" class="nav-link"><i class="bi bi-exclamation-triangle"></i> Outstanding</a>
        <a href="{{ route('reports.aging') }}" class="nav-link"><i class="bi bi-clock-history"></i> Aging Analysis</a>
        <a href="{{ route('reports.item_wise') }}" class="nav-link"><i class="bi bi-grid-3x3-gap"></i> Item-wise Report</a>
        <a href="{{ route('reports.cash_flow') }}" class="nav-link"><i class="bi bi-water"></i> Cash Flow</a>

        <div class="nav-section">HR / {{ __('messages.payroll') }}</div>
        <a href="{{ route('staff.index') }}" class="nav-link {{ request()->routeIs('staff.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i> {{ __('messages.staff') }}
        </a>
        <a href="{{ route('payroll.index') }}" class="nav-link {{ request()->routeIs('payroll.*') ? 'active' : '' }}">
            <i class="bi bi-currency-dollar"></i> {{ __('messages.payroll') }}
        </a>
        <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
            <i class="bi bi-kanban"></i> {{ __('messages.projects') }}
        </a>
        <a href="{{ route('budgets.index') }}" class="nav-link {{ request()->routeIs('budgets.*') ? 'active' : '' }}">
            <i class="bi bi-pie-chart"></i> {{ __('messages.budgets') }}
        </a>

        <div class="nav-section">{{ __('messages.settings') }}</div>
        <a href="{{ route('company.edit') }}" class="nav-link"><i class="bi bi-gear"></i> {{ __('messages.company_settings') }}</a>
        <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-sliders"></i> {{ __('messages.settings') }}
        </a>
        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-shield-lock"></i> {{ __('messages.users') }}
        </a>
        <a href="{{ route('currencies.index') }}" class="nav-link {{ request()->routeIs('currencies.*') ? 'active' : '' }}">
            <i class="bi bi-currency-exchange"></i> {{ __('messages.currencies') }}
        </a>
        <a href="{{ route('accounts.groups') }}" class="nav-link"><i class="bi bi-diagram-3"></i> {{ __('messages.account_groups') }}</a>
        <a href="{{ route('activity-logs.index') }}" class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
            <i class="bi bi-activity"></i> {{ __('messages.activity_log') }}
        </a>
    </nav>

    <div class="main-content">
        <div class="top-bar no-print">
            <div>
                <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <span class="ms-2 fw-bold">@yield('page-title', 'Dashboard')</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                {{-- Language Switcher --}}
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-translate"></i> {{ app()->getLocale() === 'ar' ? 'العربية' : 'EN' }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('language.switch', 'en') }}">English</a></li>
                        <li><a class="dropdown-item" href="{{ route('language.switch', 'ar') }}">العربية (Arabic)</a></li>
                    </ul>
                </div>

                {{-- Notifications --}}
                <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-outline-secondary position-relative">
                    <i class="bi bi-bell"></i>
                    @php $unreadCount = auth()->check() ? \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count() : 0; @endphp
                    @if($unreadCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unreadCount }}</span>
                    @endif
                </a>

                <span class="text-muted small">{{ now()->format('d M Y') }}</span>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person"></i> {{ auth()->user()->name ?? 'User' }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('company.edit') }}"><i class="bi bi-building"></i> Company</a></li>
                        <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="bi bi-gear"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right"></i> Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() { $('.select2').select2(); });
    </script>
    @stack('scripts')
</body>
</html>
