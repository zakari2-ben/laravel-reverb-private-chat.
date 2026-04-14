<?php

namespace App\Http\Controllers;

use App\Events\PrivateMessageSent;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $users = User::where('id', '!=', auth()->id())->get();
        return view('chat', ['users' => $users]);
    }

    public function show($userId)
    {
        $receiver = User::findOrFail($userId);
        $currentId = auth()->id();

        $messages = Message::with('sender')->where(function ($q) use ($currentId, $userId) {
            $q->where('sender_id', $currentId)->where('receiver_id', $userId);
        })->orWhere(function ($q) use ($currentId, $userId) {
            $q->where('sender_id', $userId)->where('receiver_id', $currentId);
        })->orderBy('created_at')->get();

        $users = User::where('id', '!=', $currentId)->get();

        return view('chat', [
            'users' => $users,
            'receiver' => $receiver,
            'messages' => $messages,
        ]);
    }

    public function send(Request $request)
    {
        $user = auth()->user();

        $message = Message::create([
            'content' => $request->content,
            'sender_id' => $user->id,
            'receiver_id' => $request->receiver_id,
        ]);

        event(new PrivateMessageSent(
            $request->content,
            $user->id,
            $request->receiver_id,
            $user->name
        ));

        return response()->json(['status' => 'ok']);
    }
}
