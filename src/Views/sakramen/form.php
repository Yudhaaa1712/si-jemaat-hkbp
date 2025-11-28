<?php 
$isEdit = isset($sakramen) && $sakramen;
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_input']);
?>

<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="/sakramen" class="p-2 rounded-xl hover:bg-gray-100 text-gray-600">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900"><?= $isEdit ? 'Edit Sakramen' : 'Tambah Sakramen' ?></h1>
            <p class="text-gray-500 mt-1"><?= $isEdit ? 'Perbarui data sakramen' : 'Tambahkan data sakramen baru' ?></p>
        </div>
    </div>
    
    <form action="<?= $isEdit ? "/sakramen/{$sakramen['id']}" : '/sakramen' ?>" method="POST" class="space-y-6">
        <?= csrf() ?>
        <?php if ($isEdit): ?><?= method('PUT') ?><?php endif; ?>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Jemaat <span class="text-red-500">*</span>
                    </label>
                    <select name="jemaat_id" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                        <option value="">-- Pilih Jemaat --</option>
                        <?php foreach ($jemaats as $jemaat): ?>
                        <option value="<?= $jemaat['id'] ?>" <?= ($old['jemaat_id'] ?? $sakramen['jemaat_id'] ?? '') == $jemaat['id'] ? 'selected' : '' ?>>
                            <?= e($jemaat['nama_lengkap']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Jenis Sakramen <span class="text-red-500">*</span>
                    </label>
                    <select name="jenis_sakramen" id="jenisSakramen" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white" onchange="togglePasangan()">
                        <option value="Baptis" <?= ($old['jenis_sakramen'] ?? $sakramen['jenis_sakramen'] ?? '') === 'Baptis' ? 'selected' : '' ?>>Baptis</option>
                        <option value="Sidi" <?= ($old['jenis_sakramen'] ?? $sakramen['jenis_sakramen'] ?? '') === 'Sidi' ? 'selected' : '' ?>>Sidi</option>
                        <option value="Nikah" <?= ($old['jenis_sakramen'] ?? $sakramen['jenis_sakramen'] ?? '') === 'Nikah' ? 'selected' : '' ?>>Nikah</option>
                    </select>
                </div>
            </div>
            
            <!-- Pasangan (untuk nikah) -->
            <div id="pasanganField" class="<?= ($old['jenis_sakramen'] ?? $sakramen['jenis_sakramen'] ?? '') !== 'Nikah' ? 'hidden' : '' ?>">
                <label class="block text-sm font-medium text-gray-700 mb-2">Pasangan</label>
                <select name="pasangan_id" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                    <option value="">-- Pilih Pasangan --</option>
                    <?php foreach ($jemaats as $jemaat): ?>
                    <option value="<?= $jemaat['id'] ?>" <?= ($old['pasangan_id'] ?? $sakramen['pasangan_id'] ?? '') == $jemaat['id'] ? 'selected' : '' ?>>
                        <?= e($jemaat['nama_lengkap']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal" 
                           value="<?= e($old['tanggal'] ?? $sakramen['tanggal'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tempat</label>
                    <input type="text" name="tempat" 
                           value="<?= e($old['tempat'] ?? $sakramen['tempat'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Lokasi pelaksanaan">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pendeta</label>
                    <input type="text" name="pendeta" 
                           value="<?= e($old['pendeta'] ?? $sakramen['pendeta'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Nama pendeta">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No. Surat</label>
                    <input type="text" name="no_surat" 
                           value="<?= e($old['no_surat'] ?? $sakramen['no_surat'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Nomor surat keterangan">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Saksi 1</label>
                    <input type="text" name="saksi_1" 
                           value="<?= e($old['saksi_1'] ?? $sakramen['saksi_1'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Nama saksi 1">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Saksi 2</label>
                    <input type="text" name="saksi_2" 
                           value="<?= e($old['saksi_2'] ?? $sakramen['saksi_2'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Nama saksi 2">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                    <option value="Pending" <?= ($old['status'] ?? $sakramen['status'] ?? 'Pending') === 'Pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="Selesai" <?= ($old['status'] ?? $sakramen['status'] ?? '') === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                    <option value="Batal" <?= ($old['status'] ?? $sakramen['status'] ?? '') === 'Batal' ? 'selected' : '' ?>>Batal</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                <textarea name="keterangan" rows="2" 
                          class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none resize-none"
                          placeholder="Catatan tambahan..."><?= e($old['keterangan'] ?? $sakramen['keterangan'] ?? '') ?></textarea>
            </div>
        </div>
        
        <div class="flex items-center justify-end gap-3">
            <a href="/sakramen" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 font-medium">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium shadow-lg shadow-blue-500/30">
                <i data-lucide="save" class="w-4 h-4 inline mr-2"></i>
                <?= $isEdit ? 'Simpan Perubahan' : 'Simpan' ?>
            </button>
        </div>
    </form>
</div>

<script>
function togglePasangan() {
    const jenis = document.getElementById('jenisSakramen').value;
    const pasanganField = document.getElementById('pasanganField');
    
    if (jenis === 'Nikah') {
        pasanganField.classList.remove('hidden');
    } else {
        pasanganField.classList.add('hidden');
    }
}
</script>
