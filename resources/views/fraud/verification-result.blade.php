<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verification Result | BankShield</title>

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

        .result-card {
            width: 100%;
            max-width: 460px;
            background: white;
            border: 1px solid #e8eaf0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(20,35,55,.08);
            text-align: center;
        }

        .brand-header {
            background: #14243d;
            padding: 25px;
            color: white;
        }

        .brand-mark {
            width: 44px;
            height: 44px;
            margin: 0 auto 11px;
            border: 1px solid rgba(205,177,119,.65);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d4b878;
            font-size: 22px;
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
            padding: 38px 30px;
        }

        .result-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 700;
        }

        .success-icon {
            background: #e5f3eb;
            color: #267451;
        }

        .danger-icon {
            background: #faeaea;
            color: #b04444;
        }

        h1 {
            font-size: 23px;
            margin: 0 0 13px;
        }

        .success-title {
            color: #267451;
        }

        .danger-title {
            color: #ad4141;
        }

        .description {
            color: #778192;
            font-size: 13px;
            line-height: 1.8;
            margin: 0 0 20px;
        }

        .status-box {
            border-radius: 9px;
            padding: 16px;
            margin: 20px 0;
            font-size: 13px;
            line-height: 1.7;
            text-align: left;
        }

        .success-box {
            background: #eff7f2;
            border: 1px solid #d9eadf;
            color: #356a4c;
        }

        .danger-box {
            background: #fff4f2;
            border: 1px solid #f0d9d5;
            color: #9d4940;
        }

        .status-label {
            display: block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .closing {
            color: #8a929e;
            font-size: 12px;
            line-height: 1.7;
            margin-top: 23px;
        }

        .footer {
            background: #fafbfc;
            border-top: 1px solid #edf0f3;
            padding: 16px;
            color: #9299a5;
            font-size: 10px;
            letter-spacing: .5px;
        }

        @media(max-width:480px) {
            .content {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>

<div class="result-card">

    <div class="brand-header">
        <div class="brand-mark">◆</div>
        <div class="brand-name">BANKSHIELD</div>
        <div class="brand-subtitle">SECURE BANKING</div>
    </div>

    <div class="content">

        @if($fraudLog->status === 'confirmed')

            <div class="result-icon success-icon">✓</div>

            <h1 class="success-title">Transaction Confirmed</h1>

            <p class="description">
                Your verification has been successfully recorded.
                Thank you for confirming this transaction.
            </p>

            <div class="status-box success-box">
                <span class="status-label">Account Security Status</span>
                Your account remains active. No further action is required for this verification.
            </div>

        @else

            <div class="result-icon danger-icon">!</div>

            <h1 class="danger-title">Transaction Denied</h1>

            <p class="description">
                Your report has been recorded. You indicated that
                this transaction was not authorized by you.
            </p>

            <div class="status-box danger-box">
                <span class="status-label">Security Action</span>
                Your account has been frozen for security.
                Please contact bank support for further assistance.
            </div>

        @endif

        <p class="closing">
            Thank you for helping keep your account secure.<br>
            BankShield Security Team
        </p>

    </div>

    <div class="footer">
        BANKSHIELD · SECURE BANKING EXPERIENCE
    </div>

</div>

</body>
</html>
