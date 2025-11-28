<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Sakramen</h1>
            <p class="text-gray-500 mt-1">Kelola data baptis, sidi, dan pernikahan</p>
        </div>
        <a href="/sakramen/create" 
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium shadow-lg shadow-blue-500/30">
            <i data-lucide="plus" class="w-5 h-5"></i>
            Tambah Sakramen
        </a>
    </div>
    
    <!-- Filters -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <form method="GET" class="flex flex-col lg:flex-row gap-4">
            <select name="jenis" class="px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white min-w-[160px]">
                <option value="">Semua Jenis</option>
                <option value="Baptis" <?= ($filters['jenis'] ?? '') === 'Baptis' ? 'selected' : '' ?>>Baptis</option>
                <option value="Sidi" <?= ($filters['jenis'] ?? '') === 'Sidi' ? 'selected' : '' ?>>Sidi</option>
                <option value="Nikah" <?= ($filters['jenis'] ?? '') === 'Nikah' ? 'selected' : '' ?>>Nikah</option>
            </select>
            
            <select name="status" class="px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white min-w-[160px]">
                <option value="">Semua Status</option>
                <option value="Pending" <?= ($filters['status'] ?? '') === 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Selesai" <?= ($filters['status'] ?? '') === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                <option value="Batal" <?= ($filters['status'] ?? '') === 'Batal' ? 'selected' : '' ?>>Batal</option>
            </select>
            
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-900 text-white rounded-xl hover:bg-gray-800 font-medium">
                <i data-lucide="filter" class="w-4 h-4"></i>
                Filter
            </button>
        </form>
    </div>
    
    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <?php if (empty($sakramens)): ?>
        <div class="text-center py-16">
            <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="heart" class="w-10 h-10 text-gray-400"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum ada data sakramen</h3>
            <p class="text-gray-500 mb-6">Mulai dengan menambahkan data sakramen baru</p>
            <a href="/sakramen/create" class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium">
                <i data-lucide="plus" class="w-5 h-5"></i>
                Tambah Sakramen
            </a>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">No</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Nama Jemaat</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Jenis</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php 
                    $no = $pagination['from'];
                    foreach ($sakramens as $sakramen): 
                    ?>
                    <tr class="table-row-hover">
                        <td class="px-6 py-4 text-sm text-gray-500"><?= $no++ ?></td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-900"><?= e($sakramen['nama_lengkap']) ?></p>
                            <?php if ($sakramen['jenis_sakramen'] === 'Nikah' && $sakramen['nama_pasangan']): ?>
                            <p class="text-sm text-gray-500">& <?= e($sakramen['nama_pasangan']) ?></p>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium
                                <?php 
                                echo match($sakramen['jenis_sakramen']) {
                                    'Baptis' => 'bg-blue-100 text-blue-800',
                                    'Sidi' => 'bg-purple-100 text-purple-800',
                                    'Nikah' => 'bg-pink-100 text-pink-800',
                                    default => 'bg-gray-100 text-gray-800'
                                };
                                ?>">
                                <?= e($sakramen['jenis_sakramen']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600"><?= formatDate($sakramen['tanggal']) ?></td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium <?= statusBadge($sakramen['status']) ?>">
                                <?= e($sakramen['status']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-1">
                                <a href="/sakramen/<?= $sakramen['id'] ?>" class="p-2 rounded-lg hover:bg-gray-100 text-gray-600" title="Detail">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="/sakramen/<?= $sakramen['id'] ?>/edit" class="p-2 rounded-lg hover:bg-blue-50 text-blue-600" title="Edit">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <button onclick="confirmDelete('/sakramen/<?= $sakramen['id'] ?>')" class="p-2 rounded-lg hover:bg-red-50 text-red-600" title="Hapus">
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
