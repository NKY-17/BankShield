@extends('layouts.staff')

@section('title', 'Saved Receivers')
@section('page-label', 'Saved Receivers')

@section('content')
<div class="page-heading">
    <div>
        <h1>Saved Receivers</h1>
        <p>Manage your saved beneficiaries and their banking details.</p>
    </div>

    <a href="{{ route('saved-receivers.create') }}" class="btn">
        + Add New Receiver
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
        <div style="color: #7b8495; font-size: 13px;">Total Saved Receivers</div>
        <div style="font-size: 27px; font-weight: 700; color: #14243e; margin-top: 8px;">
            {{ $receivers->count() }}
        </div>
    </div>

    <div class="panel">
        <div style="color: #7b8495; font-size: 13px;">Saved Beneficiaries</div>
        <div style="font-size: 15px; font-weight: 600; color: #14243e; margin-top: 12px;">
            Your trusted transfer contacts
        </div>
    </div>
</div>

<div class="panel">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 20px;">
        <div>
            <h3 style="margin: 0 0 5px;">Beneficiary Directory</h3>
            <p style="color: #7b8495; font-size: 13px; margin: 0;">
                View and manage your saved receiver information.
            </p>
        </div>

        <span style="font-size: 13px; color: #7b8495;">
            {{ $receivers->count() }} receiver(s)
        </span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Receiver Name</th>
                    <th>Bank Name</th>
                    <th>Account Number</th>
                    <th>Nickname</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($receivers as $receiver)
                    <tr>
                        <td>#{{ $receiver->id }}</td>

                        <td style="font-weight: 600; color: #14243e;">
                            {{ $receiver->receiver_name }}
                        </td>

                        <td>{{ $receiver->bank_name }}</td>

                        <td style="font-family: monospace; letter-spacing: 1px;">
                            ••••{{ substr($receiver->account_number, -4) }}
                        </td>

                        <td>{{ $receiver->nickname ?: 'N/A' }}</td>

                        <td>
                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                <a
                                    href="{{ route('saved-receivers.edit', $receiver->id) }}"
                                    class="btn btn-secondary"
                                    style="font-size: 12px; padding: 7px 12px;"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('saved-receivers.destroy', $receiver->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this receiver?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn"
                                        style="background: #a94442; font-size: 12px; padding: 7px 12px;"
                                    >
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 35px; color: #7b8495;">
                            <div style="font-size: 16px; font-weight: 600; color: #14243e;">
                                No Saved Receivers
                            </div>
                            <p style="margin: 7px 0 15px;">
                                Add a beneficiary to keep their banking details accessible.
                            </p>
                            <a href="{{ route('saved-receivers.create') }}" class="btn">
                                + Add First Receiver
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
