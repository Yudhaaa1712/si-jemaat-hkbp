<?php if (isset($pagination) && $pagination['last_page'] > 1): ?>
<div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-6">
    <!-- Info -->
    <p class="text-sm text-gray-500">
        Menampilkan <?= $pagination['from'] ?>-<?= $pagination['to'] ?> dari <?= formatNumber($pagination['total']) ?> data
    </p>
    
    <!-- Pagination Links -->
    <nav class="flex items-center gap-1">
        <?php 
        $currentPage = $pagination['current_page'];
        $lastPage = $pagination['last_page'];
        $baseUrl = strtok($_SERVER['REQUEST_URI'], '?');
        $queryParams = $_GET;
        
        // Build URL function
        $buildUrl = function($page) use ($baseUrl, $queryParams) {
            $queryParams['page'] = $page;
            return $baseUrl . '?' . http_build_query($queryParams);
        };
        ?>
        
        <!-- Previous -->
        <?php if ($currentPage > 1): ?>
        <a href="<?= $buildUrl($currentPage - 1) ?>" 
           class="p-2 rounded-lg hover:bg-gray-100 text-gray-600 transition-colors">
            <i data-lucide="chevron-left" class="w-5 h-5"></i>
        </a>
        <?php else: ?>
        <span class="p-2 text-gray-300 cursor-not-allowed">
            <i data-lucide="chevron-left" class="w-5 h-5"></i>
        </span>
        <?php endif; ?>
        
        <!-- Page Numbers -->
        <?php
        $start = max(1, $currentPage - 2);
        $end = min($lastPage, $currentPage + 2);
        
        if ($start > 1):
        ?>
        <a href="<?= $buildUrl(1) ?>" class="w-10 h-10 flex items-center justify-center rounded-lg text-sm font-medium hover:bg-gray-100 text-gray-600 transition-colors">1</a>
        <?php if ($start > 2): ?>
        <span class="w-10 h-10 flex items-center justify-center text-gray-400">...</span>
        <?php endif; ?>
        <?php endif; ?>
        
        <?php for ($i = $start; $i <= $end; $i++): ?>
        <a href="<?= $buildUrl($i) ?>" 
           class="w-10 h-10 flex items-center justify-center rounded-lg text-sm font-medium transition-colors <?= $i === $currentPage ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'hover:bg-gray-100 text-gray-600' ?>">
            <?= $i ?>
        </a>
        <?php endfor; ?>
        
        <?php if ($end < $lastPage): ?>
        <?php if ($end < $lastPage - 1): ?>
        <span class="w-10 h-10 flex items-center justify-center text-gray-400">...</span>
        <?php endif; ?>
        <a href="<?= $buildUrl($lastPage) ?>" class="w-10 h-10 flex items-center justify-center rounded-lg text-sm font-medium hover:bg-gray-100 text-gray-600 transition-colors"><?= $lastPage ?></a>
        <?php endif; ?>
        
        <!-- Next -->
        <?php if ($currentPage < $lastPage): ?>
        <a href="<?= $buildUrl($currentPage + 1) ?>" 
           class="p-2 rounded-lg hover:bg-gray-100 text-gray-600 transition-colors">
            <i data-lucide="chevron-right" class="w-5 h-5"></i>
        </a>
        <?php else: ?>
        <span class="p-2 text-gray-300 cursor-not-allowed">
            <i data-lucide="chevron-right" class="w-5 h-5"></i>
        </span>
        <?php endif; ?>
    </nav>
</div>
<?php endif; ?>
