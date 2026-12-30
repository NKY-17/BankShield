<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BankShield - Money Transfer</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            background: #f1f5f9;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        .container {
            max-width: 650px;
            margin: 30px auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
            margin-bottom: 20px;
        }

        h1 {
            margin-top: 0;
            color: #123c69;
            text-align: center;
        }

        h2 {
            color: #123c69;
            margin-top: 0;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        button, .download-btn {
            display: inline-block;
            width: 100%;
            margin-top: 22px;
            padding: 13px;
            border: none;
            border-radius: 6px;
            background: #123c69;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }

        button:hover, .download-btn:hover {
            background: #0b2948;
        }

        .message {
            padding: 13px;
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
            color: #1e40af;
            padding: 14px;
            border-radius: 6px;
            margin-top: 18px;
            line-height: 1.5;
        }

        .field-error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 25px 0;
        }

        .reference {
            word-break: break-all;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>BankShield</h1>
        <p class="subtitle">Secure Money Transfer</p>

        {{-- Success message --}}
        @if(session('success'))
            <div class="message success">
                {{ session('success') }}
            </div>
        @endif

        {{-- General error messages --}}
        @if($errors->any())
            <div class="message error">
                <strong>Please check the following:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h2>Transfer Money</h2>

        <form action="{{ route('money-transfer.initiate') }}" method="POST">
            @csrf

            <label for="sender_account_id">Select Sender Account</label>

            <select name="sender_account_id" id="sender_account_id" required>
                <option value="">-- Select Account --</option>

                @foreach($accounts as $account)
                    <option
                        value="{{ $account->id }}"
                        {{ old('sender_account_id') == $account->id ? 'selected' : '' }}
                    >
                        {{ $account->account_number }}
                        - Balance: ৳{{ number_format((float) $account->balance, 2) }}
                    </option>
                @endforeach
            </select>

            @error('sender_account_id')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <label for="receiver_account_number">Receiver Account Number</label>

            <input
                type="text"
                name="receiver_account_number"
                id="receiver_account_number"
                value="{{ old('receiver_account_number') }}"
                placeholder="Enter receiver account number"
                required
            >

            @error('receiver_account_number')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <label for="amount">Transfer Amount (BDT)</label>

            <input
                type="number"
                name="amount"
                id="amount"
                value="{{ old('amount') }}"
                min="1"
                step="0.01"
                placeholder="Enter amount"
                required
            >

            @error('amount')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <div class="info">
                Transfers of ৳25,000 or more require OTP verification
                through your registered email address.
            </div>

            <button type="submit">Continue</button>
        </form>

        {{-- OTP verification --}}
        @if(session('otp_transaction_id'))

            <hr class="divider">

            <h2>OTP Verification</h2>

            <p>
                An OTP has been sent to your registered email address.
                Enter the six-digit OTP below.
            </p>

            <form action="{{ route('money-transfer.verify-otp') }}" method="POST">
                @csrf

                <input
                    type="hidden"
                    name="transaction_id"
                    value="{{ session('otp_transaction_id') }}"
                >

                <label for="otp_code">Enter OTP</label>

                <input
                    type="text"
                    name="otp_code"
                    id="otp_code"
                    maxlength="6"
                    pattern="[0-9]{6}"
                    inputmode="numeric"
                    placeholder="Enter 6-digit OTP"
                    required
                >

                <button type="submit">Verify OTP</button>
            </form>

        @endif

        {{-- Complete transfer after OTP verification --}}
        @if(session('verified_transaction_id'))

            <hr class="divider">

            <div class="info">
                OTP verified successfully. You can now complete your transfer.
            </div>

            <form action="{{ route('money-transfer.complete') }}" method="POST">
                @csrf

                <input
                    type="hidden"
                    name="transaction_id"
                    value="{{ session('verified_transaction_id') }}"
                >

                <button type="submit">Complete Transfer</button>
            </form>

        @endif

        {{-- Complete transfer without OTP --}}
        @if(session('pending_transaction_id'))

            <hr class="divider">

            <div class="info">
                Your transfer is ready to be completed.
            </div>

            <form action="{{ route('money-transfer.complete') }}" method="POST">
                @csrf

                <input
                    type="hidden"
                    name="transaction_id"
                    value="{{ session('pending_transaction_id') }}"
                >

                <button type="submit">Complete Transfer</button>
            </form>

        @endif

        {{-- Receipt download --}}
        @if(session('receipt_id'))

            <hr class="divider">

            <h2>Transfer Receipt</h2>

            <div class="message success">
                Your money transfer was completed successfully!
            </div>

            <a
                href="{{ route('money-transfer.receipt', session('receipt_id')) }}"
                class="download-btn"
            >
                Download Receipt
            </a>

        @endif

    </div>

</div>

</body>
</html>
