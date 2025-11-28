<!-- Sidebar Overlay for Mobile -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 lg:hidden hidden" onclick="toggleSidebar()"></div>

<!-- Sidebar -->
<aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col">
    
    <!-- Logo -->
    <div class="h-16 flex items-center gap-3 px-5 border-b border-gray-100">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-blue-700 flex items-center justify-center shadow-lg shadow-blue-500/30">
            <i data-lucide="church" class="w-5 h-5 text-white"></i>
        </div>
        <div>
            <h1 class="font-bold text-gray-900">SI Jemaat</h1>
            <p class="text-xs text-gray-500">HKBP Pekanbaru</p>
        </div>
        <button onclick="toggleSidebar()" class="lg:hidden ml-auto p-1.5 rounded-lg hover:bg-gray-100">
            <i data-lucide="x" class="w-5 h-5 text-gray-500"></i>
        </button>
    </div>
    
    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4 px-3">
        <ul class="space-y-1">
            <li>
                <a href="/dashboard" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl <?= isActive('/dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'text-gray-600 hover:bg-gray-100' ?>">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
            </li>
            
            <li class="pt-4">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Data Master</p>
            </li>
            
            <li>
                <a href="/jemaat" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl <?= isActive('/jemaat') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'text-gray-600 hover:bg-gray-100' ?>">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    <span class="font-medium">Data Jemaat</span>
                </a>
            </li>
            
            <li>
                <a href="/keluarga" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl <?= isActive('/keluarga') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'text-gray-600 hover:bg-gray-100' ?>">
                    <i data-lucide="home" class="w-5 h-5"></i>
                    <span class="font-medium">Data Keluarga</span>
                </a>
            </li>
            
            <li class="pt-4">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Pelayanan</p>
            </li>
            
            <li>
                <a href="/sakramen" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl <?= isActive('/sakramen') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'text-gray-600 hover:bg-gray-100' ?>">
                    <i data-lucide="heart" class="w-5 h-5"></i>
                    <span class="font-medium">Sakramen</span>
                </a>
            </li>
            
            <li>
                <a href="/kegiatan" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl <?= isActive('/kegiatan') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'text-gray-600 hover:bg-gray-100' ?>">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                    <span class="font-medium">Kegiatan</span>
                </a>
            </li>
            
            <li class="pt-4">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Laporan</p>
            </li>
            
            <li>
                <a href="/laporan" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl <?= isActive('/laporan') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'text-gray-600 hover:bg-gray-100' ?>">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                    <span class="font-medium">Laporan</span>
                </a>
            </li>
            
            <li class="pt-4">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Sistem</p>
            </li>
            
            <li>
                <a href="/pengaturan" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl <?= isActive('/pengaturan') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'text-gray-600 hover:bg-gray-100' ?>">
                    <i data-lucide="settings" class="w-5 h-5"></i>
                    <span class="font-medium">Pengaturan</span>
                </a>
            </li>
        </ul>
    </nav>
    
    <!-- User Info -->
    <div class="p-3 border-t border-gray-100">
        <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50">
            <div class="w-10 h-10 rounded-full <?= avatarColor(auth()['nama'] ?? 'User') ?> flex items-center justify-center text-white font-semibold text-sm">
                <?= initials(auth()['nama'] ?? 'User') ?>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-medium text-gray-900 truncate text-sm"><?= e(auth()['nama'] ?? 'User') ?></p>
                <p class="text-xs text-gray-500 truncate"><?= e(auth()['email'] ?? '') ?></p>
            </div>
            <a href="/logout" class="p-2 rounded-lg hover:bg-gray-200 text-gray-500 transition-colors" title="Logout">
                <i data-lucide="log-out" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</aside>
