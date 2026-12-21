<header class="eg-navbar">
    <div class="eg-navbar-inner">
        {{-- Brand Logo Left --}}
        <a href="{{ route('user.dashboard') }}" class="eg-brand">
            <img src="{{ asset('images/logo-ts-white.png') }}" alt="Logo Tiga Serangkai" class="eg-brand-badge">
            <div class="eg-brand-text">
                <span class="title">PERPUSTAKAAN TIGA SERANGKAI</span>
            </div>
        </a>

        {{-- Center Navigation --}}
        <ul class="eg-nav-menu">
            <li>
                <a href="{{ route('user.dashboard') }}"
                    class="eg-nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    Beranda
                </a>
            </li>
            <li>
                <a href="{{ route('user.catalog') }}"
                    class="eg-nav-link {{ request()->routeIs('user.catalog') ? 'active' : '' }}">
                    Katalog
                </a>
            </li>
            <li>
                <a href="{{ route('user.loans') }}"
                    class="eg-nav-link {{ request()->routeIs('user.loans') ? 'active' : '' }}">
                    Peminjaman
                </a>
            </li>
            <li>
                <a href="{{ route('user.reservations') }}"
                    class="eg-nav-link {{ request()->routeIs('user.reservations', 'user.reservations.show') ? 'active' : '' }}">
                    Reservasi
                </a>
            </li>
            <li>
                <a href="{{ route('user.history') }}"
                    class="eg-nav-link {{ request()->routeIs('user.history') ? 'active' : '' }}">
                    Riwayat
                </a>
            </li>
        </ul>

        {{-- Right User Area: 🔔 Notifikasi     [Avatar User ▼] --}}
        <div class="eg-user-area">
            {{-- 1. NOTIFIKASI DI KIRI AVATAR PROFILE (MODERN SAAS 2026) --}}
            <div class="eg-notif-dropdown" id="egNotifDropdown">
                <button type="button" class="eg-notif-btn" id="egNotifBtn" aria-label="Notifikasi"
                    aria-expanded="false">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    {{-- SATU-SATUNYA BADGE MERAH PRESISI DI SUDUT KANAN ATAS --}}
                    <span class="eg-notif-badge is-hidden" id="egNotifBadgeCount">0</span>
                </button>

                {{-- Dropdown Notifikasi Panel 410px --}}
                <div class="eg-notif-card" id="egNotifCard">
                    {{-- Sticky Header --}}
                    <div class="eg-notif-header">
                        <h4 class="eg-notif-header-title">
                            <span>Notifikasi</span>
                            <span class="eg-notif-header-badge is-hidden" id="egNotifHeaderBadge">0 Baru</span>
                        </h4>
                        <button type="button" class="eg-notif-read-all" id="btnMarkAllRead"
                            title="Tandai semua notifikasi telah dibaca">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Tandai Semua Dibaca</span>
                        </button>
                    </div>

                    {{-- List up to 5 Latest Notifications or Empty State --}}
                    <div class="eg-notif-list" id="egNotifList">
                        {{-- Rendered dynamically via JavaScript --}}
                    </div>

                    {{-- Bottom Footer --}}
                    @php
                        $notificationsReturnPath = request()->routeIs('user.notifications')
                            ? request()->query('from')
                            : request()->getRequestUri();
                    @endphp
                    <a href="{{ route('user.notifications', ['from' => $notificationsReturnPath]) }}"
                        class="eg-notif-footer" id="egNotifFooterLink">
                        <span>Lihat Semua Notifikasi &rarr;</span>
                    </a>
                </div>
            </div>

            {{-- 2. DROPDOWN PROFILE (CARD PUTIH, SHADOW LEMBUT, RADIUS 20px, LEBAR 320px) --}}
            <div class="eg-profile-dropdown" id="egProfileDropdown">
                <button type="button" class="eg-profile-btn" aria-expanded="false" aria-label="Menu Profil">
                    <div class="eg-avatar">
                        {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="eg-user-meta">
                        <span class="name">{{ Str::limit(Auth::user()->name ?? 'Pengguna', 15) }}</span>
                        <span class="role">
                            {{ Auth::user()?->role === 'guest' ? 'Menunggu Persetujuan' : (Auth::check() ? 'Anggota' : 'Pengunjung') }}
                        </span>
                    </div>
                    <svg class="eg-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>

                {{-- Dropdown Card 320px --}}
                <div class="eg-dropdown-card" id="egDropdownCard">
                    {{-- Header: Foto Profil, Nama Pengguna, Email --}}
                    <div class="eg-drop-user-header">
                        <div class="eg-drop-avatar-sm">
                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="eg-drop-user-info">
                            <h4 class="eg-drop-user-name">{{ Auth::user()->name ?? 'Pengguna' }}</h4>
                            <p class="eg-drop-user-email">{{ Auth::user()->email ?? '-' }}</p>
                        </div>
                    </div>

                    {{-- Menu Items --}}
                    <ul class="eg-drop-menu-list">
                        {{-- 1. My Profile --}}
                        <li>
                            <a href="{{ route('user.profile') }}" class="eg-drop-menu-item">
                                <div class="eg-drop-menu-item-left">
                                    <div class="eg-drop-menu-icon">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                    </div>
                                    <span>My Profile</span>
                                </div>
                                <span class="eg-drop-menu-chevron">›</span>
                            </a>
                        </li>

                        {{-- 2. Favorit Saya --}}
                        <li>
                            <a href="{{ route('user.favorites') }}" class="eg-drop-menu-item">
                                <div class="eg-drop-menu-item-left">
                                    <div class="eg-drop-menu-icon">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <path
                                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                            </path>
                                        </svg>
                                    </div>
                                    <span>Favorit Saya</span>
                                </div>
                                <span class="eg-drop-menu-chevron">›</span>
                            </a>
                        </li>

                        <div class="eg-drop-divider eg-drop-menu-divider"></div>

                        {{-- Log Out --}}
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="eg-logout-form">
                                @csrf
                                <button type="submit" class="eg-drop-menu-item danger">
                                    <div class="eg-drop-menu-item-left">
                                        <div class="eg-drop-menu-icon">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                                <polyline points="16 17 21 12 16 7"></polyline>
                                                <line x1="21" y1="12" x2="9" y2="12">
                                                </line>
                                            </svg>
                                        </div>
                                        <span>Log Out</span>
                                    </div>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Mobile Toggle --}}
            <button type="button" class="eg-profile-btn eg-mobile-nav-btn" id="egMobileNavBtn"
                aria-label="Menu Mobile">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Drawer --}}
    <div id="egMobileDrawer" class="eg-mobile-drawer">
        <a href="{{ route('user.dashboard') }}"
            class="eg-nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">Beranda</a>
        <a href="{{ route('user.catalog') }}"
            class="eg-nav-link {{ request()->routeIs('user.catalog') ? 'active' : '' }}">Katalog</a>
        <a href="{{ route('user.loans') }}"
            class="eg-nav-link {{ request()->routeIs('user.loans') ? 'active' : '' }}">Peminjaman</a>
        <a href="{{ route('user.reservations') }}"
            class="eg-nav-link {{ request()->routeIs('user.reservations', 'user.reservations.show') ? 'active' : '' }}">Reservasi</a>
        <a href="{{ route('user.history') }}"
            class="eg-nav-link {{ request()->routeIs('user.history') ? 'active' : '' }}">Riwayat</a>
    </div>
