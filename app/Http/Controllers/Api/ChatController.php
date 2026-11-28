<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** One shared staff chat room. "mine" = the message was sent by the logged-in user. */
class ChatController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $me = $request->user()->id;
        $items = ChatMessage::orderByDesc('id')->take(100)->get()->reverse()->values();
        return response()->json(['data' => $items->map(fn ($m) => $m->toApi($me))->values()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(['text' => 'required|string|max:1000']);
        $msg = ChatMessage::create(['user_id' => $request->user()->id, 'text' => $data['text']]);
        return response()->json(['message' => $msg->toApi($request->user()->id)], 201);
    }
}
