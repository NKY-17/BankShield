<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for a Loan | BankShield</title>

    <style>
        * { box-sizing: border-box; }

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
        }

        .brand span { color: #d5b779; }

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
        }

        .nav-link:hover { background: #263751; }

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

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading p {
            color: #778396;
            font-size: 14px;
            margin: 0;
        }

        .banner {
            background: #14243b;
            color: white;
            padding: 22px 25px;
            border-radius: 12px;
            border-left: 4px solid #d5b779;
            margin-bottom: 25px;
        }

        .banner strong {
            display: block;
            color: #e4c98f;
            font-family: Georgia, serif;
            font-size: 21px;
            font-weight: 500;
            margin-bottom: 6px;
        }

        .banner p {
            color: #c5cdd8;
            font-size: 12px;
            margin: 0;
            line-height: 1.6;
        }

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(260px, .85fr);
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

        .form-group { margin-bottom: 21px; }

        label {
            display: block;
            font-size: 13px;
            font-weight: 650;
            color: #344258;
            margin-bottom: 9px;
        }

        input, select, textarea {
            display: block;
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce1e8;
            border-radius: 7px;
            background: white;
            color: #263449;
            font-size: 14px;
            outline: none;
            font-family: inherit;
            transition: .2s;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #b49a67;
            box-shadow: 0 0 0 3px rgba(180, 154, 103, .12);
        }

        input[type="file"] {
            padding: 11px;
            background: #fafafa;
        }

        .field-hint {
            color: #929baa;
            font-size: 11px;
            margin: 8px 0 0;
            line-height: 1.6;
        }

        .form-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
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
        }

        .submit-button:hover { background: #263b5b; }

        .cancel-button {
            color: #687589;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            padding: 12px;
        }

        .cancel-button:hover { color: #14243b; }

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
            margin: 0 0 17px;
        }

        .info-item {
            display: flex;
            gap: 11px;
            margin-bottom: 15px;
            color: #758195;
            font-size: 12px;
            line-height: 1.6;
        }

        .info-item:last-child { margin-bottom: 0; }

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

        .error-box p { margin: 7px 0 0; }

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
            .content-grid { grid-template-columns: 1fr; }
            .page-container { margin: 28px auto; }
            h1 { font-size: 28px; }
        }

        @media (max-width: 480px) {
            .navbar { padding: 16px 20px; }
            .nav-actions {
                width: 100%;
                justify-content: space-between;
            }
            .panel { padding: 20px; }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="brand">BANK<span>SHIELD</span></div>

    <div class="nav-actions">
        <a href="{{ route('loan-applications.index') }}" class="nav-link">
            My Loan Applications
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>
</header>

<main class="page-container">

    <div class="breadcrumb">
        <a href="{{ route('loan-applications.index') }}">Loan Applications</a>
        / New Application
    </div>

    <div class="page-heading">
        <div class="eyebrow">Banking & Financing</div>
        <h1>Apply for a Loan</h1>
        <p>Submit your financing request securely through BankShield.</p>
    </div>

    <div class="banner">
        <strong>Find the right financing for your goals.</strong>
        <p>Choose a loan type, provide your financial requirements, and submit supporting documents for bank review.</p>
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
            You need an active BankShield account to apply for a loan. Please contact bank staff.
        </div>
    @endif

    <div class="content-grid">

        <section class="panel">
            <h2 class="panel-heading">Application Details</h2>
            <p class="panel-description">Complete all required fields to submit your loan request.</p>

            <form
                method="POST"
                action="{{ route('loan-applications.store') }}"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="form-group">
                    <label for="account_id">Select Bank Account</label>

                    <select name="account_id" id="account_id" required>
                        <option value="">Choose an active account</option>

                        @foreach ($accounts as $account)
                            <option
                                value="{{ $account->id }}"
                                {{ old('account_id') == $account->id ? 'selected' : '' }}
                            >
                                {{ $account->account_number }}
                                ({{ ucfirst($account->account_type) }})
                                - Balance: ৳{{ number_format($account->balance, 2) }}
                            </option>
                        @endforeach
                    </select>

                    <p class="field-hint">Only your active accounts are available for selection.</p>
                </div>

                <div class="form-group">
                    <label for="loan_type">Loan Type</label>

                    <select name="loan_type" id="loan_type" required>
                        <option value="">Choose loan type</option>
                        <option value="personal" {{ old('loan_type') == 'personal' ? 'selected' : '' }}>Personal Loan</option>
                        <option value="education" {{ old('loan_type') == 'education' ? 'selected' : '' }}>Education Loan</option>
                        <option value="home" {{ old('loan_type') == 'home' ? 'selected' : '' }}>Home Loan</option>
                        <option value="business" {{ old('loan_type') == 'business' ? 'selected' : '' }}>Business Loan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="requested_amount">Requested Loan Amount (৳)</label>

                    <input
                        type="number"
                        name="requested_amount"
                        id="requested_amount"
                        min="1000"
                        max="100000000"
                        step="0.01"
                        value="{{ old('requested_amount') }}"
                        placeholder="Enter requested amount"
                        required
                    >

                    <p class="field-hint">Minimum ৳1,000. Maximum ৳10,00,00,000.</p>
                </div>

                <div class="form-group">
                    <label for="duration_months">Repayment Duration</label>

                    <select name="duration_months" id="duration_months" required>
                        <option value="">Choose repayment duration</option>

                        @foreach ([6, 12, 18, 24, 36, 48, 60] as $months)
                            <option
                                value="{{ $months }}"
                                {{ old('duration_months') == $months ? 'selected' : '' }}
                            >
                                {{ $months }} Months ({{ number_format($months / 12, 1) }} Years)
                            </option>
                        @endforeach
                    </select>

                    <p class="field-hint">Available repayment terms: 6 to 60 months.</p>
                </div>

                <div class="form-group">
                    <label for="purpose">Loan Purpose</label>

                    <textarea
                        name="purpose"
                        id="purpose"
                        maxlength="2000"
                        minlength="10"
                        placeholder="Explain why you need this loan and how you plan to use the funds."
                        required
                    >{{ old('purpose') }}</textarea>

                    <p class="field-hint">Provide at least 10 characters explaining your financing requirements.</p>
                </div>

                <div class="form-group">
                    <label for="documents">Supporting Documents (Optional)</label>

                    <input
                        type="file"
                        name="documents[]"
                        id="documents"
                        accept=".pdf,.jpg,.jpeg,.png"
                        multiple
                    >

                    <p class="field-hint">
                        Upload up to 5 files. Accepted formats: PDF, JPG, JPEG, PNG.
                        Maximum size: 5 MB per file.
                    </p>
                </div>

                <div class="form-actions">
                    <button
                        type="submit"
                        class="submit-button"
                        {{ $accounts->isEmpty() ? 'disabled' : '' }}
                    >
                        Submit Loan Application
                    </button>

                    <a href="{{ route('loan-applications.index') }}" class="cancel-button">
                        Cancel
                    </a>
                </div>
            </form>
        </section>

        <aside>
            <div class="panel">
                <h2 class="panel-heading">Application Process</h2>
                <p class="panel-description">What happens after submission?</p>

                <div class="info-item">
                    <span class="info-dot"></span>
                    <span><strong>1. Submission</strong><br>Your application is securely recorded.</span>
                </div>

                <div class="info-item">
                    <span class="info-dot"></span>
                    <span><strong>2. Bank Review</strong><br>Authorized staff review your request and documents.</span>
                </div>

                <div class="info-item">
                    <span class="info-dot"></span>
                    <span><strong>3. Decision</strong><br>Your application is approved or rejected.</span>
                </div>

                <div class="info-item">
                    <span class="info-dot"></span>
                    <span><strong>4. Repayment Schedule</strong><br>Approved applications receive a monthly EMI schedule.</span>
                </div>
            </div>

            <div class="info-card">
                <h3>Important Information</h3>

                <div class="info-item">
                    <span class="info-dot"></span>
                    <span>Submitting an application does not guarantee loan approval.</span>
                </div>

                <div class="info-item">
                    <span class="info-dot"></span>
                    <span>The final approved amount and interest rate are determined by authorized bank staff.</span>
                </div>

                <div class="info-item">
                    <span class="info-dot"></span>
                    <span>Your uploaded documents are stored privately and are available only through authorized access.</span>
                </div>
            </div>
        </aside>

    </div>

</main>

<footer class="footer">
    © {{ date('Y') }} BankShield. Secure Banking. Trusted Future.
</footer>

</body>
</html>
