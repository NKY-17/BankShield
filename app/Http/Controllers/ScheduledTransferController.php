<?php

namespace App\Http\Controllers;

use App\Models\ScheduledTransfer;
use Illuminate\Http\Request;

class ScheduledTransferController extends Controller
{
    public function index(Request $request)
    {
        $transfers = $request->user()
            ->scheduledTransfers()
            ->with('receiver')
            ->latest()
            ->get();

        return view('scheduled-transfers.index', compact('transfers'));
    }

    public function create(Request $request)
    {
        $receivers = $request->user()->savedReceivers()->orderBy('receiver_name')->get();

        return view('scheduled-transfers.create', compact('receivers'));
    }

    public function createSchedule(Request $request)
    {
        $data = $request->validate([
            'receiver_id' => 'required|integer|exists:saved_receivers,id',
            'amount' => 'required|numeric|min:1|max:10000000',
            'scheduled_date' => 'required|date|after_or_equal:today',
            'frequency' => 'required|in:ONCE,MONTHLY',
        ]);

        // Ensure the selected receiver belongs to the currently logged-in customer.
        $request->user()->savedReceivers()->findOrFail($data['receiver_id']);

        $request->user()->scheduledTransfers()->create([
            'receiver_id' => $data['receiver_id'],
            'amount' => $data['amount'],
            'scheduled_date' => $data['scheduled_date'],
            'frequency' => $data['frequency'],
            'status' => 'ACTIVE',
            'next_execution_date' => $data['scheduled_date'],
        ]);

        return redirect()->route('scheduled-transfers.index')
            ->with('success', 'Scheduled transfer created successfully.');
    }

    public function edit(Request $request, $id)
    {
        $transfer = $request->user()->scheduledTransfers()
            ->with('receiver')
            ->findOrFail($id);

        if ($transfer->status !== 'ACTIVE' || $transfer->next_execution_date->isPast()) {
            return redirect()->route('scheduled-transfers.index')
                ->with('error', 'Only active transfers with a future execution date can be modified.');
        }

        $receivers = $request->user()->savedReceivers()->orderBy('receiver_name')->get();

        return view('scheduled-transfers.edit', compact('transfer', 'receivers'));
    }

    public function modifySchedule(Request $request, $id)
    {
        $transfer = $request->user()->scheduledTransfers()->findOrFail($id);

        if ($transfer->status !== 'ACTIVE' || $transfer->next_execution_date->isPast()) {
            return redirect()->route('scheduled-transfers.index')
                ->with('error', 'This schedule can no longer be modified.');
        }

        $data = $request->validate([
            'receiver_id' => 'required|integer|exists:saved_receivers,id',
            'amount' => 'required|numeric|min:1|max:10000000',
            'scheduled_date' => 'required|date|after_or_equal:today',
            'frequency' => 'required|in:ONCE,MONTHLY',
        ]);

        $request->user()->savedReceivers()->findOrFail($data['receiver_id']);

        $transfer->update([
            ...$data,
            'next_execution_date' => $data['scheduled_date'],
        ]);

        return redirect()->route('scheduled-transfers.index')
            ->with('success', 'Scheduled transfer updated successfully.');
    }

    public function pauseSchedule(Request $request, $id)
    {
        $transfer = $request->user()->scheduledTransfers()->findOrFail($id);

        if ($transfer->status !== 'ACTIVE') {
            return back()->with('error', 'Only active schedules can be paused.');
        }

        $transfer->update(['status' => 'PAUSED']);

        return back()->with('success', 'Scheduled transfer paused.');
    }

    public function resumeSchedule(Request $request, $id)
    {
        $transfer = $request->user()->scheduledTransfers()->findOrFail($id);

        if ($transfer->status !== 'PAUSED') {
            return back()->with('error', 'Only paused schedules can be resumed.');
        }

        $nextExecutionDate = $transfer->next_execution_date;

        if ($nextExecutionDate->lt(today())) {
            $nextExecutionDate = today();
        }

        $transfer->update([
            'status' => 'ACTIVE',
            'next_execution_date' => $nextExecutionDate,
        ]);

        return back()->with('success', 'Scheduled transfer resumed.');
    }

    public function cancelSchedule(Request $request, $id)
    {
        $transfer = $request->user()->scheduledTransfers()->findOrFail($id);

        if (!in_array($transfer->status, ['ACTIVE', 'PAUSED'])) {
            return back()->with('error', 'This schedule cannot be cancelled.');
        }

        $transfer->update(['status' => 'CANCELLED']);

        return back()->with('success', 'Scheduled transfer cancelled.');
    }
}
