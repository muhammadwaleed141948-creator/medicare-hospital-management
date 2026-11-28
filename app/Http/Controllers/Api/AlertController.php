<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $items = Alert::where('user_id', $request->user()->id)->latest()->get();
        return response()->json(['data' => $items->map->toApi()->values()]);
    }

    public function readAll(Request $request): JsonResponse
    {
        Alert::where('user_id', $request->user()->id)->update(['read' => true]);
        return response()->json(['message' => 'ok']);
    }
}
