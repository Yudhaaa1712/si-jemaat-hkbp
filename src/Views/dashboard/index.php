<div class="space-y-6">
    <!-- Welcome Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-500 mt-1">Selamat datang di Sistem Informasi Jemaat</p>
        </div>
        <div class="text-sm text-gray-500">
            <?= formatDateIndo(date('Y-m-d'), 'l, d F Y') ?>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Total Jemaat -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 card-hover">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Jemaat</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2"><?= formatNumber($stats['total_jemaat']) ?></p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                    <i data-lucide="users" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-sm">
                <span class="inline-flex items-center gap-1 text-green-600">
                    <i data-lucide="trending-up" class="w-4 h-4"></i>
                    Aktif
                </span>
            </div>
        </div>
        
        <!-- Total Keluarga -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 card-hover">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Keluarga</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2"><?= formatNumber($stats['total_keluarga']) ?></p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
                    <i data-lucide="home" class="w-6 h-6 text-green-600"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-sm text-gray-500">
                <i data-lucide="map-pin" class="w-4 h-4"></i>
                Terdaftar
            </div>
        </div>
        
        <!-- Kegiatan Bulan Ini -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 card-hover">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Kegiatan Bulan Ini</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2"><?= formatNumber($stats['kegiatan_bulan']) ?></p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center">
                    <i data-lucide="calendar" class="w-6 h-6 text-purple-600"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-sm text-gray-500">
                <i data-lucide="calendar-days" class="w-4 h-4"></i>
                <?= date('F Y') ?>
            </div>
        </div>
        
        <!-- Sakramen Pending -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 card-hover">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Sakramen Pending</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2"><?= formatNumber($stats['sakramen_pending']) ?></p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center">
                    <i data-lucide="heart" class="w-6 h-6 text-amber-600"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-sm">
                <?php if ($stats['sakramen_pending'] > 0): ?>
                <span class="inline-flex items-center gap-1 text-amber-600">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                    Menunggu
                </span>
                <?php else: ?>
                <span class="text-gray-500">Tidak ada pending</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Charts & Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kegiatan Terbaru -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Kegiatan Terbaru</h2>
                    <a href="/kegiatan" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                        Lihat Semua
                    </a>
                </div>
            </div>
            <div class="p-6">
                <?php if (empty($kegiatanTerbaru)): ?>
                <div class="text-center py-8">
                    <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="calendar-x" class="w-8 h-8 text-gray-400"></i>
                    </div>
                    <p class="text-gray-500">Belum ada kegiatan terjadwal</p>
                </div>
                <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($kegiatanTerbaru as $kegiatan): ?>
                    <div class="flex items-start gap-4 p-4 rounded-xl bg-gray-50 hover:bg-gray-100 transition-colors">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0" style="background-color: <?= e($kegiatan['warna'] ?? '#3B82F6') ?>20">
                            <i data-lucide="calendar" class="w-5 h-5" style="color: <?= e($kegiatan['warna'] ?? '#3B82F6') ?>"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900"><?= e($kegiatan['nama_kegiatan']) ?></h3>
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-1 text-sm text-gray-500">
                                <span class="flex items-center gap-1">
                                    <i data-lucide="calendar" class="w-4 h-4"></i>
                                    <?= formatDate($kegiatan['tanggal']) ?>
                                </span>
                                <span class="flex items-center gap-1">
                                    <i data-lucide="clock" class="w-4 h-4"></i>
                                    <?= date('H:i', strtotime($kegiatan['waktu_mulai'])) ?>
                                </span>
                                <?php if ($kegiatan['lokasi']): ?>
                                <span class="flex items-center gap-1">
                                    <i data-lucide="map-pin" class="w-4 h-4"></i>
                                    <?= e($kegiatan['lokasi']) ?>
                                </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium <?= statusBadge($kegiatan['status']) ?>">
                                <?= e($kegiatan['status']) ?>
                            </span>
                            <p class="text-lg font-bold text-gray-900 mt-1"><?= formatNumber($kegiatan['jumlah_peserta']) ?></p>
                            <p class="text-xs text-gray-500">peserta</p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Grafik Kehadiran -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">Grafik Kehadiran</h2>
            </div>
            <div class="p-6">
                <canvas id="attendanceChart" height="250"></canvas>
            </div>
        </div>
    </div>
   
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Attendance Chart
    const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
    new Chart(attendanceCtx, {
        type: 'line',
        data: {
            labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
            datasets: [{
                label: 'Kehadiran',
                data: [420, 380, 450, 400],
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#3B82F6',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f3f4f6' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
    
    // Gender Chart
    const genderCtx = document.getElementById('genderChart').getContext('2d');
    new Chart(genderCtx, {
        type: 'doughnut',
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                data: [<?= $genderData['L'] ?? 0 ?>, <?= $genderData['P'] ?? 0 ?>],
                backgroundColor: ['#3B82F6', '#EC4899'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: { display: false }
            }
        }
    });
    
    // Sektor Chart
    const sektorCtx = document.getElementById('sektorChart').getContext('2d');
    new Chart(sektorCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($sektorLabels) ?>,
            datasets: [{
                label: 'Jemaat',
                data: <?= json_encode($sektorData) ?>,
                backgroundColor: '#3B82F6',
                borderRadius: 8,
                barThickness: 24
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f3f4f6' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
});
</script>
