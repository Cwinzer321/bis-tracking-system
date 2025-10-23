<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SopirController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Drivers fetched successfully.'
        ]);
    }

    public function store(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Driver created successfully.'
        ]);
    }

    public function show($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Driver fetched successfully.'
        ]);
    }

    public function update(Request $request, $id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Driver updated successfully.'
        ]);
    }

    public function destroy($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Driver deleted successfully.'
        ]);
    }

    public function active()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Active drivers fetched successfully.'
        ]);
    }

    public function profile(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Driver profile fetched successfully.'
        ]);
    }

    public function updateLocation(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Location updated successfully.'
        ]);
    }

    public function assignedBus(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Assigned bus fetched successfully.'
        ]);
    }
}