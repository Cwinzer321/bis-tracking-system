<?php

namespace App\Services;

use App\Models\Sopir;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Facades\Validator;

class SopirImportService implements ToModel, WithHeadingRow, WithValidation
{
    protected $updateExisting = false;
    protected $importResults = [
        'success' => 0,
        'failed' => 0,
        'errors' => [],
    ];

    /**
     * Import sopir from Excel file.
     */
    public function importFromExcel($file, bool $updateExisting = false)
    {
        $this->updateExisting = $updateExisting;
        $this->importResults = [
            'success' => 0,
            'failed' => 0,
            'errors' => [],
        ];

        try {
            Excel::import($this, $file);

            return [
                'success' => true,
                'results' => $this->importResults,
                'message' => 'Import berhasil diproses',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'results' => $this->importResults,
                'message' => 'Import gagal: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Download template for import.
     */
    public function downloadTemplate()
    {
        $templateData = [
            [
                'nama' => 'Budi Santoso',
                'id_pegawai' => 'EMP001',
                'nomor_telepon' => '+6281234567890',
                'email' => 'budi.santoso@company.com',
                'alamat' => 'Jl. Merdeka No. 123, Jakarta',
                'lisensi_driver' => 'SIM123456789',
                'tanggal_lahir' => '1985-03-15',
                'jenis_kelamin' => 'L',
                'status_pegawai' => 'aktif',
                'tanggal_mulai_kerja' => '2020-01-15',
                'shift_kerja' => 'pagi',
            ],
        ];

        $export = new class($templateData) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithHeadings {
            protected $data;

            public function __construct($data)
            {
                $this->data = $data;
            }

            public function array(): array
            {
                return $this->data;
            }

            public function headings(): array
            {
                return [
                    'nama',
                    'id_pegawai',
                    'nomor_telepon',
                    'email',
                    'alamat',
                    'lisensi_driver',
                    'tanggal_lahir',
                    'jenis_kelamin',
                    'status_pegawai',
                    'tanggal_mulai_kerja',
                    'shift_kerja',
                ];
            }
        };

        $fileName = 'template_sopir_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        $filePath = 'templates/' . $fileName;

        Excel::store($export, $filePath, 'public');

        return $filePath;
    }

    /**
     * Validate import data.
     */
    public function validateImportData($file)
    {
        $this->importResults = [
            'success' => 0,
            'failed' => 0,
            'errors' => [],
        ];

        try {
            Excel::import($this, $file);

            return [
                'valid' => $this->importResults['failed'] === 0,
                'results' => $this->importResults,
                'message' => $this->importResults['failed'] === 0 ? 'Data valid' : 'Data tidak valid',
            ];
        } catch (\Exception $e) {
            return [
                'valid' => false,
                'results' => $this->importResults,
                'message' => 'Validasi gagal: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get import history.
     */
    public function getImportHistory(array $filters = [])
    {
        // This would query an import_logs table
        // For now, return empty array
        return [];
    }

    /**
     * Get import status.
     */
    public function getImportStatus(string $importId)
    {
        // This would get status from import_logs table
        // For now, return default status
        return [
            'id' => $importId,
            'status' => 'completed',
            'progress' => 100,
            'message' => 'Import completed successfully',
        ];
    }

    /**
     * Cancel import.
     */
    public function cancelImport(string $importId)
    {
        // This would cancel the import process
        // For now, return true
        return true;
    }

    /**
     * Model to create/update.
     */
    public function model(array $row)
    {
        try {
            $data = $this->prepareData($row);

            if ($this->updateExisting) {
                $sopir = Sopir::where('id_pegawai', $data['id_pegawai'])->first();
                if ($sopir) {
                    $sopir->update($data);
                    $this->importResults['success']++;
                    return $sopir;
                }
            }

            Sopir::create($data);
            $this->importResults['success']++;
        } catch (\Exception $e) {
            $this->importResults['failed']++;
            $this->importResults['errors'][] = [
                'row' => $row,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Validation rules.
     */
    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:100',
            'id_pegawai' => 'required|string|max:50',
            'nomor_telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'alamat' => 'nullable|string',
            'lisensi_driver' => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'status_pegawai' => 'nullable|in:aktif,nonaktif,cuti,suspended',
            'tanggal_mulai_kerja' => 'nullable|date',
            'shift_kerja' => 'nullable|in:pagi,siang,malam,24jam',
        ];
    }

    /**
     * Prepare data for import.
     */
    private function prepareData(array $row)
    {
        return [
            'nama' => $row['nama'] ?? null,
            'id_pegawai' => $row['id_pegawai'] ?? null,
            'nomor_telepon' => $row['nomor_telepon'] ?? null,
            'email' => $row['email'] ?? null,
            'alamat' => $row['alamat'] ?? null,
            'lisensi_driver' => $row['lisensi_driver'] ?? null,
            'tanggal_lahir' => isset($row['tanggal_lahir']) ? \Carbon\Carbon::parse($row['tanggal_lahir']) : null,
            'jenis_kelamin' => $row['jenis_kelamin'] ?? null,
            'status_pegawai' => $row['status_pegawai'] ?? 'aktif',
            'tanggal_mulai_kerja' => isset($row['tanggal_mulai_kerja']) ? \Carbon\Carbon::parse($row['tanggal_mulai_kerja']) : null,
            'shift_kerja' => $row['shift_kerja'] ?? 'pagi',
        ];
    }
}
