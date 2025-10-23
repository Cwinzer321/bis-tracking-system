<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tracking;
use App\Models\Sopir;
use App\Models\Bus;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TrackingDataController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'driver_name' => 'required|string|max:255',
            'driver_id' => 'required|string|max:255',
            'bus_number' => 'required|string|max:50',
            'phone_number' => 'required|string|max:20',
            'route' => 'nullable|string|max:255',
            'destination' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Check if driver exists, if not create one
            $sopir = Sopir::where('id_pegawai', $request->driver_id)->first();
            if (!$sopir) {
                $sopir = Sopir::create([
                    'id_pegawai' => $request->driver_id,
                    'nama' => $request->driver_name,
                    'nomor_telepon' => $request->phone_number,
                    'status_pegawai' => 'aktif',
                    'status_kerja' => 'online',
                    'created_at' => now()
                ]);
            } else {
                // Update phone number if provided and different
                if ($request->phone_number && $sopir->nomor_telepon !== $request->phone_number) {
                    $sopir->update(['nomor_telepon' => $request->phone_number]);
                }
            }

            // Check if bus exists, if not create one
            $bus = Bus::where('no_polisi', $request->bus_number)->first();
            if (!$bus) {
                $bus = Bus::create([
                    'no_polisi' => $request->bus_number,
                    'kapasitas' => 50,
                    'merk' => 'Unknown',
                    'model' => 'Unknown',
                    'tahun_pembuatan' => date('Y'),
                    'warna' => 'Unknown',
                    'status' => 'aktif',
                    'created_at' => now()
                ]);
            }

            // Create tracking session with all modal data
            $tracking = Tracking::create([
                'id_sopir' => $sopir->id_sopir,
                'id_bus' => $bus->id_bus,
                'driver_name' => $request->driver_name,
                'driver_id' => $request->driver_id,
                'bus_number' => $request->bus_number,
                'phone_number' => $request->phone_number,
                'waktu_mulai' => now(),
                'status' => 'active',
                'rute' => $request->route ?? 'GPS Tracking',
                'tujuan' => $request->tujuan ?? 'Auto GPS',
                'destination' => $request->destination ?? 'Auto GPS',
                'notes' => $request->notes ?? 'GPS tracking session started',
                'no_polisi' => $request->bus_number,
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tracking data saved successfully',
                'data' => [
                    'tracking_id' => $tracking->id_tracking,
                    'driver_name' => $tracking->driver_name,
                    'driver_id' => $tracking->driver_id,
                    'bus_number' => $tracking->bus_number,
                    'phone_number' => $tracking->phone_number,
                    'route' => $tracking->rute,
                    'tujuan' => $tracking->tujuan,
                    'destination' => $tracking->destination,
                    'notes' => $tracking->notes,
                    'start_time' => $tracking->waktu_mulai,
                    'status' => $tracking->status
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to save tracking data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'route' => 'nullable|string|max:255',
            'destination' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'status' => 'nullable|in:active,inactive,completed'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $tracking = Tracking::findOrFail($id);
            
            $updateData = [];
            if ($request->has('route')) $updateData['rute'] = $request->route;
            if ($request->has('destination')) $updateData['tujuan'] = $request->destination;
            if ($request->has('notes')) $updateData['notes'] = $request->notes;
            if ($request->has('status')) {
                $updateData['status'] = $request->status;
                if ($request->status === 'completed') {
                    $updateData['waktu_selesai'] = now();
                }
            }

            $tracking->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Tracking data updated successfully',
                'data' => [
                    'tracking_id' => $tracking->id_tracking,
                    'status' => $tracking->status,
                    'route' => $tracking->rute,
                    'destination' => $tracking->tujuan,
                    'notes' => $tracking->notes
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update tracking data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id): JsonResponse
    {
        try {
            $tracking = Tracking::with(['sopir', 'bus'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'tracking_id' => $tracking->id_tracking,
                    'driver_name' => $tracking->sopir->nama ?? 'N/A',
                    'driver_id' => $tracking->id_sopir,
                    'bus_number' => $tracking->bus->no_polisi ?? 'N/A',
                    'route' => $tracking->rute,
                    'destination' => $tracking->tujuan,
                    'notes' => $tracking->notes,
                    'start_time' => $tracking->waktu_mulai,
                    'end_time' => $tracking->waktu_selesai,
                    'status' => $tracking->status
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch tracking data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function index(): JsonResponse
    {
        try {
            $trackings = Tracking::with(['sopir', 'bus'])
                ->orderBy('waktu_mulai', 'desc')
                ->paginate(20);

            return response()->json([
                'success' => true,
                'data' => $trackings,
                'message' => 'Tracking data fetched successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch tracking data: ' . $e->getMessage()
            ], 500);
        }
    }
}
