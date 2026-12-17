<?php

namespace App\Http\Controllers;

use App\Enums\ConversationStatus;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgentChatController extends Controller
{
    /**
     * Display pending and assigned conversations.
     */
    public function index()
    {
        $userId = Auth::id();

        $pendingConversations = Conversation::with('customer')
            ->whereNull('agent_id')
            ->where('status', ConversationStatus::Pending->value)
            ->orderByDesc('last_message_at')
            ->get();

        $assignedConversations = Conversation::with('customer')
            ->where('agent_id', $userId)
            ->whereIn('status', [
                ConversationStatus::Active->value,
                ConversationStatus::Pending->value,
            ])
            ->orderByDesc('last_message_at')
            ->get();

        return view('staff.chat.index', compact(
            'pendingConversations',
            'assignedConversations'
        ));
    }

    /**
     * Accept an unassigned pending conversation.
     */
    public function accept(Conversation $conversation)
    {
        $userId = Auth::id();

        $updated = Conversation::where('id', $conversation->id)
            ->whereNull('agent_id')
            ->where('status', ConversationStatus::Pending->value)
            ->update([
                'agent_id' => $userId,
                'status' => ConversationStatus::Active->value,
            ]);

        if ($updated === 0) {
            return back()->with(
                'error',
                'This conversation has already been accepted or is unavailable.'
            );
        }

        return redirect()->route('staff.chat.show', $conversation);
    }

    /**
     * Display an assigned conversation and the agent's conversation list.
     */
    public function show(Conversation $conversation)
    {
        $this->authorizeAssignedAgent($conversation);

        $conversation->load([
            'customer',
            'agent',
            'messages.sender',
        ]);

        // Include resolved conversations so agents can review their history.
        $assignedConversations = Conversation::with('customer')
            ->where('agent_id', Auth::id())
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->get();

        return view('staff.chat.show', compact(
            'conversation',
            'assignedConversations'
        ));
    }

    /**
     * Retrieve new messages for an assigned conversation.
     */
    public function messages(Conversation $conversation)
    {
        $this->authorizeAssignedAgent($conversation);

        $after = max(0, (int) request()->query('after', 0));

        $messages = $conversation->messages()
            ->with('sender')
            ->where('id', '>', $after)
            ->orderBy('id')
            ->get();

        return response()->json($messages);
    }

    /**
     * Send a staff reply.
     */
    public function sendMessage(
        Request $request,
        Conversation $conversation
    ) {
        $this->authorizeAssignedAgent($conversation);

        if ($conversation->status === ConversationStatus::Resolved) {
            return response()->json([
                'message' => 'This conversation has already been resolved.',
            ], 422);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $message = $conversation->messages()->create([
            'sender_id' => Auth::id(),
            'body' => $validated['body'],
        ]);

        $conversation->update([
            'last_message_at' => now(),
        ]);

        return response()->json(
            $message->load('sender'),
            201
        );
    }

    /**
     * Resolve an assigned conversation.
     */
    public function resolve(Conversation $conversation)
    {
        $this->authorizeAssignedAgent($conversation);

        if ($conversation->status === ConversationStatus::Resolved) {
            return response()->json([
                'message' => 'This conversation is already resolved.',
            ], 422);
        }

        $conversation->update([
            'status' => ConversationStatus::Resolved,
            'resolved_at' => now(),
        ]);

        return response()->json([
            'message' => 'Conversation resolved successfully.',
        ]);
    }

    /**
     * Ensure the logged-in staff member owns this assignment.
     */
    private function authorizeAssignedAgent(
        Conversation $conversation
    ): void {
        abort_unless(
            (int) $conversation->agent_id === (int) Auth::id(),
            403,
            'You are not assigned to this conversation.'
        );
    }
}
