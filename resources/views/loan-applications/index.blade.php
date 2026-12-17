@extends('layouts.staff')

@section('title', 'My Loan Applications')
@section('page-label', 'My Loan Applications')

@section('content')

<style>
    .loan-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .loan-status.pending {
        background: #fff4dd;
        color: #a66b13;
    }

    .loan-status.approved {
        background: #e5f5eb;
        color: #267448;
    }

    .loan-status.rejected {
        background: #fdebea;
        color: #b33b35;
    }

    .loan-number {
        color: #102442;
        font-weight: 700;
    }

    .loan-amount {
        color: #102442;
        font-weight: 700;
    }

    .loan-action {
        color: #a17e42;
        font-weight: 700;
        white-space: nowrap;
    }

    .loan-action:hover {
        text-decoration: underline;
    }

    .loan-empty {
        text-align: center;
        padding: 55px 20px;
    }

    .loan-empty-icon {
        font-size: 35px;
        margin-bottom: 15px;
    }

    .loan-empty h3 {
        color: #102442;
        font-size: 19px;
        margin-bottom: 10px;
    }

    .loan-empty p {
        color: #8390a2;
        font-size: 12px;
        margin-bottom: 22px;
    }

    .loan-intro {
        color: #8390a2;
        font-size: 12px;
        margin-top: 7px;
    }

    .loan-table {
        min-width: 850px;
    }
</style>

<div class="page-heading">
    <div>
        <h1>My Loan Applications</h1>
        <p class="loan-intro">
            Track your loan applications and review their current status.
        </p>
    </div>

    <a href="{{ route('loan-applications.create') }}" class="btn">
        + Apply for a Loan
    </a>
</div>

@if ($errors->any())
    <div class="error">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="panel">

    <div class="panel-heading">
        <h2>Application History</h2>
        <span style="color:#8390a2; font-size:11px;">
            {{ $applications->count() }} application(s)
        </span>
    </div>

    @if ($applications->isNotEmpty())

        <div class="table-wrap">
            <table class="loan-table">
                <thead>
                    <tr>
                        <th>Application Number</th>
                        <th>Loan Type</th>
                        <th>Requested Amount</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Approved Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($applications as $application)
                        <tr>
                            <td class="loan-number">
                                {{ $application->application_number }}
                            </td>

                            <td>
                                {{ ucfirst($application->loan_type) }}
                            </td>

                            <td class="loan-amount">
                                ৳{{ number_format($application->requested_amount, 2) }}
                            </td>

                            <td>
                                {{ $application->duration_months }} months
                            </td>

                            <td>
                                <span class="loan-status {{ $application->status }}">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </td>

                            <td class="loan-amount">
                                @if ($application->approved_amount !== null)
                                    ৳{{ number_format($application->approved_amount, 2) }}
                                @else
                                    —
                                @endif
                            </td>

                            <td>
                                <a
                                    href="{{ route('loan-applications.show', $application->id) }}"
                                    class="loan-action"
                                >
                                    View Details →
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else

        <div class="loan-empty">
            <div class="loan-empty-icon">📄</div>

            <h3>No Loan Applications Yet</h3>

            <p>
                You have not submitted any loan applications.
                Start your application today.
            </p>

            <a href="{{ route('loan-applications.create') }}" class="btn">
                Apply for Your First Loan
            </a>
        </div>

    @endif

</div>

@endsection
