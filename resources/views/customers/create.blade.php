@extends('layouts.staff')

@section('title', 'Register Customer')
@section('page-label', 'Register Customer')

@section('content')

<div class="page-heading">
    <div>
        <h1>Register New Customer</h1>
        <p>Create a customer profile and their BankShield login account.</p>
    </div>

    <a href="{{ route('customers.index') }}" class="btn btn-secondary">
        ← Back to Customers
    </a>
</div>

<div class="panel" style="max-width: 850px;">

    <div class="success" style="margin-bottom: 24px;">
        A BankShield customer login account will also be created.
    </div>

    @if ($errors->any())
        <div class="error" style="margin-bottom: 20px;">
            <strong>Please correct the following errors:</strong>
            <ul style="margin-bottom: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('customers.store') }}" method="POST">
        @csrf

        <h3 style="margin-bottom: 20px;">Personal Information</h3>

        <div class="form-grid">
            <div>
                <label>First Name *</label>
                <input class="form-control" type="text"
                       name="first_name"
                       value="{{ old('first_name') }}" required>
            </div>

            <div>
                <label>Last Name *</label>
                <input class="form-control" type="text"
                       name="last_name"
                       value="{{ old('last_name') }}" required>
            </div>

            <div>
                <label>Email Address *</label>
                <input class="form-control" type="email"
                       name="email"
                       value="{{ old('email') }}" required>
            </div>

            <div>
                <label>Phone Number *</label>
                <input class="form-control" type="text"
                       name="phone"
                       value="{{ old('phone') }}" required>
            </div>

            <div>
                <label>Date of Birth</label>
                <input class="form-control" type="date"
                       name="date_of_birth"
                       value="{{ old('date_of_birth') }}">
            </div>

            <div>
                <label>Gender</label>
                <select class="form-control" name="gender">
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div>
                <label>City</label>
                <input class="form-control" type="text"
                       name="city" value="{{ old('city') }}">
            </div>

            <div>
                <label>Occupation</label>
                <input class="form-control" type="text"
                       name="occupation" value="{{ old('occupation') }}">
            </div>
        </div>

        <div style="margin-top: 18px;">
            <label>Address</label>
            <textarea class="form-control" name="address"
                      rows="3">{{ old('address') }}</textarea>
        </div>

        <hr style="border:0; border-top:1px solid #e5e7eb; margin:30px 0;">

        <h3 style="margin-bottom: 20px;">Customer Login Credentials</h3>

        <div class="form-grid">
            <div>
                <label>Temporary Password *</label>
                <input class="form-control" type="password"
                       name="password" minlength="8" required>
            </div>

            <div>
                <label>Confirm Password *</label>
                <input class="form-control" type="password"
                       name="password_confirmation"
                       minlength="8" required>
            </div>
        </div>

        <div style="margin-top: 28px;">
            <button type="submit" class="btn">
                Register Customer
            </button>
        </div>

    </form>

</div>

<style>
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-grid label,
    form > div > label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #26354a;
    }

    .form-control {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 13px;
        border: 1px solid #d5dbe5;
        border-radius: 7px;
        background: #fff;
        color: #17253b;
        font: inherit;
    }

    .form-control:focus {
        outline: none;
        border-color: #b89b62;
        box-shadow: 0 0 0 3px rgba(184, 155, 98, .12);
    }

    .btn-secondary {
        background: #eef1f5;
        color: #26354a;
        text-decoration: none;
    }

    .btn-secondary:hover {
        background: #e0e5ec;
    }

    @media (max-width: 650px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@endsection
