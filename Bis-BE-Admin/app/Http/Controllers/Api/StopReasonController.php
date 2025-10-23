<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StopReasonController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Stop reasons fetched successfully.'
        ]);
    }

    public function store(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Stop reason created successfully.'
        ]);
    }

    public function show($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Stop reason fetched successfully.'
        ]);
    }

    public function update(Request $request, $id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Stop reason updated successfully.'
        ]);
    }

    public function destroy($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Stop reason deleted successfully.'
        ]);
    }
}
