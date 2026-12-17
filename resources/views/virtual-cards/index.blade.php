
@extends('layouts.staff')

@section('title', 'My Virtual Cards')
@section('page-label', 'My Virtual Cards')

@section('content')

<div class="page-heading">
    <div>
        <h1>My Virtual Cards</h1>
        <p>Create and manage your virtual debit cards.</p>
    </div>

    <form method="POST" action="{{ route('virtual-cards.store') }}">
        @csrf
        <button type="submit" class="btn">+ Create Virtual Card</button>
    </form>
</div>

@if (session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="success" style="background:#fee2e2; color:#991b1b;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="panel">
    @forelse ($cards as $card)
        <div style="border:1px solid #ddd; border-radius:12px; padding:22px; margin-bottom:20px;">

            <h3>Virtual Debit Card</h3>

            <h2 style="letter-spacing:3px;">
                {{ $card->card_number }}
            </h2>

            <p>
                Status:
                @if ($card->is_frozen)
                    <span class="account-status completed">Frozen</span>
                @else
                    <span class="account-status active">Active</span>
                @endif
            </p>

            <p>
                Daily Spending Limit:
                <strong>৳{{ number_format((float) $card->daily_limit, 2) }}</strong>
            </p>

            <form method="POST"
                  action="{{ route('virtual-cards.freeze', $card->id) }}"
                  style="margin-bottom:15px;">
                @csrf
                @method('PATCH')

                <button type="submit" class="btn">
                    {{ $card->is_frozen ? 'Unfreeze Card' : 'Freeze Card' }}
                </button>
            </form>

            <form method="POST"
                  action="{{ route('virtual-cards.limit', $card->id) }}">
                @csrf
                @method('PATCH')

                <label>Update Daily Spending Limit (৳)</label>

                <input
                    type="number"
                    name="daily_limit"
                    min="100"
                    max="1000000"
                    step="0.01"
                    value="{{ $card->daily_limit }}"
                    required
                >

                <button type="submit" class="btn">
                    Update Limit
                </button>
            </form>

        </div>
    @empty
        <div style="text-align:center; padding:35px;">
            <h3>No Virtual Cards Yet</h3>
            <p>Create your first virtual debit card to get started.</p>
        </div>
    @endforelse
</div>

@endsection
