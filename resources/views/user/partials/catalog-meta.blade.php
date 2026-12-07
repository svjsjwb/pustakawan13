<div class="saas-meta-left">
    @if(!empty($search))
        <span>Hasil untuk pencarian "<strong>{{ $search }}</strong>" — </span>
    @endif
    <span class="desktop-catalog-copy">Menampilkan <strong id="catalogTotalCountText">{{ $books->total() }}</strong> koleksi buku</span>
    <span class="mobile-catalog-copy">Menampilkan <strong>{{ $books->total() }}</strong> buku</span>

    @php
        $activeCatName = $selectedCategory?->name ?? $mainCategory ?? '';
        $activeSubName = $selectedSubcategory?->name ?? $subCategory ?? '';
    @endphp

    @if(!empty($activeSubName))
        <span class="saas-active-filter-badge">
            <span class="check-icon">✓</span>
            <span>{{ $activeCatName ? ($activeCatName . ' • ') : '' }}{{ $activeSubName }}</span>
            <button type="button" class="btn-remove-chip" onclick="clearCategoryFilter()" title="Hapus filter subkategori">×</button>
        </span>
    @elseif(!empty($activeCatName))
        <span class="saas-active-filter-badge">
            <span class="check-icon">✓</span>
            <span>{{ $activeCatName }}</span>
            <button type="button" class="btn-remove-chip" onclick="clearCategoryFilter()" title="Hapus filter kategori">×</button>
        </span>
    @endif

    @if(!empty($status))
        <span class="saas-active-filter-badge">
            <span>Status: {{ ucfirst($status) }}</span>
            <button type="button" class="btn-remove-chip" onclick="clearStatusFilter()" title="Hapus filter status">×</button>
        </span>
    @endif
</div>

@php
    $hasAnyFilter = !empty($search) || !empty($activeCatName) || !empty($activeSubName) || !empty($status) || (!empty($activeSort) && $activeSort !== 'terbaru');
    $mobileActiveFilterCount = (int) (!empty($search)) + (int) (!empty($activeCatName)) + (int) (!empty($status)) + (int) (!empty($activeSort) && $activeSort !== 'terbaru');
    $mobileSortLabel = ['terbaru' => 'Terbaru', 'terlama' => 'Terlama', 'az' => 'Judul A-Z', 'za' => 'Judul Z-A'][$activeSort ?? 'terbaru'] ?? 'Terbaru';
@endphp

@if($hasAnyFilter)
    <div class="mobile-active-filter-summary">
        <div class="mobile-active-filter-heading">
            <span><strong>Filter aktif</strong><span class="mobile-active-filter-sort"> · Urut : {{ $mobileSortLabel }}</span></span>
            <button type="button" onclick="resetAllCatalogFilters()">Reset ( {{ $mobileActiveFilterCount }} )</button>
        </div>
        <div class="mobile-active-filter-chips">
            @if(!empty($activeSubName))
                <span class="mobile-active-filter-chip"><span class="mobile-active-filter-chip-label">{{ $activeSubName }}</span><button type="button" onclick="clearCategoryFilter()" aria-label="Hapus filter kategori">×</button></span>
            @elseif(!empty($activeCatName))
                <span class="mobile-active-filter-chip"><span class="mobile-active-filter-chip-label">{{ $activeCatName }}</span><button type="button" onclick="clearCategoryFilter()" aria-label="Hapus filter kategori">×</button></span>
            @endif
            @if(!empty($status))
                <span class="mobile-active-filter-chip"><span class="mobile-active-filter-chip-label">{{ ucfirst($status) }}</span><button type="button" onclick="clearStatusFilter()" aria-label="Hapus filter status">×</button></span>
            @endif
        </div>
    </div>
@endif

@if($hasAnyFilter)
    <button type="button" class="saas-reset-filter" onclick="resetAllCatalogFilters()" id="btnResetFilters">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
        <span>Reset Semua Filter</span>
    </button>
@endif
