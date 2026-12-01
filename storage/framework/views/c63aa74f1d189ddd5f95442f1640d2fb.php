

<?php $__env->startSection('title', 'Beranda'); ?>
<?php $__env->startSection('content_class', 'user-home-content'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/user-home.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="user-home">

    

    <section class="user-hero motion-section">

        <div class="user-hero-content motion-fade-up">

            <span class="user-hero-label">
                PERPUSTAKAAN TIGA SERANGKAI
            </span>

            <h1>
                Temukan buku<br>
                berikutnya.
            </h1>

            <p>
                Jelajahi berbagai koleksi buku pilihan dan temukan bacaan yang sesuai dengan minat serta kebutuhan Anda.
            </p>

            <div class="user-search-wrap">
                <div class="user-search">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2">

                    <circle
                        cx="11"
                        cy="11"
                        r="8">
                    </circle>

                    <line
                        x1="21"
                        y1="21"
                        x2="16.65"
                        y2="16.65">
                    </line>

                </svg>

                    <input
                    type="text"
                    id="user-book-search"
                    placeholder="Cari judul, penulis, atau kategori..."
                    autocomplete="off">

                </div>

                <div class="user-search-results" id="user-search-results" role="listbox" aria-label="Hasil pencarian buku"></div>

            </div>

        </div>


        

        <?php if($popularBooks->isNotEmpty()): ?>
        <?php
            $heroBooks = $popularBooks->take(8);
            $totalHeroBooks = $heroBooks->count();
        ?>

        <div class="user-hero-coverflow-wrap" id="heroCoverflowWrap">
                
            <div class="hero-coverflow-badge" id="heroCoverflowBadge" aria-live="polite">
                <span class="hero-coverflow-badge-text" id="heroCoverflowBadgeText">
                    <?php echo e(strtoupper($heroBooks->first()->main_category ?? $heroBooks->first()->category->name ?? 'KOLEKSI')); ?>

                </span>
            </div>

            <div class="user-hero-coverflow" id="heroCoverflow">
                <div class="user-coverflow-stage" id="coverflowStage">
                    <?php $__currentLoopData = $heroBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $diff = $index;
                            if ($diff > $totalHeroBooks / 2) {
                                $diff -= $totalHeroBooks;
                            }
                            if ($diff < -$totalHeroBooks / 2) {
                                $diff += $totalHeroBooks;
                            }

                            $initialCardClass = match(true) {
                                $diff === 0 => 'is-active',
                                $diff === -1 => 'is-left-1',
                                $diff === 1 => 'is-right-1',
                                $diff === -2 => 'is-left-2',
                                $diff === 2 => 'is-right-2',
                                $diff < -2 => 'is-hidden-left',
                                default => 'is-hidden-right',
                            };
                            $initialAriaHidden = ($diff === 0) ? 'false' : 'true';
                        ?>
                        <div class="user-coverflow-card <?php echo e($initialCardClass); ?>"
                             data-index="<?php echo e($index); ?>"
                             data-book-id="<?php echo e($book->id); ?>"
                             role="group"
                             aria-hidden="<?php echo e($initialAriaHidden); ?>"
                             aria-label="Buku <?php echo e($book->title); ?>"
                             data-title="<?php echo e($book->title); ?>"
                             data-author="<?php echo e($book->author ?? '-'); ?>"
                             data-category="<?php echo e($book->main_category ?? $book->category->name ?? 'Koleksi'); ?>"
                             data-publisher="<?php echo e($book->publisher ?? '-'); ?>"
                             data-year="<?php echo e($book->publication_year ?? '-'); ?>"
                             data-isbn="<?php echo e($book->isbn ?? '-'); ?>"
                             data-stock="<?php echo e($book->available_stock ?? 0); ?>"
                             data-description="<?php echo e(Str::limit($book->description ?? 'Deskripsi buku belum tersedia.', 150, '...')); ?>"
                             data-cover="<?php echo e($book->cover ? asset('storage/' . $book->cover) : ''); ?>">

                            <div class="coverflow-card-inner">
                                <div class="coverflow-book" aria-hidden="true">
                                    <div class="coverflow-book-back"></div>
                                    <div class="coverflow-book-pages"></div>
                                    <div class="coverflow-book-spine"></div>

                                    <div class="coverflow-book-front">

                                        <div class="coverflow-poster">
                                            <?php if($book->cover): ?>
                                                <img src="<?php echo e(asset('storage/' . $book->cover)); ?>" alt="<?php echo e($book->title); ?>" loading="lazy" decoding="async">
                                            <?php else: ?>
                                                <div class="coverflow-fallback-cover">
                                                    <div class="fallback-spine"></div>
                                                    <div class="fallback-content">
                                                        <div class="fallback-emblem">
                                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                            <div class="coverflow-glare"></div>
                                        </div>

                                        <div class="coverflow-card-info">
                                            <h4 class="coverflow-title" title="<?php echo e($book->title); ?>"><?php echo e($book->title); ?></h4>
                                            <p class="coverflow-author"><?php echo e($book->author ?? 'Pustaka'); ?></p>
                                        </div>

                                        <div class="coverflow-reflection"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            
            <div class="user-coverflow-controls">
                <button type="button" class="coverflow-nav-btn prev" id="coverflowPrev" aria-label="Buku sebelumnya" title="Sebelumnya">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </button>
                <div class="coverflow-pagination" id="coverflowPagination" role="tablist" aria-label="Indikator halaman buku">
                    <?php for($i = 0; $i < $totalHeroBooks; $i++): ?>
                        <button type="button" class="coverflow-dot <?php echo e($i === 0 ? 'is-active' : ''); ?>" aria-label="Buku <?php echo e($i + 1); ?> dari <?php echo e($totalHeroBooks); ?>"></button>
                    <?php endfor; ?>
                </div>
                <button type="button" class="coverflow-nav-btn next" id="coverflowNext" aria-label="Buku selanjutnya" title="Selanjutnya">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </button>
            </div>
        </div>

        <?php endif; ?>

    </section>


    
    <section class="user-dashboard-widgets" style="margin: 32px 0 40px; padding: 0 24px;">

        <div style="margin-bottom: 18px;">
            <span class="user-dashboard-activity-label" style="font-size: 11px; font-weight: 700; letter-spacing: 0.1em; color: #287879; text-transform: uppercase;">Aktivitas Terbaru</span>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">

            
            <a href="<?php echo e(route('user.loans')); ?>" class="user-dashboard-stat-card" style="text-decoration: none; display: block; background: #ffffff; border: 1px solid #e2eeee; border-radius: 14px; padding: 18px 20px; box-shadow: 0 4px 14px rgba(27, 42, 58, 0.04);">
                <div>
                    <span class="user-dashboard-stat-label" style="font-size: 11.5px; font-weight: 700; color: #648282; text-transform: uppercase;">Peminjaman Aktif</span>
                </div>
                <div class="user-dashboard-stat-value" style="font-size: 28px; font-weight: 800; color: #1e3d3d; margin: 10px 0 2px;">
                    <?php echo e($activeLoansCount); ?>

                </div>
                <div class="user-dashboard-stat-description" style="font-size: 12px; color: #759292;">
                    <?php echo e($activeLoansCount > 0 ? 'Buku sedang Anda pinjam' : 'Tidak ada buku dipinjam'); ?>

                </div>
            </a>

            
            <a href="<?php echo e(route('user.reservations')); ?>" class="user-dashboard-stat-card" style="text-decoration: none; display: block; background: #ffffff; border: 1px solid #e2eeee; border-radius: 14px; padding: 18px 20px; box-shadow: 0 4px 14px rgba(27, 42, 58, 0.04);">
                <div>
                    <span class="user-dashboard-stat-label" style="font-size: 11.5px; font-weight: 700; color: #648282; text-transform: uppercase;">Reservasi Aktif</span>
                </div>
                <div class="user-dashboard-stat-value" style="font-size: 28px; font-weight: 800; color: #1e3d3d; margin: 10px 0 2px;">
                    <?php echo e($activeReservesCount); ?>

                </div>
                <div class="user-dashboard-stat-description" style="font-size: 12px; color: #759292;">
                    <?php echo e($activeReservesCount > 0 ? 'Reservasi sedang berjalan' : 'Belum ada reservasi'); ?>

                </div>
            </a>

            
            <a href="<?php echo e(route('user.history')); ?>" class="user-dashboard-stat-card" style="text-decoration: none; display: block; background: #ffffff; border: 1px solid #e2eeee; border-radius: 14px; padding: 18px 20px; box-shadow: 0 4px 14px rgba(27, 42, 58, 0.04);">
                <div>
                    <span class="user-dashboard-stat-label" style="font-size: 11.5px; font-weight: 700; color: #648282; text-transform: uppercase;">Riwayat Selesai</span>
                </div>
                <div class="user-dashboard-stat-value" style="font-size: 28px; font-weight: 800; color: #1e3d3d; margin: 10px 0 2px;">
                    <?php echo e($historyCount); ?>

                </div>
                <div class="user-dashboard-stat-description" style="font-size: 12px; color: #759292;">
                    Total buku selesai dibaca
                </div>
            </a>

            
            <div class="user-dashboard-stat-card" style="background: #ffffff; border: 1px solid #e2eeee; border-radius: 14px; padding: 18px 20px; box-shadow: 0 4px 14px rgba(27, 42, 58, 0.04); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                        <span class="user-dashboard-stat-label" style="font-size: 11px; font-weight: 700; color: #648282; text-transform: uppercase;">Status Permintaan Terakhir</span>
                        <?php if($latestRequest): ?>
                            <?php
                                $badgeBg = match($latestRequest['status_raw'] ?? '') {
                                    'menunggu'     => '#fef5e8',
                                    'dipinjam', 'disetujui' => '#e8f8f0',
                                    'ditolak'      => '#fdeeed',
                                    default        => '#f0f4f4',
                                };
                                $badgeColor = match($latestRequest['status_raw'] ?? '') {
                                    'menunggu'     => '#b86200',
                                    'dipinjam', 'disetujui' => '#0b8247',
                                    'ditolak'      => '#c22c24',
                                    default        => '#497171',
                                };
                            ?>
                            <span style="background: <?php echo e($badgeBg); ?>; color: <?php echo e($badgeColor); ?>; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 10px;">
                                <?php echo e($latestRequest['status']); ?>

                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if($latestRequest): ?>
                        <div class="user-dashboard-request-title" style="font-size: 13px; font-weight: 700; color: #1e3d3d; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; margin-top: 4px;">
                            <?php echo e($latestRequest['title']); ?>

                        </div>
                        <div class="user-dashboard-request-meta" style="font-size: 11.5px; color: #759292; margin-top: 2px;">
                            <?php echo e($latestRequest['type']); ?> • <?php echo e($latestRequest['date']?->diffForHumans()); ?>

                        </div>
                        <?php if(!empty($latestRequest['notes'])): ?>
                            <div class="user-dashboard-request-note" style="font-size: 11px; color: #c22c24; background: #fff5f5; padding: 4px 8px; border-radius: 6px; margin-top: 6px;">
                                Catatan: <?php echo e(Str::limit($latestRequest['notes'], 45)); ?>

                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="user-dashboard-request-empty" style="font-size: 13px; color: #8ba2a2; font-weight: 500; margin-top: 8px;">
                            Belum ada aktivitas permintaan.
                        </div>
                    <?php endif; ?>
                </div>

                <?php if($latestRequest && !empty($latestRequest['link'])): ?>
                    <div style="margin-top: 10px; padding-top: 8px; border-top: 1px solid #f2f6f6;">
                        <a href="<?php echo e($latestRequest['link']); ?>" class="user-request-detail-link">
                            Lihat Detail Permintaan <span aria-hidden="true">→</span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

        </div>

    </section>



    

    <section class="user-section user-popular-section">

        <div class="user-section-header motion-title">

            <div>

                <span class="user-section-kicker">
                    REKOMENDASI BUKU
                </span>

                <h2>
                    Rekomendasi Untuk Anda
                </h2>

            </div>

        </div>


        <div class="user-popular-carousel-wrap">

            <button type="button" class="popular-carousel-nav popular-carousel-prev" id="popularCarouselPrev" aria-label="Buku sebelumnya" title="Sebelumnya">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </button>

            <div class="user-book-carousel-viewport" data-book-carousel>
            <div class="user-book-row user-popular-row" data-book-carousel-track>

            <?php $__currentLoopData = $recommendations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <article
                class="user-book-card motion-book-card popular-book-card"
                style="--motion-delay: <?php echo e($loop->index * 70); ?>ms"
                data-book-card
                data-title="<?php echo e(strtolower($book->title)); ?>"
                data-author="<?php echo e(strtolower($book->author ?? '')); ?>"
                data-category="<?php echo e(strtolower($book->category->name ?? '')); ?>">

                <div class="popular-card-inner">
                    <button
                        type="button"
                        class="user-book-cover user-book-open"
                        data-id="<?php echo e($book->id); ?>"
                        data-title="<?php echo e($book->title); ?>"
                        data-author="<?php echo e($book->author ?? '-'); ?>"
                        data-category="<?php echo e($book->main_category ?? $book->category->name ?? 'Koleksi'); ?>"
                        data-publisher="<?php echo e($book->publisher ?? '-'); ?>"
                        data-year="<?php echo e($book->publication_year ?? '-'); ?>"
                        data-isbn="<?php echo e($book->isbn ?? '-'); ?>"
                        data-stock="<?php echo e($book->available_stock ?? 0); ?>"
                        data-description="<?php echo e(Str::limit($book->description ?? 'Deskripsi buku belum tersedia.', 150, '...')); ?>"
                        data-cover="<?php echo e($book->cover ? asset('storage/' . $book->cover) : ''); ?>">

                        <span class="user-cover-category">
                            <?php echo e($book->main_category ?? $book->category->name ?? 'Koleksi'); ?>

                        </span>

                        <?php if($book->cover): ?>

                        <img
                            src="<?php echo e(asset('storage/' . $book->cover)); ?>"
                            alt="<?php echo e($book->title); ?>"
                            loading="lazy"
                            decoding="async">

                        <?php else: ?>

                        <div class="user-cover-placeholder">
                            <span class="user-cover-placeholder-mark" aria-hidden="true"></span>
                            <span class="user-cover-placeholder-title"><?php echo e($book->title); ?></span>
                        </div>

                        <?php endif; ?>

                    </button>


                    <div class="user-book-info">

                        <span class="user-book-category">
                            <?php echo e($book->category->name ?? 'Koleksi'); ?>

                        </span>

                        <h3>
                            <?php echo e($book->title); ?>

                        </h3>

                        <p>
                            <?php echo e($book->author ?? 'Penulis tidak diketahui'); ?>

                        </p>

                    </div>
                </div>

            </article>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>
            </div>

            <button type="button" class="popular-carousel-nav popular-carousel-next" id="popularCarouselNext" aria-label="Buku selanjutnya" title="Selanjutnya">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </button>

        </div>

    </section>

</div>






</parameter>

<div
    id="userBookModal"
    class="user-book-modal"
    aria-hidden="true">

    <div
        class="user-book-modal-overlay"
        id="userBookModalOverlay">
    </div>


    <div class="user-book-modal-content">

        

        <div class="user-book-3d-section">

            <div class="user-book-3d-hint">
                <span aria-hidden="true">🔄</span> Drag mouse untuk memutar 360°
            </div>


            <div
                class="book-3d-stage"
                id="book3dStage">

                <div
                    class="book-3d"
                    id="book3d">

                    

                    <div
                        class="book-face book-front"
                        id="book3dFront">

                        <div
                            class="book-cover-fallback"
                            id="book3dFallback">

                            <span id="book3dFallbackTitle">
                                Buku
                            </span>

                        </div>


                        <img
                            id="book3dCover"
                            src=""
                            alt="Cover buku">

                    </div>


                    

                    <div class="book-face book-back">

                        <span id="book3dBackTitle">
                            Perpustakaan Tiga Serangkai
                        </span>

                    </div>


                    

                    <div class="book-face book-left">
                    </div>


                    

                    <div class="book-face book-right">
                    </div>


                    

                    <div class="book-face book-top">
                    </div>


                    

                    <div class="book-face book-bottom">
                    </div>

                </div>

            </div>


            <div class="book-3d-controls">
                <button
                    type="button"
                    id="book3dReset"
                    aria-label="Reset sudut 3D">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                        <path d="M3 3v5h5"></path>
                    </svg>
                    <span>Reset Sudut 3D</span>
                </button>
            </div>

        </div>


        

        <div class="user-book-detail">

            <div class="user-book-category">

                <span id="modalBookCategory">
                    KATEGORI
                </span>

            </div>


            <h2 id="modalBookTitle">
                Judul Buku
            </h2>


            <p
                class="user-book-author"
                id="modalBookAuthor">

                Penulis

            </p>


            <div class="user-book-info-grid">

                <div class="user-book-info-box">

                    <span>
                        STOK
                    </span>

                    <strong id="modalBookStock">
                        -
                    </strong>

                </div>


                <div class="user-book-info-box">

                    <span>
                        PENERBIT
                    </span>

                    <strong id="modalBookPublisher">
                        -
                    </strong>

                </div>


                <div class="user-book-info-box">

                    <span>
                        TAHUN
                    </span>

                    <strong id="modalBookYear">
                        -
                    </strong>

                </div>


                <div class="user-book-info-box">

                    <span>
                        ISBN
                    </span>

                    <strong id="modalBookIsbn">
                        -
                    </strong>

                </div>

            </div>


            <div class="user-book-synopsis">

                <span>
                    SINOPSIS
                </span>

                <p id="modalBookDescription">
                    Deskripsi buku belum tersedia.
                </p>

            </div>


            <div class="user-book-actions">

                <a
                    href="<?php echo e(route('catalog')); ?>"
                    class="user-book-catalog-btn"
                    id="userBookCatalogButton">

                    Lihat di Katalog →

                </a>

                <button type="button" class="user-book-home-btn" id="userBookHomeButton">
                    <span aria-hidden="true">←</span>
                    <span>Kembali ke Beranda</span>
                </button>

            </div>

        </div>

    </div>

</div>





<?php $__env->startPush('scripts'); ?>

<script
    src="<?php echo e(asset('js/user-home.js')); ?>">
</script>

<script
    src="<?php echo e(asset('js/userBook3d.js')); ?>">
</script>



<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\pustakawan13\resources\views/user/home.blade.php ENDPATH**/ ?>