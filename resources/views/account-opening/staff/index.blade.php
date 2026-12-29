@extends('layouts.staff')

@section('title', 'Account Opening Applications')
@section('page-label', 'Account Opening')

@section('content')

<div class="page-heading">
    <div>
        <h1>Account Opening Applications</h1>
        <p>Review and manage online bank account applications.</p>
    </div>
</div>

<div class="panel">

    <div class="panel-heading">
        <div>
            <h2>All Applications</h2>
            <p style="color:#8390a2; font-size:11px; margin-top:6px;">
                Review applicant information and manage video KYC verification.
            </p>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Application Number</th>
                    <th>Applicant Name</th>
                    <th>Email</th>
                    <th>Account Type</th>
                    <th>Application Status</th>
                    <th>KYC Status</th>
                    <th>Submitted</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($applications as $application)
                    <tr>
                        <td>
                            <strong style="color:#102442;">
                                {{ $application->application_number }}
                            </strong>
                        </td>

                        <td>
                            {{ $application->first_name }}
                            {{ $application->last_name }}
                        </td>

                        <td>{{ $application->email }}</td>

                        <td>{{ ucfirst($application->account_type) }}</td>

                        <td>{{ ucfirst(str_replace('_', ' ', $application->status)) }}</td>

                        <td>{{ ucfirst($application->kyc_status) }}</td>

                        <td>
                            {{ $application->created_at->format('d M Y') }}
                        </td>

                        <td>
                            <a
                                href="{{ route('staff.account-opening.show', $application->id) }}"
                                class="btn btn-small"
                            >
                                Review
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty">
                            No account opening applications found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $applications->links() }}
    </div>

</div>

@endsection
