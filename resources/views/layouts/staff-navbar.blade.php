@php
    $user = auth()->user();
    $isStaff = $user && in_array($user->role, ['admin', 'staff']);
    $isCustomer = $user && $user->role === 'customer';
@endphp

<style>
    .staff-navbar {
        background: #142d59;
        color: white;
        padding: 18px 25px;
        border-radius: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .staff-navbar h2 {
        color: white;
        margin: 0;
    }

    .staff-navbar-links {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
    }

    .staff-navbar a {
        color: white;
        text-decoration: none;
        font-weight: bold;
    }

    .staff-navbar a:hover {
        text-decoration: underline;
    }

    .staff-logout-button {
        background: #dc2626;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
    }

    .staff-back-button {
        display: inline-block;
        margin-top: 10px;
        margin-bottom: 20px;
        padding: 11px 18px;
        background: #475569;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
    }
</style>

<div class="staff-navbar">

    <h2>BankShield | {{ $isCustomer ? 'Customer Banking' : 'Staff Management' }}</h2>

    <div class="staff-navbar-links">

        @if ($isStaff)

            <a href="{{ route('customers.index') }}">Customers</a>

            <a href="{{ route('accounts.index') }}">Accounts</a>

            <a href="{{ route('fraud.dashboard') }}">Fraud Protection</a>

            <a href="{{ route('fraud.board') }}">Fraud Case Board</a>

            <a href="{{ route('fraud.settings') }}">Fraud Limit Settings</a>

            <a href="{{ route('saved-receivers.index') }}">Saved Receivers</a>

        @endif

        @if ($isCustomer)
            <a href="{{ route('fixed-deposits.index') }}">My Fixed Deposits</a>
            <a href="{{ route('loan-applications.index') }}">My Loans</a>
        @endif

        <a href="{{ route('notifications.index') }}">
            Notifications
            ({{ $user->userNotifications()->where('is_read', false)->count() }})
        </a>

        <a href="{{ route('chat.index') }}">Support Chat</a>

        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="staff-logout-button">Logout</button>
        </form>

    </div>
</div>

@if ($isStaff)
    <a href="{{ route('fraud.dashboard') }}" class="staff-back-button">
        Back to Fraud Dashboard
    </a>
@endif
