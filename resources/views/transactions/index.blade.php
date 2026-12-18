@extends('layouts.staff')

@section('title', 'Transaction History')
@section('page-label', 'Transactions')

@section('content')

<style>
    .transaction-stat {
        background: white;
        border: 1px solid #e9e6df;
        border-radius: 12px;
        padding: 22px;
    }

    .transaction-stat-label {
        color: #7b8495;
        font-size: 13px;
    }

    .transaction-stat-value {
        font-size: 27px;
        font-weight: 700;
        margin-top: 9px;
        color: #14243e;
    }

    .transaction-filter-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .transaction-field label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #344054;
        margin-bottom: 8px;
    }

    .transaction-field input,
    .transaction-field select {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 13px;
        border: 1px solid #d8dce3;
        border-radius: 7px;
        background: white;
        color: #263449;
        font-size: 14px;
    }

    .transaction-field input:focus,
    .transaction-field select:focus {
        outline: none;
        border-color: #b18b50;
        box-shadow: 0 0 0 3px rgba(177, 139, 80, 0.12);
    }

    .transaction-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 20px;
        border-radius: 7px;
        border: none;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.2s;
    }

    .transaction-btn-primary {
        background: #14243e;
        color: white;
    }

    .transaction-btn-primary:hover {
        background: #203b62;
    }

    .transaction-btn-secondary {
        background: #f1f2f4;
        color: #344054;
        border: 1px solid #e0e3e8;
    }

    .transaction-btn-secondary:hover {
        background: #e5e7eb;
    }

    .transaction-type {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .transaction-credit {
        background: #e5f4eb;
        color: #247447;
    }

    .transaction-debit {
        background: #fce9e8;
        color: #a94442;
    }

    .transaction-completed {
        background: #e5f4eb;
        color: #247447;
    }

    .transaction-pending {
        background: #fff4df;
        color: #996b20;
    }

    .statement-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        padding: 20px;
        border: 1px solid #e9e6df;
        border-radius: 10px;
        margin-top: 14px;
    }

    .statement-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .statement-icon {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        background: #f3eee4;
        color: #9a753e;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .statement-title {
        font-size: 15px;
        font-weight: 700;
        color: #14243e;
    }

    .statement-description {
        font-size: 12px;
        color: #7b8495;
        margin-top: 5px;
    }

    @media (max-width: 800px) {
        .transaction-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 520px) {
        .transaction-filter-grid {
            grid-template-columns: 1fr;
        }
    }

    @media print {
        body * {
            visibility: hidden !important;
        }

        #statement-print,
        #statement-print * {
            visibility: visible !important;
        }

        #statement-print {
            display: block !important;
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            padding: 25px;
            background: white;
            color: #111827;
            box-sizing: border-box;
        }

        .no-print {
            display: none !important;
        }
    }
</style>

<div class="page-heading no-print">
    <div>
        <h1>Transaction History</h1>
        <p>Monitor, search and review banking transactions and monthly statements.</p>
    </div>
</div>

<div class="panel no-print" style="background: #fff8eb; border-color: #ead9b8; margin-bottom: 22px;">
    <div style="font-size: 13px; color: #87642e;">
        <strong>Demonstration Environment</strong>
        <p style="margin: 5px 0 0;">
            These 20 records are sample data for the F19 demonstration,
            not real bank transactions.
        </p>
    </div>
</div>

<!-- Summary Cards -->
<div class="stats-grid no-print">

    <div class="transaction-stat">
        <div class="transaction-stat-label">Transactions Found</div>
        <div class="transaction-stat-value">
            {{ $totalTransactions }}
        </div>
    </div>

    <div class="transaction-stat">
        <div class="transaction-stat-label">Total Credits Found</div>
        <div class="transaction-stat-value" style="color: #247447;">
            ৳{{ number_format($totalCredits, 2) }}
        </div>
    </div>

    <div class="transaction-stat">
        <div class="transaction-stat-label">Total Debits Found</div>
        <div class="transaction-stat-value" style="color: #a94442;">
            ৳{{ number_format($totalDebits, 2) }}
        </div>
    </div>

</div>

