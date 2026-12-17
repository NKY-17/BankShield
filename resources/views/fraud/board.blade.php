@extends('layouts.staff')

@section('title', 'Fraud Case Board | BankShield')

@section('content')
@php
    $newCases = $cases->where('stage', 'new');
    $investigatingCases = $cases->where('stage', 'under_investigation');
    $resolvedCases = $cases->where('stage', 'resolved');
@endphp

<div class="page-heading">
    <div>
        <div style="color:#a18a5b;font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:9px;">
            SECURITY & RISK MANAGEMENT
        </div>
        <h1>Fraud Case Board</h1>
        <p>Track suspicious transactions and manage ongoing fraud investigations.</p>
    </div>
    <a href="{{ route('fraud.dashboard') }}" class="btn" style="text-decoration:none;">
        ← Fraud Dashboard
    </a>
</div>

@if(session('success'))
    <div class="success" style="margin-bottom:20px;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="error" style="margin-bottom:20px;">
        <strong>Please check the following:</strong>
        <ul style="margin:8px 0 0;padding-left:20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="stats-grid" style="margin-bottom:28px;">
    <div class="panel">
        <div style="font-size:12px;color:#858b98;font-weight:700;text-transform:uppercase;letter-spacing:1px;">
            New Cases
        </div>
        <div style="font-size:30px;font-weight:700;color:#b77932;margin-top:10px;">
            {{ $newCases->count() }}
        </div>
    </div>

    <div class="panel">
        <div style="font-size:12px;color:#858b98;font-weight:700;text-transform:uppercase;letter-spacing:1px;">
            Under Investigation
        </div>
        <div style="font-size:30px;font-weight:700;color:#355d91;margin-top:10px;">
            {{ $investigatingCases->count() }}
        </div>
    </div>

    <div class="panel">
        <div style="font-size:12px;color:#858b98;font-weight:700;text-transform:uppercase;letter-spacing:1px;">
            Resolved Cases
        </div>
        <div style="font-size:30px;font-weight:700;color:#267451;margin-top:10px;">
            {{ $resolvedCases->count() }}
        </div>
    </div>
</div>

<style>
    .fraud-board {
        display:grid;
        grid-template-columns:repeat(3,minmax(0,1fr));
        gap:18px;
        align-items:start;
    }

    .fraud-column {
        background:#f1f3f6;
        border:1px solid #e5e8ed;
        border-radius:13px;
        padding:16px;
        min-width:0;
    }

    .fraud-column-header {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:8px;
        margin-bottom:17px;
        padding-bottom:13px;
        border-bottom:1px solid #dfe3e9;
    }

    .fraud-column-header h2 {
        font-size:14px;
        font-weight:700;
        color:#17243b;
        margin:0;
    }

    .fraud-count {
        min-width:26px;
        height:26px;
        padding:0 7px;
        border-radius:7px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:12px;
        font-weight:700;
    }

    .fraud-case {
        background:#fff;
        border:1px solid #e7e9ed;
        border-radius:11px;
        padding:17px;
        margin-bottom:13px;
        box-shadow:0 2px 7px rgba(20,35,55,.035);
    }

    .fraud-case:last-child {
        margin-bottom:0;
    }

    .fraud-case h3 {
        color:#17243b;
        font-size:15px;
        margin:0;
    }

    .fraud-case p {
        font-size:12px;
        color:#737d8d;
        line-height:1.6;
        margin:10px 0;
        overflow-wrap:anywhere;
    }

    .fraud-case strong {
        color:#34445b;
    }

    .fraud-amount {
        font-size:19px;
        font-weight:700;
        color:#17243b;
        margin-top:12px;
    }

    .fraud-case label {
        display:block;
        font-size:11px;
        font-weight:700;
        color:#536174;
        margin-top:14px;
    }

    .fraud-case select,
    .fraud-case textarea {
        width:100%;
        box-sizing:border-box;
        border:1px solid #dce1e8;
        border-radius:7px;
        padding:10px;
        margin-top:6px;
        background:#fff;
        color:#26364c;
        font-family:inherit;
        font-size:12px;
    }

    .fraud-case textarea {
        resize:vertical;
        min-height:75px;
    }

    .fraud-case select:focus,
    .fraud-case textarea:focus {
        outline:none;
        border-color:#9a8050;
        box-shadow:0 0 0 3px rgba(154,128,80,.10);
    }

    .fraud-update {
        width:100%;
        border:0;
        border-radius:7px;
        background:#172b49;
        color:white;
        padding:11px;
        margin-top:12px;
        font-size:12px;
        font-weight:700;
        cursor:pointer;
    }

    .fraud-update:hover {
        background:#243e63;
    }

    .fraud-empty {
        text-align:center;
        padding:25px 10px;
        color:#8992a0;
        font-size:12px;
        background:rgba(255,255,255,.55);
        border:1px dashed #d5dae2;
        border-radius:9px;
    }

    @media(max-width:1050px) {
        .fraud-board {
            grid-template-columns:1fr 1fr;
        }
    }

    @media(max-width:650px) {
        .fraud-board {
            grid-template-columns:1fr;
        }
    }