</header>

<script nonce="{{ $cspNonce }}">
    // ── Dropdown Toggle Handlers ──────────────────────────────────────────────────
    function toggleEgProfileDropdown(e) {
        e.stopPropagation();
        document.getElementById('egNotifDropdown')?.classList.remove('open');
        const dropdown = document.getElementById('egProfileDropdown');
        dropdown?.classList.toggle('open');
    }

    function toggleEgNotifDropdown(e) {
        e.stopPropagation();
        document.getElementById('egProfileDropdown')?.classList.remove('open');
        const notifDropdown = document.getElementById('egNotifDropdown');
        notifDropdown?.classList.toggle('open');
    }

    function handleEgNotifClick(e) {
        if (window.matchMedia('(max-width: 680px)').matches) {
            window.location.assign(@json(route('user.notifications')));
            return;
        }

        toggleEgNotifDropdown(e);
    }

    // Close Dropdowns on Outside Click
    document.addEventListener('click', (e) => {
        const pDropdown = document.getElementById('egProfileDropdown');
        const nDropdown = document.getElementById('egNotifDropdown');
        if (pDropdown && !pDropdown.contains(e.target)) pDropdown.classList.remove('open');
        if (nDropdown && !nDropdown.contains(e.target)) nDropdown.classList.remove('open');
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.getElementById('egProfileDropdown')?.classList.remove('open');
            document.getElementById('egNotifDropdown')?.classList.remove('open');
        }
    });

    // ── Notification Pref stored in localStorage (used by profile page) ────────────

    // ── Notification Helpers & Icons Engine (SaaS 2026) ──────────────────────────
    let EG_NOTIF_ALL = [];
    let EG_NOTIF_FULL_FILTER = 'all';

    const NOTIF_ICONS = {
        disetujui: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>`,
        menunggu: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>`,
        siap_diambil: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>`,
        ditolak: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`,
        dikembalikan: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>`,
        terlambat: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`,
    };

    function formatRelativeTime(dateStr) {
        if (!dateStr) return 'Baru saja';
        const now = new Date();
        const date = new Date(dateStr);
        const diffSec = Math.floor((now - date) / 1000);

        if (diffSec < 60) return 'Baru saja';
        if (diffSec < 3600) return `${Math.floor(diffSec / 60)} menit yang lalu`;
        if (diffSec < 86400) return `${Math.floor(diffSec / 3600)} jam yang lalu`;
        if (diffSec < 172800) return 'Kemarin';
        if (diffSec < 604800) return `${Math.floor(diffSec / 86400)} hari yang lalu`;
        return date.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'short'
        });
    }

    function resolveNotificationCategory(n) {
        const rawType = (n.type || '').toLowerCase();
        const rawTitle = (n.title || '').toLowerCase();
        const rawMsg = (n.message || '').toLowerCase();

        if (rawType.includes('disetujui') || rawTitle.includes('disetujui') || rawMsg.includes('disetujui')) {
            return {
                key: 'disetujui',
                title: n.title || 'Reservasi Disetujui'
            };
        }
        if (rawType.includes('siap') || rawTitle.includes('siap') || rawMsg.includes('siap diambil')) {
            return {
                key: 'siap_diambil',
                title: n.title || 'Siap Diambil'
            };
        }
        if (rawType.includes('ditolak') || rawTitle.includes('ditolak') || rawMsg.includes('ditolak')) {
            return {
                key: 'ditolak',
                title: n.title || 'Reservasi Ditolak'
            };
        }
        if (rawType.includes('menunggu') || rawTitle.includes('menunggu') || rawMsg.includes('menunggu')) {
            return {
                key: 'menunggu',
                title: n.title || 'Reservasi Menunggu'
            };
        }
        if (rawType.includes('dikembalikan') || rawTitle.includes('kembali') || rawMsg.includes('dikembalikan')) {
            return {
                key: 'dikembalikan',
                title: n.title || 'Buku Dikembalikan'
            };
        }
        if (rawType.includes('terlambat') || rawTitle.includes('terlambat') || rawMsg.includes('terlambat') || rawMsg
            .includes('tempo')) {
            return {
                key: 'terlambat',
                title: n.title || 'Peminjaman Terlambat'
            };
        }
        return {
            key: 'disetujui',
            title: n.title || 'Pemberitahuan Sistem'
        };
    }

    function resolveNotificationUrl(n) {
        if (n.data && /^\d+$/.test(String(n.data.reservation_id ?? ''))) {
            return `/user/reservations/${encodeURIComponent(n.data.reservation_id)}`;
        }

        if (n.data && /^\d+$/.test(String(n.data.borrowing_id ?? ''))) {
            return '/user/history';
        }

        const cat = resolveNotificationCategory(n).key;

        if (['disetujui', 'menunggu', 'siap_diambil', 'ditolak'].includes(cat)) {
            return @json(route('user.reservations'));
        }

        if (['dikembalikan', 'terlambat'].includes(cat)) {
            return @json(route('user.history'));
        }

        return @json(route('user.reservations'));
    }

    function renderNotifications(items, unreadCount) {
        const listEl = document.getElementById('egNotifList');
        const badgeCountEl = document.getElementById('egNotifBadgeCount');
        const headerBadgeEl = document.getElementById('egNotifHeaderBadge');

        // Pastikan jumlah notifikasi berupa angka yang valid.
        const count = Number.isFinite(Number(unreadCount)) ?
            Math.max(0, Number(unreadCount)) :
            0;

        if (headerBadgeEl) {
            headerBadgeEl.textContent = `${count} Baru`;
            headerBadgeEl.classList.toggle('is-hidden', count <= 0);
        }

        if (badgeCountEl) {
            badgeCountEl.textContent = count > 9 ? '9+' : String(count);
            badgeCountEl.classList.toggle('is-hidden', count <= 0);
        }

        if (!listEl) return;

        listEl.replaceChildren();

        if (!Array.isArray(items) || items.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'eg-notif-empty';

            const title = document.createElement('div');
            title.className = 'eg-notif-empty-title';
            title.textContent = 'Belum ada notifikasi';

            const description = document.createElement('p');
            description.className = 'eg-notif-empty-desc';
            description.textContent =
                'Anda akan menerima pemberitahuan saat ada perubahan status reservasi.';

            empty.append(title, description);
            listEl.appendChild(empty);
            return;
        }

        items.slice(0, 5).forEach(n => {
            if (!n || typeof n !== 'object') return;

            const cat = resolveNotificationCategory(n);
            const timeStr = formatRelativeTime(n.created_at);
            const targetUrl = resolveNotificationUrl(n);
            const isUnread = !n.is_read;

            // ID hanya diterima jika berupa angka positif.
            const notifId = /^\d+$/.test(String(n.id ?? '')) ?
                String(n.id) :
                '';

            const link = document.createElement('a');
            link.href = targetUrl;
            link.className =
                `eg-notif-item status-${cat.key} ${isUnread ? 'unread' : 'is-read'}`;
            link.dataset.notifId = notifId;

            const iconContainer = document.createElement('div');
            iconContainer.className = 'eg-notif-item-icon';

            // SVG berasal dari NOTIF_ICONS yang statis di dalam file ini,
            // bukan dari data API.
            const iconWrapper = document.createElement('span');
            iconWrapper.innerHTML =
                NOTIF_ICONS[cat.key] || NOTIF_ICONS.disetujui;
            iconContainer.appendChild(iconWrapper);

            const content = document.createElement('div');
            content.className = 'eg-notif-item-content';

            const titleContainer = document.createElement('div');
            titleContainer.className = 'eg-notif-item-title';

            const title = document.createElement('span');
            title.textContent = String(n.title || cat.title);

            titleContainer.appendChild(title);

            const description = document.createElement('p');
            description.className = 'eg-notif-item-desc';
            description.textContent = String(
                n.message || 'Pembaruan status reservasi buku perpustakaan Anda.'
            );

            const timeContainer = document.createElement('div');
            timeContainer.className = 'eg-notif-item-time';

            const timeText = document.createElement('span');
            timeText.textContent = timeStr;

            timeContainer.appendChild(timeText);
            content.append(titleContainer, description, timeContainer);

            link.append(iconContainer, content);

            if (isUnread) {
                const dot = document.createElement('span');
                dot.className = 'eg-notif-item-dot';
                dot.title = 'Notifikasi baru';
                link.appendChild(dot);
            }

            listEl.appendChild(link);
        });
    }

    function handleNotificationClick(e, notifId, url) {
        if (notifId) {
            // Mark as read in background without blocking navigation
            fetch(`/api/notifications/${notifId}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                }
            }).catch(() => {});
        }
    }

    // ── Mark All Notifications as Read ───────────────────────────────────────────
    function markAllNotificationsAsRead() {
        const badgeCountEl = document.getElementById('egNotifBadgeCount');
        const headerBadgeEl = document.getElementById('egNotifHeaderBadge');

        if (badgeCountEl) {
            badgeCountEl.textContent = '0';
            badgeCountEl.classList.add('is-hidden');
        }
        if (headerBadgeEl) {
            headerBadgeEl.classList.add('is-hidden');
        }

        document.querySelectorAll('.eg-notif-item.unread').forEach(el => {
            el.classList.remove('unread');
            el.classList.add('is-read');
            const dot = el.querySelector('.eg-notif-item-dot');
            if (dot) dot.remove();
        });

        fetch('/api/notifications/read-all', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        }).catch(() => {});

        if (window.showToast) {
            window.showToast('Notifikasi telah ditandai dibaca', 'info');
        }
    }

    // ── Mobile Drawer Toggle ─────────────────────────────────────────────────────
    function toggleEgMobileNav() {
        const drawer = document.getElementById('egMobileDrawer');
        drawer?.classList.toggle('is-open');
    }

    // ── Init Notifications on Load & Periodic Polling (Realtime Sync) ───────────────
    function pollUserNotifications() {
        fetch('/api/notifications')
            .then(r => r.json())
            .then(data => {
                if (data && Array.isArray(data.notifications)) {
                    renderNotifications(data.notifications, data.unread_count ?? 0);
                }
            })
            .catch(() => {});
    }


    document.addEventListener('DOMContentLoaded', () => {
        const notifBtn = document.getElementById('egNotifBtn');
        const profileBtn = document.querySelector(
            '#egProfileDropdown .eg-profile-btn'
        );
        const markAllBtn = document.getElementById('btnMarkAllRead');
        const mobileBtn = document.getElementById('egMobileNavBtn');
        const notifList = document.getElementById('egNotifList');

        notifBtn?.addEventListener('click', handleEgNotifClick);
        profileBtn?.addEventListener('click', toggleEgProfileDropdown);
        markAllBtn?.addEventListener('click', markAllNotificationsAsRead);
        mobileBtn?.addEventListener('click', toggleEgMobileNav);

        // Delegasi event untuk item notifikasi yang dibuat secara dinamis.
        notifList?.addEventListener('click', event => {
            const link = event.target.closest('a.eg-notif-item');

            if (!link || !notifList.contains(link)) return;

            const notifId = link.dataset.notifId;

            if (!notifId || !/^\d+$/.test(notifId)) return;

            fetch(`/api/notifications/${encodeURIComponent(notifId)}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                        ?.content || '',
                    'Accept': 'application/json'
                }
            }).catch(error => {
                console.error('Gagal menandai notifikasi dibaca:', error);
            });
        });

        pollUserNotifications();

        @auth
        if (window.Echo) {
            window.Echo.private('user.notifications.{{ auth()->id() }}')
                .listen('.notification.created', () => {
                    pollUserNotifications();
                });
        }
    @endauth
    });
</script>
