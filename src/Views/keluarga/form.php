<?php 
$isEdit = isset($keluarga) && $keluarga;
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_input']);
?>

<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="/keluarga" class="p-2 rounded-xl hover:bg-gray-100 text-gray-600">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900"><?= $isEdit ? 'Edit Keluarga' : 'Tambah Keluarga' ?></h1>
            <p class="text-gray-500 mt-1"><?= $isEdit ? 'Perbarui data keluarga' : 'Tambahkan data keluarga baru' ?></p>
        </div>
    </div>
    
    <form action="<?= $isEdit ? "/keluarga/{$keluarga['id']}" : '/keluarga' ?>" method="POST" class="space-y-6">
        <?= csrf() ?>
        <?php if ($isEdit): ?><?= method('PUT') ?><?php endif; ?>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Kepala Keluarga <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_kepala_keluarga" 
                       value="<?= e($old['nama_kepala_keluarga'] ?? $keluarga['nama_kepala_keluarga'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border <?= isset($errors['nama_kepala_keluarga']) ? 'border-red-500' : 'border-gray-200' ?> rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                       placeholder="Masukkan nama kepala keluarga">
                <?php if (isset($errors['nama_kepala_keluarga'])): ?>
                <p class="mt-1.5 text-sm text-red-500"><?= $errors['nama_kepala_keluarga'][0] ?></p>
                <?php endif; ?>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">No. Kartu Keluarga</label>
                <input type="text" name="no_kk" 
                       value="<?= e($old['no_kk'] ?? $keluarga['no_kk'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                       placeholder="16 digit No. KK" maxlength="16">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Sektor</label>
                <select name="sektor_id" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                    <option value="">-- Pilih Sektor --</option>
                    <?php foreach ($sektors as $sektor): ?>
                    <option value="<?= $sektor['id'] ?>" <?= ($old['sektor_id'] ?? $keluarga['sektor_id'] ?? '') == $sektor['id'] ? 'selected' : '' ?>>
                        <?= e($sektor['nama_sektor']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Alamat <span class="text-red-500">*</span>
                </label>
                <textarea name="alamat" rows="3" 
                          class="w-full px-4 py-2.5 border <?= isset($errors['alamat']) ? 'border-red-500' : 'border-gray-200' ?> rounded-xl focus:ring-2 focus:ring-blue-500 outline-none resize-none"
                          placeholder="Masukkan alamat lengkap"><?= e($old['alamat'] ?? $keluarga['alamat'] ?? '') ?></textarea>
                <?php if (isset($errors['alamat'])): ?>
                <p class="mt-1.5 text-sm text-red-500"><?= $errors['alamat'][0] ?></p>
                <?php endif; ?>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon</label>
                <input type="tel" name="no_telepon" 
                       value="<?= e($old['no_telepon'] ?? $keluarga['no_telepon'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                       placeholder="08xxxxxxxxxx">
            </div>
        </div>
        
        <div class="flex items-center justify-end gap-3">
            <a href="/keluarga" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 font-medium">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium shadow-lg shadow-blue-500/30">
                <i data-lucide="save" class="w-4 h-4 inline mr-2"></i>
                <?= $isEdit ? 'Simpan Perubahan' : 'Simpan' ?>
            </button>
        </div>
    </form>
</div>
