@extends('layouts.staff')

@section('content')
<div class="container">
    <h2>Virtual Card Management</h2>
    <p>Create cards, manage daily limits, and freeze or unfreeze customer cards.</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card p-3 mb-4">
        <h4>Create Virtual Card</h4>
        <form method="POST" action="{{ route('staff.virtual-cards.store') }}">
            @csrf
            <label for="customer_id">Select Customer</label>
            <select name="customer_id" id="customer_id" class="form-control mb-3" required>
                <option value="">Choose a customer</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">
                        {{ $customer->first_name }} {{ $customer->last_name }}
                        ({{ $customer->customer_number ?? $customer->id }})
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Create Card</button>
        </form>
    </div>

    <h4>All Virtual Cards</h4>

    @forelse($cards as $card)
        <div class="card p-3 mb-3">
            <p><strong>Customer:</strong>
                {{ $card->user?->customer?->first_name ?? 'Unknown' }}
                {{ $card->user?->customer?->last_name ?? '' }}
            </p>
            <p><strong>Email:</strong> {{ $card->user?->email ?? 'N/A' }}</p>
            <p><strong>Card Number:</strong> {{ $card->card_number }}</p>
            <p><strong>Status:</strong>
                {{ $card->is_frozen ? 'Frozen' : 'Active' }}
            </p>
            <p><strong>Daily Limit:</strong> ?{{ number_format((float) $card->daily_limit, 2) }}</p>

            <form method="POST" action="{{ route('staff.virtual-cards.freeze', $card->id) }}" class="mb-3">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-warning">
                    {{ $card->is_frozen ? 'Unfreeze Card' : 'Freeze Card' }}
                </button>
            </form>

            <form method="POST" action="{{ route('staff.virtual-cards.limit', $card->id) }}">
                @csrf
                @method('PATCH')
                <label>Update Daily Limit (BDT)</label>
                <input type="number" name="daily_limit" class="form-control mb-2"
                    min="100" max="1000000" step="0.01"
                    value="{{ $card->daily_limit }}" required>
                <button type="submit" class="btn btn-primary">Update Limit</button>
            </form>
        </div>
    @empty
        <p>No virtual cards have been created yet.</p>
    @endforelse
</div>
@endsection
