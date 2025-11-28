<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Jemaat</h1>
            <p class="text-gray-500 mt-1">Kelola data anggota jemaat</p>
        </div>
        <a href="/jemaat/create" 
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium transition-colors shadow-lg shadow-blue-500/30">
            <i data-lucide="plus" class="w-5 h-5"></i>
            Tambah Jemaat
        </a>
    </div>
    
    <!-- Filters -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <form method="GET" class="flex flex-col lg:flex-row gap-4">
            <!-- Search -->
            <div class="flex-1">
                <div class="relative">
                    <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                    <input type="text" name="search" value="<?= e($filters['search'] ?? '') ?>" 
                           placeholder="Cari nama, NIK, atau nomor telepon..."
                           class="w-full pl-12 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
            </div>
            
            <!-- Status Filter -->
            <select name="status" 
                    class="px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white min-w-[160px]">
                <option value="">Semua Status</option>
                <option value="Aktif" <?= ($filters['status'] ?? '') === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="Tidak Aktif" <?= ($filters['status'] ?? '') === 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                <option value="Pindah" <?= ($filters['status'] ?? '') === 'Pindah' ? 'selected' : '' ?>>Pindah</option>
                <option value="Meninggal" <?= ($filters['status'] ?? '') === 'Meninggal' ? 'selected' : '' ?>>Meninggal</option>
            </select>
            
            <!-- Sektor Filter -->
            <select name="sektor_id" 
                    class="px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white min-w-[160px]">
                <option value="">Semua Sektor</option>
                <?php foreach ($sektors as $sektor): ?>
                <option value="<?= $sektor['id'] ?>" <?= ($filters['sektor_id'] ?? '') == $sektor['id'] ? 'selected' : '' ?>>
                    <?= e($sektor['nama_sektor']) ?>
                </option>
                <?php endforeach; ?>
            </select>
            
            <!-- Filter Button -->
            <button type="submit" 
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-900 text-white rounded-xl hover:bg-gray-800 font-medium transition-colors">
                <i data-lucide="filter" class="w-4 h-4"></i>
                Filter
            </button>
            
            <?php if (!empty($filters['search']) || !empty($filters['status']) || !empty($filters['sektor_id'])): ?>
            <a href="/jemaat" class="inline-flex items-center gap-2 px-5 py-2.5 border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 font-medium transition-colors">
                <i data-lucide="x" class="w-4 h-4"></i>
                Reset
            </a>
            <?php endif; ?>
        </form>
    </div>
    
    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <?php if (empty($jemaats)): ?>
        <div class="text-center py-16">
            <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="users" class="w-10 h-10 text-gray-400"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum ada data jemaat</h3>
            <p class="text-gray-500 mb-6">Mulai dengan menambahkan data jemaat baru</p>
            <a href="/jemaat/create" class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium transition-colors">
                <i data-lucide="plus" class="w-5 h-5"></i>
                Tambah Jemaat
            </a>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">NIK</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jenis Kelamin</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Keluarga</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php 
                    $no = $pagination['from'];
                    foreach ($jemaats as $jemaat): 
                    ?>
                    <tr class="table-row-hover transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-500"><?= $no++ ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <?php if ($jemaat['foto']): ?>
                                <img src="/uploads/<?= e($jemaat['foto']) ?>" alt="" class="w-10 h-10 rounded-full object-cover">
                                <?php else: ?>
                                <div class="w-10 h-10 rounded-full <?= avatarColor($jemaat['nama_lengkap']) ?> flex items-center justify-center text-white font-semibold text-sm">
                                    <?= initials($jemaat['nama_lengkap']) ?>
                                </div>
                                <?php endif; ?>
                                <div>
                                    <p class="font-medium text-gray-900"><?= e($jemaat['nama_lengkap']) ?></p>
                                    <?php if ($jemaat['no_telepon']): ?>
                                    <p class="text-sm text-gray-500"><?= e($jemaat['no_telepon']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 font-mono"><?= e($jemaat['nik'] ?? '-') ?></td>
                        <td class="px-6 py-4 text-sm text-gray-600"><?= $jemaat['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                        <td class="px-6 py-4 text-sm text-gray-600"><?= e($jemaat['nama_kepala_keluarga'] ?? '-') ?></td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium <?= statusBadge($jemaat['status_jemaat']) ?>">
                                <?= e($jemaat['status_jemaat']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-1">
                                <a href="/jemaat/<?= $jemaat['id'] ?>" 
                                   class="p-2 rounded-lg hover:bg-gray-100 text-gray-600 transition-colors" title="Lihat Detail">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="/jemaat/<?= $jemaat['id'] ?>/edit" 
                                   class="p-2 rounded-lg hover:bg-blue-50 text-blue-600 transition-colors" title="Edit">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <button onclick="confirmDelete('/jemaat/<?= $jemaat['id'] ?>')" 
                                        class="p-2 rounded-lg hover:bg-red-50 text-red-600 transition-colors" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php require BASE_PATH . '/src/Views/components/pagination.php'; ?>
        <?php endif; ?>
    </div>
</div>
