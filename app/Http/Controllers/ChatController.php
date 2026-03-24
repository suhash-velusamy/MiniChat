<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('chat.index');
    }

    /**
     * Get the list of users for the sidebar.
     * Selects all users except the currently authenticated user.
     */
    public function getUsers()
    {
        $users = User::where('id', '!=', Auth::id())->get()->map(function($user) {
            $user->unread_count = Message::where('sender_id', $user->id)
                                         ->where('receiver_id', Auth::id())
                                         ->where('is_read', false)
                                         ->count();
            
            $last_message = Message::where(function($query) use ($user) {
                $query->where('sender_id', Auth::id())->where('receiver_id', $user->id);
            })->orWhere(function($query) use ($user) {
                $query->where('sender_id', $user->id)->where('receiver_id', Auth::id());
            })->latest()->first();

            if ($last_message) {
                $user->last_message = $last_message->message;
                $user->last_message_time = $last_message->created_at->toISOString();
                $user->last_message_is_mine = $last_message->sender_id === Auth::id();
                $user->last_message_is_read = $last_message->is_read;
            } else {
                $user->last_message = null;
            }
            
            return $user;
        });
        
        return response()->json($users);
    }

    /**
     * Get the messages between the authenticated user and a specific user.
     * 
     * @param int $userId The ID of the user we are chatting with
     */
    public function getMessages($userId)
    {
        // Mark all unread messages from this user to us as read
        Message::where('sender_id', $userId)
               ->where('receiver_id', Auth::id())
               ->where('is_read', false)
               ->update(['is_read' => true]);

        $messages = Message::where(function($query) use ($userId) {
                $query->where('sender_id', Auth::id())
                      ->where('receiver_id', $userId);
            })
            ->orWhere(function($query) use ($userId) {
                $query->where('sender_id', $userId)
                      ->where('receiver_id', Auth::id());
            })
            ->orderBy('created_at', 'asc')
            ->get();
            
        return response()->json($messages);
    }

    /**
     * Send a new message to a specific user.
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'nullable|string|max:1000',
            'file' => 'nullable|file|max:15000',
        ]);

        if (!$request->filled('message') && !$request->hasFile('file')) {
            return response()->json(['error' => 'Message or file is required'], 422);
        }

        $message = new Message();
        $message->sender_id = Auth::id();
        $message->receiver_id = $request->receiver_id;
        $message->message = $request->message ?? '';

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $path = $file->store('chat_files', 'public');
            
            $message->file_path = $path;
            $message->file_name = $fileName;
            $message->file_type = $file->getClientMimeType();
        }

        $message->save();

        return response()->json($message);
    }
    
    public function deleteMessage($messageId)
    {
        $message = Message::where('id', $messageId)->where('sender_id', Auth::id())->firstOrFail();
        $message->is_deleted = true;
        $message->message = 'This message was deleted';
        $message->file_path = null;
        $message->file_name = null;
        $message->file_type = null;
        $message->save();
        
        return response()->json(['success' => true]);
    }

    public function editMessage(Request $request, $messageId)
    {
        $request->validate(['message' => 'required|string|max:1000']);
        $message = Message::where('id', $messageId)->where('sender_id', Auth::id())->where('is_deleted', false)->firstOrFail();
        $message->message = $request->message;
        $message->is_edited = true;
        $message->save();
        
        return response()->json(['success' => true]);
    }

    public function forwardMessage(Request $request)
    {
        $request->validate([
            'message_ids' => 'required|array',
            'message_ids.*' => 'exists:messages,id',
            'receiver_id' => 'required|exists:users,id'
        ]);

        $messages = Message::whereIn('id', $request->message_ids)->get();
        
        foreach($messages as $msg) {
            $newMsg = new Message();
            $newMsg->sender_id = Auth::id();
            $newMsg->receiver_id = $request->receiver_id;
            $newMsg->message = $msg->is_deleted ? 'This message was deleted' : $msg->message;
            $newMsg->file_path = $msg->file_path;
            $newMsg->file_name = $msg->file_name;
            $newMsg->file_type = $msg->file_type;
            $newMsg->forwarded_from = $msg->id;
            $newMsg->save();
        }
        
        return response()->json(['success' => true]);
    }
}
