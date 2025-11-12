<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create views
        DB::statement("
            CREATE VIEW active_drivers AS
            SELECT 
                s.id_sopir,
                s.nama,
                s.id_pegawai,
                s.status_pegawai,
                s.shift_kerja,
                s.is_online,
                s.status_kerja,
                s.total_trips,
                s.safety_score,
                s.last_login
            FROM sopir s
            WHERE s.status_pegawai = 'aktif'
        ");

        DB::statement("
            CREATE VIEW active_buses AS
            SELECT 
                b.id_bus,
                b.no_polisi,
                b.kapasitas,
                b.merk,
                b.model,
                b.status,
                b.total_km,
                b.tanggal_service_berikutnya
            FROM bus b
            WHERE b.status = 'aktif'
        ");

        DB::statement("
            CREATE VIEW current_tracking AS
            SELECT 
                t.id_tracking,
                t.id_sopir,
                s.nama as sopir_nama,
                t.id_bus,
                b.no_polisi,
                t.waktu_mulai,
                t.status,
                t.rute,
                t.total_distance
            FROM tracking t
            JOIN sopir s ON t.id_sopir = s.id_sopir
            JOIN bus b ON t.id_bus = b.id_bus
            WHERE t.status = 'active'
        ");

        DB::statement("
            CREATE VIEW recent_violations AS
            SELECT 
                v.id,
                v.driver_id,
                s.nama as driver_name,
                v.violation_type,
                v.zone_name,
                v.severity,
                v.status,
                v.created_at
            FROM violations v
            LEFT JOIN sopir s ON v.driver_id = s.id_pegawai
            WHERE v.created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            ORDER BY v.created_at DESC
        ");

        // Create triggers for updated_at columns (MySQL/MariaDB syntax) - only if they don't exist
        $triggers = [
            'update_sopir_updated_at' => 'sopir',
            'update_bus_updated_at' => 'bus',
            'update_tracking_updated_at' => 'tracking',
            'update_users_updated_at' => 'users',
            'update_audit_logs_updated_at' => 'audit_logs',
            'update_driver_locations_updated_at' => 'driver_locations',
            'update_violations_updated_at' => 'violations'
        ];

        foreach ($triggers as $triggerName => $tableName) {
            $exists = DB::select("SHOW TRIGGERS LIKE '{$tableName}'");
            $triggerExists = false;
            foreach ($exists as $trigger) {
                if ($trigger->Trigger === $triggerName) {
                    $triggerExists = true;
                    break;
                }
            }
            
            if (!$triggerExists) {
                DB::statement("
                    CREATE TRIGGER {$triggerName} 
                    BEFORE UPDATE ON {$tableName} 
                    FOR EACH ROW 
                    SET NEW.updated_at = CURRENT_TIMESTAMP
                ");
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop triggers
        DB::statement("DROP TRIGGER IF EXISTS update_sopir_updated_at");
        DB::statement("DROP TRIGGER IF EXISTS update_bus_updated_at");
        DB::statement("DROP TRIGGER IF EXISTS update_tracking_updated_at");
        DB::statement("DROP TRIGGER IF EXISTS update_chatbots_updated_at");
        DB::statement("DROP TRIGGER IF EXISTS update_locations_updated_at");
        DB::statement("DROP TRIGGER IF EXISTS update_bus_stops_updated_at");
        DB::statement("DROP TRIGGER IF EXISTS update_restricted_zones_updated_at");

        // Drop views
        DB::statement("DROP VIEW IF EXISTS recent_violations");
        DB::statement("DROP VIEW IF EXISTS current_tracking");
        DB::statement("DROP VIEW IF EXISTS active_buses");
        DB::statement("DROP VIEW IF EXISTS active_drivers");
    }
};
