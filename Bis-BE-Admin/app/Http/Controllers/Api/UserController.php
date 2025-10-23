<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Users data fetched successfully.'
        ]);
    }

    public function store(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'User created successfully.'
        ]);
    }

    public function show($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'User data fetched successfully.'
        ]);
    }

    public function update(Request $request, $id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'User updated successfully.'
        ]);
    }

    public function destroy($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'User deleted successfully.'
        ]);
    }

    public function activate($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'User activated successfully.'
        ]);
    }

    public function suspend($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'User suspended successfully.'
        ]);
    }
}
