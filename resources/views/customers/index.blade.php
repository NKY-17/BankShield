@extends('layouts.staff')

@section('title', 'Customer Management')
@section('page-label', 'Customer Management')

@section('content')

<div class="page-heading">
    <div>
        <h1>Customer Management</h1>
        <p>Manage customer profiles, information and banking relationships.</p>
    </div>

    <a href="{{ route('customers.create') }}" class="btn btn-gold">
        + Add New Customer
    </a>
</div>

<div class="panel">

    <div class="panel-heading">
        <div>
            <h2>All Customers</h2>
            <p style="color:#8390a2; font-size:11px; margin-top:6px;">
                Search and manage registered bank customers.
            </p>
        </div>
    </div>

    <form action="{{ route('customers.search') }}"
          method="GET"
          style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:22px;">

        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Search by name, customer number or phone..."
            value="{{ request('search') }}"
            style="max-width:380px;"
        >

        <button type="submit" class="btn">
            Search
        </button>

        @if(request('search'))
            <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                Clear Search
            </a>
        @endif

    </form>

    <div class="table-wrap">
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
                        <td>
                            <strong style="color:#102442;">
                                {{ $customer->customer_number }}
                            </strong>
                        </td>

                        <td>
                            <strong style="color:#24344b;">
                                {{ $customer->first_name }}
                                {{ $customer->last_name }}
                            </strong>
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

                                <div style="margin:3px 0;">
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
                                class="btn btn-small"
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

</div>

@endsection
