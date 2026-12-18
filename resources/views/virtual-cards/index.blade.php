@extends('layouts.staff')

@section('content')
<div class="container">
    <h2>My Virtual Cards</h2>
    <p>View your virtual card. Please contact bank staff to freeze or unfreeze it.</p>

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

    @forelse($cards as $card)
        <div class="card p-3 mb-3">
            <h4>Virtual Card</h4>
            <p><strong>Card Number:</strong> {{ $card->card_number }}</p>
            <p><strong>Status:</strong>
                {{ $card->is_frozen ? 'Frozen' : 'Active' }}
            </p>
            <p><strong>Daily Spending Limit:</strong>
                ?{{ number_format((float) $card->daily_limit, 2) }}
            </p>


        </div>
    @empty
        <p>You do not have a virtual card yet. Please contact bank staff.</p>
    @endforelse
</div>
@endsection