</style>

<div class="fraud-board">

    {{-- NEW CASES --}}
    <div class="fraud-column">
        <div class="fraud-column-header">
            <h2>New Cases</h2>
            <span class="fraud-count" style="background:#f8ead7;color:#a66b27;">
                {{ $newCases->count() }}
            </span>
        </div>

        @forelse($newCases as $case)
            <div class="fraud-case">
                <h3>Case #{{ $case->id }}</h3>

                <div class="fraud-amount">
                    ৳{{ number_format($case->fraudLog->amount, 2) }}
                </div>

                <p>
                    <strong>Customer:</strong>
                    {{ $case->fraudLog->account->customer->first_name ?? 'Unknown' }}
                    {{ $case->fraudLog->account->customer->last_name ?? '' }}
                </p>

                <p>
                    <strong>Account:</strong>
                    {{ $case->fraudLog->account->account_number ?? 'Unavailable' }}
                </p>

                <p>
                    <strong>Reason:</strong>
                    {{ $case->fraudLog->reason }}
                </p>

                <p>
                    <strong>Verification:</strong>
                    {{ ucfirst($case->fraudLog->status) }}
                </p>

                <form method="POST" action="{{ route('fraud.cases.update', $case->id) }}">
                    @csrf
                    @method('PATCH')

                    <label>Case Status</label>
                    <select name="stage" required>
                        <option value="new" selected>New</option>
                        <option value="under_investigation">Under Investigation</option>
                        <option value="resolved">Resolved</option>
                    </select>

                    <label>Investigation Notes</label>
                    <textarea name="investigation_notes" rows="3" placeholder="Enter investigation findings...">{{ $case->investigation_notes }}</textarea>

                    <button type="submit" class="fraud-update">Update Case</button>
                </form>
            </div>
        @empty
            <div class="fraud-empty">No new cases.</div>
        @endforelse
    </div>

    {{-- UNDER INVESTIGATION --}}
    <div class="fraud-column">
        <div class="fraud-column-header">
            <h2>Under Investigation</h2>
            <span class="fraud-count" style="background:#e4ebf5;color:#355d91;">
                {{ $investigatingCases->count() }}
            </span>
        </div>

        @forelse($investigatingCases as $case)
            <div class="fraud-case">
                <h3>Case #{{ $case->id }}</h3>

                <div class="fraud-amount">
                    ৳{{ number_format($case->fraudLog->amount, 2) }}
                </div>

                <p>
                    <strong>Reason:</strong>
                    {{ $case->fraudLog->reason }}
                </p>

                <p>
                    <strong>Verification:</strong>
                    {{ ucfirst($case->fraudLog->status) }}
                </p>

                <form method="POST" action="{{ route('fraud.cases.update', $case->id) }}">
                    @csrf
                    @method('PATCH')

                    <label>Case Status</label>
                    <select name="stage" required>
                        <option value="new">New</option>
                        <option value="under_investigation" selected>Under Investigation</option>
                        <option value="resolved">Resolved</option>
                    </select>

                    <label>Investigation Notes</label>
                    <textarea name="investigation_notes" rows="3" placeholder="Enter investigation findings...">{{ $case->investigation_notes }}</textarea>

                    <button type="submit" class="fraud-update">Update Case</button>
                </form>
            </div>
        @empty
            <div class="fraud-empty">No cases under investigation.</div>
        @endforelse
    </div>

    {{-- RESOLVED CASES --}}
    <div class="fraud-column">
        <div class="fraud-column-header">
            <h2>Resolved Cases</h2>
            <span class="fraud-count" style="background:#e1f1e9;color:#267451;">
                {{ $resolvedCases->count() }}
            </span>
        </div>

        @forelse($resolvedCases as $case)
            <div class="fraud-case">
                <h3>Case #{{ $case->id }}</h3>

                <div class="fraud-amount">
                    ৳{{ number_format($case->fraudLog->amount, 2) }}
                </div>

                <p>
                    <strong>Reason:</strong>
                    {{ $case->fraudLog->reason }}
                </p>

                <p>
                    <strong>Investigation Notes:</strong><br>
                    {{ $case->investigation_notes ?? 'No notes added.' }}
                </p>

                <form method="POST" action="{{ route('fraud.cases.update', $case->id) }}">
                    @csrf
                    @method('PATCH')

                    <label>Case Status</label>
                    <select name="stage" required>
                        <option value="new">New</option>
                        <option value="under_investigation">Under Investigation</option>
                        <option value="resolved" selected>Resolved</option>
                    </select>

                    <label>Investigation Notes</label>
                    <textarea name="investigation_notes" rows="3" placeholder="Update investigation notes...">{{ $case->investigation_notes }}</textarea>

                    <button type="submit" class="fraud-update">Update Case</button>
                </form>
            </div>
        @empty
            <div class="fraud-empty">No resolved cases.</div>
        @endforelse
    </div>

</div>
@endsection
