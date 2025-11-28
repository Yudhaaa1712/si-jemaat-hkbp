<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Keluarga extends Model
{
    protected string $table = 'keluarga';
    
    protected array $fillable = [
        'no_kk', 'nama_kepala_keluarga', 'alamat', 'no_telepon', 'sektor_id'
    ];
    
    public function getWithSektor(int $id): ?array
    {
        $sql = "SELECT k.*, s.nama_sektor
                FROM keluarga k
                LEFT JOIN sektor s ON k.sektor_id = s.id
                WHERE k.id = ?";
        return Database::fetch($sql, [$id]);
    }
    
    public function getAllWithSektor(int $page = 1, int $perPage = 10, ?string $search = null, ?int $sektorId = null): array
    {
        $conditions = ['1=1'];
        $params = [];
        
        if ($search) {
            $conditions[] = "(k.nama_kepala_keluarga LIKE ? OR k.no_kk LIKE ? OR k.alamat LIKE ?)";
            $params = array_merge($params, ["%{$search}%", "%{$search}%", "%{$search}%"]);
        }
        
        if ($sektorId) {
            $conditions[] = "k.sektor_id = ?";
            $params[] = $sektorId;
        }
        
        $where = implode(' AND ', $conditions);
        $offset = ($page - 1) * $perPage;
        
        $countSql = "SELECT COUNT(*) as total FROM keluarga k WHERE {$where}";
        $total = (int) Database::fetch($countSql, $params)['total'];
        
        $sql = "SELECT k.*, s.nama_sektor,
                       (SELECT COUNT(*) FROM jemaat j WHERE j.keluarga_id = k.id) as jumlah_anggota
                FROM keluarga k
                LEFT JOIN sektor s ON k.sektor_id = s.id
                WHERE {$where}
                ORDER BY k.nama_kepala_keluarga ASC
                LIMIT {$perPage} OFFSET {$offset}";
        $data = Database::fetchAll($sql, $params);
        
        return [
            'data' => $data,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => (int) ceil($total / $perPage),
            'from' => $total > 0 ? $offset + 1 : 0,
            'to' => min($offset + $perPage, $total),
        ];
    }
    
    public function getAnggota(int $keluargaId): array
    {
        $sql = "SELECT * FROM jemaat WHERE keluarga_id = ? ORDER BY hubungan_keluarga, nama_lengkap";
        return Database::fetchAll($sql, [$keluargaId]);
    }
    
    public function getAllForDropdown(): array
    {
        $sql = "SELECT id, nama_kepala_keluarga, no_kk FROM keluarga ORDER BY nama_kepala_keluarga";
        return Database::fetchAll($sql);
    }
}
