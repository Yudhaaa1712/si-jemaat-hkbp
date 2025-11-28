<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Laporan</h1>
        <p class="text-gray-500 mt-1">Generate dan download laporan</p>
    </div>
    
    <!-- Report Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Laporan Data Jemaat -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                    <i data-lucide="users" class="w-6 h-6 text-blue-600"></i>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">Laporan Data Jemaat</h3>
                    <p class="text-sm text-gray-500 mt-1">Laporan lengkap data anggota jemaat</p>
                </div>
            </div>
            
            <form action="/laporan/jemaat" method="GET" class="mt-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Periode</label>
                    <select name="periode" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                        <option value="bulan_ini">Bulan Ini</option>
                        <option value="3_bulan">3 Bulan Terakhir</option>
                        <option value="6_bulan">6 Bulan Terakhir</option>
                        <option value="tahun_ini">Tahun Ini</option>
                        <option value="custom">Custom</option>
                    </select>
                </div>
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 font-medium transition-colors">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    Download PDF
                </button>
            </form>
        </div>
        
        <!-- Laporan Keluarga -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center shrink-0">
                    <i data-lucide="home" class="w-6 h-6 text-green-600"></i>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">Laporan Keluarga</h3>
                    <p class="text-sm text-gray-500 mt-1">Laporan data keluarga dalam jemaat</p>
                </div>
            </div>
            
            <form action="/laporan/keluarga" method="GET" class="mt-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Periode</label>
                    <select name="periode" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                        <option value="bulan_ini">Bulan Ini</option>
                        <option value="3_bulan">3 Bulan Terakhir</option>
                        <option value="6_bulan">6 Bulan Terakhir</option>
                        <option value="tahun_ini">Tahun Ini</option>
                    </select>
                </div>
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 font-medium transition-colors">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    Download PDF
                </button>
            </form>
        </div>
        
        <!-- Laporan Sakramen -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center shrink-0">
                    <i data-lucide="heart" class="w-6 h-6 text-purple-600"></i>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">Laporan Sakramen</h3>
                    <p class="text-sm text-gray-500 mt-1">Laporan baptis, sidi, dan pernikahan</p>
                </div>
            </div>
            
            <form action="/laporan/sakramen" method="GET" class="mt-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Sakramen</label>
                    <select name="jenis" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                        <option value="">Semua</option>
                        <option value="Baptis">Baptis</option>
                        <option value="Sidi">Sidi</option>
                        <option value="Nikah">Nikah</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Periode</label>
                    <select name="periode" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                        <option value="bulan_ini">Bulan Ini</option>
                        <option value="3_bulan">3 Bulan Terakhir</option>
                        <option value="6_bulan">6 Bulan Terakhir</option>
                        <option value="tahun_ini">Tahun Ini</option>
                    </select>
                </div>
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 font-medium transition-colors">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    Download PDF
                </button>
            </form>
        </div>
        
        <!-- Laporan Kegiatan -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center shrink-0">
                    <i data-lucide="calendar" class="w-6 h-6 text-amber-600"></i>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">Laporan Kegiatan</h3>
                    <p class="text-sm text-gray-500 mt-1">Laporan kegiatan gereja</p>
                </div>
            </div>
            
            <form action="/laporan/kegiatan" method="GET" class="mt-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Periode</label>
                    <select name="periode" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                        <option value="bulan_ini">Bulan Ini</option>
                        <option value="3_bulan">3 Bulan Terakhir</option>
                        <option value="6_bulan">6 Bulan Terakhir</option>
                        <option value="tahun_ini">Tahun Ini</option>
                    </select>
                </div>
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 font-medium transition-colors">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    Download PDF
                </button>
            </form>
        </div>
    </div>
</div>
