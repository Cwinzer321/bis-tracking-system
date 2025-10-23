<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function dashboard()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Dashboard statistics fetched successfully.'
        ]);
    }

    public function buses()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Bus statistics fetched successfully.'
        ]);
    }

    public function drivers()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Driver statistics fetched successfully.'
        ]);
    }

    public function violations()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Violation statistics fetched successfully.'
        ]);
    }

    public function tracking()
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Tracking statistics fetched successfully.'
        ]);
    }
}
