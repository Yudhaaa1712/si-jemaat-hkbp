<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="/jemaat" class="p-2 rounded-xl hover:bg-gray-100 text-gray-600 transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Detail Jemaat</h1>
                <p class="text-gray-500 mt-1">Informasi lengkap data jemaat</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="/jemaat/<?= $jemaat['id'] ?>/edit" 
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium transition-colors">
                <i data-lucide="pencil" class="w-4 h-4"></i>
                Edit
            </a>
        </div>
    </div>
    
    <!-- Profile Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="h-32 bg-gradient-to-r from-blue-600 to-blue-700"></div>
        <div class="px-6 pb-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-end gap-4 -mt-12">
                <?php if ($jemaat['foto']): ?>
                <img src="/uploads/<?= e($jemaat['foto']) ?>" alt="" 
                     class="w-24 h-24 rounded-2xl object-cover border-4 border-white shadow-lg">
                <?php else: ?>
                <div class="w-24 h-24 rounded-2xl <?= avatarColor($jemaat['nama_lengkap']) ?> flex items-center justify-center text-white font-bold text-2xl border-4 border-white shadow-lg">
                    <?= initials($jemaat['nama_lengkap']) ?>
                </div>
                <?php endif; ?>
                
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-gray-900"><?= e($jemaat['nama_lengkap']) ?></h2>
                    <div class="flex flex-wrap items-center gap-3 mt-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-medium <?= statusBadge($jemaat['status_jemaat']) ?>">
                            <?= e($jemaat['status_jemaat']) ?>
                        </span>
                        <?php if ($jemaat['nama_sektor']): ?>
                        <span class="text-gray-500 text-sm flex items-center gap-1">
                            <i data-lucide="map-pin" class="w-4 h-4"></i>
                            <?= e($jemaat['nama_sektor']) ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Info Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Data Pribadi -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <i data-lucide="user" class="w-5 h-5 text-blue-600"></i>
                Data Pribadi
            </h3>
            <div class="space-y-4">
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500">NIK</span>
                    <span class="font-medium text-gray-900 font-mono"><?= e($jemaat['nik'] ?? '-') ?></span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500">Jenis Kelamin</span>
                    <span class="font-medium text-gray-900"><?= $jemaat['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500">Tempat, Tanggal Lahir</span>
                    <span class="font-medium text-gray-900">
                        <?= e($jemaat['tempat_lahir'] ?? '-') ?>, <?= formatDate($jemaat['tanggal_lahir']) ?>
                    </span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500">Usia</span>
                    <span class="font-medium text-gray-900"><?= calculateAge($jemaat['tanggal_lahir']) ?> tahun</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500">Golongan Darah</span>
                    <span class="font-medium text-gray-900"><?= e($jemaat['golongan_darah'] ?? '-') ?></span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500">Status Pernikahan</span>
                    <span class="font-medium text-gray-900"><?= e($jemaat['status_pernikahan'] ?? '-') ?></span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500">Pekerjaan</span>
                    <span class="font-medium text-gray-900"><?= e($jemaat['pekerjaan'] ?? '-') ?></span>
                </div>
                <div class="flex justify-between py-2">
                    <span class="text-gray-500">Pendidikan</span>
                    <span class="font-medium text-gray-900"><?= e($jemaat['pendidikan'] ?? '-') ?></span>
                </div>
            </div>
        </div>
        
        <!-- Kontak & Keluarga -->
        <div class="space-y-6">
            <!-- Kontak -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i data-lucide="phone" class="w-5 h-5 text-blue-600"></i>
                    Informasi Kontak
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
                            <i data-lucide="phone" class="w-5 h-5 text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">No. Telepon</p>
                            <p class="font-medium text-gray-900"><?= e($jemaat['no_telepon'] ?? '-') ?></p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center">
                            <i data-lucide="mail" class="w-5 h-5 text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Email</p>
                            <p class="font-medium text-gray-900"><?= e($jemaat['email'] ?? '-') ?></p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center shrink-0">
                            <i data-lucide="map-pin" class="w-5 h-5 text-purple-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Alamat</p>
                            <p class="font-medium text-gray-900"><?= e($jemaat['alamat'] ?? '-') ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Keluarga -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i data-lucide="home" class="w-5 h-5 text-blue-600"></i>
                    Keluarga
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Kepala Keluarga</span>
                        <span class="font-medium text-gray-900"><?= e($jemaat['nama_kepala_keluarga'] ?? '-') ?></span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Hubungan</span>
                        <span class="font-medium text-gray-900"><?= e($jemaat['hubungan_keluarga'] ?? '-') ?></span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-gray-500">No. KK</span>
                        <span class="font-medium text-gray-900 font-mono"><?= e($jemaat['no_kk'] ?? '-') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Status Sakramen -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i data-lucide="heart" class="w-5 h-5 text-blue-600"></i>
            Status Sakramen
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Baptis -->
            <div class="p-4 rounded-xl <?= $jemaat['status_baptis'] ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200' ?> border">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full <?= $jemaat['status_baptis'] ? 'bg-green-100' : 'bg-gray-200' ?> flex items-center justify-center">
                        <i data-lucide="<?= $jemaat['status_baptis'] ? 'check' : 'x' ?>" 
                           class="w-5 h-5 <?= $jemaat['status_baptis'] ? 'text-green-600' : 'text-gray-500' ?>"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Baptis</p>
                        <p class="text-sm <?= $jemaat['status_baptis'] ? 'text-green-600' : 'text-gray-500' ?>">
                            <?= $jemaat['status_baptis'] ? formatDate($jemaat['tanggal_baptis']) : 'Belum' ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Sidi -->
            <div class="p-4 rounded-xl <?= $jemaat['status_sidi'] ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200' ?> border">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full <?= $jemaat['status_sidi'] ? 'bg-green-100' : 'bg-gray-200' ?> flex items-center justify-center">
                        <i data-lucide="<?= $jemaat['status_sidi'] ? 'check' : 'x' ?>" 
                           class="w-5 h-5 <?= $jemaat['status_sidi'] ? 'text-green-600' : 'text-gray-500' ?>"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Sidi</p>
                        <p class="text-sm <?= $jemaat['status_sidi'] ? 'text-green-600' : 'text-gray-500' ?>">
                            <?= $jemaat['status_sidi'] ? formatDate($jemaat['tanggal_sidi']) : 'Belum' ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Menikah Gereja -->
            <div class="p-4 rounded-xl <?= $jemaat['status_menikah_gereja'] ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200' ?> border">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full <?= $jemaat['status_menikah_gereja'] ? 'bg-green-100' : 'bg-gray-200' ?> flex items-center justify-center">
                        <i data-lucide="<?= $jemaat['status_menikah_gereja'] ? 'check' : 'x' ?>" 
                           class="w-5 h-5 <?= $jemaat['status_menikah_gereja'] ? 'text-green-600' : 'text-gray-500' ?>"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Menikah di Gereja</p>
                        <p class="text-sm <?= $jemaat['status_menikah_gereja'] ? 'text-green-600' : 'text-gray-500' ?>">
                            <?= $jemaat['status_menikah_gereja'] ? formatDate($jemaat['tanggal_menikah_gereja']) : 'Belum' ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php if ($jemaat['keterangan']): ?>
    <!-- Keterangan -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i data-lucide="file-text" class="w-5 h-5 text-blue-600"></i>
            Keterangan
        </h3>
        <p class="text-gray-700 leading-relaxed"><?= nl2br(e($jemaat['keterangan'])) ?></p>
    </div>
    <?php endif; ?>
</div>
