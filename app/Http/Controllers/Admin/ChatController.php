<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\InventoryChat;
use Illuminate\Http\Request;
use RuntimeException;

class ChatController extends Controller
{
    public function index()
    {
        return view('admin.chat.index');
    }

    public function ask(Request $request, InventoryChat $chat)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:300'],
        ]);

        try {
            $answer = $chat->answer($data['message']);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 503);
        }

        return response()->json(['answer' => $answer]);
    }
}