<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Routes fetched successfully.'
        ]);
    }

    public function store(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Route created successfully.'
        ]);
    }

    public function show($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Route fetched successfully.'
        ]);
    }

    public function update(Request $request, $id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Route updated successfully.'
        ]);
    }

    public function destroy($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Route deleted successfully.'
        ]);
    }
}
