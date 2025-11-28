<header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6">
    <!-- Left: Mobile menu button & Breadcrumb -->
    <div class="flex items-center gap-4">
        <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg hover:bg-gray-100">
            <i data-lucide="menu" class="w-5 h-5 text-gray-600"></i>
        </button>
        
        <nav class="hidden sm:flex items-center gap-2 text-sm">
            <a href="/dashboard" class="text-gray-500 hover:text-gray-700">
                <i data-lucide="home" class="w-4 h-4"></i>
            </a>
            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
            <span class="text-gray-900 font-medium"><?= e($title ?? 'Dashboard') ?></span>
        </nav>
    </div>
    
    <!-- Right: Actions -->
    <div class="flex items-center gap-3">
        <!-- Search (Desktop) -->
        <div class="hidden md:flex items-center gap-2 bg-gray-100 rounded-xl px-4 py-2">
            <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
            <input type="text" placeholder="Cari..." class="bg-transparent border-0 outline-none text-sm w-48 placeholder-gray-400">
            <kbd class="hidden lg:inline-flex items-center gap-1 px-2 py-0.5 text-xs text-gray-400 bg-white rounded border border-gray-200">
                <span>⌘</span>K
            </kbd>
        </div>
        
        <!-- Notifications -->
        <button class="relative p-2 rounded-xl hover:bg-gray-100 transition-colors">
            <i data-lucide="bell" class="w-5 h-5 text-gray-600"></i>
            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
        </button>
        
        <!-- Date & Time -->
        <div class="hidden lg:flex items-center gap-2 text-sm text-gray-500">
            <i data-lucide="calendar" class="w-4 h-4"></i>
            <span id="currentDate"><?= date('d M Y') ?></span>
        </div>
    </div>
</header>
