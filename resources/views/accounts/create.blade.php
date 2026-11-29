@extends('layouts.staff')

@section('title', 'Create Bank Account')
@section('page-label', 'Account Management')

@section('content')
<div class="page-heading">
    <div>
        <h1>Create Bank Account</h1>
        <p>Open a new savings or current account for an existing customer.</p>
    </div>

    <a href="{{ route('accounts.index') }}" class="btn btn-secondary">
        ← Back to Accounts
    </a>
</div>

@if ($errors->any())
    <div class="error">
        <strong>Please correct the following errors:</strong>
        <ul style="margin: 8px 0 0; padding-left: 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

<div class="panel" style="max-width: 850px;">
    <div style="margin-bottom: 25px;">
        <h3 style="margin: 0 0 7px;">Account Information</h3>
        <p style="color: #7b8495; font-size: 14px; margin: 0;">
            Enter the customer and account details below.
        </p>
    </div>

    <form action="{{ route('accounts.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 22px;">
            <label for="customer_id" style="display: block; margin-bottom: 9px; font-weight: 600;">
                Select Customer <span style="color: #b77935;">*</span>
            </label>

            <select name="customer_id" id="customer_id" class="form-control" required>
                <option value="">Choose a customer</option>

                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}"
                        {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->first_name }}
                        {{ $customer->last_name }}
                        ({{ $customer->customer_number }})
                    </option>
                @endforeach
            </select>

            @error('customer_id')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 22px;">
            <label for="account_type" style="display: block; margin-bottom: 9px; font-weight: 600;">
                Account Type <span style="color: #b77935;">*</span>
            </label>

            <select name="account_type" id="account_type" class="form-control" required>
                <option value="">Choose account type</option>
                <option value="savings" {{ old('account_type') == 'savings' ? 'selected' : '' }}>
                    Savings Account
                </option>
                <option value="current" {{ old('account_type') == 'current' ? 'selected' : '' }}>
                    Current Account
                </option>
            </select>

            @error('account_type')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 28px;">
            <label for="balance" style="display: block; margin-bottom: 9px; font-weight: 600;">
                Initial Balance (৳) <span style="color: #b77935;">*</span>
            </label>

            <input
                type="number"
                name="balance"
                id="balance"
                class="form-control"
                step="0.01"
                min="0"
                value="{{ old('balance', '0.00') }}"
                required
            >

            @error('balance')
                <div class="error">{{ $message }}</div>
            @enderror

            <p style="color: #7b8495; font-size: 12px; margin-top: 7px;">
                Enter the amount to be deposited when opening this account.
            </p>
        </div>

        <div style="border-top: 1px solid #e9e6df; padding-top: 22px; display: flex; gap: 12px; flex-wrap: wrap;">
            <button type="submit" class="btn">
                Create Account
            </button>

            <a href="{{ route('accounts.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
