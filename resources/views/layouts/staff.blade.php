
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Bank Dashboard') | BankShield</title>

    <style>
        :root {
            --navy: #102442;
            --navy-dark: #081426;
            --navy-light: #1b365a;
            --gold: #c5a36a;
            --gold-light: #e0c99e;
            --background: #f4f6f9;
            --white: #ffffff;
            --text: #24344b;
            --muted: #8390a2;
            --border: #e7ebf0;
            --green: #18794e;
            --red: #b83d3d;
            --blue: #3569a8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', 'Segoe UI', sans-serif;
            background: var(--background);
            color: var(--text);
            font-size: 14px;
        }

        a {
            text-decoration: none;
        }

        .app-shell {
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 255px;
            background: var(--navy-dark);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 27px 18px;
            z-index: 100;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .brand-symbol {
            width: 42px;
            height: 42px;
            border: 1px solid var(--gold);
            border-radius: 10px;
            color: var(--gold-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 700;
            letter-spacing: .4px;
        }

        .brand-caption {
            color: #91a0b5;
            font-size: 9px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .nav-section {
            color: #77889f;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 29px 12px 12px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 13px;
            margin-bottom: 5px;
            border-radius: 7px;
            color: #b5c1d0;
            font-size: 13px;
            transition: .2s;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.07);
            color: white;
        }

        .nav-link.active {
            background: var(--navy-light);
            color: white;
            border-left: 3px solid var(--gold);
            padding-left: 10px;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            color: var(--gold-light);
            font-size: 15px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 20px 10px 0;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        .sidebar-bottom p {
            color: #8292a8;
            font-size: 11px;
            line-height: 1.8;
        }

        /* MAIN AREA */

        .main-area {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 38px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-label {
            color: var(--muted);
            font-size: 12px;
        }

        .topbar-label strong {
            display: block;
            color: var(--navy);
            font-size: 14px;
            margin-top: 4px;
        }

        .profile-area {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .profile-avatar {
            width: 37px;
            height: 37px;
            background: #e9edf4;
            color: var(--navy);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .profile-info strong {
            display: block;
            color: var(--navy);
            font-size: 12px;
        }

        .profile-info span {
            color: var(--muted);
            font-size: 10px;
            text-transform: capitalize;
        }

        .logout-form {
            margin-left: 15px;
        }

        .logout-button {
            border: 1px solid #e4e8ed;
            background: white;
            color: #68768a;
            padding: 9px 13px;
            border-radius: 6px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            border-color: #d6aaaa;
            color: var(--red);
            background: #fff8f8;
        }

        .page-content {
            padding: 35px 38px;
            max-width: 1600px;
            margin: auto;
        }

        /* PAGE HEADINGS */

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 27px;
        }

        .page-heading h1 {
            font-family: Georgia, serif;
            font-size: 29px;
            font-weight: 400;
            color: var(--navy);
            margin-bottom: 7px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 12px;
        }

        /* CARDS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 27px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 21px;
            box-shadow: 0 3px 12px rgba(20,40,70,.025);
        }

        .stat-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
        }

        .stat-value {
            color: var(--navy);
            font-size: 27px;
            font-weight: 700;
            margin-top: 13px;
        }

        .stat-description {
            color: #9aa4b1;
            font-size: 10px;
            margin-top: 6px;
        }

        /* CONTENT PANELS */

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 24px;
            box-shadow: 0 3px 12px rgba(20,40,70,.025);
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .panel-heading h2 {
            color: var(--navy);
            font-size: 16px;
            font-weight: 700;
        }

        /* BUTTONS */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            background: var(--navy);
            color: white;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            background: var(--navy-light);
            transform: translateY(-1px);
        }

        .btn-gold {
            background: #a9854d;
            color: white;
        }

        .btn-gold:hover {
            background: #92713f;
        }

        .btn-danger {
            background: #b83d3d;
        }

        .btn-success {
            background: #18794e;
        }

        .btn-secondary {
            background: #68768a;
        }

        .btn-small {
            padding: 7px 11px;
            font-size: 10px;
        }

        /* FORMS */

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            color: #34445a;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-control,
        input,
        select,
        textarea {
            font-family: inherit;
        }

        .form-control {
            width: 100%;
            min-height: 43px;
            border: 1px solid #dce2e9;
            background: #fbfcfe;
            border-radius: 6px;
            padding: 10px 12px;
            color: var(--text);
            font-size: 12px;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(197,163,106,.12);
        }

        /* TABLES */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th {
            text-align: left;
            color: #78869a;
            background: #f7f8fa;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
            padding: 14px 13px;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 15px 13px;
            border-bottom: 1px solid #edf0f3;
            color: #47566b;
            font-size: 12px;
        }

        tbody tr:hover {
            background: #fafbfd;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* STATUS BADGES */

        .status-badge,
        .account-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .active-status {
            background: #e8f5ee;
            color: #18794e;
        }

        .frozen-status {
            background: #e9f1fb;
            color: #3569a8;
        }

        .closed-status {
            background: #fcebea;
            color: #b83d3d;
        }

        .success {
            background: #eaf6ef;
            border: 1px solid #d1eadb;
            color: #18794e;
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .error {
            background: #fff2f1;
            border: 1px solid #f1d0cc;
            color: #ad3f36;
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: var(--muted);
            font-size: 12px;
        }

        .no-account {
            color: var(--muted);
            font-size: 11px;
            font-style: italic;
        }

        /* MOBILE */

        .mobile-brand {
            display: none;
        }

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .page-content {
                padding: 28px 24px;
            }

            .topbar {
                padding: 0 24px;
            }
        }

        @media (max-width: 760px) {
            .sidebar {
                position: static;
                width: 100%;
                padding: 17px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .nav-section {
                padding-top: 18px;
            }

            .sidebar-bottom {
                display: none;
            }

            .main-area {
                margin-left: 0;
            }

            .topbar {
                height: auto;
                min-height: 70px;
                padding: 15px 20px;
            }

            .profile-info {
                display: none;
            }

            .page-content {
                padding: 25px 16px;
            }

            .page-heading h1 {
                font-size: 25px;
            }
        }

        @media (max-width: 450px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                flex-wrap: wrap;
                gap: 10px;
            }

            .logout-form {
                margin-left: 0;
            }

            .panel {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();
    $isStaff = $user && in_array($user->role, ['admin', 'staff']);
    $isCustomer = $user && $user->role === 'customer';
@endphp

<div class="app-shell">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-symbol">◆</div>
            <div>
                <div class="brand-name">BankShield</div>
                <div class="brand-caption">Banking with confidence</div>
            </div>
        </div>

        {{-- STAFF NAVIGATION --}}

        @if ($isStaff)

            <div class="nav-section">OVERVIEW</div>

            <a href="{{ route('customers.index') }}"
               class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <span class="nav-icon">◈</span>
                Customers
            </a>

            <a href="{{ route('staff.virtual-cards.index') }}"
               class="nav-link {{ request()->routeIs('staff.virtual-cards.*') ? 'active' : '' }}">
                <span class="nav-icon">?</span>
                Virtual Card Management
            </a>

            <a href="{{ route('accounts.index') }}"
               class="nav-link {{ request()->routeIs('accounts.*') ? 'active' : '' }}">
                <span class="nav-icon">▣</span>
                Bank Accounts
            </a>

            <div class="nav-section">BANKING OPERATIONS</div>

            <a href="{{ route('staff.loan-applications.index') }}"
               class="nav-link {{ request()->routeIs('staff.loan-applications.*') ? 'active' : '' }}">
                <span class="nav-icon">▤</span>
                Loan Applications
            </a>

            {{-- FEATURE 6: ONLINE ACCOUNT OPENING --}}
            <a href="{{ route('staff.account-opening.index') }}"
               class="nav-link {{ request()->routeIs('staff.account-opening.*') ? 'active' : '' }}">
                <span class="nav-icon">▣</span>
                Account Opening Applications
            </a>

            <a href="{{ route('transactions.index') }}"
               class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                <span class="nav-icon">⇄</span>
                Transactions
            </a>

            <a href="{{ route('saved-receivers.index') }}"
               class="nav-link {{ request()->routeIs('saved-receivers.*') ? 'active' : '' }}">
                <span class="nav-icon">♧</span>
                Saved Receivers
            </a>
            <a href="{{ route('branch-atm-map.index') }}"
               class="nav-link {{ request()->routeIs('branch-atm-map.*') ? 'active' : '' }}">
               <span class="nav-icon">⌖</span>
                 Branches & ATMs
            </a>

            <div class="nav-section">SECURITY & SUPPORT</div>

            <a href="{{ route('fraud.dashboard') }}"
               class="nav-link {{ request()->routeIs('fraud.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">⬡</span>
                Fraud Protection
            </a>

            <a href="{{ route('fraud.board') }}"
               class="nav-link {{ request()->routeIs('fraud.board') || request()->routeIs('fraud.cases.*') ? 'active' : '' }}">
                <span class="nav-icon">▤</span>
                Fraud Case Board
            </a>

            <a href="{{ route('fraud.settings') }}"
               class="nav-link {{ request()->routeIs('fraud.settings*') ? 'active' : '' }}">
                <span class="nav-icon">⚙</span>
                Fraud Limit Settings
            </a>

            <a href="{{ route('chat.index') }}"
               class="nav-link {{ request()->routeIs('chat.*') ? 'active' : '' }}">
                <span class="nav-icon">☏</span>
                Support Chat
            </a>

        @endif

        {{-- CUSTOMER NAVIGATION --}}

        @if ($isCustomer)

            <div class="nav-section">MY BANKING</div>

            <a href="{{ route('notifications.index') }}"
               class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <span class="nav-icon">♧</span>
                Notifications
                ({{ $user->userNotifications()->where('is_read', false)->count() }})
            </a>

            <a href="{{ route('fixed-deposits.index') }}"
               class="nav-link {{ request()->routeIs('fixed-deposits.*') ? 'active' : '' }}">
                <span class="nav-icon">◇</span>
                My Fixed Deposits
            </a>

            <a href="{{ route('loan-applications.index') }}"
               class="nav-link {{ request()->routeIs('loan-applications.*') ? 'active' : '' }}">
                <span class="nav-icon">▤</span>
                My Loans
            </a>

            <a href="{{ route('virtual-cards.index') }}"
               class="nav-link {{ request()->routeIs('virtual-cards.*') ? 'active' : '' }}">
                <span class="nav-icon">▣</span>
                My Virtual Cards
            </a>
            <a href="{{ route('branch-atm-map.index') }}"
               class="nav-link {{ request()->routeIs('branch-atm-map.*') ? 'active' : '' }}">
               <span class="nav-icon">⌖</span>
                Branches & ATMs
            </a>

            <div class="nav-section">SUPPORT</div>

            <a href="{{ route('chat.index') }}"
               class="nav-link {{ request()->routeIs('chat.*') ? 'active' : '' }}">
                <span class="nav-icon">☏</span>
                Support Chat
            </a>

        @endif

        <div class="sidebar-bottom">
            <p>BankShield Secure Banking</p>
            <p>Protected financial operations</p>
        </div>

    </aside>

    <main class="main-area">

        <header class="topbar">

            <div class="topbar-label">
                BANKSHIELD / {{ $isCustomer ? 'CUSTOMER PORTAL' : 'STAFF PORTAL' }}
                <strong>@yield('page-label', $isCustomer ? 'My Banking' : 'Banking Management')</strong>
            </div>

            <div class="profile-area">

                <div class="profile-avatar">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ $user->name ?? 'User' }}</strong>
                    <span>{{ $user->role ?? 'Staff' }}</span>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="logout-button">
                        Sign Out
                    </button>
                </form>

            </div>

        </header>

        <section class="page-content">

            @if (session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="error">{{ session('error') }}</div>
            @endif

            @yield('content')

        </section>

    </main>

</div>

</body>
</html>
