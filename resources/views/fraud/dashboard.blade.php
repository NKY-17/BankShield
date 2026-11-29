@extends('layouts.staff')

@section('title', 'Fraud Protection | BankShield')

@section('content')
<div class="page-heading">
    <div>
        <div style="color:#a18a5b;font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:9px;">
            SECURITY & RISK MANAGEMENT
        </div>
        <h1>Fraud Protection</h1>
        <p>Monitor suspicious activity and manage fraud investigations across BankShield.</p>
    </div>
</div>

<div class="stats-grid" style="margin-bottom:28px;">
    <div class="panel">
        <div style="color:#8a8f9b;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px;">
            Protection Status
        </div>
        <div style="font-size:25px;font-weight:700;color:#1c684d;margin-top:12px;">
            Active
        </div>
        <p style="color:#858b98;font-size:13px;margin:7px 0 0;">
            Rule-based fraud monitoring
        </p>
    </div>

    <div class="panel">
        <div style="color:#8a8f9b;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px;">
            Detection System
        </div>
        <div style="font-size:25px;font-weight:700;color:#17243b;margin-top:12px;">
            Operational
        </div>
        <p style="color:#858b98;font-size:13px;margin:7px 0 0;">
            Predefined security rules
        </p>
    </div>
</div>

<div style="margin-bottom:16px;">
    <h2 style="font-size:19px;color:#17243b;margin:0 0 6px;">Fraud Management</h2>
    <p style="color:#858b98;font-size:13px;margin:0;">
        Select a workspace to continue.
    </p>
</div>

<div class="stats-grid">
    <div class="panel" style="padding:28px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;">
            <div style="width:46px;height:46px;border-radius:12px;background:#f3eee3;display:flex;align-items:center;justify-content:center;color:#9a7b42;font-size:22px;">
                ◈
            </div>
            <span style="font-size:10px;font-weight:700;letter-spacing:1px;color:#9a7b42;">
                DETECTION
            </span>
        </div>

        <h3 style="font-size:19px;color:#17243b;margin:0 0 10px;">
            Fraud Detection
        </h3>

        <p style="font-size:13px;line-height:1.7;color:#737d8d;margin:0 0 22px;">
            Evaluate transactions against predefined fraud detection rules and identify potentially suspicious activity.
        </p>

        <a href="{{ route('fraud.board') }}"
           class="btn"
           style="display:inline-block;text-decoration:none;">
            View Fraud Cases →
        </a>
    </div>

    <div class="panel" style="padding:28px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;">
            <div style="width:46px;height:46px;border-radius:12px;background:#e9eef5;display:flex;align-items:center;justify-content:center;color:#243d60;font-size:22px;">
                ▤
            </div>
            <span style="font-size:10px;font-weight:700;letter-spacing:1px;color:#526783;">
                INVESTIGATION
            </span>
        </div>

        <h3 style="font-size:19px;color:#17243b;margin:0 0 10px;">
            Fraud Case Board
        </h3>

        <p style="font-size:13px;line-height:1.7;color:#737d8d;margin:0 0 22px;">
            Review flagged transactions, document investigation findings, and update the status of fraud cases.
        </p>

        <a href="{{ route('fraud.board') }}"
           class="btn"
           style="display:inline-block;text-decoration:none;">
            Open Case Board →
        </a>
    </div>
</div>
@endsection
