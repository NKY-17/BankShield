@extends('layouts.staff')

@section('title', 'Review Account Application')
@section('page-label', 'Account Opening')

@section('content')

<div class="page-heading">
    <div>
        <h1>Review Account Application</h1>
        <p>Review applicant information and verify submitted documents.</p>
    </div>

    <a href="{{ route('staff.account-opening.index') }}" class="btn btn-secondary">
        Back to Applications
    </a>
</div>

@if(session('success'))
    <div class="panel" style="border-left:4px solid #16a34a;">
        {{ session('success') }}
    </div>
@endif

@if(session('warning'))
    <div class="panel" style="border-left:4px solid #d97706;">
        {{ session('warning') }}
    </div>
@endif

@if($errors->any())
    <div class="panel" style="border-left:4px solid #dc2626;">
        <strong>Please correct the following:</strong>
        <ul style="margin-top:10px; padding-left:20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="panel">
    <div class="panel-heading">
        <div>
            <h2>Application Information</h2>
            <p style="color:#8390a2; font-size:11px; margin-top:6px;">
                Application Number: {{ $application->application_number }}
            </p>
        </div>
    </div>

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:20px;">
        <div>
            <strong>Applicant Name</strong>
            <p>{{ $application->first_name }} {{ $application->last_name }}</p>
        </div>

        <div>
            <strong>Email</strong>
            <p>{{ $application->email }}</p>
        </div>

        <div>
            <strong>Phone</strong>
            <p>{{ $application->phone }}</p>
        </div>

        <div>
            <strong>Date of Birth</strong>
            <p>{{ $application->date_of_birth?->format('d M Y') ?? 'N/A' }}</p>
        </div>

        <div>
            <strong>Gender</strong>
            <p>{{ $application->gender }}</p>
        </div>

        <div>
            <strong>City</strong>
            <p>{{ $application->city }}</p>
        </div>

        <div>
            <strong>Occupation</strong>
            <p>{{ $application->occupation }}</p>
        </div>

        <div>
            <strong>Account Type</strong>
            <p>{{ ucfirst($application->account_type) }}</p>
        </div>

        <div>
            <strong>Application Status</strong>
            <p>{{ ucfirst(str_replace('_', ' ', $application->status)) }}</p>
        </div>

        <div>
            <strong>KYC Status</strong>
            <p>{{ ucfirst($application->kyc_status) }}</p>
        </div>

        <div style="grid-column:1/-1;">
            <strong>Address</strong>
            <p>{{ $application->address }}</p>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-heading">
        <div>
            <h2>NID Documents</h2>
            <p style="color:#8390a2; font-size:11px; margin-top:6px;">
                Private documents available only to authorized staff.
            </p>
        </div>
    </div>

    <p style="margin-bottom:12px;">
        <strong>NID Number:</strong>
        Encrypted and protected in the database.
    </p>

    <p style="margin-bottom:12px;">
        <strong>NID Front:</strong>
        @if($application->nid_front_path)
            <a href="{{ route('staff.account-opening.nid', [$application->id, 'front']) }}">
                Download Front Document
            </a>
        @else
            Not available
        @endif
    </p>

    <p>
        <strong>NID Back:</strong>
        @if($application->nid_back_path)
            <a href="{{ route('staff.account-opening.nid', [$application->id, 'back']) }}">
                Download Back Document
            </a>
        @else
            Not available
        @endif
    </p>
</div>

