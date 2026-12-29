
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Recharge | BankShield</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        .navbar {
            background: #142d59;
            color: white;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        h1 {
            color: #1e3a8a;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #334155;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 15px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        button {
            background: #1e40af;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #1e3a8a;
        }

        .message {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 18px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .info {
            background: #eff6ff;
            padding: 15px;
            border-left: 4px solid #1e40af;
            margin-bottom: 20px;
        }

        a {
            color: #1e40af;
            text-decoration: none;
            font-weight: bold;
        }

        @media(max-width: 600px) {
            body { padding: 10px; }
            .container { padding: 18px; }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="navbar">
        <h2>🛡️ BankShield</h2>
        <p>Mobile Recharge Service</p>
    </div>

    <h1>Mobile Recharge</h1>

    <p>Recharge your mobile number easily.</p>

    @if(session('success'))
        <div class="message success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="message error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="info">
        Enter your mobile number, select your operator and recharge amount.
    </div>

    <form method="POST" action="{{ route('mobile-recharges.store') }}">
        @csrf

        <div class="form-group">
            <label>Mobile Number</label>

            <input
                type="text"
                name="mobile_number"
                value="{{ old('mobile_number') }}"
                placeholder="01XXXXXXXXX"
                maxlength="11"
                required>
        </div>

        <div class="form-group">
            <label>Select Operator</label>

            <select name="operator" required>
                <option value="">-- Select Operator --</option>

                @foreach(['Grameenphone', 'Robi', 'Banglalink', 'Airtel', 'Teletalk'] as $operator)
                    <option value="{{ $operator }}"
                        {{ old('operator') == $operator ? 'selected' : '' }}>
                        {{ $operator }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Recharge Amount (BDT)</label>

            <input
                type="number"
                name="amount"
                value="{{ old('amount') }}"
                min="10"
                max="10000"
                step="0.01"
                placeholder="Enter recharge amount"
                required>
        </div>

        <button type="submit">Recharge Now</button>
    </form>

    <br>

    <a href="{{ route('bill-payments.create') }}">
        ← Back to Bill Payment
    </a>

</div>
</body>
</html>
