<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Create Scheduled Transfer | BankShield</title>
<style>
body{font-family:Arial,sans-serif;background:#f1f5f9;padding:28px;color:#24344b}.container{max-width:700px;margin:auto;background:#fff;padding:28px;border-radius:12px}
h1{color:#1e3a8a}.form-group{margin:18px 0}.form-group label{display:block;font-weight:bold;margin-bottom:8px}
input,select{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box}
button,.back{background:#1e40af;color:white;padding:11px 16px;border:0;border-radius:6px;text-decoration:none;cursor:pointer}.back{background:#64748b}
.error{background:#fee2e2;color:#991b1b;padding:12px;margin:12px 0}
.info{background:#eff6ff;padding:13px;margin-bottom:18px;color:#1e40af}
</style></head><body><div class="container">
<h1>Create Scheduled Transfer</h1>
<p>Choose one of your saved receivers and set the payment date.</p>
@if($receivers->isEmpty())
    <div class="info">You have no saved receivers. Add a receiver before creating a scheduled transfer.</div>
    <a class="back" href="{{ route('saved-receivers.create') }}">Add Saved Receiver</a>
@else
    <div class="info">Monthly schedules repeat on the same calendar date each month. Ensure your active account has enough balance on the due date.</div>
    @include('scheduled-transfers._form', ['formAction' => route('scheduled-transfers.store'), 'isEdit' => false])
@endif
</div></body></html>
