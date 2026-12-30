<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
content="width=device-width,
initial-scale=1.0">
    <title>Track Application |
BankShield</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            color: #17243a;
        }
        header {
            background: #101d35;
            color: white;
            padding: 22px 8%;
            font-size: 23px;
            font-weight: bold;
        }
        main {
            max-width: 650px;
            margin: 55px auto;
            padding: 35px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 25px
rgba(0,0,0,.07);
        }
        h1 { margin-top: 0; }
        .number {
            background: #f3f5f9;
            padding: 15px;
            border-radius: 7px;
            font-weight: bold;
            color: #b58a36;
        }
        .row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 16px 0;
            border-bottom: 1px solid #e8ebf0;
        }
        .status {
            text-transform: capitalize;
            font-weight: bold;
        }
        .pending { color: #b7791f; }
        .approved { color: #16834a; }
        .rejected { color: #c0392b; }
        .note {
            margin-top: 22px;
            padding: 15px;
            background: #f8f6ef;
            border-radius: 7px;
            line-height: 1.6;
        }
        @media(max-width: 600px) {
            main { margin: 20px; padding: 22px;
}
        }
    </style>
</head>
<body>
    <header>BankShield</header>

    <main>
        <h1>Application Status</h1>
        <p>Your application has been received.
You can use this secure link to check its
progress.</p>

        <p>Application Number</p>
        <div class="number">
            {{ $application->application_number
}}
        </div>

        <div class="row">
            <span>Application Status</span>
            <span class="status {{
$application->status }}">
                {{ str_replace('_', ' ',
$application->status) }}
            </span>
        </div>

        <div class="row">
            <span>Video KYC Status</span>
            <strong>{{
ucfirst($application->kyc_status) }}</strong>
        </div>

        @if($application->meeting_link)
            <div class="note">
                <strong>Video KYC
Meeting</strong>
                <p>Your meeting has been
scheduled.</p>
                <a href="{{
$application->meeting_link }}" target="_blank"
rel="noopener noreferrer">
                    Join Google Meet
                </a>


@if($application->meeting_scheduled_at)
                    <p>
                        Scheduled for:
                        {{
$application->meeting_scheduled_at->format('d M
Y, h:i A') }}
                    </p>
                @endif
            </div>
        @endif

        @if($application->status ===
'approved')
            <div class="note">
                Your application has been
approved. Please check your email for the next
steps to set up your account password.
            </div>
        @elseif($application->status ===
'rejected')
            <div class="note">
                Your application was not
approved.

@if($application->rejection_reason)
                    <p>{{
$application->rejection_reason }}</p>
                @endif
            </div>
        @else
            <div class="note">
                Your application is being
processed. Please check this page again for
updates.
            </div>
        @endif

        <p
style="margin-top:25px;color:#68758a;font-size:13px;">
            Keep this tracking link private.
Anyone with the link may view your application
status.
        </p>
    </main>
</body>
</html>
