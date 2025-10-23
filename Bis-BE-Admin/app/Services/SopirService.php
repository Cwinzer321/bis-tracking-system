<?php

namespace App\Services;

use App\Models\Sopir;
use App\Models\Tracking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SopirService
{
    /**
     * Get all sopir with optional filters.
     */
    public function getAllSopir(array $filters = [])
    {
        $query = Sopir::query();

        // Apply filters
        if (isset($filters['status_pegawai'])) {
            $query->where('status_pegawai', $filters['status_pegawai']);
        }

        if (isset($filters['shift_kerja'])) {
            $query->where('shift_kerja', $filters['shift_kerja']);
        }

        if (isset($filters['is_online'])) {
            $query->where('is_online', $filters['is_online']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('id_pegawai', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return $query->with(['trackings'])->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get sopir by ID.
     */
    public function getSopirById(string $id)
    {
        $sopir = Sopir::with(['trackings', 'driverLocations', 'violations'])->find($id);

        if (!$sopir) {
            throw new \Exception("Sopir dengan ID {$id} tidak ditemukan");
        }

        return $sopir;
    }

    /**
     * Get sopir by employee ID.
     */
    public function getSopirByEmployeeId(string $employeeId)
    {
        $sopir = Sopir::where('id_pegawai', $employeeId)->first();

        if (!$sopir) {
            throw new \Exception("Sopir dengan ID pegawai {$employeeId} tidak ditemukan");
        }

        return $sopir;
    }

    /**
     * Create new sopir.
     */
    public function createSopir(array $data)
    {
        return Sopir::create($data);
    }

    /**
     * Update sopir.
     */
    public function updateSopir(string $id, array $data)
    {
        $sopir = $this->getSopirById($id);
        $sopir->update($data);
        return $sopir->fresh();
    }

    /**
     * Delete sopir.
     */
    public function deleteSopir(string $id)
    {
        $sopir = Sopir::find($id);
        if (!$sopir) {
            return false;
        }

        $sopir->delete();
        return true;
    }

    /**
     * Get active sopir.
     */
    public function getActiveSopir()
    {
        return Sopir::active()->with(['trackings'])->get();
    }

    /**
     * Get online sopir.
     */
    public function getOnlineSopir()
    {
        return Sopir::online()->with(['trackings'])->get();
    }

    /**
     * Get sopir by shift.
     */
    public function getSopirByShift(string $shift)
    {
        return Sopir::where('shift_kerja', $shift)->with(['trackings'])->get();
    }

    /**
     * Get sopir by status.
     */
    public function getSopirByStatus(string $status)
    {
        return Sopir::where('status_pegawai', $status)->with(['trackings'])->get();
    }

    /**
     * Search sopir.
     */
    public function searchSopir(string $query)
    {
        return Sopir::where(function ($q) use ($query) {
            $q->where('nama', 'like', "%{$query}%")
                ->orWhere('id_pegawai', 'like', "%{$query}%")
                ->orWhere('email', 'like', "%{$query}%");
        })->with(['trackings'])->get();
    }

    /**
     * Get sopir statistics.
     */
    public function getSopirStatistics()
    {
        return [
            'total' => Sopir::count(),
            'active' => Sopir::active()->count(),
            'online' => Sopir::online()->count(),
            'by_shift' => Sopir::selectRaw('shift_kerja, COUNT(*) as count')
                ->groupBy('shift_kerja')
                ->get(),
            'by_status' => Sopir::selectRaw('status_pegawai, COUNT(*) as count')
                ->groupBy('status_pegawai')
                ->get(),
            'average_performance' => [
                'safety_score' => Sopir::avg('safety_score'),
                'customer_rating' => Sopir::avg('customer_rating'),
                'on_time_percentage' => Sopir::avg('on_time_percentage'),
            ]
        ];
    }

    /**
     * Get top performers.
     */
    public function getTopPerformers(int $limit = 10)
    {
        return Sopir::active()
            ->orderBy('safety_score', 'desc')
            ->orderBy('customer_rating', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get sopir with most violations.
     */
    public function getSopirWithMostViolations(int $limit = 10)
    {
        return Sopir::active()
            ->orderBy('total_violations', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get sopir performance.
     */
    public function getSopirPerformance(string $id)
    {
        $sopir = $this->getSopirById($id);

        return [
            'sopir' => $sopir,
            'total_trips' => $sopir->total_trips,
            'total_distance' => $sopir->total_distance,
            'total_violations' => $sopir->total_violations,
            'average_speed' => $sopir->average_speed,
            'on_time_percentage' => $sopir->on_time_percentage,
            'customer_rating' => $sopir->customer_rating,
            'safety_score' => $sopir->safety_score,
            'recent_trackings' => $sopir->trackings()->latest()->limit(5)->get(),
            'recent_violations' => $sopir->violations()->latest()->limit(5)->get(),
        ];
    }

    /**
     * Update sopir performance.
     */
    public function updateSopirPerformance(string $id, array $data)
    {
        $sopir = $this->getSopirById($id);
        $sopir->update($data);
        return $sopir->fresh();
    }

    /**
     * Update sopir status.
     */
    public function updateSopirStatus(array $data)
    {
        $sopir = $this->getSopirByEmployeeId($data['id_sopir']);

        $updateData = [];
        if (isset($data['is_online'])) {
            $updateData['is_online'] = $data['is_online'];
        }
        if (isset($data['status_kerja'])) {
            $updateData['status_kerja'] = $data['status_kerja'];
        }

        $sopir->update($updateData);
        return $sopir->fresh();
    }

    /**
     * Update sopir location.
     */
    public function updateSopirLocation(array $data)
    {
        $sopir = $this->getSopirByEmployeeId($data['driver_id']);

        // Update last login
        $sopir->update(['last_login' => now()]);

        return $sopir->fresh();
    }

    /**
     * Export sopir to Excel.
     */
    public function exportSopirToExcel()
    {
        $sopir = Sopir::all();

        $export = new class($sopir) implements FromCollection, WithHeadings, WithMapping {
            protected $sopir;

            public function __construct($sopir)
            {
                $this->sopir = $sopir;
            }

            public function collection()
            {
                return $this->sopir;
            }

            public function headings(): array
            {
                return [
                    'ID Sopir',
                    'Nama',
                    'ID Pegawai',
                    'Nomor Telepon',
                    'Email',
                    'Alamat',
                    'Lisensi Driver',
                    'Tanggal Lahir',
                    'Jenis Kelamin',
                    'Status Pegawai',
                    'Tanggal Mulai Kerja',
                    'Shift Kerja',
                    'Total Trips',
                    'Total Distance',
                    'Total Violations',
                    'Average Speed',
                    'On Time Percentage',
                    'Customer Rating',
                    'Safety Score',
                    'Created At',
                ];
            }

            public function map($sopir): array
            {
                return [
                    $sopir->id_sopir,
                    $sopir->nama,
                    $sopir->id_pegawai,
                    $sopir->nomor_telepon,
                    $sopir->email,
                    $sopir->alamat,
                    $sopir->lisensi_driver,
                    $sopir->tanggal_lahir?->format('Y-m-d'),
                    $sopir->jenis_kelamin,
                    $sopir->status_pegawai,
                    $sopir->tanggal_mulai_kerja?->format('Y-m-d'),
                    $sopir->shift_kerja,
                    $sopir->total_trips,
                    $sopir->total_distance,
                    $sopir->total_violations,
                    $sopir->average_speed,
                    $sopir->on_time_percentage,
                    $sopir->customer_rating,
                    $sopir->safety_score,
                    $sopir->created_at?->format('Y-m-d H:i:s'),
                ];
            }
        };

        $fileName = 'data_sopir_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        $filePath = 'exports/' . $fileName;

        Excel::store($export, $filePath, 'public');

        return $filePath;
    }
}
