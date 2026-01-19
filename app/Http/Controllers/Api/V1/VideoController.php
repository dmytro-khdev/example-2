<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\UserPeerEvent;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function offer(Request $request): JsonResponse
    {
        event(new UserPeerEvent(intval($request->meeting_id), intval($request->user_id), $request->all()));

        return response()->json([
            'status' => true
        ]);
    }

    public function answer(Request $request): JsonResponse
    {
        event(new UserPeerEvent(intval($request->meeting_id), intval($request->user_id), $request->all()));

        return response()->json([
            'status' => true
        ]);
    }
}
