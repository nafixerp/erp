<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ERP System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 260px; }
        body { font-size: 0.9rem; background: #f4f6f9; }
        .sidebar {
            width: var(--sidebar-width); position: fixed; top: 0; left: 0; height: 100vh;
            background: #1e293b; color: #fff; overflow-y: auto; z-index: 1000;
            transition: transform 0.3s;
        }
        .sidebar .brand { padding: 1rem; font-size: 1.1rem; font-weight: 700; border-bottom: 1px solid #334155; }
        .sidebar .nav-link { color: #94a3b8; padding: 0.5rem 1rem; font-size: 0.85rem; border-radius: 0; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: #334155; }
        .sidebar .nav-link i { width: 20px; margin-right: 8px; }
        .sidebar .nav-section { padding: 0.75rem 1rem 0.25rem; font-size: 0.7rem; text-transform: uppercase;
            letter-spacing: 1px; color: #64748b; font-weight: 600; }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .top-bar {
            background: #fff; padding: 0.75rem 1.5rem; border-bottom: 1px solid #e2e8f0;
            display: flex; justify-content: space-between; align-items: center;
        }
        .content-area { padding: 1.5rem; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.08); border-radius: 0.5rem; }
        .card-header { background: #fff; border-bottom: 1px solid #e2e8f0; font-weight: 600; }
        .stat-card { border-left: 4px solid; }
        .stat-card.blue { border-left-color: #3b82f6; }
        .stat-card.green { border-left-color: #10b981; }
        .stat-card.orange { border-left-color: #f59e0b; }
        .stat-card.red { border-left-color: #ef4444; }
        .table th { font-size: 0.8rem; text-transform: uppercase; color: #64748b; font-weight: 600; }
        .btn-sm { font-size: 0.8rem; }
        .amount { font-family: 'Courier New', monospace; text-align: right; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="sidebar" id="sidebar">
        <div class="brand">
            <i class="bi bi-building"></i> ERP System
        </div>
        <div class="nav-section">Main</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section">Accounting</div>
        <a href="{{ route('accounts.index') }}" class="nav-link {{ request()->routeIs('accounts.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i> Chart of Accounts
        </a>
        <a href="{{ route('journal.index') }}" class="nav-link {{ request()->routeIs('journal.*') ? 'active' : '' }}">
            <i class="bi bi-journal-bookmark"></i> Journal Entries
        </a>
        <a href="{{ route('daybook') }}" class="nav-link {{ request()->routeIs('daybook') ? 'active' : '' }}">
            <i class="bi bi-calendar-day"></i> Daybook
        </a>

        <div class="nav-section">Transactions</div>
        <a href="{{ route('sales.index') }}" class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Sales
        </a>
        <a href="{{ route('purchases.index') }}" class="nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
            <i class="bi bi-cart"></i> Purchases
        </a>
        <a href="{{ route('collections.index') }}" class="nav-link {{ request()->routeIs('collections.*') ? 'active' : '' }}">
            <i class="bi bi-cash-stack"></i> Receipts
        </a>
        <a href="{{ route('payments.index') }}" class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
            <i class="bi bi-wallet2"></i> Payments
        </a>

        <div class="nav-section">Orders</div>
        <a href="{{ route('quotations.index') }}" class="nav-link {{ request()->routeIs('quotations.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> Quotations
        </a>
        <a href="{{ route('sales-orders.index') }}" class="nav-link {{ request()->routeIs('sales-orders.*') ? 'active' : '' }}">
            <i class="bi bi-bag-check"></i> Sales Orders
        </a>
        <a href="{{ route('purchase-orders.index') }}" class="nav-link {{ request()->routeIs('purchase-orders.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Purchase Orders
        </a>

        <div class="nav-section">Master Data</div>
        <a href="{{ route('clients.index') }}" class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Clients
        </a>
        <a href="{{ route('items.index') }}" class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
            <i class="bi bi-box"></i> Items / Inventory
        </a>
        <a href="{{ route('items.stock_report') }}" class="nav-link {{ request()->routeIs('items.stock_report') ? 'active' : '' }}">
            <i class="bi bi-clipboard-data"></i> Stock Report
        </a>

        <div class="nav-section">Reports</div>
        <a href="{{ route('reports.trial_balance') }}" class="nav-link"><i class="bi bi-list-columns"></i> Trial Balance</a>
        <a href="{{ route('reports.profit_loss') }}" class="nav-link"><i class="bi bi-graph-up"></i> Profit & Loss</a>
        <a href="{{ route('reports.balance_sheet') }}" class="nav-link"><i class="bi bi-file-spreadsheet"></i> Balance Sheet</a>
        <a href="{{ route('reports.sales') }}" class="nav-link"><i class="bi bi-bar-chart"></i> Sales Report</a>
        <a href="{{ route('reports.purchases') }}" class="nav-link"><i class="bi bi-bar-chart-line"></i> Purchase Report</a>
        <a href="{{ route('reports.gst') }}" class="nav-link"><i class="bi bi-percent"></i> GST Report</a>
        <a href="{{ route('reports.outstanding') }}" class="nav-link"><i class="bi bi-exclamation-triangle"></i> Outstanding</a>

        <div class="nav-section">Settings</div>
        <a href="{{ route('company.edit') }}" class="nav-link"><i class="bi bi-gear"></i> Company Settings</a>
        <a href="{{ route('accounts.groups') }}" class="nav-link"><i class="bi bi-diagram-3"></i> Account Groups</a>
    </nav>

    <div class="main-content">
        <div class="top-bar">
            <div>
                <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <span class="ms-2 fw-bold">@yield('page-title', 'Dashboard')</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">{{ now()->format('d M Y') }}</span>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person"></i> {{ auth()->user()->name ?? 'User' }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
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
