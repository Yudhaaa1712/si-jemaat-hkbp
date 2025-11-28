<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Keluarga</h1>
            <p class="text-gray-500 mt-1">Kelola data keluarga jemaat</p>
        </div>
        <a href="/keluarga/create" 
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium shadow-lg shadow-blue-500/30">
            <i data-lucide="plus" class="w-5 h-5"></i>
            Tambah Keluarga
        </a>
    </div>
    
    <!-- Filters -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <form method="GET" class="flex flex-col lg:flex-row gap-4">
            <div class="flex-1 relative">
                <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                <input type="text" name="search" value="<?= e($filters['search'] ?? '') ?>" 
                       placeholder="Cari nama kepala keluarga atau alamat..."
                       class="w-full pl-12 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            
            <select name="sektor_id" class="px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white min-w-[160px]">
                <option value="">Semua Sektor</option>
                <?php foreach ($sektors as $sektor): ?>
                <option value="<?= $sektor['id'] ?>" <?= ($filters['sektor_id'] ?? '') == $sektor['id'] ? 'selected' : '' ?>>
                    <?= e($sektor['nama_sektor']) ?>
                </option>
                <?php endforeach; ?>
            </select>
            
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-900 text-white rounded-xl hover:bg-gray-800 font-medium">
                <i data-lucide="filter" class="w-4 h-4"></i>
                Filter
            </button>
        </form>
    </div>
    
    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <?php if (empty($keluargas)): ?>
        <div class="text-center py-16">
            <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="home" class="w-10 h-10 text-gray-400"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum ada data keluarga</h3>
            <p class="text-gray-500 mb-6">Mulai dengan menambahkan data keluarga baru</p>
            <a href="/keluarga/create" class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium">
                <i data-lucide="plus" class="w-5 h-5"></i>
                Tambah Keluarga
            </a>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">No</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Kepala Keluarga</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">No. KK</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Sektor</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Anggota</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php 
                    $no = $pagination['from'];
                    foreach ($keluargas as $keluarga): 
                    ?>
                    <tr class="table-row-hover">
                        <td class="px-6 py-4 text-sm text-gray-500"><?= $no++ ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full <?= avatarColor($keluarga['nama_kepala_keluarga']) ?> flex items-center justify-center text-white font-semibold text-sm">
                                    <?= initials($keluarga['nama_kepala_keluarga']) ?>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900"><?= e($keluarga['nama_kepala_keluarga']) ?></p>
                                    <p class="text-sm text-gray-500 truncate max-w-xs"><?= e(truncate($keluarga['alamat'], 40)) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 font-mono"><?= e($keluarga['no_kk'] ?? '-') ?></td>
                        <td class="px-6 py-4 text-sm text-gray-600"><?= e($keluarga['nama_sektor'] ?? '-') ?></td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-blue-100 text-blue-800">
                                <?= $keluarga['jumlah_anggota'] ?? 0 ?> orang
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-1">
                                <a href="/keluarga/<?= $keluarga['id'] ?>" class="p-2 rounded-lg hover:bg-gray-100 text-gray-600" title="Detail">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="/keluarga/<?= $keluarga['id'] ?>/edit" class="p-2 rounded-lg hover:bg-blue-50 text-blue-600" title="Edit">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <button onclick="confirmDelete('/keluarga/<?= $keluarga['id'] ?>')" class="p-2 rounded-lg hover:bg-red-50 text-red-600" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php require BASE_PATH . '/src/Views/components/pagination.php'; ?>
        <?php endif; ?>
    </div>
</div>
