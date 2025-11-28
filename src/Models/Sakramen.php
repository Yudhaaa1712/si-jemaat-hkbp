<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Sakramen extends Model
{
    protected string $table = 'sakramen';
    
    protected array $fillable = [
        'jemaat_id', 'jenis_sakramen', 'tanggal', 'tempat', 'pendeta',
        'saksi_1', 'saksi_2', 'no_surat', 'pasangan_id', 'status', 'keterangan'
    ];
    
    public function getWithJemaat(int $id): ?array
    {
        $sql = "SELECT s.*, j.nama_lengkap, j.nik, p.nama_lengkap as nama_pasangan
                FROM sakramen s
                LEFT JOIN jemaat j ON s.jemaat_id = j.id
                LEFT JOIN jemaat p ON s.pasangan_id = p.id
                WHERE s.id = ?";
        return Database::fetch($sql, [$id]);
    }
    
    public function getAllWithJemaat(int $page = 1, int $perPage = 10, ?string $jenis = null, ?string $status = null): array
    {
        $conditions = ['1=1'];
        $params = [];
        
        if ($jenis) {
            $conditions[] = "s.jenis_sakramen = ?";
            $params[] = $jenis;
        }
        
        if ($status) {
            $conditions[] = "s.status = ?";
            $params[] = $status;
        }
        
        $where = implode(' AND ', $conditions);
        $offset = ($page - 1) * $perPage;
        
        $countSql = "SELECT COUNT(*) as total FROM sakramen s WHERE {$where}";
        $total = (int) Database::fetch($countSql, $params)['total'];
        
        $sql = "SELECT s.*, j.nama_lengkap, j.nik, p.nama_lengkap as nama_pasangan
                FROM sakramen s
                LEFT JOIN jemaat j ON s.jemaat_id = j.id
                LEFT JOIN jemaat p ON s.pasangan_id = p.id
                WHERE {$where}
                ORDER BY s.tanggal DESC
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
    
    public function countPending(): int
    {
        $sql = "SELECT COUNT(*) as total FROM sakramen WHERE status = 'Pending'";
        return (int) Database::fetch($sql)['total'];
    }
    
    public function countByJenis(): array
    {
        $sql = "SELECT jenis_sakramen, COUNT(*) as total FROM sakramen WHERE status = 'Selesai' GROUP BY jenis_sakramen";
        return Database::fetchAll($sql);
    }
    
    public function getByJemaat(int $jemaatId): array
    {
        $sql = "SELECT * FROM sakramen WHERE jemaat_id = ? ORDER BY tanggal DESC";
        return Database::fetchAll($sql, [$jemaatId]);
    }
    
    public function getPending(): array
    {
        $sql = "SELECT s.*, j.nama_lengkap
                FROM sakramen s
                LEFT JOIN jemaat j ON s.jemaat_id = j.id
                WHERE s.status = 'Pending'
                ORDER BY s.tanggal ASC";
        return Database::fetchAll($sql);
    }
}
