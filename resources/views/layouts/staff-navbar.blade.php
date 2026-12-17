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
        margin-top: 22px;
        padding: 11px 18px;
        background: #475569;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
    }
</style>

<div class="staff-navbar">
    <h2>BankShield | Fraud Protection</h2>

    <div class="staff-navbar-links">

        <a href="{{ route('customers.index') }}">Customers</a>

        <a href="{{ route('accounts.index') }}">Accounts</a>

        <a href="{{ route('saved-receivers.index') }}">Saved Receivers</a>

        <a href="{{ route('fraud.settings') }}">Fraud Settings</a>

        <a href="{{ route('notifications.index') }}">
            Notifications
            ({{ auth()->user()->userNotifications()->where('is_read', false)->count() }})
        </a>

        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="staff-logout-button">Logout</button>
        </form>

    </div>
</div>

<a href="{{ route('fraud.dashboard') }}" class="staff-back-button">
    Back to Dashboard
</a>
