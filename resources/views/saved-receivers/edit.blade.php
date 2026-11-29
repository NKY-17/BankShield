@extends('layouts.staff')

@section('title', 'Edit Receiver')
@section('page-label', 'Saved Receivers')

@section('content')
<div class="page-heading">
    <div>
        <h1>Edit Saved Receiver</h1>
        <p>Update the beneficiary's saved banking information.</p>
    </div>

    <a href="{{ route('saved-receivers.index') }}" class="btn btn-secondary">
        ← Back to Receivers
    </a>
</div>

<div class="panel" style="max-width: 850px;">
    <div style="margin-bottom: 25px;">
        <h3 style="margin: 0 0 7px;">Receiver Information</h3>
        <p style="color: #7b8495; font-size: 14px; margin: 0;">
            Make the necessary changes and save your updated details.
        </p>
    </div>

    @if ($errors->any())
        <div class="error">
            <strong>Please correct the following errors:</strong>
            <ul style="margin: 8px 0 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('saved-receivers.update', $receiver->id) }}" method="POST">
        @csrf
        @method('PUT')

        @include('saved-receivers._form')

        <div style="border-top: 1px solid #e9e6df; padding-top: 22px; margin-top: 25px; display: flex; gap: 12px; flex-wrap: wrap;">
            <button type="submit" class="btn">
                Update Receiver
            </button>

            <a href="{{ route('saved-receivers.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