<!-- Search and Filters -->
<div class="panel no-print">

    <div style="margin-bottom: 23px;">
        <h3 style="margin: 0 0 6px;">Search & Filter Transactions</h3>
        <p style="color: #7b8495; font-size: 13px; margin: 0;">
            Find transactions using keywords, dates, types and amount ranges.
        </p>
    </div>

    <form action="{{ route('transactions.index') }}" method="GET">

        <div class="transaction-filter-grid">

            <div class="transaction-field">
                <label for="search">Search</label>
                <input
                    id="search"
                    name="search"
                    type="text"
                    value="{{ $search }}"
                    placeholder="Transaction ID or description"
                >
            </div>

            <div class="transaction-field">
                <label for="type">Transaction Type</label>
                <select id="type" name="type">
                    <option value="">All Types</option>
                    <option value="Credit" {{ $type === 'Credit' ? 'selected' : '' }}>
                        Credit
                    </option>
                    <option value="Debit" {{ $type === 'Debit' ? 'selected' : '' }}>
                        Debit
                    </option>
                </select>
            </div>

            <div class="transaction-field">
                <label for="sort">Sort By</label>
                <select id="sort" name="sort">
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>
                        Newest First
                    </option>
                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>
                        Oldest First
                    </option>
                    <option value="highest" {{ $sort === 'highest' ? 'selected' : '' }}>
                        Highest Amount
                    </option>
                    <option value="lowest" {{ $sort === 'lowest' ? 'selected' : '' }}>
                        Lowest Amount
                    </option>
                </select>
            </div>

            <div class="transaction-field">
                <label for="from">From Date</label>
                <input id="from" type="date" name="from" value="{{ $from }}">
            </div>

            <div class="transaction-field">
                <label for="to">To Date</label>
                <input id="to" type="date" name="to" value="{{ $to }}">
            </div>

            <div class="transaction-field">
                <label for="min_amount">Minimum Amount (৳)</label>
                <input
                    id="min_amount"
                    type="number"
                    name="min_amount"
                    min="0"
                    step="0.01"
                    value="{{ $minAmount }}"
                    placeholder="Minimum amount"
                >
            </div>

            <div class="transaction-field">
                <label for="max_amount">Maximum Amount (৳)</label>
                <input
                    id="max_amount"
                    type="number"
                    name="max_amount"
                    min="0"
                    step="0.01"
                    value="{{ $maxAmount }}"
                    placeholder="Maximum amount"
                >
            </div>

        </div>

        <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 24px;">

            <button type="submit" class="transaction-btn transaction-btn-primary">
                Apply Filters
            </button>

            <a href="{{ route('transactions.index') }}"
               class="transaction-btn transaction-btn-secondary">
                Clear Filters
            </a>

        </div>
    </form>
</div>

<!-- Transaction Table -->
<div class="panel no-print" style="padding: 0; overflow: hidden;">

    <div style="padding: 22px; border-bottom: 1px solid #e9e6df;">
        <h3 style="margin: 0 0 6px;">All Transactions</h3>
        <p style="font-size: 13px; color: #7b8495; margin: 0;">
            Showing {{ $totalTransactions }} matching transactions
            out of {{ count($allTransactions) }} sample records.
        </p>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Transaction ID</th>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td style="font-weight: 700; color: #203b62;">
                            {{ $transaction['id'] }}
                        </td>

                        <td style="white-space: nowrap;">
                            {{ $transaction['date'] }}
                        </td>

                        <td>
                            {{ $transaction['description'] }}
                        </td>

                        <td>
                            @if($transaction['type'] === 'Credit')
                                <span class="transaction-type transaction-credit">
                                    Credit
                                </span>
                            @else
                                <span class="transaction-type transaction-debit">
                                    Debit
                                </span>
                            @endif
                        </td>

                        <td style="font-weight: 700; white-space: nowrap;">
                            @if($transaction['type'] === 'Credit')
                                <span style="color: #247447;">
                                    +৳{{ number_format($transaction['amount'], 2) }}
                                </span>
                            @else
                                <span style="color: #a94442;">
                                    -৳{{ number_format($transaction['amount'], 2) }}
                                </span>
                            @endif
                        </td>

                        <td>
                            <span class="transaction-type
                                {{ $transaction['status'] === 'Completed'
                                    ? 'transaction-completed'
                                    : 'transaction-pending' }}">
                                {{ $transaction['status'] }}
                            </span>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #7b8495;">
                            No transactions found. Try changing your search or filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Monthly Statements -->
<div class="panel no-print">

    <div style="margin-bottom: 20px;">
        <h3 style="margin: 0 0 6px;">Monthly Account Statements</h3>
        <p style="font-size: 13px; color: #7b8495; margin: 0;">
            Generate and print your monthly account statements as PDF.
        </p>
    </div>

    <div class="statement-card">
        <div class="statement-info">
            <div class="statement-icon">▤</div>
            <div>
                <div class="statement-title">November 2026</div>
                <div class="statement-description">Monthly account statement</div>
            </div>
        </div>

        <button type="button"
                class="transaction-btn transaction-btn-primary"
                onclick="printStatement('2026-11')">
            ↓ Download PDF
        </button>
    </div>

    <div class="statement-card">
        <div class="statement-info">
            <div class="statement-icon">▤</div>
            <div>
                <div class="statement-title">October 2026</div>
                <div class="statement-description">Monthly account statement</div>
            </div>
        </div>

        <button type="button"
                class="transaction-btn transaction-btn-primary"
                onclick="printStatement('2026-10')">
            ↓ Download PDF
        </button>
    </div>

