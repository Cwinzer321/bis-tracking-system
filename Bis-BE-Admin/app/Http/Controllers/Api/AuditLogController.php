<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Audit logs fetched successfully.'
        ]);
    }

    public function show($id)
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Audit log fetched successfully.'
        ]);
    }
}
