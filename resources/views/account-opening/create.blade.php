<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
content="width=device-width,
initial-scale=1.0">
    <title>Open an Account | BankShield</title>
    <link
href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap"
rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f8f7f3;
            color: #17243a;
            font-family: 'DM Sans', sans-serif;
        }

        nav {
            background: #101d35;
            color: white;
            padding: 20px 7%;
        }

        nav a {
            color: #e3cca0;
            text-decoration: none;
        }

        .container {
            max-width: 900px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .heading { text-align: center;
margin-bottom: 30px; }

        h1 {
            font-family: 'Playfair Display',
serif;
            color: #101d35;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 25px
rgba(16,29,53,.07);
        }

        h2 {
            font-size: 19px;
            color: #101d35;
            border-bottom: 1px solid #eee;
            padding-bottom: 12px;
            margin-top: 28px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .field { margin-bottom: 17px; }

        label {
            display: block;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 7px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d9dce2;
            border-radius: 6px;
            font: inherit;
            background: white;
        }

        input:focus, select:focus,
textarea:focus {
            outline: 2px solid #c9a96e;
            border-color: #c9a96e;
        }

        input[type="file"] { padding: 9px; }

        .note {
            background: #f8f7f3;
            padding: 14px;
            border-left: 3px solid #c9a96e;
            font-size: 13px;
            line-height: 1.6;
        }

        .errors {
            background: #fff0f0;
            color: #a12626;
            padding: 15px 25px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            padding: 15px;
            background: #101d35;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 20px;
        }

        button:hover { background: #1b2d4b; }

        .required { color: #b33; }

        @media(max-width: 650px) {
            .grid { grid-template-columns: 1fr;
}
            .card { padding: 22px; }
        }
    </style>
</head>

<body>

<nav>
    <strong>BankShield</strong>
    <span style="float:right">
        <a href="{{ route('login') }}">← Back to Login</a>
    </span>
</nav>

<div class="container">

    <div class="heading">
        <h1>Open Your Bank Account</h1>
        <p>Complete the application below to
begin your BankShield account opening
process.</p>
    </div>

    <div class="card">

        @if ($errors->any())
            <div class="errors">
                <strong>Please correct the
following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{
route('account-opening.store') }}"
              enctype="multipart/form-data">

            @csrf

            <h2>Personal Information</h2>

            <div class="grid">
                <div class="field">
                    <label>First Name <span
class="required">*</span></label>
                    <input type="text"
name="first_name"
                           value="{{
old('first_name') }}" required>
                </div>

                <div class="field">
                    <label>Last Name <span
class="required">*</span></label>
                    <input type="text"
name="last_name"
                           value="{{
old('last_name') }}" required>
                </div>

                <div class="field">
                    <label>Email Address <span
class="required">*</span></label>
                    <input type="email"
name="email"
                           value="{{
old('email') }}" required>
                </div>

                <div class="field">
                    <label>Phone Number <span
class="required">*</span></label>
                    <input type="tel"
name="phone"
                           value="{{
old('phone') }}" required>
                </div>

                <div class="field">
                    <label>Date of Birth <span
class="required">*</span></label>
                    <input type="date"
name="date_of_birth"
                           value="{{
old('date_of_birth') }}" required>
                </div>

                <div class="field">
                    <label>Gender</label>
                    <select name="gender">
                        <option value="">Select
Gender</option>
                        <option value="Male"
@selected(old('gender') ==
'Male')>Male</option>
                        <option value="Female"
@selected(old('gender') ==
'Female')>Female</option>
                        <option value="Other"
@selected(old('gender') ==
'Other')>Other</option>
                    </select>
                </div>

                <div class="field">
                    <label>City <span
class="required">*</span></label>
                    <input type="text"
name="city"
                           value="{{
old('city') }}" required>
                </div>

                <div class="field">
                    <label>Occupation</label>
                    <input type="text"
name="occupation"
                           value="{{
old('occupation') }}">
                </div>
            </div>

            <div class="field">
                <label>Full Address <span
class="required">*</span></label>
                <textarea name="address"
rows="3" required>{{ old('address')
}}</textarea>
            </div>

            <h2>Account Information</h2>

            <div class="field">
                <label>Account Type <span
class="required">*</span></label>
                <select name="account_type"
required>
                    <option value="">Select
Account Type</option>
                    <option value="savings"
@selected(old('account_type') ==
'savings')>Savings Account</option>
                    <option value="current"
@selected(old('account_type') ==
'current')>Current Account</option>
                </select>
            </div>

            <h2>Identity Verification</h2>

            <div class="field">
                <label>NID Number <span
class="required">*</span></label>
                <input type="text"
name="nid_number"
                       value="{{
old('nid_number') }}" required>
            </div>

            <div class="grid">
                <div class="field">
                    <label>NID Front Image
<span class="required">*</span></label>
                    <input type="file"
name="nid_front"

accept=".jpg,.jpeg,.png,.pdf" required>
                </div>

                <div class="field">
                    <label>NID Back Image <span
class="required">*</span></label>
                    <input type="file"
name="nid_back"

accept=".jpg,.jpeg,.png,.pdf" required>
                </div>
            </div>

            <div class="note">
                <strong>Privacy
Notice:</strong>
                Your identity documents will be
stored securely and
                accessible only to authorized
bank staff for verification.
                You will participate in a live
video KYC meeting with
                a bank officer after submitting
your application.
            </div>

            <button type="submit">Submit
Account Application</button>

        </form>
    </div>
</div>

</body>
</html>
