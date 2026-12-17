<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open Fixed Deposit | BankShield</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Instrument Sans', 'Segoe UI', Arial, sans-serif;
            background: #f4f5f7;
            color: #202b3c;
        }

        .navbar {
            background: #101d32;
            color: white;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .brand {
            font-family: Georgia, serif;
            font-size: 23px;
            font-weight: bold;
            letter-spacing: .3px;
        }

        .brand span {
            color: #d5b779;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-link {
            color: #e6eaf0;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 14px;
            border-radius: 7px;
            transition: .2s;
        }

        .nav-link:hover {
            background: #263751;
            color: white;
        }

        .logout-button {
            background: transparent;
            border: 1px solid #64748b;
            color: white;
            padding: 9px 15px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .logout-button:hover {
            background: #263751;
        }

        .page-container {
            max-width: 1080px;
            margin: 42px auto;
            padding: 0 22px;
        }

        .breadcrumb {
            font-size: 12px;
            color: #8490a1;
            margin-bottom: 18px;
        }

        .breadcrumb a {
            color: #9b7a3c;
            text-decoration: none;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .eyebrow {
            color: #a4864e;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            margin-bottom: 9px;
        }

        h1 {
            font-family: Georgia, serif;
            color: #14243b;
            font-size: 34px;
            font-weight: 500;
            margin: 0 0 9px;
        }

        .page-heading p {
            color: #778396;
            font-size: 14px;
            margin: 0;
        }

        .interest-banner {
            background: #14243b;
            color: white;
            padding: 21px 25px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
            border-left: 4px solid #d5b779;
        }

        .interest-banner .banner-label {
            color: #c5cdd8;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .interest-banner strong {
            color: #e4c98f;
            font-family: Georgia, serif;
            font-size: 25px;
            font-weight: 500;
        }

        .banner-note {
            color: #c5cdd8;
            font-size: 12px;
            text-align: right;
        }

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(280px, .85fr);
            gap: 22px;
            align-items: start;
        }

        .panel {
            background: white;
            border: 1px solid #e7e9ed;
            border-radius: 12px;
            padding: 27px;
            box-shadow: 0 4px 18px rgba(16, 29, 50, .035);
        }

        .panel-heading {
            font-family: Georgia, serif;
            font-size: 21px;
            color: #172942;
            font-weight: 500;
            margin: 0 0 7px;
        }

        .panel-description {
            color: #8993a1;
            font-size: 12px;
            margin: 0 0 25px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 650;
            color: #344258;
            margin-bottom: 9px;
        }

        input, select {
            display: block;
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce1e8;
            border-radius: 7px;
            background: #fff;
            color: #263449;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        input:focus, select:focus {
            border-color: #b49a67;
            box-shadow: 0 0 0 3px rgba(180, 154, 103, .12);
        }

        input::placeholder {
            color: #aab2bd;
        }

        .field-hint {
            color: #929baa;
            font-size: 11px;
            margin: 8px 0 0;
        }

        .balance-info {
            color: #748194;
            font-size: 12px;
            margin: 9px 0 0;
        }

        .preview-panel {
            background: #f9f8f5;
            border: 1px solid #eee8dc;
            border-radius: 10px;
            padding: 22px;
            margin-top: 8px;
        }

        .preview-title {
            font-family: Georgia, serif;
            font-size: 18px;
            color: #26364d;
            margin: 0 0 20px;
        }

        .preview-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #e9e4d9;
            font-size: 12px;
            color: #778194;
        }

        .preview-row strong {
            color: #26364d;
            font-size: 14px;
            font-weight: 700;
        }

        .preview-row.maturity {
            border-bottom: none;
            padding-bottom: 3px;
        }

        .preview-row.maturity strong {
            color: #96743d;
            font-size: 19px;
        }

        .preview-disclaimer {
            font-size: 11px;
            color: #929baa;
            line-height: 1.6;
            margin: 18px 0 0;
        }

        .form-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 24px;
        }

        .submit-button {
            background: #14243b;
            color: white;
            border: 1px solid #14243b;
            padding: 13px 21px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 650;
            transition: .2s;
        }

        .submit-button:hover {
            background: #263b5b;
        }

        .submit-button:disabled {
            background: #9ba5b2;
            border-color: #9ba5b2;
            cursor: not-allowed;
        }

        .cancel-button {
            color: #687589;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            padding: 12px;
        }

        .cancel-button:hover {
            color: #14243b;
        }

        .info-card {
            background: white;
            border: 1px solid #e7e9ed;
            border-radius: 12px;
            padding: 23px;
            margin-top: 22px;
        }

        .info-card h3 {
            font-family: Georgia, serif;
            color: #26364d;
            font-size: 17px;
            font-weight: 500;
            margin: 0 0 16px;
        }

        .info-item {
            display: flex;
            gap: 11px;
            margin-bottom: 15px;
            color: #758195;
            font-size: 12px;
            line-height: 1.6;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-dot {
            width: 7px;
            height: 7px;
            background: #b69a65;
            border-radius: 50%;
            flex-shrink: 0;
            margin-top: 5px;
        }

        .error-box {
            background: #fff3f2;
            color: #a33e39;
            border: 1px solid #f3d3d0;
            border-radius: 8px;
            padding: 15px 18px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error-box p {
            margin: 7px 0 0;
        }

        .empty-account {
            background: #fff8eb;
            color: #8c6325;
            border: 1px solid #f0dfbd;
            border-radius: 8px;
            padding: 15px;
            font-size: 13px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .footer {
            text-align: center;
            color: #a0a8b3;
            font-size: 11px;
            padding: 30px 15px;
        }

        @media (max-width: 760px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .page-container {
                margin: 28px auto;
            }

            h1 {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .navbar {
                padding: 16px 20px;
            }

            .nav-actions {
                width: 100%;
                justify-content: space-between;
            }

            .interest-banner {
                align-items: flex-start;
                flex-direction: column;
            }

            .banner-note {
                text-align: left;
            }

            .panel {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="brand">BANK<span>SHIELD</span></div>

    <div class="nav-actions">
        <a href="{{ route('fixed-deposits.index') }}" class="nav-link">
            My Fixed Deposits
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>
</header>

<main class="page-container">

    <div class="breadcrumb">
        <a href="{{ route('fixed-deposits.index') }}">Fixed Deposits</a>
        / Open New Deposit
    </div>

    <div class="page-heading">
        <div class="eyebrow">Savings & Investments</div>
        <h1>Open a Fixed Deposit</h1>
        <p>Grow your savings with a fixed-term investment from BankShield.</p>
    </div>

    <div class="interest-banner">
        <div>
            <div class="banner-label">Annual Interest Rate</div>
            <strong>8% per annum</strong>
        </div>

        <div class="banner-note">
            Secure your savings.<br>
            Plan your financial future.
        </div>
    </div>

    @if ($errors->any())
        <div class="error-box">
            <strong>Please correct the following errors:</strong>
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if ($accounts->isEmpty())
        <div class="empty-account">
            <strong>No eligible account available.</strong><br>
            You do not have an active bank account available for a fixed deposit. Please contact bank staff.
        </div>
    @endif

    <div class="content-grid">

        <section class="panel">
            <h2 class="panel-heading">Deposit Details</h2>
            <p class="panel-description">Enter the details of your fixed deposit below.</p>

            <form method="POST" action="{{ route('fixed-deposits.store') }}">
                @csrf

                <div class="form-group">
                    <label for="account_id">Select Bank Account</label>

                    <select name="account_id" id="account_id" required>
                        <option value="">Choose an account</option>

                        @foreach ($accounts as $account)
                            <option
                                value="{{ $account->id }}"
                                data-balance="{{ $account->balance }}"
                                {{ old('account_id') == $account->id ? 'selected' : '' }}
                            >
                                {{ $account->account_number }}
                                ({{ ucfirst($account->account_type) }})
                                - Available: ৳{{ number_format($account->balance, 2) }}
                            </option>
                        @endforeach
                    </select>

                    <p class="field-hint">Choose the active account from which the deposit amount will be deducted.</p>
                </div>

                <div class="form-group">
                    <label for="principal_amount">Deposit Amount (৳)</label>

                    <input
                        type="number"
                        name="principal_amount"
                        id="principal_amount"
                        min="1"
                        step="0.01"
                        value="{{ old('principal_amount') }}"
                        placeholder="Enter deposit amount"
                        required
                    >

                    <p id="balance-info" class="balance-info">
                        Select an account to see its available balance.
                    </p>
                </div>

                <div class="form-group">
                    <label for="duration_months">Deposit Duration</label>

                    <select name="duration_months" id="duration_months" required>
                        <option value="">Choose duration</option>
                        <option value="3" {{ old('duration_months') == '3' ? 'selected' : '' }}>3 Months</option>
                        <option value="6" {{ old('duration_months') == '6' ? 'selected' : '' }}>6 Months</option>
                        <option value="12" {{ old('duration_months') == '12' ? 'selected' : '' }}>12 Months</option>
                    </select>

                    <p class="field-hint">Available terms: 3, 6, or 12 months.</p>
                </div>

                <div class="form-actions">
                    <button
                        type="submit"
                        class="submit-button"
                        {{ $accounts->isEmpty() ? 'disabled' : '' }}
                    >
                        Open Fixed Deposit
                    </button>

                    <a href="{{ route('fixed-deposits.index') }}" class="cancel-button">
                        Cancel
                    </a>
                </div>
            </form>
        </section>

        <aside>
            <div class="panel">
                <h2 class="panel-heading">Estimated Returns</h2>
                <p class="panel-description">Your estimated earnings at maturity.</p>

                <div class="preview-panel">
                    <div class="preview-row">
                        <span>Annual Interest</span>
                        <strong>8%</strong>
                    </div>

                    <div class="preview-row">
                        <span>Expected Interest</span>
                        <strong id="expected-interest">৳0.00</strong>
                    </div>

                    <div class="preview-row maturity">
                        <span>Maturity Amount</span>
                        <strong id="maturity-amount">৳0.00</strong>
                    </div>

                    <p class="preview-disclaimer">
                        These are estimated returns. Final values are calculated and verified by the bank server.
                    </p>
                </div>
            </div>

            <div class="info-card">
                <h3>Before You Continue</h3>

                <div class="info-item">
                    <span class="info-dot"></span>
                    <span>Your selected account will be debited by the deposit amount.</span>
                </div>

                <div class="info-item">
                    <span class="info-dot"></span>
                    <span>Your funds remain locked until the selected maturity date.</span>
                </div>

                <div class="info-item">
                    <span class="info-dot"></span>
                    <span>Interest is estimated using the 8% annual rate and selected duration.</span>
                </div>
            </div>
        </aside>

    </div>

</main>

<footer class="footer">
    © {{ date('Y') }} BankShield. Secure Banking. Trusted Future.
</footer>

<script>
    const accountSelect = document.getElementById('account_id');
    const amountInput = document.getElementById('principal_amount');
    const durationSelect = document.getElementById('duration_months');

    function updatePreview() {
        const selectedAccount = accountSelect.options[accountSelect.selectedIndex];
        const balance = parseFloat(selectedAccount.dataset.balance || 0);
        const amount = parseFloat(amountInput.value || 0);
        const duration = parseInt(durationSelect.value || 0);

        document.getElementById('balance-info').textContent =
            accountSelect.value
                ? 'Available balance: ৳' + balance.toFixed(2)
                : 'Select an account to see its available balance.';

        const interest = amount > 0 && duration > 0
            ? amount * 0.08 * (duration / 12)
            : 0;

        document.getElementById('expected-interest').textContent =
            '৳' + interest.toFixed(2);

        document.getElementById('maturity-amount').textContent =
            '৳' + (amount + interest).toFixed(2);
    }

    accountSelect.addEventListener('change', updatePreview);
    amountInput.addEventListener('input', updatePreview);
    durationSelect.addEventListener('change', updatePreview);

    updatePreview();
</script>

</body>
</html>
