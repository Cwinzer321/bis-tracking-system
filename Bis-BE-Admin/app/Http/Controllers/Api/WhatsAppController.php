<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    public function sendMessage(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Message sent successfully.'
        ]);
    }

    public function sendStopReasonMessage(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Stop reason message sent successfully.'
        ]);
    }

    public function sendViolationAlert(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Violation alert sent successfully.'
        ]);
    }

    public function sendBroadcast(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Broadcast sent successfully.'
        ]);
    }

    public function webhook(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Webhook processed successfully.'
        ]);
    }

    public function messageHistory(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Message history fetched successfully.'
        ]);
    }

    public function stopReasons(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Stop reasons fetched successfully.'
        ]);
    }

    public function getQrCode(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'QR code fetched successfully.'
        ]);
    }
}