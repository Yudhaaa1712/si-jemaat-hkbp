<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Sektor extends Model
{
    protected string $table = 'sektor';
    
    protected array $fillable = ['nama_sektor', 'keterangan'];
    
    public function getAllWithCount(): array
    {
        $sql = "SELECT s.*, 
                       (SELECT COUNT(*) FROM keluarga k WHERE k.sektor_id = s.id) as jumlah_keluarga,
                       (SELECT COUNT(*) FROM jemaat j 
                        INNER JOIN keluarga k ON j.keluarga_id = k.id 
                        WHERE k.sektor_id = s.id AND j.status_jemaat = 'Aktif') as jumlah_jemaat
                FROM sektor s
                ORDER BY s.nama_sektor";
        return Database::fetchAll($sql);
    }
    
    public function getAllForDropdown(): array
    {
        $sql = "SELECT id, nama_sektor FROM sektor ORDER BY nama_sektor";
        return Database::fetchAll($sql);
    }
}
