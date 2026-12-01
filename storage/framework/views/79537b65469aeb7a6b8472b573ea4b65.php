
<?php if($books->isEmpty()): ?>
    <div class="eg-card eg-empty-state">
        <div class="eg-empty-icon">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
        </div>
        <h3 class="eg-empty-title">Tidak Ada Buku Ditemukan</h3>
        <p class="eg-empty-desc">
            Buku yang Anda cari tidak sesuai dengan kata kunci atau filter saat ini. Silakan coba kata kunci lain atau bersihkan filter.
        </p>
        <button type="button" class="saas-btn-primary" onclick="resetAllCatalogFilters()" style="max-width: 220px; margin: 0 auto; cursor: pointer;">
            Lihat Semua Koleksi
        </button>
    </div>
<?php else: ?>
    <div class="saas-book-grid">
        <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $isFav = in_array($book->id, $favoriteIds ?? []);
                $isAvailable = ($book->available_stock ?? 0) > 0;
                $catName = $book->category?->name ?? 'Buku Umum';
                $subCatName = $book->subcategory?->name;
                $categoryLabel = $subCatName ? "{$catName} • {$subCatName}" : $catName;
                $badgeText = $categoryLabel;
            ?>
            <div class="saas-book-card"
                 onclick="openCatalogModal(this)"
                 data-id="<?php echo e($book->id); ?>"
                 data-category-id="<?php echo e($book->category_id); ?>"
                 data-subcategory-id="<?php echo e($book->subcategory_id); ?>"
                 data-title="<?php echo e($book->title); ?>"
                 data-author="<?php echo e($book->author ?? '-'); ?>"
                 data-category="<?php echo e($catName); ?>"
                 data-main-category="<?php echo e($catName); ?>"
                 data-sub-category="<?php echo e($subCatName ?? ''); ?>"
                 data-education-level="<?php echo e($book->education_level ?? ''); ?>"
                 data-publisher="<?php echo e($book->publisher ?? '-'); ?>"
                 data-year="<?php echo e($book->publication_year ?? '-'); ?>"
                 data-isbn="<?php echo e($book->isbn ?? '-'); ?>"
                 data-ddc="<?php echo e($book->ddc ?? '-'); ?>"
                 data-rak="<?php echo e($book->rak ?? '-'); ?>"
                 data-stock="<?php echo e($book->available_stock ?? 0); ?>"
                 data-description="<?php echo e($book->description ?? 'Deskripsi buku belum tersedia.'); ?>"
                 data-cover="<?php echo e($book->cover ? asset('storage/'.$book->cover) : ''); ?>"
                 data-fav="<?php echo e($isFav ? '1' : '0'); ?>"
                 data-borrowed="<?php echo e(in_array($book->id, $borrowedBookIds ?? []) ? '1' : '0'); ?>"
                 data-reserved="<?php echo e(in_array($book->id, $reservedBookIds ?? []) ? '1' : '0'); ?>">

                
                <div class="saas-card-cover-wrapper">
                    <?php if($book->cover): ?>
                        <img src="<?php echo e(asset('storage/'.$book->cover)); ?>"
                             alt="<?php echo e($book->title); ?>"
                             class="saas-card-cover-img"
                             loading="lazy"
                             decoding="async">
                    <?php else: ?>
                        <div class="saas-card-cover-fallback">
                            <span class="fallback-letter"><?php echo e(strtoupper(substr($book->title, 0, 1))); ?></span>
                            <span class="fallback-title"><?php echo e(Str::limit($book->title, 34)); ?></span>
                        </div>
                    <?php endif; ?>

                    
                    <div class="saas-card-badges">
                        <span class="saas-card-badge">
                            <span class="saas-card-badge-track">
                                <span class="saas-card-badge-copy">
                                    <span class="saas-card-badge-copy-text"><?php echo e($categoryLabel); ?></span>
                                </span>
                                <span class="saas-card-badge-copy" aria-hidden="true">
                                    <span class="saas-card-badge-copy-text"><?php echo e($categoryLabel); ?></span>
                                </span>
                            </span>
                        </span>

                        
                        <span class="saas-stock-badge <?php echo e($isAvailable ? 'available' : 'unavailable'); ?>">
                            <?php echo e($isAvailable ? 'Tersedia' : 'Habis'); ?>

                        </span>
                    </div>

                    
                    <div class="saas-card-overlay">
                        <button type="button" class="saas-overlay-btn btn-detail" onclick="event.stopPropagation(); openCatalogModal(this.closest('.saas-book-card'))">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <span>Detail 3D</span>
                        </button>

                        <button type="button" class="saas-overlay-btn btn-reserve" onclick="event.stopPropagation(); triggerReservationModal(<?php echo e($book->id); ?>, this.closest('.saas-book-card'))">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <span>Reservasi</span>
                        </button>
                    </div>
                </div>

                
                <div class="saas-card-body">
                    <h3 class="saas-card-title" title="<?php echo e($book->title); ?>"><?php echo e($book->title); ?></h3>
                    <p class="saas-card-author"><?php echo e($book->author ?? 'Penulis Anonim'); ?></p>
                    <div class="saas-card-footer">
                        <span style="font-weight: 600; color: <?php echo e($isAvailable ? 'var(--primary)' : '#DC2626'); ?>;">
                            <?php echo e($isAvailable ? ($book->available_stock . ' eksemplar') : 'Stok Kosong'); ?>

                        </span>
                        <?php if($book->rak): ?>
                            <span class="saas-card-location">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"></path>
                                    <circle cx="12" cy="10" r="2.5"></circle>
                                </svg>
                                <?php echo e($book->rak); ?>

                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <?php if($books->hasPages()): ?>
        <div class="ucat-pagination-wrapper">
            <?php echo e($books->links('partials.user-catalog-pagination')); ?>

        </div>
    <?php endif; ?>
<?php endif; ?>
<?php /**PATH C:\laragon\pustakawan13\resources\views/user/partials/catalog-grid.blade.php ENDPATH**/ ?>