<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= e($title) ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; font-size: 12px; color: #333; padding: 20px; }
        
        .header { text-align: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #2563eb; }
        .header h1 { font-size: 18px; color: #1e40af; margin-bottom: 5px; }
        .header p { font-size: 14px; color: #64748b; }
        
        .meta { display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 11px; color: #64748b; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px 12px; text-align: left; border: 1px solid #e2e8f0; }
        th { background-color: #f8fafc; font-weight: 600; color: #475569; }
        tr:nth-child(even) { background-color: #f8fafc; }
        
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 10px; font-weight: 600; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-yellow { background: #fef3c7; color: #92400e; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        
        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0; text-align: center; font-size: 10px; color: #94a3b8; }
        
        .no-data { text-align: center; padding: 40px; color: #94a3b8; }
        
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>HKBP Kota Pekanbaru</h1>
        <p><?= e($title) ?></p>
    </div>
    
    <div class="meta">
        <span>Periode: <?= e($periodeLabel) ?></span>
        <span>Dicetak: <?= date('d/m/Y H:i') ?></span>
    </div>
    
    <?php if (empty($data)): ?>
    <div class="no-data">
        <p>Tidak ada data untuk periode ini</p>
    </div>
    <?php else: ?>
    
    <?php if ($type === 'jemaat'): ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>NIK</th>
                <th>L/P</th>
                <th>TTL</th>
                <th>Keluarga</th>
                <th>Sektor</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($data as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= e($row['nama_lengkap']) ?></td>
                <td><?= e($row['nik'] ?? '-') ?></td>
                <td><?= $row['jenis_kelamin'] ?></td>
                <td><?= e($row['tempat_lahir'] ?? '') ?>, <?= $row['tanggal_lahir'] ? date('d/m/Y', strtotime($row['tanggal_lahir'])) : '-' ?></td>
                <td><?= e($row['nama_kepala_keluarga'] ?? '-') ?></td>
                <td><?= e($row['nama_sektor'] ?? '-') ?></td>
                <td><span class="badge <?= $row['status_jemaat'] === 'Aktif' ? 'badge-green' : 'badge-yellow' ?>"><?= e($row['status_jemaat']) ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php elseif ($type === 'keluarga'): ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kepala Keluarga</th>
                <th>No. KK</th>
                <th>Alamat</th>
                <th>Sektor</th>
                <th>Anggota</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($data as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= e($row['nama_kepala_keluarga']) ?></td>
                <td><?= e($row['no_kk'] ?? '-') ?></td>
                <td><?= e($row['alamat']) ?></td>
                <td><?= e($row['nama_sektor'] ?? '-') ?></td>
                <td><?= $row['jumlah_anggota'] ?? 0 ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php elseif ($type === 'sakramen'): ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Jemaat</th>
                <th>Jenis</th>
                <th>Tanggal</th>
                <th>Tempat</th>
                <th>Pendeta</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($data as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= e($row['nama_lengkap']) ?></td>
                <td><span class="badge badge-blue"><?= e($row['jenis_sakramen']) ?></span></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                <td><?= e($row['tempat'] ?? '-') ?></td>
                <td><?= e($row['pendeta'] ?? '-') ?></td>
                <td><span class="badge <?= $row['status'] === 'Selesai' ? 'badge-green' : ($row['status'] === 'Pending' ? 'badge-yellow' : 'badge-red') ?>"><?= e($row['status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php elseif ($type === 'kegiatan'): ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kegiatan</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Lokasi</th>
                <th>Peserta</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($data as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= e($row['nama_kegiatan']) ?></td>
                <td><?= e($row['nama_kategori'] ?? '-') ?></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                <td><?= date('H:i', strtotime($row['waktu_mulai'])) ?></td>
                <td><?= e($row['lokasi'] ?? '-') ?></td>
                <td><?= $row['jumlah_peserta'] ?></td>
                <td><span class="badge <?= $row['status'] === 'Selesai' ? 'badge-green' : ($row['status'] === 'Akan Datang' ? 'badge-blue' : 'badge-yellow') ?>"><?= e($row['status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
    
    <div class="footer">
        <p>Total Data: <?= count($data) ?> | SI Jemaat HKBP Pekanbaru</p>
    </div>
    
    <?php endif; ?>
    
    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
            Cetak / Download PDF
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #64748b; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; margin-left: 10px;">
            Tutup
        </button>
    </div>
</body>
</html>