</div>

<!-- Printable Statement -->
<section id="statement-print" style="display: none;">

    <div style="border-bottom: 2px solid #14243e; padding-bottom: 20px; margin-bottom: 25px;">
        <h1 style="font-size: 30px; font-weight: 800; color: #14243e;">
            BANKSHIELD
        </h1>

        <h2 style="font-size: 21px; font-weight: 700; margin-top: 15px;">
            Monthly Account Statement
        </h2>

        <p id="statement-period" style="margin-top: 10px;"></p>
        <p>Account Holder: Demo Customer</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 25px;">

        <div style="border: 1px solid #ddd; padding: 15px; border-radius: 8px;">
            <p>Total Credits</p>
            <h3 id="statement-credits" style="font-weight: 700; font-size: 19px;"></h3>
        </div>

        <div style="border: 1px solid #ddd; padding: 15px; border-radius: 8px;">
            <p>Total Debits</p>
            <h3 id="statement-debits" style="font-weight: 700; font-size: 19px;"></h3>
        </div>

        <div style="border: 1px solid #ddd; padding: 15px; border-radius: 8px;">
            <p>Net Movement</p>
            <h3 id="statement-net" style="font-weight: 700; font-size: 19px;"></h3>
        </div>

    </div>

    <h3 style="font-weight: 700; font-size: 18px; margin-bottom: 12px;">
        Transaction Details
    </h3>

    <table style="width: 100%; border-collapse: collapse; font-size: 12px;">
        <thead>
            <tr style="background: #f1f2f4;">
                <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Date</th>
                <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">ID</th>
                <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Description</th>
                <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Type</th>
                <th style="border: 1px solid #ddd; padding: 10px; text-align: right;">Amount</th>
            </tr>
        </thead>

        <tbody id="statement-rows"></tbody>
    </table>

    <p style="font-size: 11px; color: #777; margin-top: 30px;">
        Demonstration statement generated using sample data.
        Not an official bank statement.
    </p>

</section>

<div class="no-print" style="text-align: center; color: #9299a5; font-size: 12px; padding: 20px;">
    © {{ date('Y') }} BankShield. All rights reserved.
</div>

<script>
const allTransactions = @json($allTransactions);

function printStatement(month) {
    const rows = allTransactions.filter(t => t.date.startsWith(month));

    const credits = rows
        .filter(t => t.type === 'Credit')
        .reduce((sum, t) => sum + Number(t.amount), 0);

    const debits = rows
        .filter(t => t.type === 'Debit')
        .reduce((sum, t) => sum + Number(t.amount), 0);

    const [year, monthNumber] = month.split('-').map(Number);

    const monthName = new Date(year, monthNumber - 1, 1)
        .toLocaleString('en-US', { month: 'long' });

    document.getElementById('statement-period').textContent =
        `Statement Period: ${monthName} 1 – ${new Date(year, monthNumber, 0).getDate()}, ${year}`;

    document.getElementById('statement-credits').textContent =
        '৳' + credits.toLocaleString('en-BD', {minimumFractionDigits: 2});

    document.getElementById('statement-debits').textContent =
        '৳' + debits.toLocaleString('en-BD', {minimumFractionDigits: 2});

    document.getElementById('statement-net').textContent =
        '৳' + (credits - debits).toLocaleString('en-BD', {minimumFractionDigits: 2});

    const statementRows = document.getElementById('statement-rows');
    statementRows.replaceChildren();

    rows.forEach(t => {
        const tr = document.createElement('tr');

        [t.date, t.id, t.description, t.type].forEach(value => {
            const td = document.createElement('td');
            td.style.border = '1px solid #ddd';
            td.style.padding = '10px';
            td.textContent = value;
            tr.appendChild(td);
        });

        const amountCell = document.createElement('td');
        amountCell.style.border = '1px solid #ddd';
        amountCell.style.padding = '10px';
        amountCell.style.textAlign = 'right';
        amountCell.textContent =
            '৳' + Number(t.amount).toLocaleString('en-BD', {minimumFractionDigits: 2});

        tr.appendChild(amountCell);
        statementRows.appendChild(tr);
    });

    const statement = document.getElementById('statement-print');
    statement.style.display = 'block';

    window.print();

    statement.style.display = 'none';
}
</script>

@endsection
