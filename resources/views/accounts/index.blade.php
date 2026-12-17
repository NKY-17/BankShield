@extends('layouts.staff')

@section('title', 'Bank Accounts')
@section('page-label', 'Bank Accounts')

@section('content')

<div class="page-heading">
    <div>
        <h1>Bank Accounts</h1>
        <p>Manage customer accounts, balances and account statuses.</p>
    </div>

    <a href="{{ route('accounts.create') }}" class="btn">
        + Create Account
    </a>
</div>

@if (session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="error">{{ session('error') }}</div>
@endif

<div class="stats-grid">
    <div class="panel">
        <p>Total Accounts</p>
        <h2>{{ $accounts->count() }}</h2>
    </div>

    <div class="panel">
        <p>Active Accounts</p>
        <h2>{{ $accounts->where('status', 'active')->count() }}</h2>
    </div>

    <div class="panel">
        <p>Frozen Accounts</p>
        <h2>{{ $accounts->where('status', 'frozen')->count() }}</h2>
    </div>

    <div class="panel">
        <p>Closed Accounts</p>
        <h2>{{ $accounts->where('status', 'closed')->count() }}</h2>
    </div>
</div>

<div class="panel">
    <div style="margin-bottom:20px;">
        <h3 style="margin:0;">Account Directory</h3>
        <p style="color:#64748b; margin-top:6px;">
            View and manage all registered bank accounts.
        </p>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Account Number</th>
                    <th>Customer</th>
                    <th>Account Type</th>
                    <th>Balance</th>
                    <th>Status</th>
                    <th>Opening Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($accounts as $account)
                    <tr>
                        <td>
                            <strong>{{ $account->account_number }}</strong>
                        </td>

                        <td>
                            {{ $account->customer->first_name ?? '' }}
                            {{ $account->customer->last_name ?? '' }}
                        </td>

                        <td>{{ ucfirst($account->account_type) }}</td>

                        <td>
                            <strong>
                                ৳{{ number_format($account->balance, 2) }}
                            </strong>
                        </td>

                        <td>
                            @if ($account->status === 'active')
                                <span class="account-status active">Active</span>
                            @elseif ($account->status === 'frozen')
                                <span class="account-status frozen">Frozen</span>
                            @else
                                <span class="account-status closed">Closed</span>
                            @endif
                        </td>

                        <td>
                            {{ $account->opened_at
                                ? \Carbon\Carbon::parse($account->opened_at)->format('d M Y')
                                : 'N/A' }}
                        </td>

                        <td>
                            <div class="action-buttons">

                                @if ($account->status === 'active')

                                    <form action="{{ route('accounts.freeze', $account->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="action-btn freeze">
                                            Freeze
                                        </button>
                                    </form>

                                    <form action="{{ route('accounts.close', $account->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to close this account?');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="action-btn close">
                                            Close
                                        </button>
                                    </form>

                                @elseif ($account->status === 'frozen')

                                    <form action="{{ route('accounts.unfreeze', $account->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="action-btn unfreeze">
                                            Unfreeze
                                        </button>
                                    </form>

                                    <form action="{{ route('accounts.close', $account->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to close this account?');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="action-btn close">
                                            Close
                                        </button>
                                    </form>

                                @else
                                    <span style="color:#94a3b8;">No actions</span>
                                @endif

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:35px;">
                            <strong>No bank accounts found.</strong>
                            <p style="color:#64748b;">
                                Create an account to get started.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .account-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .account-status.active {
        background: #e4f3eb;
        color: #21734a;
    }

    .account-status.frozen {
        background: #fff3dc;
        color: #956516;
    }

    .account-status.closed {
        background: #f1e8e8;
        color: #914646;
    }

    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .action-buttons form {
        margin: 0;
    }

    .action-btn {
        border: 0;
        border-radius: 6px;
        padding: 8px 11px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .action-btn.freeze {
        background: #fff0e8;
        color: #a34d24;
    }

    .action-btn.unfreeze {
        background: #e4f3eb;
        color: #21734a;
    }

    .action-btn.close {
        background: #edf0f4;
        color: #536174;
    }

    .action-btn:hover {
        filter: brightness(.95);
    }
</style>

@endsection
