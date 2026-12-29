<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Scheduled Transfer | BankShield</title>
<style>
body{font-family:Arial,sans-serif;background:#f1f5f9;padding:28px;color:#24344b}.container{max-width:700px;margin:auto;background:#fff;padding:28px;border-radius:12px}
h1{color:#1e3a8a}.form-group{margin:18px 0}.form-group label{display:block;font-weight:bold;margin-bottom:8px}
input,select{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box}
button,.back{background:#1e40af;color:white;padding:11px 16px;border:0;border-radius:6px;text-decoration:none;cursor:pointer}.back{background:#64748b}
.error{background:#fee2e2;color:#991b1b;padding:12px;margin:12px 0}
</style></head><body><div class="container">
<h1>Modify Scheduled Transfer #{{ $transfer->id }}</h1>
@include('scheduled-transfers._form', ['formAction' => route('scheduled-transfers.update', $transfer->id), 'isEdit' => true])
</div></body></html>
