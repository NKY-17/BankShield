<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Security Verification | BankShield</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f5f8;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            color: #17243b;
        }

        .verification-card {
            width: 100%;
            max-width: 470px;
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(20,35,55,.08);
        }

        .brand-header {
            background: #14243d;
            padding: 27px 30px;
            text-align: center;
            color: white;
        }

        .brand-mark {
            width: 44px;
            height: 44px;
            margin: 0 auto 12px;
            border: 1px solid rgba(205,177,119,.65);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d4b878;
            font-size: 23px;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .brand-subtitle {
            font-size: 10px;
            color: #c4cad4;
            letter-spacing: 2px;
            margin-top: 7px;
        }

        .content {
            padding: 32px;
            text-align: center;
        }

        .security-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #f7f0e3;
            color: #a27e3e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
        }

        h1 {
            font-size: 22px;
            margin: 0 0 10px;
            color: #17243b;
        }

        .intro {
            font-size: 13px;
            line-height: 1.7;
            color: #778192;
            margin: 0 auto 24px;
        }

        .transaction-box {
            background: #f7f8fa;
            border: 1px solid #e8ebef;
            border-radius: 11px;
            padding: 20px;
            margin-bottom: 23px;
        }

        .transaction-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #858d9b;
            text-transform: uppercase;
        }

        .amount {
            font-size: 29px;
            font-weight: 700;
            color: #17243b;
            margin: 11px 0 15px;
        }

        .reason {
            background: #fbf5e9;
            border: 1px solid #eee2c9;
            border-radius: 8px;
            padding: 12px;
            color: #806536;
            font-size: 12px;
            line-height: 1.6;
            text-align: left;
        }

        h2 {
            font-size: 15px;
            margin: 0 0 15px;
            color: #273750;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            margin-top: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .yes {
            background: #183b32;
            color: white;
        }

        .yes:hover {
            background: #245545;
        }

        .no {
            background: #fff;
            border: 1px solid #d9a6a6;
            color: #a13c3c;
        }

        .no:hover {
            background: #fff5f5;
        }

        .expiry {
            margin-top: 23px;
            padding-top: 17px;
            border-top: 1px solid #edf0f3;
            font-size: 11px;
            line-height: 1.7;
            color: #8992a0;
        }

        .footer {
            background: #fafbfc;
            border-top: 1px solid #edf0f3;
            padding: 15px;
            text-align: center;
            color: #9299a5;
            font-size: 10px;
            letter-spacing: .5px;
        }

        @media(max-width:480px) {
            .content {
                padding: 25px 20px;
            }

            .brand-header {
                padding: 23px;
            }
        }
    </style>
</head>

<body>

<div class="verification-card">

    <div class="brand-header">
        <div class="brand-mark">◆</div>
        <div class="brand-name">BANKSHIELD</div>
        <div class="brand-subtitle">SECURE BANKING</div>
    </div>

    <div class="content">

        <div class="security-icon">!</div>

        <h1>Security Verification</h1>

        <p class="intro">
            We detected potentially suspicious activity on your account.
            Please review the transaction below and confirm whether you authorized it.
        </p>

        <div class="transaction-box">
            <div class="transaction-label">Transaction Amount</div>

            <div class="amount">
                ৳{{ number_format($fraudLog->amount, 2) }}
            </div>

            <div class="reason">
                <strong>Detection Reason</strong><br>
                {{ $fraudLog->reason }}
            </div>
        </div>

        <h2>Did you make this transaction?</h2>

        @if($errors->any())
            <div style="background:#fff1f1;color:#a13c3c;padding:11px;border-radius:7px;font-size:12px;margin-bottom:12px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('fraud.verify.submit', ['token' => $token]) }}">
            @csrf

            <button type="submit" name="decision" value="yes" class="yes">
                ✓ &nbsp; Yes, This Was Me
            </button>

            <button type="submit" name="decision" value="no" class="no">
                ✕ &nbsp; No, This Was Not Me
            </button>
        </form>

        <div class="expiry">
            This verification link expires after 30 minutes.<br>
            For your security, do not share this link with anyone.
        </div>

    </div>

    <div class="footer">
        BANKSHIELD · SECURE BANKING EXPERIENCE
    </div>

</div>

</body>
</html>
