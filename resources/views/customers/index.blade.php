<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management | BankShield</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            color: #1e3a8a;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .search-form {
            display: flex;
            gap: 8px;
        }

        input {
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        button, .add-button, .edit-button {
            background: #1e40af;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        .add-button {
            background: #15803d;
        }

        .edit-button {
            background: #2563eb;
            padding: 7px 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            background: #1e3a8a;
            color: white;
        }

        tr:hover {
            background: #f8fafc;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        .account-status {
            display: inline-block;
            padding: 5px 10px;
            margin: 3px 0;
            border-radius: 5px;
            font-size: 13px;
            font-weight: bold;
        }

        .active-status {
            background: #dcfce7;
            color: #166534;
        }

        .frozen-status {
            background: #dbeafe;
            color: #1e40af;
        }

        .closed-status {
            background: #fee2e2;
            color: #991b1b;
        }

        .no-account {
            color: #64748b;
            font-style: italic;
        }
    </style>
</head>

<body>

<div class="container">

    @include('layouts.staff-navbar')

    <h1>Customer Management</h1>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="top-bar">

        <form action="{{ route('customers.search') }}" method="GET" class="search-form">
            <input
                type="text"
                name="search"
                placeholder="Search name, number or phone"
                value="{{ request('search') }}"
            >

            <button type="submit">Search</button>
        </form>

        <a href="{{ route('customers.create') }}" class="add-button">
            + Add New Customer
        </a>

    </div>

    <table>
        <thead>
            <tr>
                <th>Customer Number</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>City</th>
                <th>Customer Status</th>
                <th>Account Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($customers as $customer)
                <tr>
                    <td>{{ $customer->customer_number }}</td>

                    <td>
                        {{ $customer->first_name }}
                        {{ $customer->last_name }}
                    </td>

                    <td>{{ $customer->email ?? 'N/A' }}</td>

                    <td>{{ $customer->phone }}</td>

                    <td>{{ $customer->city ?? 'N/A' }}</td>

                    <td>
                        {{ ucfirst($customer->status ?? 'active') }}
                    </td>

                    <td>
                        @forelse ($customer->accounts as $account)

                            @php
                                $statusClass = match (strtolower($account->status)) {
                                    'active' => 'active-status',
                                    'frozen' => 'frozen-status',
                                    'closed' => 'closed-status',
                                    default => '',
                                };
                            @endphp

                            <div>
                                <span class="account-status {{ $statusClass }}">
                                    {{ ucfirst($account->status) }}
                                </span>
                            </div>

                        @empty
                            <span class="no-account">No Account</span>
                        @endforelse
                    </td>

                    <td>
                        <a
                            href="{{ route('customers.edit', $customer->id) }}"
                            class="edit-button"
                        >
                            Edit
                        </a>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="8" class="empty">
                        No customers found.
                    </td>
                </tr>
            @endforelse

        </tbody>
    </table>

</div>

</body>
</html>
