<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // 1. Accepts the visitor's message
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'body' => 'required|string'
        ]);

        $message = Message::create($validated);

        // Return the unique ID so the frontend knows what to listen for
        return response()->json(['success' => true, 'message_id' => $message->id]);
    }

    // 2. Accepts your reply from the dashboard
    public function reply(Request $request, Message $message)
    {
        $request->validate(['admin_reply' => 'required|string']);
        
        $message->update([
            'admin_reply' => $request->admin_reply,
            'is_read' => true // Mark as read when you reply
        ]);

        return back()->with('status', 'Reply sent to visitor!');
    }

    // 3. The frontend silent checker
    public function checkReply($id)
    {
        $message = Message::findOrFail($id);
        
        if ($message->admin_reply) {
            return response()->json(['replied' => true, 'replyText' => $message->admin_reply]);
        }

        return response()->json(['replied' => false]);
    }
}