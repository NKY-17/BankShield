<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Your Password | BankShield</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #f3f5f9;
            font-family: Arial, sans-serif;
            color: #24344b;
        }

        .card {
            width: 100%;
            max-width: 440px;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(16, 36, 66, 0.09);
        }

        .brand {
            color: #102442;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .brand span {
            color: #c49a45;
        }

        h1 {
            font-size: 23px;
            margin-top: 28px;
        }

        .description {
            color: #8390a2;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin: 17px 0 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d8dee8;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 24px;
            border: none;
            border-radius: 6px;
            background: #c49a45;
            color: #102442;
            font-weight: bold;
            cursor: pointer;
        }

        .error {
            color: #b42318;
            font-size: 13px;
            margin-top: 6px;
        }

        .success {
            color: #167647;
            font-size: 13px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="card">

        <div class="brand">Bank<span>Shield</span></div>

        <h1>Create Your Password</h1>

        <p class="description">
            Your bank account application has been approved.
            Create a password to access your customer account.
        </p>

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('account-opening.password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $email) }}"
                required
            >

            <label for="password">New Password</label>
            <input
                type="password"
                id="password"
                name="password"
                minlength="8"
                required
            >

            <label for="password_confirmation">Confirm Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                minlength="8"
                required
            >

            <button type="submit">Create Password</button>
        </form>

    </div>
</body>
</html>
