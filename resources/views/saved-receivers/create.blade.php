@extends('layouts.staff')

@section('title', 'Add New Receiver')
@section('page-label', 'Saved Receivers')

@section('content')
<div class="page-heading">
    <div>
        <h1>Add New Receiver</h1>
        <p>Save a beneficiary's banking details for convenient future transfers.</p>
    </div>

    <a href="{{ route('saved-receivers.index') }}" class="btn btn-secondary">
        ← Back to Receivers
    </a>
</div>

<div class="panel" style="max-width: 850px;">
    <div style="margin-bottom: 25px;">
        <h3 style="margin: 0 0 7px;">Receiver Information</h3>
        <p style="color: #7b8495; font-size: 14px; margin: 0;">
            Enter the beneficiary's details below.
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

    <form action="{{ route('saved-receivers.store') }}" method="POST">
        @csrf

        @include('saved-receivers._form')

        <div style="border-top: 1px solid #e9e6df; padding-top: 22px; margin-top: 25px; display: flex; gap: 12px; flex-wrap: wrap;">
            <button type="submit" class="btn">
                Save Receiver
            </button>

            <a href="{{ route('saved-receivers.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
