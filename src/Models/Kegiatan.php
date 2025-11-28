<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Kegiatan extends Model
{
    protected string $table = 'kegiatan';
    
    protected array $fillable = [
        'nama_kegiatan', 'kategori_id', 'deskripsi', 'tanggal', 'waktu_mulai',
        'waktu_selesai', 'lokasi', 'penanggung_jawab', 'status', 'jumlah_peserta',
        'catatan', 'created_by'
    ];
    
    public function getWithKategori(int $id): ?array
    {
        $sql = "SELECT k.*, kk.nama_kategori, kk.warna, kk.icon
                FROM kegiatan k
                LEFT JOIN kategori_kegiatan kk ON k.kategori_id = kk.id
                WHERE k.id = ?";
        return Database::fetch($sql, [$id]);
    }
    
    public function getAllWithKategori(int $page = 1, int $perPage = 10, ?string $search = null, ?string $status = null, ?int $kategoriId = null): array
    {
        $conditions = ['1=1'];
        $params = [];
        
        if ($search) {
            $conditions[] = "(k.nama_kegiatan LIKE ? OR k.lokasi LIKE ? OR k.penanggung_jawab LIKE ?)";
            $params = array_merge($params, ["%{$search}%", "%{$search}%", "%{$search}%"]);
        }
        
        if ($status) {
            $conditions[] = "k.status = ?";
            $params[] = $status;
        }
        
        if ($kategoriId) {
            $conditions[] = "k.kategori_id = ?";
            $params[] = $kategoriId;
        }
        
        $where = implode(' AND ', $conditions);
        $offset = ($page - 1) * $perPage;
        
        $countSql = "SELECT COUNT(*) as total FROM kegiatan k WHERE {$where}";
        $total = (int) Database::fetch($countSql, $params)['total'];
        
        $sql = "SELECT k.*, kk.nama_kategori, kk.warna, kk.icon
                FROM kegiatan k
                LEFT JOIN kategori_kegiatan kk ON k.kategori_id = kk.id
                WHERE {$where}
                ORDER BY k.tanggal DESC, k.waktu_mulai DESC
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
    
    public function getUpcoming(int $limit = 5): array
    {
        $sql = "SELECT k.*, kk.nama_kategori, kk.warna, kk.icon
                FROM kegiatan k
                LEFT JOIN kategori_kegiatan kk ON k.kategori_id = kk.id
                WHERE k.tanggal >= CURDATE() AND k.status IN ('Akan Datang', 'Berlangsung')
                ORDER BY k.tanggal ASC, k.waktu_mulai ASC
                LIMIT {$limit}";
        return Database::fetchAll($sql);
    }
    
    public function countThisMonth(): int
    {
        $sql = "SELECT COUNT(*) as total FROM kegiatan 
                WHERE MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())";
        return (int) Database::fetch($sql)['total'];
    }
    
    public function countByStatus(): array
    {
        $sql = "SELECT status, COUNT(*) as total FROM kegiatan GROUP BY status";
        return Database::fetchAll($sql);
    }
    
    public function getByMonth(int $year, int $month): array
    {
        $sql = "SELECT k.*, kk.nama_kategori, kk.warna
                FROM kegiatan k
                LEFT JOIN kategori_kegiatan kk ON k.kategori_id = kk.id
                WHERE YEAR(k.tanggal) = ? AND MONTH(k.tanggal) = ?
                ORDER BY k.tanggal, k.waktu_mulai";
        return Database::fetchAll($sql, [$year, $month]);
    }
    
    public function updateStatus(): void
    {
        // Update status based on date
        Database::query("UPDATE kegiatan SET status = 'Selesai' WHERE tanggal < CURDATE() AND status = 'Akan Datang'");
        Database::query("UPDATE kegiatan SET status = 'Berlangsung' WHERE tanggal = CURDATE() AND status = 'Akan Datang'");
    }
}
