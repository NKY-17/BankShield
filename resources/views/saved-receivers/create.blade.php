<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Receiver - BankShield</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #1e3a8a;
        }

        button {
            background: #16a34a;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 20px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    @if(auth()->check() && auth()->user()->is_staff)
        @include('layouts.staff-navbar')
    @endif

    <h2>Add New Saved Receiver</h2>

    <a href="{{ route('saved-receivers.index') }}" class="back-link">
        Back to Receivers
    </a>

    <form action="{{ route('saved-receivers.store') }}" method="POST">

        @csrf

        @include('saved-receivers._form')

        <button type="submit">Save Receiver</button>

    </form>

</div>

</body>
</html>