<div class="panel">
    <div class="panel-heading">
        <div>
            <h2>Video KYC Information</h2>
            <p style="color:#8390a2; font-size:11px; margin-top:6px;">
                Schedule a Google Meet session and manually verify identity.
            </p>
        </div>
    </div>

    <p>
        <strong>Meeting Link:</strong>
        @if($application->meeting_link)
            <a href="{{ $application->meeting_link }}" target="_blank" rel="noopener noreferrer">
                Open Google Meet
            </a>
        @else
            Not scheduled
        @endif
    </p>

    <p style="margin-bottom:15px;">
        <strong>Meeting Date:</strong>
        {{ $application->meeting_scheduled_at?->format('d M Y, h:i A') ?? 'Not scheduled' }}
    </p>

    <p style="margin-bottom:15px;">
        <strong>Verification Notes:</strong>
        {{ $application->verification_notes ?? 'No notes available.' }}
    </p>

    @if(!in_array($application->status, ['approved', 'rejected']))
        <hr style="margin:20px 0; opacity:0.2;">

        <h3 style="margin-bottom:15px;">Schedule Video KYC</h3>

        <form method="POST" action="{{ route('staff.account-opening.meeting', $application->id) }}">
            @csrf

            <div style="margin-bottom:15px;">
                <label for="meeting_link"><strong>Google Meet Link</strong></label>
                <input
                    type="url"
                    id="meeting_link"
                    name="meeting_link"
                    value="{{ old('meeting_link', $application->meeting_link) }}"
                    placeholder="https://meet.google.com/..."
                    required
                    style="width:100%; padding:10px; margin-top:6px;"
                >
            </div>

            <div style="margin-bottom:15px;">
                <label for="meeting_scheduled_at"><strong>Meeting Date and Time</strong></label>
                <input
                    type="datetime-local"
                    id="meeting_scheduled_at"
                    name="meeting_scheduled_at"
                    value="{{ old('meeting_scheduled_at', $application->meeting_scheduled_at?->format('Y-m-d\TH:i')) }}"
                    required
                    style="width:100%; padding:10px; margin-top:6px;"
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Schedule Meeting and Send Email
            </button>
        </form>

        <hr style="margin:25px 0; opacity:0.2;">

        <h3 style="margin-bottom:15px;">Record KYC Decision</h3>

        <form method="POST" action="{{ route('staff.account-opening.kyc', $application->id) }}">
            @csrf

            <div style="margin-bottom:15px;">
                <label for="kyc_status"><strong>KYC Decision</strong></label>
                <select
                    name="kyc_status"
                    id="kyc_status"
                    required
                    style="width:100%; padding:10px; margin-top:6px;"
                >
                    <option value="">Select decision</option>
                    <option value="verified" {{ old('kyc_status', $application->kyc_status) === 'verified' ? 'selected' : '' }}>
                        Verified
                    </option>
                    <option value="failed" {{ old('kyc_status', $application->kyc_status) === 'failed' ? 'selected' : '' }}>
                        Failed
                    </option>
                </select>
            </div>

            <div style="margin-bottom:15px;">
                <label for="verification_notes"><strong>Verification Notes</strong></label>
                <textarea
                    name="verification_notes"
                    id="verification_notes"
                    rows="4"
                    maxlength="2000"
                    style="width:100%; padding:10px; margin-top:6px;"
                    placeholder="Record your manual identity verification findings..."
                >{{ old('verification_notes', $application->verification_notes) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Save KYC Decision
            </button>
        </form>
    @endif
</div>

<div class="panel">
    <div class="panel-heading">
        <div>
            <h2>Review Information</h2>
        </div>
    </div>

    <p>
        <strong>Reviewed By:</strong>
        {{ $application->reviewer?->name ?? 'Not reviewed yet' }}
    </p>

    <p>
        <strong>Reviewed At:</strong>
        {{ $application->reviewed_at?->format('d M Y, h:i A') ?? 'Not reviewed yet' }}
    </p>

    @if($application->rejection_reason)
        <p style="margin-top:12px;">
            <strong>Rejection Reason:</strong>
            {{ $application->rejection_reason }}
        </p>
    @endif
</div>

@if(!in_array($application->status, ['approved', 'rejected']))
    <div class="panel">
        <div class="panel-heading">
            <div>
                <h2>Final Application Decision</h2>
                <p style="color:#8390a2; font-size:11px; margin-top:6px;">
                    Approval creates a customer profile and bank account.
                </p>
            </div>
        </div>

        @if($application->kyc_status === 'verified')
            <form
                method="POST"
                action="{{ route('staff.account-opening.approve', $application->id) }}"
                onsubmit="return confirm('Are you sure you want to approve this application and create a customer account?');"
                style="margin-bottom:25px;"
            >
                @csrf

                <button type="submit" class="btn btn-primary">
                    Approve Application
                </button>
            </form>
        @else
            <p style="margin-bottom:20px; color:#b45309;">
                KYC must be verified before this application can be approved.
            </p>
        @endif

        <hr style="margin:20px 0; opacity:0.2;">

        <h3 style="margin-bottom:15px;">Reject Application</h3>

        <form
            method="POST"
            action="{{ route('staff.account-opening.reject', $application->id) }}"
            onsubmit="return confirm('Are you sure you want to reject this application?');"
        >
            @csrf

            <div style="margin-bottom:15px;">
                <label for="rejection_reason"><strong>Reason for Rejection</strong></label>
                <textarea
                    name="rejection_reason"
                    id="rejection_reason"
                    rows="4"
                    maxlength="2000"
                    required
                    style="width:100%; padding:10px; margin-top:6px;"
                    placeholder="Explain why this application is being rejected..."
                >{{ old('rejection_reason') }}</textarea>
            </div>

            <button type="submit" class="btn btn-secondary">
                Reject Application
            </button>
        </form>
    </div>
@else
    <div class="panel">
        <h2>Application Finalized</h2>
        <p>This application has been {{ $application->status }}. Further review actions are disabled.</p>

        @if($application->status === 'approved')
            <p>Customer ID: {{ $application->customer_id ?? 'N/A' }}</p>
            <p>Account ID: {{ $application->account_id ?? 'N/A' }}</p>

            @if($application->customer?->user)
                @if($application->customer->user->email_verified_at === null)
                    <p style="margin-top:15px;">
                        Password setup is still pending for
                        <strong>{{ $application->customer->user->email }}</strong>.
                    </p>

                    <form
                        method="POST"
                        action="{{ route('staff.account-opening.password.resend', $application->id) }}"
                        onsubmit="return confirm('Send a new password setup link to the applicant?');"
                    >
                        @csrf

                        <button type="submit" class="btn btn-primary">
                            Resend Password Setup Link
                        </button>
                    </form>
                @else
                    <p style="margin-top:15px; color:#15803d;">
                        Applicant has completed password setup.
                    </p>
                @endif
            @else
                <p style="margin-top:15px; color:#b45309;">
                    Customer login account could not be found.
                </p>
            @endif
        @endif
    </div>
@endif

@endsection
