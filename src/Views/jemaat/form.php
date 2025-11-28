<?php 
$isEdit = isset($jemaat) && $jemaat;
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_input']);
?>

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="/jemaat" class="p-2 rounded-xl hover:bg-gray-100 text-gray-600 transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900"><?= $isEdit ? 'Edit Jemaat' : 'Tambah Jemaat' ?></h1>
            <p class="text-gray-500 mt-1"><?= $isEdit ? 'Perbarui data jemaat' : 'Tambahkan data jemaat baru' ?></p>
        </div>
    </div>
    
    <!-- Form -->
    <form action="<?= $isEdit ? "/jemaat/{$jemaat['id']}" : '/jemaat' ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
        <?= csrf() ?>
        <?php if ($isEdit): ?>
        <?= method('PUT') ?>
        <?php endif; ?>
        
        <!-- Data Pribadi -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center gap-2">
                <i data-lucide="user" class="w-5 h-5 text-blue-600"></i>
                Data Pribadi
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Lengkap -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama_lengkap" 
                           value="<?= e($old['nama_lengkap'] ?? $jemaat['nama_lengkap'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border <?= isset($errors['nama_lengkap']) ? 'border-red-500' : 'border-gray-200' ?> rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                           placeholder="Masukkan nama lengkap">
                    <?php if (isset($errors['nama_lengkap'])): ?>
                    <p class="mt-1.5 text-sm text-red-500"><?= $errors['nama_lengkap'][0] ?></p>
                    <?php endif; ?>
                </div>
                
                <!-- NIK -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">NIK</label>
                    <input type="text" name="nik" 
                           value="<?= e($old['nik'] ?? $jemaat['nik'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                           placeholder="16 digit NIK" maxlength="16">
                </div>
                
                <!-- Jenis Kelamin -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Jenis Kelamin <span class="text-red-500">*</span>
                    </label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="jenis_kelamin" value="L" 
                                   <?= ($old['jenis_kelamin'] ?? $jemaat['jenis_kelamin'] ?? '') === 'L' ? 'checked' : '' ?>
                                   class="w-4 h-4 text-blue-600 focus:ring-blue-500">
                            <span class="text-gray-700">Laki-laki</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="jenis_kelamin" value="P"
                                   <?= ($old['jenis_kelamin'] ?? $jemaat['jenis_kelamin'] ?? '') === 'P' ? 'checked' : '' ?>
                                   class="w-4 h-4 text-blue-600 focus:ring-blue-500">
                            <span class="text-gray-700">Perempuan</span>
                        </label>
                    </div>
                </div>
                
                <!-- Tempat Lahir -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" 
                           value="<?= e($old['tempat_lahir'] ?? $jemaat['tempat_lahir'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                           placeholder="Masukkan tempat lahir">
                </div>
                
                <!-- Tanggal Lahir -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" 
                           value="<?= e($old['tanggal_lahir'] ?? $jemaat['tanggal_lahir'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                
                <!-- Golongan Darah -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Golongan Darah</label>
                    <select name="golongan_darah" 
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                        <option value="-" <?= ($old['golongan_darah'] ?? $jemaat['golongan_darah'] ?? '-') === '-' ? 'selected' : '' ?>>-</option>
                        <option value="A" <?= ($old['golongan_darah'] ?? $jemaat['golongan_darah'] ?? '') === 'A' ? 'selected' : '' ?>>A</option>
                        <option value="B" <?= ($old['golongan_darah'] ?? $jemaat['golongan_darah'] ?? '') === 'B' ? 'selected' : '' ?>>B</option>
                        <option value="AB" <?= ($old['golongan_darah'] ?? $jemaat['golongan_darah'] ?? '') === 'AB' ? 'selected' : '' ?>>AB</option>
                        <option value="O" <?= ($old['golongan_darah'] ?? $jemaat['golongan_darah'] ?? '') === 'O' ? 'selected' : '' ?>>O</option>
                    </select>
                </div>
                
                <!-- Status Pernikahan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Pernikahan</label>
                    <select name="status_pernikahan" 
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                        <option value="Belum Menikah" <?= ($old['status_pernikahan'] ?? $jemaat['status_pernikahan'] ?? '') === 'Belum Menikah' ? 'selected' : '' ?>>Belum Menikah</option>
                        <option value="Menikah" <?= ($old['status_pernikahan'] ?? $jemaat['status_pernikahan'] ?? '') === 'Menikah' ? 'selected' : '' ?>>Menikah</option>
                        <option value="Janda" <?= ($old['status_pernikahan'] ?? $jemaat['status_pernikahan'] ?? '') === 'Janda' ? 'selected' : '' ?>>Janda</option>
                        <option value="Duda" <?= ($old['status_pernikahan'] ?? $jemaat['status_pernikahan'] ?? '') === 'Duda' ? 'selected' : '' ?>>Duda</option>
                    </select>
                </div>
                
                <!-- Pekerjaan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pekerjaan</label>
                    <input type="text" name="pekerjaan" 
                           value="<?= e($old['pekerjaan'] ?? $jemaat['pekerjaan'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                           placeholder="Masukkan pekerjaan">
                </div>
                
                <!-- Pendidikan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pendidikan</label>
                    <input type="text" name="pendidikan" 
                           value="<?= e($old['pendidikan'] ?? $jemaat['pendidikan'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                           placeholder="Masukkan pendidikan terakhir">
                </div>
            </div>
        </div>
        
        <!-- Kontak -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center gap-2">
                <i data-lucide="phone" class="w-5 h-5 text-blue-600"></i>
                Informasi Kontak
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- No Telepon -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon</label>
                    <input type="tel" name="no_telepon" 
                           value="<?= e($old['no_telepon'] ?? $jemaat['no_telepon'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                           placeholder="08xxxxxxxxxx">
                </div>
                
                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" 
                           value="<?= e($old['email'] ?? $jemaat['email'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                           placeholder="email@example.com">
                </div>
                
                <!-- Alamat -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                    <textarea name="alamat" rows="3"
                              class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all resize-none"
                              placeholder="Masukkan alamat lengkap"><?= e($old['alamat'] ?? $jemaat['alamat'] ?? '') ?></textarea>
                </div>
            </div>
        </div>
        
        <!-- Keluarga & Keanggotaan -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center gap-2">
                <i data-lucide="home" class="w-5 h-5 text-blue-600"></i>
                Keluarga & Keanggotaan
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Keluarga -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keluarga</label>
                    <select name="keluarga_id" 
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                        <option value="">-- Pilih Keluarga --</option>
                        <?php foreach ($keluargas as $keluarga): ?>
                        <option value="<?= $keluarga['id'] ?>" 
                                <?= ($old['keluarga_id'] ?? $jemaat['keluarga_id'] ?? '') == $keluarga['id'] ? 'selected' : '' ?>>
                            <?= e($keluarga['nama_kepala_keluarga']) ?> (<?= e($keluarga['no_kk'] ?? '-') ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Hubungan Keluarga -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hubungan dalam Keluarga</label>
                    <select name="hubungan_keluarga" 
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                        <option value="Kepala Keluarga" <?= ($old['hubungan_keluarga'] ?? $jemaat['hubungan_keluarga'] ?? '') === 'Kepala Keluarga' ? 'selected' : '' ?>>Kepala Keluarga</option>
                        <option value="Istri" <?= ($old['hubungan_keluarga'] ?? $jemaat['hubungan_keluarga'] ?? '') === 'Istri' ? 'selected' : '' ?>>Istri</option>
                        <option value="Anak" <?= ($old['hubungan_keluarga'] ?? $jemaat['hubungan_keluarga'] ?? '') === 'Anak' ? 'selected' : '' ?>>Anak</option>
                        <option value="Orang Tua" <?= ($old['hubungan_keluarga'] ?? $jemaat['hubungan_keluarga'] ?? '') === 'Orang Tua' ? 'selected' : '' ?>>Orang Tua</option>
                        <option value="Lainnya" <?= ($old['hubungan_keluarga'] ?? $jemaat['hubungan_keluarga'] ?? '') === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                    </select>
                </div>
                
                <!-- Status Jemaat -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Jemaat</label>
                    <select name="status_jemaat" 
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                        <option value="Aktif" <?= ($old['status_jemaat'] ?? $jemaat['status_jemaat'] ?? 'Aktif') === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="Tidak Aktif" <?= ($old['status_jemaat'] ?? $jemaat['status_jemaat'] ?? '') === 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                        <option value="Pindah" <?= ($old['status_jemaat'] ?? $jemaat['status_jemaat'] ?? '') === 'Pindah' ? 'selected' : '' ?>>Pindah</option>
                        <option value="Meninggal" <?= ($old['status_jemaat'] ?? $jemaat['status_jemaat'] ?? '') === 'Meninggal' ? 'selected' : '' ?>>Meninggal</option>
                    </select>
                </div>
                
                <!-- Tanggal Bergabung -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Bergabung</label>
                    <input type="date" name="tanggal_bergabung" 
                           value="<?= e($old['tanggal_bergabung'] ?? $jemaat['tanggal_bergabung'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
            </div>
        </div>
        
        <!-- Status Sakramen -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center gap-2">
                <i data-lucide="heart" class="w-5 h-5 text-blue-600"></i>
                Status Sakramen
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Baptis -->
                <div class="p-4 rounded-xl border border-gray-200 hover:border-blue-200 transition-colors">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="status_baptis" value="1"
                               <?= ($old['status_baptis'] ?? $jemaat['status_baptis'] ?? 0) ? 'checked' : '' ?>
                               class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500">
                        <span class="font-medium text-gray-900">Sudah Baptis</span>
                    </label>
                    <input type="date" name="tanggal_baptis" 
                           value="<?= e($old['tanggal_baptis'] ?? $jemaat['tanggal_baptis'] ?? '') ?>"
                           class="mt-3 w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm"
                           placeholder="Tanggal Baptis">
                </div>
                
                <!-- Sidi -->
                <div class="p-4 rounded-xl border border-gray-200 hover:border-blue-200 transition-colors">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="status_sidi" value="1"
                               <?= ($old['status_sidi'] ?? $jemaat['status_sidi'] ?? 0) ? 'checked' : '' ?>
                               class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500">
                        <span class="font-medium text-gray-900">Sudah Sidi</span>
                    </label>
                    <input type="date" name="tanggal_sidi" 
                           value="<?= e($old['tanggal_sidi'] ?? $jemaat['tanggal_sidi'] ?? '') ?>"
                           class="mt-3 w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm"
                           placeholder="Tanggal Sidi">
                </div>
                
                <!-- Menikah Gereja -->
                <div class="p-4 rounded-xl border border-gray-200 hover:border-blue-200 transition-colors">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="status_menikah_gereja" value="1"
                               <?= ($old['status_menikah_gereja'] ?? $jemaat['status_menikah_gereja'] ?? 0) ? 'checked' : '' ?>
                               class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500">
                        <span class="font-medium text-gray-900">Menikah di Gereja</span>
                    </label>
                    <input type="date" name="tanggal_menikah_gereja" 
                           value="<?= e($old['tanggal_menikah_gereja'] ?? $jemaat['tanggal_menikah_gereja'] ?? '') ?>"
                           class="mt-3 w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm"
                           placeholder="Tanggal Menikah">
                </div>
            </div>
        </div>
        
        <!-- Foto & Keterangan -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center gap-2">
                <i data-lucide="image" class="w-5 h-5 text-blue-600"></i>
                Foto & Keterangan
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Foto -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto</label>
                    <div class="flex items-center gap-4">
                        <?php if ($isEdit && $jemaat['foto']): ?>
                        <img src="/uploads/<?= e($jemaat['foto']) ?>" alt="" class="w-20 h-20 rounded-xl object-cover">
                        <?php endif; ?>
                        <div class="flex-1">
                            <input type="file" name="foto" accept="image/*"
                                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <p class="mt-1.5 text-xs text-gray-500">Format: JPG, PNG, GIF. Maks: 2MB</p>
                        </div>
                    </div>
                </div>
                
                <!-- Keterangan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="3"
                              class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all resize-none"
                              placeholder="Catatan tambahan..."><?= e($old['keterangan'] ?? $jemaat['keterangan'] ?? '') ?></textarea>
                </div>
            </div>
        </div>
        
        <!-- Submit Buttons -->
        <div class="flex items-center justify-end gap-3">
            <a href="/jemaat" 
               class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 font-medium transition-colors">
                Batal
            </a>
            <button type="submit" 
                    class="px-6 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium transition-colors shadow-lg shadow-blue-500/30">
                <i data-lucide="save" class="w-4 h-4 inline mr-2"></i>
                <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data' ?>
            </button>
        </div>
    </form>
</div>
