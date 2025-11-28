<?php 
$isEdit = isset($kegiatan) && $kegiatan;
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_input']);
?>

<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="/kegiatan" class="p-2 rounded-xl hover:bg-gray-100 text-gray-600 transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900"><?= $isEdit ? 'Edit Kegiatan' : 'Tambah Kegiatan' ?></h1>
            <p class="text-gray-500 mt-1"><?= $isEdit ? 'Perbarui data kegiatan' : 'Tambahkan kegiatan baru' ?></p>
        </div>
    </div>
    
    <!-- Form -->
    <form action="<?= $isEdit ? "/kegiatan/{$kegiatan['id']}" : '/kegiatan' ?>" method="POST" class="space-y-6">
        <?= csrf() ?>
        <?php if ($isEdit): ?><?= method('PUT') ?><?php endif; ?>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-6">
            <!-- Nama Kegiatan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Kegiatan <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_kegiatan" 
                       value="<?= e($old['nama_kegiatan'] ?? $kegiatan['nama_kegiatan'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border <?= isset($errors['nama_kegiatan']) ? 'border-red-500' : 'border-gray-200' ?> rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                       placeholder="Masukkan nama kegiatan">
                <?php if (isset($errors['nama_kegiatan'])): ?>
                <p class="mt-1.5 text-sm text-red-500"><?= $errors['nama_kegiatan'][0] ?></p>
                <?php endif; ?>
            </div>
            
            <!-- Kategori -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                <select name="kategori_id" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($kategoris as $kategori): ?>
                    <option value="<?= $kategori['id'] ?>" <?= ($old['kategori_id'] ?? $kegiatan['kategori_id'] ?? '') == $kategori['id'] ? 'selected' : '' ?>>
                        <?= e($kategori['nama_kategori']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="3" 
                          class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none resize-none"
                          placeholder="Deskripsi kegiatan..."><?= e($old['deskripsi'] ?? $kegiatan['deskripsi'] ?? '') ?></textarea>
            </div>
            
            <!-- Tanggal & Waktu -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal" 
                           value="<?= e($old['tanggal'] ?? $kegiatan['tanggal'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Waktu Mulai <span class="text-red-500">*</span>
                    </label>
                    <input type="time" name="waktu_mulai" 
                           value="<?= e($old['waktu_mulai'] ?? ($kegiatan['waktu_mulai'] ?? '')) ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Waktu Selesai</label>
                    <input type="time" name="waktu_selesai" 
                           value="<?= e($old['waktu_selesai'] ?? ($kegiatan['waktu_selesai'] ?? '')) ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>
            
            <!-- Lokasi & PJ -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi</label>
                    <input type="text" name="lokasi" 
                           value="<?= e($old['lokasi'] ?? $kegiatan['lokasi'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Lokasi kegiatan">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Penanggung Jawab</label>
                    <input type="text" name="penanggung_jawab" 
                           value="<?= e($old['penanggung_jawab'] ?? $kegiatan['penanggung_jawab'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Nama penanggung jawab">
                </div>
            </div>
            
            <!-- Status & Jumlah Peserta -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                        <option value="Akan Datang" <?= ($old['status'] ?? $kegiatan['status'] ?? 'Akan Datang') === 'Akan Datang' ? 'selected' : '' ?>>Akan Datang</option>
                        <option value="Berlangsung" <?= ($old['status'] ?? $kegiatan['status'] ?? '') === 'Berlangsung' ? 'selected' : '' ?>>Berlangsung</option>
                        <option value="Selesai" <?= ($old['status'] ?? $kegiatan['status'] ?? '') === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                        <option value="Batal" <?= ($old['status'] ?? $kegiatan['status'] ?? '') === 'Batal' ? 'selected' : '' ?>>Batal</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Peserta</label>
                    <input type="number" name="jumlah_peserta" min="0"
                           value="<?= e($old['jumlah_peserta'] ?? $kegiatan['jumlah_peserta'] ?? 0) ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>
            
            <!-- Catatan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                <textarea name="catatan" rows="2" 
                          class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none resize-none"
                          placeholder="Catatan tambahan..."><?= e($old['catatan'] ?? $kegiatan['catatan'] ?? '') ?></textarea>
            </div>
        </div>
        
        <!-- Submit -->
        <div class="flex items-center justify-end gap-3">
            <a href="/kegiatan" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 font-medium">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium shadow-lg shadow-blue-500/30">
                <i data-lucide="save" class="w-4 h-4 inline mr-2"></i>
                <?= $isEdit ? 'Simpan Perubahan' : 'Simpan' ?>
            </button>
        </div>
    </form>
</div>
