<?php

namespace App\Http\Controllers;

use App\Events\SendMessageEvent;
use Illuminate\Http\Request;

use function PHPUnit\Framework\returnSelf;

class ChatController extends Controller
{
    public function sendMessage(Request $request)
    {
        event(new SendMessageEvent($request->message, $request->id_gui));
        return response()->json([
            'status' => 'true',
        ]);
    }

}
