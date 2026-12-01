<div class="saas-meta-left">
    <?php if(!empty($search)): ?>
        <span>Hasil untuk pencarian "<strong><?php echo e($search); ?></strong>" — </span>
    <?php endif; ?>
    <span>Menampilkan <strong id="catalogTotalCountText"><?php echo e($books->total()); ?></strong> koleksi buku</span>

    <?php
        $activeCatName = $selectedCategory?->name ?? $mainCategory ?? '';
        $activeSubName = $selectedSubcategory?->name ?? $subCategory ?? '';
    ?>

    <?php if(!empty($activeSubName)): ?>
        <span class="saas-active-filter-badge">
            <span class="check-icon">✓</span>
            <span><?php echo e($activeCatName ? ($activeCatName . ' • ') : ''); ?><?php echo e($activeSubName); ?></span>
            <button type="button" class="btn-remove-chip" onclick="clearCategoryFilter()" title="Hapus filter subkategori">×</button>
        </span>
    <?php elseif(!empty($activeCatName)): ?>
        <span class="saas-active-filter-badge">
            <span class="check-icon">✓</span>
            <span><?php echo e($activeCatName); ?></span>
            <button type="button" class="btn-remove-chip" onclick="clearCategoryFilter()" title="Hapus filter kategori">×</button>
        </span>
    <?php endif; ?>

    <?php if(!empty($status)): ?>
        <span class="saas-active-filter-badge">
            <span>Status: <?php echo e(ucfirst($status)); ?></span>
            <button type="button" class="btn-remove-chip" onclick="clearStatusFilter()" title="Hapus filter status">×</button>
        </span>
    <?php endif; ?>
</div>

<?php
    $hasAnyFilter = !empty($search) || !empty($activeCatName) || !empty($activeSubName) || !empty($status) || (!empty($activeSort) && $activeSort !== 'terbaru');
?>

<?php if($hasAnyFilter): ?>
    <button type="button" class="saas-reset-filter" onclick="resetAllCatalogFilters()" id="btnResetFilters">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
        <span>Reset Semua Filter</span>
    </button>
<?php endif; ?>
<?php /**PATH C:\laragon\pustakawan13\resources\views/user/partials/catalog-meta.blade.php ENDPATH**/ ?>