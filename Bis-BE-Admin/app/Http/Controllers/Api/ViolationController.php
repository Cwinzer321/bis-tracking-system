<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ViolationController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Violations fetched successfully.'
        ]);
    }

    public function store(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Violation created successfully.'
        ]);
    }

    public function show($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Violation fetched successfully.'
        ]);
    }

    public function update(Request $request, $id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Violation updated successfully.'
        ]);
    }

    public function destroy($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Violation deleted successfully.'
        ]);
    }

    public function verify($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Violation verified successfully.'
        ]);
    }

    public function reject($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Violation rejected successfully.'
        ]);
    }

    public function statistics()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Violation statistics fetched successfully.'
        ]);
    }
}