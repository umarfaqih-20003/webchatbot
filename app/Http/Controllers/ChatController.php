<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ChatbotService;

class ChatController extends Controller
{
    public function handle(Request $request)
    {
        $message = $request->input('message');

        $reply = ChatbotService::reply($message);

        return response()->json([
            'reply' => $reply
        ]);
    }
}