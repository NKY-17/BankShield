<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fraud Settings | BankShield</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .settings-box {
            max-width: 750px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            color: #1e3a8a;
        }

        label {
            display: block;
            margin-top: 22px;
            margin-bottom: 8px;
            font-weight: bold;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .save-button {
            margin-top: 25px;
            padding: 11px 18px;
            background: #1e40af;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .success {
            color: green;
            margin-top: 15px;
        }

        .error {
            color: red;
            margin-top: 8px;
        }

        .description {
            color: #64748b;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container">

    @include('layouts.staff-navbar')

    <div class="settings-box">

        <h1>Admin Fraud Limit Settings</h1>

        <p class="description">
            Configure transaction limits and frequency rules for fraud detection.
        </p>

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @if($errors->any())
            @foreach($errors->all() as $error)
                <p class="error">{{ $error }}</p>
            @endforeach
        @endif

        <form action="{{ route('fraud.settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            <label for="max_transaction_limit">
                Maximum Transaction Limit (BDT)
            </label>

            <input
                type="number"
                id="max_transaction_limit"
                name="max_transaction_limit"
                min="1"
                step="0.01"
                value="{{ old('max_transaction_limit', $settings->max_transaction_limit) }}"
                required
            >

            <label for="max_frequency_count">
                Maximum Flagged Transactions
            </label>

            <input
                type="number"
                id="max_frequency_count"
                name="max_frequency_count"
                min="1"
                max="100"
                value="{{ old('max_frequency_count', $settings->max_frequency_count) }}"
                required
            >

            <label for="frequency_time_window">
                Time Window (Minutes)
            </label>

            <input
                type="number"
                id="frequency_time_window"
                name="frequency_time_window"
                min="1"
                max="1440"
                value="{{ old('frequency_time_window', $settings->frequency_time_window) }}"
                required
            >

            <button type="submit" class="save-button">
                Save Fraud Settings
            </button>

        </form>

    </div>

</div>

</body>
</html>
