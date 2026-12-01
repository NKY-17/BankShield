@extends('layouts.staff')

@section('title', 'Loan Applications')
@section('page-label', 'Loan Applications')

@section('content')

<style>
    .loan-summary {
        background: #fff;
        border: 1px solid #e8eaf0;
        border-radius: 12px;
        padding: 22px 25px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .loan-summary-label {
        color: #7d8796;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .loan-summary-value {
        color: #14233b;
        font-size: 28px;
        font-weight: 700;
    }

    .loan-summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #f7f1e4;
        color: #b38b3e;
        display: grid;
        place-items: center;
        font-size: 22px;
    }

    .loan-alert {
        padding: 14px 17px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .loan-alert.success {
        background: #e8f5ed;
        color: #267348;
        border: 1px solid #cce8d6;
    }

    .loan-alert.error {
        background: #fff0ef;
        color: #b33b35;
        border: 1px solid #f2d0cd;
    }

    .loan-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
    }

    .loan-table th {
        background: #fafbfc;
        color: #7c8797;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .6px;
        text-align: left;
        padding: 15px 18px;
        white-space: nowrap;
    }

    .loan-table td {
        padding: 17px 18px;
        border-top: 1px solid #edf0f3;
        font-size: 13px;
        color: #445064;
    }

    .loan-table tbody tr:hover td {
        background: #fcfcfd;
    }

    .application-number {
        color: #172b49;
        font-weight: 700;
    }

    .customer-name {
        color: #25344b;
        font-weight: 600;
    }

    .subtext {
        display: block;
        color: #929baa;
        font-size: 11px;
        margin-top: 4px;
    }

    .loan-amount {
        font-weight: 700;
        color: #182840;
        white-space: nowrap;
    }

    .loan-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .loan-status.pending {
        background: #fff4df;
        color: #a87520;
    }

    .loan-status.approved {
        background: #e5f4eb;
        color: #28764a;
    }

    .loan-status.rejected {
        background: #fdebea;
        color: #b6403a;
    }

    .review-link {
        display: inline-block;
        color: #a27a32;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .review-link:hover {
        color: #76551e;
        text-decoration: underline;
    }

    .loan-empty {
        text-align: center;
        padding: 65px 20px;
        color: #8792a2;
    }

    .loan-empty-icon {
        font-size: 35px;
        margin-bottom: 12px;
    }

    .loan-empty h3 {
        color: #25344b;
        margin: 0 0 8px;
    }

    .loan-empty p {
        font-size: 13px;
        margin: 0;
    }
</style>

<div class="page-heading">
    <div>
        <h1>Loan Applications</h1>
        <p style="color:#8390a2; font-size:12px; margin-top:7px;">
            Review customer loan requests and manage approval decisions.
        </p>
    </div>
</div>

@if(session('success'))
    <div class="loan-alert success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="loan-alert error">
        {{ session('error') }}
    </div>
@endif

<div class="loan-summary">
    <div>
        <div class="loan-summary-label">Total Loan Applications</div>
        <div class="loan-summary-value">
            {{ $applications->count() }}
        </div>
    </div>

    <div class="loan-summary-icon">▤</div>
</div>

<div class="panel">

    <div class="panel-heading">
        <h2>All Applications</h2>
    </div>

    @if($applications->isEmpty())

        <div class="loan-empty">
            <div class="loan-empty-icon">▤</div>
            <h3>No Loan Applications Yet</h3>
            <p>Customer loan applications will appear here.</p>
        </div>

    @else

        <div class="table-wrap">
            <table class="loan-table">
                <thead>
                    <tr>
                        <th>Application</th>
                        <th>Customer</th>
                        <th>Loan Type</th>
                        <th>Requested Amount</th>
                        <th>Duration</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($applications as $application)
                        <tr>
                            <td>
                                <span class="application-number">
                                    {{ $application->application_number }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-name">
                                    {{ $application->customer->first_name ?? '' }}
                                    {{ $application->customer->last_name ?? '' }}
                                </span>

                                <span class="subtext">
                                    {{ $application->customer->email ?? 'No email available' }}
                                </span>
                            </td>

                            <td>
                                {{ ucfirst($application->loan_type) }}
                            </td>

                            <td class="loan-amount">
                                ৳{{ number_format((float) $application->requested_amount, 2) }}
                            </td>

                            <td>
                                {{ $application->duration_months }} months
                            </td>

                            <td>
                                {{ $application->created_at->format('d M Y') }}
                            </td>

                            <td>
                                <span class="loan-status {{ $application->status }}">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('staff.loan-applications.show', $application->id) }}"
                                    class="review-link"
                                >
                                    Review →
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @endif

</div>

@endsection
