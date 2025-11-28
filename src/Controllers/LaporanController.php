<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Jemaat;
use App\Models\Keluarga;
use App\Models\Sakramen;
use App\Models\Kegiatan;

class LaporanController extends Controller
{
    public function index(): void
    {
        $this->view('layouts.app', [
            'title'   => 'Laporan',
            'content' => 'laporan.index',
        ]);
    }
    
    public function jemaat(): void
    {
        $periode = $this->input('periode', 'bulan_ini');
        $dateRange = $this->getDateRange($periode);
        
        $sql = "SELECT j.*, k.nama_kepala_keluarga, s.nama_sektor
                FROM jemaat j
                LEFT JOIN keluarga k ON j.keluarga_id = k.id
                LEFT JOIN sektor s ON k.sektor_id = s.id
                WHERE j.created_at BETWEEN ? AND ?
                ORDER BY j.nama_lengkap";
        
        $data = Database::fetchAll($sql, [$dateRange['start'], $dateRange['end']]);
        
        $this->generatePdf('Laporan Data Jemaat', $data, 'jemaat', $periode);
    }
    
    public function keluarga(): void
    {
        $periode = $this->input('periode', 'bulan_ini');
        $dateRange = $this->getDateRange($periode);
        
        $sql = "SELECT k.*, s.nama_sektor,
                       (SELECT COUNT(*) FROM jemaat j WHERE j.keluarga_id = k.id) as jumlah_anggota
                FROM keluarga k
                LEFT JOIN sektor s ON k.sektor_id = s.id
                WHERE k.created_at BETWEEN ? AND ?
                ORDER BY k.nama_kepala_keluarga";
        
        $data = Database::fetchAll($sql, [$dateRange['start'], $dateRange['end']]);
        
        $this->generatePdf('Laporan Data Keluarga', $data, 'keluarga', $periode);
    }
    
    public function sakramen(): void
    {
        $periode = $this->input('periode', 'bulan_ini');
        $jenis = $this->input('jenis');
        $dateRange = $this->getDateRange($periode);
        
        $params = [$dateRange['start'], $dateRange['end']];
        $jenisCondition = '';
        
        if ($jenis) {
            $jenisCondition = 'AND s.jenis_sakramen = ?';
            $params[] = $jenis;
        }
        
        $sql = "SELECT s.*, j.nama_lengkap, j.nik
                FROM sakramen s
                LEFT JOIN jemaat j ON s.jemaat_id = j.id
                WHERE s.tanggal BETWEEN ? AND ? {$jenisCondition}
                ORDER BY s.tanggal DESC";
        
        $data = Database::fetchAll($sql, $params);
        
        $title = $jenis ? "Laporan Sakramen {$jenis}" : 'Laporan Sakramen';
        $this->generatePdf($title, $data, 'sakramen', $periode);
    }
    
    public function kegiatan(): void
    {
        $periode = $this->input('periode', 'bulan_ini');
        $dateRange = $this->getDateRange($periode);
        
        $sql = "SELECT k.*, kk.nama_kategori
                FROM kegiatan k
                LEFT JOIN kategori_kegiatan kk ON k.kategori_id = kk.id
                WHERE k.tanggal BETWEEN ? AND ?
                ORDER BY k.tanggal DESC";
        
        $data = Database::fetchAll($sql, [$dateRange['start'], $dateRange['end']]);
        
        $this->generatePdf('Laporan Kegiatan', $data, 'kegiatan', $periode);
    }
    
    private function getDateRange(string $periode): array
    {
        $now = new \DateTime();
        
        return match ($periode) {
            'bulan_ini' => [
                'start' => $now->format('Y-m-01 00:00:00'),
                'end'   => $now->format('Y-m-t 23:59:59'),
            ],
            '3_bulan' => [
                'start' => $now->modify('-3 months')->format('Y-m-01 00:00:00'),
                'end'   => (new \DateTime())->format('Y-m-t 23:59:59'),
            ],
            '6_bulan' => [
                'start' => $now->modify('-6 months')->format('Y-m-01 00:00:00'),
                'end'   => (new \DateTime())->format('Y-m-t 23:59:59'),
            ],
            'tahun_ini' => [
                'start' => $now->format('Y-01-01 00:00:00'),
                'end'   => $now->format('Y-12-31 23:59:59'),
            ],
            default => [
                'start' => $this->input('start_date', $now->format('Y-m-01')) . ' 00:00:00',
                'end'   => $this->input('end_date', $now->format('Y-m-t')) . ' 23:59:59',
            ],
        };
    }
    
    private function generatePdf(string $title, array $data, string $type, string $periode): void
    {
        // For simplicity, output HTML that can be printed as PDF
        header('Content-Type: text/html; charset=utf-8');
        
        $periodeLabel = match ($periode) {
            'bulan_ini'  => 'Bulan Ini',
            '3_bulan'    => '3 Bulan Terakhir',
            '6_bulan'    => '6 Bulan Terakhir',
            'tahun_ini'  => 'Tahun Ini',
            default      => 'Custom',
        };
        
        require BASE_PATH . '/src/Views/laporan/pdf.php';
        exit;
    }
}
