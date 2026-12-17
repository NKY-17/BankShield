<?php

namespace App\Http\Controllers;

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

    public function store()
    {
        $userId = Auth::id();

        $lastCard = VirtualCard::latest('id')->first();
        $nextNumber = $lastCard ? $lastCard->id + 1 : 1;

        $cardNumber = 'VC' . str_pad($nextNumber, 12, '0', STR_PAD_LEFT);

        while (VirtualCard::where('card_number', $cardNumber)->exists()) {
            $nextNumber++;
            $cardNumber = 'VC' . str_pad($nextNumber, 12, '0', STR_PAD_LEFT);
        }

        VirtualCard::create([
            'user_id' => $userId,
            'card_number' => $cardNumber,
            'daily_limit' => 50000,
            'is_frozen' => false
        ]);

        return redirect()->route('virtual-cards.index')
            ->with('success', 'Virtual card created successfully.');
    }

    public function toggleFreeze($id)
    {
        $card = VirtualCard::where('user_id', Auth::id())
            ->findOrFail($id);

        $card->update([
            'is_frozen' => !$card->is_frozen
        ]);

        return back()->with('success', 'Card status updated successfully.');
    }

    public function updateLimit(Request $request, $id)
    {
        $request->validate([
            'daily_limit' => 'required|numeric|min:100|max:1000000'
        ]);

        $card = VirtualCard::where('user_id', Auth::id())
            ->findOrFail($id);

        $card->update([
            'daily_limit' => $request->daily_limit
        ]);

        return back()->with('success', 'Daily spending limit updated successfully.');
    }
}
