<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scheduled Transfers | BankShield</title>
    <style>
        body{font-family:Arial,sans-serif;background:#f1f5f9;margin:0;padding:28px;color:#24344b}
        .container{max-width:1100px;margin:auto;background:#fff;padding:28px;border-radius:12px}
        .nav{background:#142d59;color:#fff;padding:17px;border-radius:8px;margin-bottom:24px}
        .nav a{color:#fff;margin-right:18px;text-decoration:none}
        h1{color:#1e3a8a}.muted{color:#64748b}
        .btn,button{display:inline-block;background:#1e40af;color:white;padding:9px 13px;border:0;border-radius:6px;text-decoration:none;cursor:pointer}
        .secondary{background:#64748b}.danger{background:#b91c1c}.success{background:#dcfce7;color:#166534;padding:12px;margin:12px 0}
        .error{background:#fee2e2;color:#991b1b;padding:12px;margin:12px 0}
        table{width:100%;border-collapse:collapse;margin-top:20px;min-width:850px}
        th,td{text-align:left;padding:12px;border-bottom:1px solid #e2e8f0}
        th{background:#f8fafc;color:#475569} .actions{display:flex;gap:6px;align-items:center}
        form{display:inline}.status{font-weight:bold}
        .table-wrap{overflow-x:auto}
    </style>
</head>
<body>
<div class="container">
    <div class="nav">
        <strong>BankShield</strong>
        <span style="float:right">
            <a href="{{ route('saved-receivers.index') }}">Saved Receivers</a>
            <a href="{{ route('customer.logout') }}"
               onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a>
        </span>
        <form id="logout-form" method="POST" action="{{ route('customer.logout') }}" style="display:none">@csrf</form>
    </div>

    <h1>Scheduled Transfers</h1>
    <p class="muted">Schedule a future transfer or a recurring monthly payment.</p>

    @if(session('success'))<div class="success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="error">{{ session('error') }}</div>@endif

    <p><a class="btn" href="{{ route('scheduled-transfers.create') }}">+ Create Scheduled Transfer</a></p>

    <div class="table-wrap">
    <table>
        <thead><tr>
            <th>ID</th><th>Receiver</th><th>Bank</th><th>Amount (BDT)</th>
            <th>First Date</th><th>Frequency</th><th>Next Execution</th><th>Status</th><th>Actions</th>
        </tr></thead>
        <tbody>
        @forelse($transfers as $transfer)
            <tr>
                <td>#{{ $transfer->id }}</td>
                <td>{{ $transfer->receiver->receiver_name }}</td>
                <td>{{ $transfer->receiver->bank_name }}</td>
                <td>{{ number_format((float)$transfer->amount, 2) }}</td>
                <td>{{ $transfer->scheduled_date->format('d M Y') }}</td>
                <td>{{ $transfer->frequency === 'MONTHLY' ? 'Monthly' : 'One-time' }}</td>
                <td>{{ $transfer->next_execution_date ? $transfer->next_execution_date->format('d M Y') : '—' }}</td>
                <td class="status">{{ $transfer->status }}</td>
                <td>
                    <div class="actions">
                    @if($transfer->status === 'ACTIVE')
                        @if($transfer->next_execution_date && $transfer->next_execution_date->isFuture())
                            <a class="btn secondary" href="{{ route('scheduled-transfers.edit', $transfer->id) }}">Edit</a>
                        @endif
                        <form method="POST" action="{{ route('scheduled-transfers.pause', $transfer->id) }}">@csrf
                            <button class="secondary" type="submit">Pause</button>
                        </form>
                    @elseif($transfer->status === 'PAUSED')
                        <form method="POST" action="{{ route('scheduled-transfers.resume', $transfer->id) }}">@csrf
                            <button type="submit">Resume</button>
                        </form>
                    @endif
                    @if(in_array($transfer->status, ['ACTIVE','PAUSED']))
                        <form method="POST" action="{{ route('scheduled-transfers.cancel', $transfer->id) }}"
                              onsubmit="return confirm('Cancel this scheduled transfer?')">@csrf
                            <button class="danger" type="submit">Cancel</button>
                        </form>
                    @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="9" style="text-align:center;padding:28px">No scheduled transfers yet.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    <p class="muted" style="margin-top:20px;font-size:13px">
        Note: Due transfers are processed by the Laravel scheduler. The demo debits your first active account.
    </p>
</div>
</body>
</html>
