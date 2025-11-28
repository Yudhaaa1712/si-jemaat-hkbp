<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Jemaat;
use App\Models\Keluarga;
use App\Models\Kegiatan;
use App\Models\Sakramen;

class DashboardController extends Controller
{
    private Jemaat $jemaat;
    private Keluarga $keluarga;
    private Kegiatan $kegiatan;
    private Sakramen $sakramen;
    
    public function __construct()
    {
        $this->jemaat = new Jemaat();
        $this->keluarga = new Keluarga();
        $this->kegiatan = new Kegiatan();
        $this->sakramen = new Sakramen();
        
        // Update kegiatan status
        $this->kegiatan->updateStatus();
    }
    
    public function index(): void
    {
        $stats = [
            'total_jemaat'     => $this->jemaat->count("status_jemaat = 'Aktif'"),
            'total_keluarga'   => $this->keluarga->count(),
            'kegiatan_bulan'   => $this->kegiatan->countThisMonth(),
            'sakramen_pending' => $this->sakramen->countPending(),
        ];
        
        $kegiatanTerbaru = $this->kegiatan->getUpcoming(5);
        $jemaatByGender = $this->jemaat->countByGender();
        $jemaatBySektor = $this->jemaat->countBySektor();
        
        // Prepare chart data
        $genderData = [];
        foreach ($jemaatByGender as $item) {
            $genderData[$item['jenis_kelamin']] = (int) $item['total'];
        }
        
        $sektorLabels = [];
        $sektorData = [];
        foreach ($jemaatBySektor as $item) {
            $sektorLabels[] = $item['nama_sektor'];
            $sektorData[] = (int) $item['total'];
        }
        
        $this->view('layouts.app', [
            'title'           => 'Dashboard',
            'content'         => 'dashboard.index',
            'stats'           => $stats,
            'kegiatanTerbaru' => $kegiatanTerbaru,
            'genderData'      => $genderData,
            'sektorLabels'    => $sektorLabels,
            'sektorData'      => $sektorData,
        ]);
    }
}
