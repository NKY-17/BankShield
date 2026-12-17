@extends('layouts.staff')

@section('title', 'Edit Customer')
@section('page-label', 'Edit Customer')

@section('content')

<div class="page-heading">
    <div>
        <h1>Edit Customer</h1>
        <p>Update customer information and profile details.</p>
    </div>

    <a href="{{ route('customers.index') }}" class="btn btn-secondary">
        ← Back to Customers
    </a>
</div>

<div class="panel" style="max-width: 850px;">

    <div style="margin-bottom: 24px;">
        <p style="color:#64748b; margin-bottom:5px;">Customer Number</p>
        <strong>{{ $customer->customer_number }}</strong>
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

    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
        @csrf
        @method('PUT')

        <h3 style="margin-bottom:20px;">Personal Information</h3>

        <div class="form-grid">

            <div>
                <label>First Name *</label>
                <input class="form-control" type="text"
                       name="first_name"
                       value="{{ old('first_name', $customer->first_name) }}"
                       required>
            </div>

            <div>
                <label>Last Name *</label>
                <input class="form-control" type="text"
                       name="last_name"
                       value="{{ old('last_name', $customer->last_name) }}"
                       required>
            </div>

            <div>
                <label>Email Address</label>
                <input class="form-control" type="email"
                       name="email"
                       value="{{ old('email', $customer->email) }}">
            </div>

            <div>
                <label>Phone Number *</label>
                <input class="form-control" type="text"
                       name="phone"
                       value="{{ old('phone', $customer->phone) }}"
                       required>
            </div>

            <div>
                <label>Date of Birth</label>
                <input class="form-control" type="date"
                       name="date_of_birth"
                       value="{{ old('date_of_birth', $customer->date_of_birth ? \Carbon\Carbon::parse($customer->date_of_birth)->format('Y-m-d') : '') }}">
            </div>

            <div>
                <label>Gender</label>
                <select class="form-control" name="gender">
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender', $customer->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $customer->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ old('gender', $customer->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div>
                <label>City</label>
                <input class="form-control" type="text"
                       name="city"
                       value="{{ old('city', $customer->city) }}">
            </div>

            <div>
                <label>Occupation</label>
                <input class="form-control" type="text"
                       name="occupation"
                       value="{{ old('occupation', $customer->occupation) }}">
            </div>

        </div>

        <div style="margin-top:18px;">
            <label>Address</label>
            <textarea class="form-control" name="address"
                      rows="3">{{ old('address', $customer->address) }}</textarea>
        </div>

        <hr style="border:0; border-top:1px solid #e5e7eb; margin:30px 0;">

        <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <button type="submit" class="btn">
                Save Changes
            </button>

            <a href="{{ route('customers.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>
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

    @media (max-width: 650px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@endsection
