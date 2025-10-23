<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminLog extends Model
{
    use HasFactory;

    protected $table = 'admin_logs';

    protected $fillable = [
        'admin_id',
        'action',
        'target_id',
        'description',
    ];

    // Relationship dengan User (Admin)
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    // Get formatted action
    public function getFormattedAction()
    {
        $actions = [
            'login' => 'Login ke sistem',
            'logout' => 'Logout dari sistem',
            'create_sopir' => 'Membuat data sopir baru',
            'update_sopir' => 'Mengupdate data sopir',
            'delete_sopir' => 'Menghapus data sopir',
            'create_bus' => 'Membuat data bus baru',
            'update_bus' => 'Mengupdate data bus',
            'delete_bus' => 'Menghapus data bus',
            'send_violation_warning' => 'Mengirim peringatan pelanggaran',
            'resolve_violation' => 'Menyelesaikan pelanggaran',
        ];

        return $actions[$this->action] ?? $this->action;
    }

    // Get target name based on action
    public function getTargetName()
    {
        switch ($this->action) {
            case 'create_sopir':
            case 'update_sopir':
            case 'delete_sopir':
                $sopir = Sopir::find($this->target_id);
                return $sopir ? $sopir->nama_sopir : 'Unknown';
            
            case 'create_bus':
            case 'update_bus':
            case 'delete_bus':
                $bus = Bus::find($this->target_id);
                return $bus ? $bus->plat_nomor : 'Unknown';
            
            case 'send_violation_warning':
            case 'resolve_violation':
                $violation = Violation::find($this->target_id);
                return $violation ? "Pelanggaran #{$this->target_id}" : 'Unknown';
            
            default:
                return $this->target_id ? "#{$this->target_id}" : 'N/A';
        }
    }
}
