<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Jemaat extends Model
{
    protected string $table = 'jemaat';
    
    protected array $fillable = [
        'nik', 'nama_lengkap', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
        'golongan_darah', 'status_pernikahan', 'pekerjaan', 'pendidikan',
        'no_telepon', 'email', 'alamat', 'foto', 'keluarga_id', 'hubungan_keluarga',
        'status_baptis', 'tanggal_baptis', 'status_sidi', 'tanggal_sidi',
        'status_menikah_gereja', 'tanggal_menikah_gereja', 'status_jemaat',
        'tanggal_bergabung', 'keterangan'
    ];
    
    public function getWithKeluarga(int $id): ?array
    {
        $sql = "SELECT j.*, k.nama_kepala_keluarga, k.no_kk, s.nama_sektor
                FROM jemaat j
                LEFT JOIN keluarga k ON j.keluarga_id = k.id
                LEFT JOIN sektor s ON k.sektor_id = s.id
                WHERE j.id = ?";
        return Database::fetch($sql, [$id]);
    }
    
    public function getAllWithKeluarga(int $page = 1, int $perPage = 10, ?string $search = null, ?string $status = null, ?int $sektorId = null): array
    {
        $conditions = ['1=1'];
        $params = [];
        
        if ($search) {
            $conditions[] = "(j.nama_lengkap LIKE ? OR j.nik LIKE ? OR j.no_telepon LIKE ?)";
            $params = array_merge($params, ["%{$search}%", "%{$search}%", "%{$search}%"]);
        }
        
        if ($status) {
            $conditions[] = "j.status_jemaat = ?";
            $params[] = $status;
        }
        
        if ($sektorId) {
            $conditions[] = "k.sektor_id = ?";
            $params[] = $sektorId;
        }
        
        $where = implode(' AND ', $conditions);
        $offset = ($page - 1) * $perPage;
        
        // Count total
        $countSql = "SELECT COUNT(*) as total 
                     FROM jemaat j 
                     LEFT JOIN keluarga k ON j.keluarga_id = k.id 
                     WHERE {$where}";
        $total = (int) Database::fetch($countSql, $params)['total'];
        
        // Get data
        $sql = "SELECT j.*, k.nama_kepala_keluarga, s.nama_sektor
                FROM jemaat j
                LEFT JOIN keluarga k ON j.keluarga_id = k.id
                LEFT JOIN sektor s ON k.sektor_id = s.id
                WHERE {$where}
                ORDER BY j.nama_lengkap ASC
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
    
    public function countByStatus(): array
    {
        $sql = "SELECT status_jemaat, COUNT(*) as total FROM jemaat GROUP BY status_jemaat";
        return Database::fetchAll($sql);
    }
    
    public function countByGender(): array
    {
        $sql = "SELECT jenis_kelamin, COUNT(*) as total FROM jemaat WHERE status_jemaat = 'Aktif' GROUP BY jenis_kelamin";
        return Database::fetchAll($sql);
    }
    
    public function countBySektor(): array
    {
        $sql = "SELECT s.nama_sektor, COUNT(j.id) as total
                FROM sektor s
                LEFT JOIN keluarga k ON s.id = k.sektor_id
                LEFT JOIN jemaat j ON k.id = j.keluarga_id AND j.status_jemaat = 'Aktif'
                GROUP BY s.id, s.nama_sektor
                ORDER BY s.nama_sektor";
        return Database::fetchAll($sql);
    }
    
    public function getRecentJemaat(int $limit = 5): array
    {
        $sql = "SELECT j.*, k.nama_kepala_keluarga
                FROM jemaat j
                LEFT JOIN keluarga k ON j.keluarga_id = k.id
                ORDER BY j.created_at DESC
                LIMIT {$limit}";
        return Database::fetchAll($sql);
    }
    
    public function getBirthdayThisMonth(): array
    {
        $month = date('m');
        $sql = "SELECT id, nama_lengkap, tanggal_lahir, foto
                FROM jemaat
                WHERE MONTH(tanggal_lahir) = ? AND status_jemaat = 'Aktif'
                ORDER BY DAY(tanggal_lahir)";
        return Database::fetchAll($sql, [$month]);
    }
}
