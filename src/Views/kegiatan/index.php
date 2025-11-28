<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Kegiatan</h1>
            <p class="text-gray-500 mt-1">Kelola kegiatan gereja</p>
        </div>
        <a href="/kegiatan/create" 
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium transition-colors shadow-lg shadow-blue-500/30">
            <i data-lucide="plus" class="w-5 h-5"></i>
            Tambah Kegiatan
        </a>
    </div>
    
    <!-- Filters -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <form method="GET" class="flex flex-col lg:flex-row gap-4">
            <div class="flex-1 relative">
                <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                <input type="text" name="search" value="<?= e($filters['search'] ?? '') ?>" 
                       placeholder="Cari kegiatan..."
                       class="w-full pl-12 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
            
            <select name="status" class="px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white min-w-[160px]">
                <option value="">Semua Status</option>
                <option value="Akan Datang" <?= ($filters['status'] ?? '') === 'Akan Datang' ? 'selected' : '' ?>>Akan Datang</option>
                <option value="Berlangsung" <?= ($filters['status'] ?? '') === 'Berlangsung' ? 'selected' : '' ?>>Berlangsung</option>
                <option value="Selesai" <?= ($filters['status'] ?? '') === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                <option value="Batal" <?= ($filters['status'] ?? '') === 'Batal' ? 'selected' : '' ?>>Batal</option>
            </select>
            
            <select name="kategori_id" class="px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white min-w-[160px]">
                <option value="">Semua Kategori</option>
                <?php foreach ($kategoris as $kategori): ?>
                <option value="<?= $kategori['id'] ?>" <?= ($filters['kategori_id'] ?? '') == $kategori['id'] ? 'selected' : '' ?>>
                    <?= e($kategori['nama_kategori']) ?>
                </option>
                <?php endforeach; ?>
            </select>
            
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-900 text-white rounded-xl hover:bg-gray-800 font-medium">
                <i data-lucide="filter" class="w-4 h-4"></i>
                Filter
            </button>
        </form>
    </div>
    
    <!-- Kegiatan Cards -->
    <?php if (empty($kegiatans)): ?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center">
        <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
            <i data-lucide="calendar-x" class="w-10 h-10 text-gray-400"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum ada kegiatan</h3>
        <p class="text-gray-500 mb-6">Mulai dengan menambahkan kegiatan baru</p>
        <a href="/kegiatan/create" class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium">
            <i data-lucide="plus" class="w-5 h-5"></i>
            Tambah Kegiatan
        </a>
    </div>
    <?php else: ?>
    <div class="space-y-4">
        <?php foreach ($kegiatans as $kegiatan): ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 card-hover">
            <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                <!-- Icon & Info -->
                <div class="flex items-start gap-4 flex-1">
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center shrink-0" 
                         style="background-color: <?= e($kegiatan['warna'] ?? '#3B82F6') ?>20">
                        <i data-lucide="calendar" class="w-7 h-7" style="color: <?= e($kegiatan['warna'] ?? '#3B82F6') ?>"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900"><?= e($kegiatan['nama_kegiatan']) ?></h3>
                                <p class="text-sm text-gray-500 mt-0.5"><?= e($kegiatan['nama_kategori'] ?? 'Lainnya') ?></p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-medium <?= statusBadge($kegiatan['status']) ?> shrink-0">
                                <?= e($kegiatan['status']) ?>
                            </span>
                        </div>
                        
                        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mt-3 text-sm text-gray-600">
                            <span class="flex items-center gap-1.5">
                                <i data-lucide="calendar" class="w-4 h-4 text-gray-400"></i>
                                <?= formatDate($kegiatan['tanggal']) ?>
                            </span>
                            <span class="flex items-center gap-1.5">
                                <i data-lucide="clock" class="w-4 h-4 text-gray-400"></i>
                                <?= date('H:i', strtotime($kegiatan['waktu_mulai'])) ?>
                                <?php if ($kegiatan['waktu_selesai']): ?>
                                - <?= date('H:i', strtotime($kegiatan['waktu_selesai'])) ?>
                                <?php endif; ?>
                            </span>
                            <?php if ($kegiatan['lokasi']): ?>
                            <span class="flex items-center gap-1.5">
                                <i data-lucide="map-pin" class="w-4 h-4 text-gray-400"></i>
                                <?= e($kegiatan['lokasi']) ?>
                            </span>
                            <?php endif; ?>
                            <?php if ($kegiatan['penanggung_jawab']): ?>
                            <span class="flex items-center gap-1.5">
                                <i data-lucide="user" class="w-4 h-4 text-gray-400"></i>
                                <?= e($kegiatan['penanggung_jawab']) ?>
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Peserta & Actions -->
                <div class="flex items-center gap-4 lg:gap-6">
                    <div class="text-center px-4">
                        <p class="text-2xl font-bold text-gray-900"><?= formatNumber($kegiatan['jumlah_peserta']) ?></p>
                        <p class="text-xs text-gray-500">peserta</p>
                    </div>
                    
                    <div class="flex items-center gap-1">
                        <a href="/kegiatan/<?= $kegiatan['id'] ?>" 
                           class="px-4 py-2 border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 font-medium text-sm transition-colors">
                            Detail
                        </a>
                        <a href="/kegiatan/<?= $kegiatan['id'] ?>/edit" 
                           class="px-4 py-2 border border-blue-200 text-blue-600 rounded-xl hover:bg-blue-50 font-medium text-sm transition-colors">
                            Edit
                        </a>
                        <button onclick="confirmDelete('/kegiatan/<?= $kegiatan['id'] ?>')" 
                                class="p-2 rounded-xl hover:bg-red-50 text-red-600 transition-colors">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Pagination -->
    <?php require BASE_PATH . '/src/Views/components/pagination.php'; ?>
    <?php endif; ?>
</div>
