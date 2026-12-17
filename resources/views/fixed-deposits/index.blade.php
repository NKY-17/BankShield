@extends('layouts.staff')

@section('title', $isStaffView ? 'Fixed Deposit Management' : 'My Fixed Deposits')
@section('page-label', $isStaffView ? 'Fixed Deposit Management' : 'My Fixed Deposits')

@section('content')

<div class="page-heading">
    <div>
        <h1>{{ $isStaffView ? 'Fixed Deposit Management' : 'My Fixed Deposits' }}</h1>
        <p>
            {{ $isStaffView
                ? 'Monitor all customer fixed deposits and their maturity status.'
                : 'View your active and completed fixed deposits.' }}
        </p>
    </div>

    @if (!$isStaffView)
        <a href="{{ route('fixed-deposits.create') }}" class="btn">
            + Open New Fixed Deposit
        </a>
    @endif
</div>

@if (session('success'))
    <div class="success">
        {{ session('success') }}
    </div>
@endif

<div class="stats-grid">
    <div class="panel">
        <p>Total Deposits</p>
        <h2>{{ $fixedDeposits->count() }}</h2>
    </div>

    <div class="panel">
        <p>Active Deposits</p>
        <h2>{{ $fixedDeposits->where('status', 'active')->count() }}</h2>
    </div>

    <div class="panel">
        <p>Completed Deposits</p>
        <h2>{{ $fixedDeposits->where('status', 'completed')->count() }}</h2>
    </div>
</div>

<div class="panel">
    <div class="table-wrap">
        @if ($fixedDeposits->isEmpty())
            <div style="text-align:center; padding:35px;">
                <h3>No Fixed Deposits Found</h3>

                <p>
                    {{ $isStaffView
                        ? 'No customers have opened fixed deposits yet.'
                        : 'You have not opened any fixed deposits yet.' }}
                </p>

                @if (!$isStaffView)
                    <a href="{{ route('fixed-deposits.create') }}" class="btn">
                        Open Your First Fixed Deposit
                    </a>
                @endif
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Deposit Number</th>

                        @if ($isStaffView)
                            <th>Customer</th>
                        @endif

                        <th>Account Number</th>
                        <th>Principal</th>
                        <th>Duration</th>
                        <th>Rate</th>
                        <th>Expected Interest</th>
                        <th>Maturity Amount</th>
                        <th>Start Date</th>
                        <th>Maturity Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($fixedDeposits as $deposit)
                        <tr>
                            <td>{{ $deposit->deposit_number }}</td>

                            @if ($isStaffView)
                                <td>
                                    {{ $deposit->customer
                                        ? $deposit->customer->first_name . ' ' . $deposit->customer->last_name
                                        : 'N/A' }}
                                </td>
                            @endif

                            <td>
                                {{ $deposit->account->account_number ?? 'N/A' }}
                            </td>

                            <td>৳{{ number_format($deposit->principal_amount, 2) }}</td>

                            <td>{{ $deposit->duration_months }} Months</td>

                            <td>{{ number_format($deposit->interest_rate, 2) }}%</td>

                            <td>৳{{ number_format($deposit->expected_interest, 2) }}</td>

                            <td>
                                <strong>
                                    ৳{{ number_format($deposit->maturity_amount, 2) }}
                                </strong>
                            </td>

                            <td>{{ $deposit->start_date->format('d M Y') }}</td>

                            <td>{{ $deposit->maturity_date->format('d M Y') }}</td>

                            <td>
                                @if ($deposit->status === 'active')
                                    <span class="account-status active">Active</span>
                                @else
                                    <span class="account-status completed">Completed</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

@endsection
