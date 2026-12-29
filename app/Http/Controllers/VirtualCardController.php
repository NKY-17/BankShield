<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\VirtualCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VirtualCardController extends Controller
{
    public function index()
    {
        $cards = VirtualCard::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('virtual-cards.index', compact('cards'));
    }

    public function staffIndex()
    {
        $customers = Customer::with('user')
            ->whereNotNull('user_id')
            ->whereHas('user', function ($query) {
                $query->where('role', 'customer');
            })
            ->orderBy('first_name')
            ->get();

        $cards = VirtualCard::with('user.customer')
            ->latest()
            ->get();

        return view('virtual-cards.staff-index', compact('customers', 'cards'));
    }

    public function staffStore(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
        ]);

        $customer = Customer::with('user')
            ->where('id', $validated['customer_id'])
            ->whereNotNull('user_id')
            ->firstOrFail();

        if (!$customer->user || $customer->user->role !== 'customer') {
            abort(403, 'A valid customer login account is required.');
        }

        if (VirtualCard::where('user_id', $customer->user_id)->exists()) {
            return back()->withErrors([
                'customer_id' => 'This customer already has a virtual card.',
            ]);
        }

        $lastCard = VirtualCard::latest('id')->first();
        $nextNumber = $lastCard ? $lastCard->id + 1 : 1;
        $cardNumber = 'VC' . str_pad($nextNumber, 12, '0', STR_PAD_LEFT);

        while (VirtualCard::where('card_number', $cardNumber)->exists()) {
            $nextNumber++;
            $cardNumber = 'VC' . str_pad($nextNumber, 12, '0', STR_PAD_LEFT);
        }

        VirtualCard::create([
            'user_id' => $customer->user_id,
            'card_number' => $cardNumber,
            'daily_limit' => 50000,
            'is_frozen' => false,
        ]);

        return redirect()->route('staff.virtual-cards.index')
            ->with('success', 'Virtual card created successfully.');
    }

    public function toggleFreeze($id)
    {
        $card = VirtualCard::where('user_id', Auth::id())
            ->findOrFail($id);

        $card->update([
            'is_frozen' => !$card->is_frozen,
        ]);

        return back()->with('success', 'Card status updated successfully.');
    }

    public function staffToggleFreeze($id)
    {
        $card = VirtualCard::findOrFail($id);

        $card->update([
            'is_frozen' => !$card->is_frozen,
        ]);

        return back()->with('success', 'Card status updated successfully.');
    }

    public function staffUpdateLimit(Request $request, $id)
    {
        $validated = $request->validate([
            'daily_limit' => 'required|numeric|min:100|max:1000000',
        ]);

        $card = VirtualCard::findOrFail($id);

        $card->update([
            'daily_limit' => $validated['daily_limit'],
        ]);

        return back()->with('success', 'Daily spending limit updated successfully.');
    }
}
