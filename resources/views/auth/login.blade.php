<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | BankShield</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', 'Segoe UI', sans-serif;
            min-height: 100vh;
            background: #081426;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
            color: #17243a;
        }

        .page-shell {
            width: 100%;
            max-width: 1080px;
            min-height: 650px;
            display: grid;
            grid-template-columns: 1fr 0.9fr;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.35);
        }

        .brand-panel {
            background:
                radial-gradient(circle at 15% 85%, rgba(193, 157, 91, 0.16), transparent 35%),
                linear-gradient(145deg, #102442, #081426 75%);
            color: white;
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 390px;
            height: 390px;
            border: 1px solid rgba(218, 190, 135, 0.14);
            border-radius: 50%;
            right: -190px;
            top: 140px;
            box-shadow:
                0 0 0 35px rgba(218, 190, 135, 0.025),
                0 0 0 70px rgba(218, 190, 135, 0.025);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            position: relative;
            z-index: 1;
        }

        .brand-symbol {
            width: 47px;
            height: 47px;
            border: 1px solid #c7a66b;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d7bb87;
            font-size: 23px;
        }

        .brand-name {
            font-size: 23px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .brand-caption {
            color: #a9b7c9;
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .brand-content {
            position: relative;
            z-index: 1;
            max-width: 390px;
        }

        .eyebrow {
            color: #d7bb87;
            text-transform: uppercase;
            letter-spacing: 2.5px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .brand-content h1 {
            font-family: Georgia, serif;
            font-size: clamp(34px, 4vw, 49px);
            font-weight: 400;
            line-height: 1.2;
            margin-bottom: 22px;
        }

        .brand-content h1 span {
            color: #d7bb87;
        }

        .brand-content p {
            color: #b4c0d0;
            font-size: 14px;
            line-height: 1.9;
            max-width: 350px;
        }

        .trust-line {
            border-top: 1px solid rgba(255, 255, 255, 0.13);
            padding-top: 22px;
            color: #8fa0b5;
            font-size: 12px;
            letter-spacing: 0.4px;
            position: relative;
            z-index: 1;
        }

        .login-panel {
            padding: 65px 55px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-heading {
            margin-bottom: 32px;
        }

        .login-heading .eyebrow {
            color: #a9854d;
            margin-bottom: 12px;
        }

        .login-heading h2 {
            font-family: Georgia, serif;
            font-size: 34px;
            font-weight: 400;
            color: #102442;
            margin-bottom: 10px;
        }

        .login-heading p {
            color: #778397;
            font-size: 13px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;
            color: #26364d;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input, select {
            width: 100%;
            height: 49px;
            padding: 0 14px;
            border: 1px solid #dce2e9;
            border-radius: 7px;
            background: #fbfcfe;
            color: #17243a;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            transition: 0.2s;
        }

        input:focus, select:focus {
            border-color: #b4935c;
            box-shadow: 0 0 0 3px rgba(180, 147, 92, 0.12);
            background: #ffffff;
        }

        input::placeholder {
            color: #a7b0bd;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #a17d45;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .login-button {
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 7px;
            background: #102442;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.6px;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 5px;
        }

        .login-button:hover {
            background: #1a385f;
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(16, 36, 66, 0.16);
        }

        .open-account-prompt {
            text-align: center;
            margin-top: 22px;
            color: #778397;
            font-size: 12px;
        }

        .open-account-button {
            display: inline-block;
            margin-top: 9px;
            padding: 10px 22px;
            border: 1px solid #c7a66b;
            border-radius: 7px;
            background: #fbf8f1;
            color: #80602f;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: 0.2s;
        }

        .open-account-button:hover {
            background: #f3ead8;
            border-color: #a9854d;
        }

        .error {
            background: #fff5f3;
            border: 1px solid #f0c9c3;
            color: #a63e35;
            padding: 12px 14px;
            border-radius: 7px;
            font-size: 12px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .security-note {
            margin-top: 23px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            color: #8792a1;
            font-size: 11px;
        }

        .security-note span {
            color: #a9854d;
        }

        .footer {
            text-align: center;
            border-top: 1px solid #edf0f3;
            padding-top: 22px;
            margin-top: 35px;
            color: #a0a9b5;
            font-size: 10px;
        }

        @media (max-width: 760px) {
            .page-shell {
                max-width: 470px;
                grid-template-columns: 1fr;
            }

            .brand-panel {
                padding: 30px;
                min-height: 220px;
            }

            .brand-content {
                margin-top: 35px;
            }

            .brand-content h1 {
                font-size: 30px;
            }

            .brand-content p {
                display: none;
            }

            .trust-line {
                margin-top: 30px;
            }

            .login-panel {
                padding: 40px 30px 30px;
            }
        }

        @media (max-width: 420px) {
            .login-panel {
                padding: 32px 22px;
            }

            .brand-panel {
                padding: 25px 22px;
            }
        }
    </style>
</head>

<body>

    <main class="page-shell">

        <section class="brand-panel">

            <div class="brand">
                <div class="brand-symbol">◆</div>
                <div>
                    <div class="brand-name">BankShield</div>
                    <div class="brand-caption">Banking with confidence</div>
                </div>
            </div>

            <div class="brand-content">
                <div class="eyebrow">Your financial world, protected</div>

                <h1>
                    Banking built on
                    <span>trust.</span>
                </h1>

                <p>
                    Experience a more thoughtful approach to banking.
                    Manage your accounts, monitor transactions, and
                    stay in control of your financial journey.
                </p>
            </div>

            <div class="trust-line">
                BANKSHIELD &nbsp; | &nbsp; SECURE BANKING MANAGEMENT
            </div>

        </section>

        <section class="login-panel">

            <div class="login-heading">
                <div class="eyebrow">Welcome to BankShield</div>
                <h2>Sign in</h2>
                <p>Enter your credentials to access your account.</p>
            </div>

            @if ($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="form-group">
                    <label for="role">ACCOUNT TYPE</label>

                    <select id="role" name="role" required>
                        <option value="">Select your account type</option>
                        <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                        <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="email">EMAIL ADDRESS</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email address"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">PASSWORD</label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                        >
                            Show
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-button">
                    SIGN IN TO BANKSHIELD
                </button>

            </form>

                    <div class="open-account-prompt">
                <div>Don't have a BankShield account yet?</div>

                <a href="{{ route('account-opening.create') }}" class="open-account-button">
                    Open an Account →
                </a>
            </div>

            <div class="security-note">
                <span>◆</span> Secure access to your banking account
            </div>

            <div style="text-align: center; margin-top: 18px;">
                <a href="/"
                   style="color: #a9854d; text-decoration: none; font-size: 13px; font-weight: 600;">
                    ← Back to Home
                </a>
            </div>

            <div class="footer">
                © 2026 BankShield. All rights reserved.
            </div>

        </section>

    </main>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = document.querySelector('.toggle-password');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Hide';
            } else {
                password.type = 'password';
                button.textContent = 'Show';
            }
        }
    </script>

</body>
</html>
