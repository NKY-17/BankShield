@extends('layouts.staff')

@section('title', 'Review Loan Application')
@section('page-label', 'Loan Application Review')

@section('content')

<style>
    .review-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .review-heading h1 {
        color: #14233b;
        font-size: 25px;
        margin: 0 0 8px;
    }

    .review-subtitle {
        color: #8390a2;
        font-size: 12px;
    }

    .review-back {
        display: inline-block;
        padding: 10px 15px;
        border: 1px solid #dce1e8;
        border-radius: 6px;
        color: #27364c;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        background: white;
    }

    .review-back:hover {
        background: #f7f8fa;
    }

    .review-alert {
        padding: 14px 17px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 13px;
        line-height: 1.6;
    }

    .review-alert.success {
        background: #e8f5ed;
        color: #267348;
        border: 1px solid #cce8d6;
    }

    .review-alert.error {
        background: #fff0ef;
        color: #b33b35;
        border: 1px solid #f2d0cd;
    }

    .review-alert ul {
        padding-left: 20px;
        margin-top: 8px;
    }

    .review-status {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .review-status.pending {
        background: #fff4df;
        color: #a87520;
    }

    .review-status.approved {
        background: #e5f4eb;
        color: #28764a;
    }

    .review-status.rejected {
        background: #fdebea;
        color: #b6403a;
    }

    .review-panel {
        background: white;
        border: 1px solid #e8eaf0;
        border-radius: 12px;
        margin-bottom: 22px;
        overflow: hidden;
    }

    .review-panel-header {
        padding: 19px 23px;
        border-bottom: 1px solid #edf0f3;
    }

    .review-panel-header h2 {
        margin: 0;
        color: #182840;
        font-size: 15px;
    }

    .review-panel-body {
        padding: 23px;
    }

    .review-details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 23px 30px;
    }

    .review-detail-label {
        color: #8993a2;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .6px;
        margin-bottom: 7px;
        font-weight: 700;
    }

    .review-detail-value {
        color: #25344b;
        font-size: 13px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .review-purpose {
        color: #526074;
        font-size: 13px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .review-document-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .review-document-item {
        padding: 14px 16px;
        background: #fafbfc;
        border: 1px solid #edf0f3;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .review-document-icon {
        width: 38px;
        height: 38px;
        background: #f7f1e4;
        color: #a27a32;
        border-radius: 8px;
        display: grid;
        place-items: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .review-document-name {
        color: #25344b;
        font-size: 12px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .review-document-type {
        color: #8993a2;
        font-size: 11px;
        margin-top: 4px;
    }

    .review-download {
        display: inline-block;
        margin-top: 8px;
        color: #9a742e;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .review-download:hover {
        color: #142b46;
        text-decoration: underline;
    }

    .review-no-documents {
        color: #8993a2;
        font-size: 12px;
    }

    .review-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .review-form-group {
        margin-bottom: 17px;
    }

    .review-form-group label {
        display: block;
        font-size: 12px;
        color: #47566b;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .review-form-control {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #dce1e8;
        border-radius: 7px;
        font-family: inherit;
        font-size: 13px;
        color: #25344b;
        outline: none;
        background: white;
    }

    .review-form-control:focus {
        border-color: #b38b3e;
        box-shadow: 0 0 0 3px rgba(179, 139, 62, .1);
    }

    textarea.review-form-control {
        min-height: 110px;
        resize: vertical;
    }

    .review-form-help {
        color: #8993a2;
        font-size: 11px;
        margin-top: 6px;
    }

    .review-form-error {
        color: #b6403a;
        font-size: 12px;
        margin-top: 6px;
    }

    .review-button {
        border: none;
        border-radius: 7px;
        padding: 12px 21px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .review-button.approve {
        background: #142b46;
        color: white;
    }

    .review-button.approve:hover {
        background: #203c5d;
    }

    .review-button.reject {
        background: #b8443e;
        color: white;
    }

    .review-button.reject:hover {
        background: #963630;
    }

    .review-notice {
        padding: 15px 17px;
        background: #f7f8fa;
        border: 1px solid #e8eaf0;
        border-radius: 8px;
        color: #687588;
        font-size: 12px;
        line-height: 1.6;
    }

    .review-table-wrap {
        overflow-x: auto;
    }

    .review-table {
        width: 100%;
        min-width: 600px;
        border-collapse: collapse;
    }

    .review-table th {
        background: #fafbfc;
        color: #7c8797;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .5px;
        text-align: left;
        padding: 14px 16px;
        white-space: nowrap;
    }

    .review-table td {
        padding: 14px 16px;
        border-top: 1px solid #edf0f3;
        color: #445064;
        font-size: 12px;
    }

    .review-money {
        color: #182840;
        font-weight: 700;
        white-space: nowrap;
    }

    @media (max-width: 650px) {
        .review-details-grid,
        .review-form-grid {
            grid-template-columns: 1fr;
        }

        .review-panel-body {
            padding: 18px;
        }
    }
</style>

{{-- Page Heading --}}
<div class="review-heading">
    <div>
        <h1>Review Loan Application</h1>
        <p class="review-subtitle">
            Application {{ $application->application_number }}
        </p>
    </div>

    <a href="{{ route('staff.loan-applications.index') }}" class="review-back">
        ← Back to Applications
    </a>
</div>

{{-- Success and Error Messages --}}
@if(session('success'))
    <div class="review-alert success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="review-alert error">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="review-alert error">
        <strong>Please correct the following errors:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Application Information --}}
<section class="review-panel">

    <div class="review-panel-header">
        <h2>Application Information</h2>
    </div>

    <div class="review-panel-body">

        <div style="margin-bottom:23px;">
            <span class="review-status {{ $application->status }}">
                {{ ucfirst($application->status) }}
            </span>
        </div>

        <div class="review-details-grid">

            <div>
                <div class="review-detail-label">Application Number</div>
                <div class="review-detail-value">
                    {{ $application->application_number }}
                </div>
            </div>

            <div>
                <div class="review-detail-label">Loan Type</div>
                <div class="review-detail-value">
                    {{ ucfirst($application->loan_type) }}
                </div>
            </div>

            <div>
                <div class="review-detail-label">Requested Amount</div>
                <div class="review-detail-value">
                    ৳{{ number_format((float) $application->requested_amount, 2) }}
                </div>
            </div>

            <div>
                <div class="review-detail-label">Duration</div>
                <div class="review-detail-value">
                    {{ $application->duration_months }} months
                </div>
            </div>

            <div>
                <div class="review-detail-label">Application Date</div>
                <div class="review-detail-value">
                    {{ $application->created_at->format('d M Y, h:i A') }}
                </div>
            </div>

            <div>
                <div class="review-detail-label">Linked Account</div>
                <div class="review-detail-value">
                    {{ $application->account->account_number ?? 'Unavailable' }}
                </div>
            </div>

        </div>

        <div style="margin-top:27px;">
            <div class="review-detail-label">Loan Purpose</div>
            <div class="review-purpose">
                {{ $application->purpose }}
            </div>
        </div>

    </div>
</section>

{{-- Customer Information --}}
<section class="review-panel">

    <div class="review-panel-header">
        <h2>Customer Information</h2>
    </div>

    <div class="review-panel-body">

        <div class="review-details-grid">

            <div>
                <div class="review-detail-label">Customer Name</div>
                <div class="review-detail-value">
                    {{ $application->customer->first_name ?? '' }}
                    {{ $application->customer->last_name ?? '' }}
                </div>
            </div>

            <div>
                <div class="review-detail-label">Customer Number</div>
                <div class="review-detail-value">
                    {{ $application->customer->customer_number ?? 'Unavailable' }}
                </div>
            </div>

            <div>
                <div class="review-detail-label">Email Address</div>
                <div class="review-detail-value">
                    {{ $application->customer->email ?? 'Unavailable' }}
                </div>
            </div>

            <div>
                <div class="review-detail-label">Phone Number</div>
                <div class="review-detail-value">
                    {{ $application->customer->phone ?? 'Unavailable' }}
                </div>
            </div>

        </div>

    </div>
</section>

{{-- Supporting Documents --}}
<section class="review-panel">

    <div class="review-panel-header">
        <h2>Supporting Documents</h2>
    </div>

    <div class="review-panel-body">

        @if($application->documents->isNotEmpty())

            <div class="review-document-list">
                @foreach($application->documents as $document)

                    <div class="review-document-item">

                        <div class="review-document-icon">▤</div>

                        <div>
                            <div class="review-document-name">
                                {{ $document->original_name }}
                            </div>

                            <div class="review-document-type">
                                {{ $document->document_type }}
                            </div>

                            <a
                                href="{{ route('staff.loan-applications.documents.download', $document->id) }}"
                                class="review-download"
                            >
                                Download ↓
                            </a>
                        </div>

                    </div>

                @endforeach
            </div>

        @else

            <p class="review-no-documents">
                No supporting documents were submitted.
            </p>

        @endif

    </div>
</section>

{{-- Approval and Rejection Forms --}}
@if($application->status === 'pending')

    {{-- Approve Application --}}
    <section class="review-panel">

        <div class="review-panel-header">
            <h2>Approve Loan Application</h2>
        </div>

        <div class="review-panel-body">

            <p class="review-subtitle" style="margin-bottom:22px;">
                Enter the approved loan amount and annual interest rate.
                An EMI repayment schedule will be generated automatically.
            </p>

            <form
                action="{{ route('staff.loan-applications.approve', $application->id) }}"
                method="POST"
            >
                @csrf

                <div class="review-form-grid">

                    <div class="review-form-group">
                        <label for="approved_amount">
                            Approved Amount (BDT)
                        </label>

                        <input
                            type="number"
                            name="approved_amount"
                            id="approved_amount"
                            class="review-form-control"
                            min="0.01"
                            max="{{ $application->requested_amount }}"
                            step="0.01"
                            value="{{ old('approved_amount', $application->requested_amount) }}"
                            required
                        >

                        <div class="review-form-help">
                            Maximum requested amount:
                            ৳{{ number_format((float) $application->requested_amount, 2) }}
                        </div>

                        @error('approved_amount')
                            <div class="review-form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="review-form-group">
                        <label for="annual_interest_rate">
                            Annual Interest Rate (%)
                        </label>

                        <input
                            type="number"
                            name="annual_interest_rate"
                            id="annual_interest_rate"
                            class="review-form-control"
                            min="0.01"
                            max="100"
                            step="0.01"
                            value="{{ old('annual_interest_rate', '8.00') }}"
                            required
                        >

                        <div class="review-form-help">
                            Enter the annual interest rate.
                        </div>

                        @error('annual_interest_rate')
                            <div class="review-form-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <button
                    type="submit"
                    class="review-button approve"
                    onclick="return confirm('Are you sure you want to approve this loan application?');"
                >
                    Approve Application
                </button>

            </form>

        </div>
    </section>

    {{-- Reject Application --}}
    <section class="review-panel">

        <div class="review-panel-header">
            <h2>Reject Loan Application</h2>
        </div>

        <div class="review-panel-body">

            <p class="review-subtitle" style="margin-bottom:22px;">
                Provide a clear reason for rejecting this application.
            </p>

            <form
                action="{{ route('staff.loan-applications.reject', $application->id) }}"
                method="POST"
            >
                @csrf

                <div class="review-form-group">
                    <label for="rejection_reason">
                        Reason for Rejection
                    </label>

                    <textarea
                        name="rejection_reason"
                        id="rejection_reason"
                        class="review-form-control"
                        minlength="10"
                        maxlength="1000"
                        placeholder="Explain why this loan application is being rejected..."
                        required
                    >{{ old('rejection_reason') }}</textarea>

                    @error('rejection_reason')
                        <div class="review-form-error">{{ $message }}</div>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="review-button reject"
                    onclick="return confirm('Are you sure you want to reject this loan application?');"
                >
                    Reject Application
                </button>

            </form>

        </div>
    </section>

@else

    {{-- Reviewed Application --}}
    <section class="review-panel">

        <div class="review-panel-header">
            <h2>Review Decision</h2>
        </div>

        <div class="review-panel-body">

            <div class="review-details-grid">

                <div>
                    <div class="review-detail-label">Final Status</div>
                    <div class="review-detail-value">
                        <span class="review-status {{ $application->status }}">
                            {{ ucfirst($application->status) }}
                        </span>
                    </div>
                </div>

                <div>
                    <div class="review-detail-label">Reviewed By</div>
                    <div class="review-detail-value">
                        {{ $application->reviewer->name ?? 'Unavailable' }}
                    </div>
                </div>

                <div>
                    <div class="review-detail-label">Review Date</div>
                    <div class="review-detail-value">
                        {{ $application->reviewed_at?->format('d M Y, h:i A') ?? 'Unavailable' }}
                    </div>
                </div>

                @if($application->status === 'approved')

                    <div>
                        <div class="review-detail-label">Approved Amount</div>
                        <div class="review-detail-value">
                            ৳{{ number_format((float) $application->approved_amount, 2) }}
                        </div>
                    </div>

                    <div>
                        <div class="review-detail-label">Annual Interest Rate</div>
                        <div class="review-detail-value">
                            {{ number_format((float) $application->annual_interest_rate, 2) }}%
                        </div>
                    </div>

                @else

                    <div>
                        <div class="review-detail-label">Rejection Reason</div>
                        <div class="review-detail-value">
                            {{ $application->rejection_reason }}
                        </div>
                    </div>

                @endif

            </div>

        </div>
    </section>

@endif

{{-- Repayment Schedule --}}
@if($application->status === 'approved')

    <section class="review-panel">

        <div class="review-panel-header">
            <h2>Monthly EMI Repayment Schedule</h2>
        </div>

        <div class="review-panel-body">

            @if($application->repayments->isNotEmpty())

                <div class="review-table-wrap">
                    <table class="review-table">
                        <thead>
                            <tr>
                                <th>Installment</th>
                                <th>Due Date</th>
                                <th>Principal</th>
                                <th>Interest</th>
                                <th>EMI Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($application->repayments as $repayment)
                                <tr>
                                    <td>
                                        #{{ $repayment->installment_number }}
                                    </td>

                                    <td>
                                        {{ $repayment->due_date->format('d M Y') }}
                                    </td>

                                    <td class="review-money">
                                        ৳{{ number_format((float) $repayment->principal_amount, 2) }}
                                    </td>

                                    <td>
                                        ৳{{ number_format((float) $repayment->interest_amount, 2) }}
                                    </td>

                                    <td class="review-money">
                                        ৳{{ number_format((float) $repayment->emi_amount, 2) }}
                                    </td>

                                    <td>
                                        <span class="review-status {{ $repayment->status }}">
                                            {{ ucfirst($repayment->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else

                <div class="review-notice">
                    No repayment schedule is available for this application.
                </div>

            @endif

        </div>
    </section>

@endif

@endsection
