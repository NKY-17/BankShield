@if($errors->any())
    <div class="error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<form method="POST" action="{{ $formAction }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="form-group">
        <label for="receiver_id">Saved Receiver</label>
        <select id="receiver_id" name="receiver_id" required>
            <option value="">-- Select a saved receiver --</option>
            @foreach($receivers as $receiver)
                <option value="{{ $receiver->id }}"
                    {{ (string)old('receiver_id', $transfer->receiver_id ?? '') === (string)$receiver->id ? 'selected' : '' }}>
                    {{ $receiver->receiver_name }} — {{ $receiver->bank_name }} (••••{{ substr($receiver->account_number, -4) }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="amount">Amount (BDT)</label>
        <input id="amount" type="number" name="amount" min="1" max="10000000" step="0.01"
               value="{{ old('amount', $transfer->amount ?? '') }}" required>
    </div>

    <div class="form-group">
        <label for="scheduled_date">Transfer Date</label>
        <input id="scheduled_date" type="date" name="scheduled_date"
               min="{{ now()->toDateString() }}"
               value="{{ old('scheduled_date', isset($transfer) ? $transfer->scheduled_date->format('Y-m-d') : '') }}"
               required>
    </div>

    <div class="form-group">
        <label for="frequency">Frequency</label>
        <select id="frequency" name="frequency" required>
            <option value="ONCE" {{ old('frequency', $transfer->frequency ?? 'ONCE') === 'ONCE' ? 'selected' : '' }}>One-time</option>
            <option value="MONTHLY" {{ old('frequency', $transfer->frequency ?? '') === 'MONTHLY' ? 'selected' : '' }}>Recurring monthly</option>
        </select>
    </div>

    <button type="submit">{{ $isEdit ? 'Save Changes' : 'Create Schedule' }}</button>
    <a class="back" href="{{ route('scheduled-transfers.index') }}">Cancel</a>
</form>
