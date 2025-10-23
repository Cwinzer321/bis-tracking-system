<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BusController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Buses fetched successfully.'
        ]);
    }

    public function store(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Bus created successfully.'
        ]);
    }

    public function show($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Bus fetched successfully.'
        ]);
    }

    public function update(Request $request, $id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Bus updated successfully.'
        ]);
    }

    public function destroy($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Bus deleted successfully.'
        ]);
    }

    public function location($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Bus location fetched successfully.'
        ]);
    }

    public function trackingHistory($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Bus tracking history fetched successfully.'
        ]);
    }

    public function active()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Active buses fetched successfully.'
        ]);
    }
}