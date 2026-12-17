@extends('layouts.staff')

@section('title', 'Loan Application Details')
@section('page-label', 'Loan Application Details')

@section('content')

<style>
    .loan-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .loan-heading h1 {
        color: #14243b;
        font-size: 25px;
        margin: 0 0 7px;
    }

    .loan-subtitle {
        color: #8390a2;
        font-size: 12px;
    }

    .loan-back {
        display: inline-block;
        background: #14243b;
        color: white;
        padding: 11px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .loan-back:hover {
        background: #c3a36b;
        color: #14243b;
    }

    .loan-panel {
        background: white;
        border: 1px solid #e8eaf0;
        border-radius: 10px;
        margin-bottom: 22px;
        overflow: hidden;
    }

    .loan-panel-header {
        padding: 19px 23px;
        border-bottom: 1px solid #edf0f4;
    }

    .loan-panel-header h2 {
        font-size: 15px;
        color: #14243b;
        margin: 0;
    }

    .loan-panel-body {
        padding: 23px;
    }

    .loan-details-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 25px 30px;
    }

    .loan-detail-label {
        display: block;
        color: #8993a2;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .6px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .loan-detail-value {
        color: #26354b;
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .loan-purpose {
        line-height: 1.7;
        font-weight: 500;
    }

    .loan-status {
        display: inline-block;
        padding: 6px 12px;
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

    .loan-notice {
        padding: 15px 18px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 12px;
        line-height: 1.7;
    }

    .loan-notice.pending {
        background: #fff8e9;
        border: 1px solid #f0dfb7;
        color: #89651f;
    }

    .loan-notice.approved {
        background: #eaf6ee;
        border: 1px solid #cce8d5;
        color: #267448;
    }

    .loan-notice.rejected {
        background: #fff0ef;
        border: 1px solid #f2cecb;
        color: #a63832;
    }

    .loan-document-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .loan-document-list li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 14px 0;
        border-bottom: 1px solid #edf0f4;
        font-size: 12px;
    }

    .loan-document-list li:last-child {
        border-bottom: none;
    }

    .loan-document-name {
        color: #26354b;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .loan-document-type {
        color: #8993a2;
        font-size: 11px;
        margin-top: 4px;
    }

    .loan-download {
        color: #a47d3e;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }

    .loan-download:hover {
        color: #14243b;
        text-decoration: underline;
    }

    .loan-table-wrap {
        overflow-x: auto;
    }

    .loan-repayment-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .loan-repayment-table th {
        background: #f8f9fb;
        color: #7d8796;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .5px;
        text-align: left;
        padding: 14px 15px;
        white-space: nowrap;
    }

    .loan-repayment-table td {
        padding: 14px 15px;
        border-top: 1px solid #edf0f4;
        font-size: 12px;
        color: #435065;
    }

    .loan-amount {
        font-weight: 700;
        color: #14243b;
        white-space: nowrap;
    }

    .repayment-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .repayment-status.pending {
        background: #fff4dd;
        color: #a66b13;
    }

    .repayment-status.paid {
        background: #e5f5eb;
        color: #267448;
    }

    .repayment-status.overdue {
        background: #fdebea;
        color: #b33b35;
    }

    .loan-empty-text {
        color: #8993a2;
        font-size: 12px;
        text-align: center;
        padding: 25px 10px;
    }

    @media (max-width: 750px) {
        .loan-details-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 480px) {
        .loan-details-grid {
            grid-template-columns: 1fr;
        }

        .loan-panel-body {
            padding: 17px;
        }
    }
</style>

<div class="loan-heading">
    <div>
        <h1>Loan Application Details</h1>
        <p class="loan-subtitle">
            Application {{ $application->application_number }}
        </p>
    </div>

    <a href="{{ route('loan-applications.index') }}" class="loan-back">
        ← Back to Applications
    </a>
</div>

{{-- Application Status Notice --}}
@if($application->status === 'pending')
    <div class="loan-notice pending">
        <strong>Application Under Review</strong><br>
        Your loan application has been submitted successfully and is waiting for staff review.
    </div>
@elseif($application->status === 'approved')
    <div class="loan-notice approved">
        <strong>Application Approved</strong><br>
        Your loan application has been approved. Review your repayment schedule below.
    </div>
@elseif($application->status === 'rejected')
    <div class="loan-notice rejected">
        <strong>Application Rejected</strong><br>
        Unfortunately, your loan application was not approved.
    </div>
@endif

{{-- Application Information --}}
<section class="loan-panel">

    <div class="loan-panel-header">
        <h2>Application Information</h2>
    </div>

    <div class="loan-panel-body">

        <div class="loan-details-grid">

            <div>
                <span class="loan-detail-label">Application Number</span>
                <div class="loan-detail-value">
                    {{ $application->application_number }}
                </div>
            </div>

            <div>
                <span class="loan-detail-label">Loan Type</span>
                <div class="loan-detail-value">
                    {{ ucfirst($application->loan_type) }}
                </div>
            </div>

            <div>
                <span class="loan-detail-label">Application Status</span>
                <div>
                    <span class="loan-status {{ $application->status }}">
                        {{ ucfirst($application->status) }}
                    </span>
                </div>
            </div>

            <div>
                <span class="loan-detail-label">Linked Account</span>
                <div class="loan-detail-value">
                    {{ $application->account->account_number ?? 'N/A' }}
                </div>
            </div>

            <div>
                <span class="loan-detail-label">Requested Amount</span>
                <div class="loan-detail-value">
                    ৳{{ number_format($application->requested_amount, 2) }}
                </div>
            </div>

            <div>
                <span class="loan-detail-label">Duration</span>
                <div class="loan-detail-value">
                    {{ $application->duration_months }} Months
                </div>
            </div>

            <div>
                <span class="loan-detail-label">Application Date</span>
                <div class="loan-detail-value">
                    {{ $application->created_at->format('d M Y') }}
                </div>
            </div>

            <div>
                <span class="loan-detail-label">Approved Amount</span>
                <div class="loan-detail-value">
                    @if($application->approved_amount !== null)
                        ৳{{ number_format($application->approved_amount, 2) }}
                    @else
                        Not available
                    @endif
                </div>
            </div>

            <div>
                <span class="loan-detail-label">Annual Interest Rate</span>
                <div class="loan-detail-value">
                    @if($application->annual_interest_rate !== null)
                        {{ number_format($application->annual_interest_rate, 2) }}%
                    @else
                        Not available
                    @endif
                </div>
            </div>

            <div>
                <span class="loan-detail-label">Reviewed By</span>
                <div class="loan-detail-value">
                    {{ $application->reviewer->name ?? 'Not reviewed yet' }}
                </div>
            </div>

            <div>
                <span class="loan-detail-label">Review Date</span>
                <div class="loan-detail-value">
                    {{ $application->reviewed_at
                        ? $application->reviewed_at->format('d M Y')
                        : 'Not reviewed yet' }}
                </div>
            </div>

        </div>

        <div style="margin-top:28px;">
            <span class="loan-detail-label">Loan Purpose</span>
            <div class="loan-detail-value loan-purpose">
                {{ $application->purpose }}
            </div>
        </div>

        @if($application->status === 'rejected' && $application->rejection_reason)
            <div style="margin-top:25px;">
                <span class="loan-detail-label">Rejection Reason</span>
                <div class="loan-detail-value loan-purpose" style="color:#b33b35;">
                    {{ $application->rejection_reason }}
                </div>
            </div>
        @endif

    </div>
</section>

{{-- Supporting Documents --}}
<section class="loan-panel">

    <div class="loan-panel-header">
        <h2>Supporting Documents</h2>
    </div>

    <div class="loan-panel-body">

        @if($application->documents->count() > 0)

            <ul class="loan-document-list">
                @foreach($application->documents as $document)
                    <li>
                        <div>
                            <div class="loan-document-name">
                                {{ $document->original_name }}
                            </div>

                            <div class="loan-document-type">
                                {{ $document->document_type }}
                            </div>
                        </div>

                        <a
                            href="{{ route('loan-applications.documents.download', $document->id) }}"
                            class="loan-download"
                        >
                            Download ↓
                        </a>
                    </li>
                @endforeach
            </ul>

        @else

            <p class="loan-empty-text">
                No supporting documents were uploaded.
            </p>

        @endif

    </div>
</section>

{{-- Repayment Schedule --}}
@if($application->status === 'approved')
    <section class="loan-panel">

        <div class="loan-panel-header">
            <h2>Monthly Repayment Schedule</h2>
        </div>

        @if($application->repayments->count() > 0)

            <div class="loan-table-wrap">
                <table class="loan-repayment-table">
                    <thead>
                        <tr>
                            <th>Installment</th>
                            <th>Due Date</th>
                            <th>Principal</th>
                            <th>Interest</th>
                            <th>EMI Amount</th>
                            <th>Paid Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($application->repayments as $repayment)
                            <tr>
                                <td>#{{ $repayment->installment_number }}</td>

                                <td>
                                    {{ $repayment->due_date->format('d M Y') }}
                                </td>

                                <td>
                                    ৳{{ number_format($repayment->principal_amount, 2) }}
                                </td>

                                <td>
                                    ৳{{ number_format($repayment->interest_amount, 2) }}
                                </td>

                                <td class="loan-amount">
                                    ৳{{ number_format($repayment->emi_amount, 2) }}
                                </td>

                                <td>
                                    ৳{{ number_format($repayment->paid_amount, 2) }}
                                </td>

                                <td>
                                    <span class="repayment-status {{ $repayment->status }}">
                                        {{ ucfirst($repayment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else

            <div class="loan-panel-body">
                <p class="loan-empty-text">
                    Your application is approved. The repayment schedule has not been generated yet.
                </p>
            </div>

        @endif

    </section>
@endif

@endsection
