<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class KategoriKegiatan extends Model
{
    protected string $table = 'kategori_kegiatan';
    
    protected array $fillable = ['nama_kategori', 'warna', 'icon'];
    
    public function getAllForDropdown(): array
    {
        $sql = "SELECT id, nama_kategori, warna, icon FROM kategori_kegiatan ORDER BY nama_kategori";
        return Database::fetchAll($sql);
    }
    
    public function getAllWithCount(): array
    {
        $sql = "SELECT kk.*, 
                       (SELECT COUNT(*) FROM kegiatan k WHERE k.kategori_id = kk.id) as jumlah_kegiatan
                FROM kategori_kegiatan kk
                ORDER BY kk.nama_kategori";
        return Database::fetchAll($sql);
    }
}
