@extends('layouts.user')
@section('title', 'Favorit – Perpustakaan Tiga Serangkai')
@section('page-title', 'Favorit')
@section('content_class', $books->isEmpty() ? 'favorites-empty-state' : '')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/user-catalog.css') }}?v={{ file_exists(public_path('css/user-catalog.css')) ? filemtime(public_path('css/user-catalog.css')) : time() }}">
<style>
/* Empty State Card - Modern, Elegan & Human-Crafted */
.ufav-empty-card {
    position: relative;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 44px 52px;
    box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04);
    display: grid;
    grid-template-columns: 240px 1fr;
    align-items: center;
    gap: 48px;
    overflow: hidden;
    margin-top: 6px;
}

.ufav-illustration-wrap {
    display: flex;
    justify-content: center;
    align-items: center;
}

.ufav-illustration-svg {
    display: block;
    max-width: 100%;
    height: auto;
}

.ufav-empty-content {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.ufav-empty-kicker {
    font-size: 11px;
    font-weight: 800;
    color: #0f766e;
    letter-spacing: 1.3px;
    margin-bottom: 8px;
    text-transform: uppercase;
}

.ufav-empty-title {
    font-size: clamp(22px, 2.2vw, 27px);
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 10px 0;
    line-height: 1.25;
    letter-spacing: -0.02em;
}

.ufav-empty-desc {
    font-size: 14.5px;
    color: #64748b;
    margin: 0 0 24px 0;
    line-height: 1.55;
    max-width: 440px;
}

.ufav-empty-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #1d5c59;
    color: #ffffff !important;
    font-size: 13.5px;
    font-weight: 700;
    padding: 12px 24px;
    border-radius: 10px;
    text-decoration: none !important;
    box-shadow: 0 4px 14px rgba(29, 92, 89, 0.24);
    transition: all .2s ease;
}

.ufav-empty-btn:hover {
    background: #164745;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(29, 92, 89, 0.32);
    color: #ffffff !important;
}

.ufav-empty-arrow {
    font-size: 15px;
    font-weight: 700;
    line-height: 1;
    transition: transform .2s ease;
}

.ufav-empty-btn:hover .ufav-empty-arrow {
    transform: translateX(3px);
}

@media (max-width: 820px) {
    .ufav-empty-card {
        grid-template-columns: 1fr;
        padding: 36px 24px;
        gap: 28px;
        text-align: center;
    }

    .ufav-empty-content {
        align-items: center;
    }
}

/* Grid Favorites Jika Ada Buku */
.ufav-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px,1fr)); gap: 18px; }
.ufav-card { 
    background: #fff; 
    border: 1px solid var(--line); 
    border-radius: 16px; 
    overflow: hidden; 
    box-shadow: var(--shadow); 
    transition: transform 0.32s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.28s ease, box-shadow 0.22s ease; 
}
.ufav-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }

/* Animasi Hapus Kartu (Smooth Exit) */
.ufav-card-exit {
    transform: scale(.94) translateY(-10px) rotate(-.6deg) !important;
    opacity: 0 !important;
    pointer-events: none !important;
    filter: blur(2px);
}

/* Transisi Empty State */
.ufav-hidden {
    display: none !important;
}

.ufav-fade-in {
    animation: ufavEmptyFadeIn 0.42s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes ufavEmptyFadeIn {
    0% {
        opacity: 0;
        transform: translateY(18px) scale(0.97);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.ufav-cover { aspect-ratio:2/3; background:linear-gradient(135deg,#1d5c59,#287879); position:relative; overflow:hidden; }
.ufav-cover img { width:100%; height:100%; object-fit:cover; display:block; }
.ufav-cover-ph { width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:700; color:rgba(255,255,255,.8); text-align:center; padding:12px; box-sizing:border-box; }
.ufav-badge { position:absolute; top:8px; left:8px; background:var(--primary); color:#fff; font-size:9px; font-weight:700; padding:2px 8px; border-radius:20px; }
.ufav-info { padding:13px 14px 14px; }
.ufav-cat  { font-size:9.5px; font-weight:700; letter-spacing:.07em; color:var(--primary); text-transform:uppercase; }
.ufav-title { margin:4px 0 3px; font-size:13.5px; font-weight:700; color:var(--ink); line-height:1.3; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.ufav-author { margin:0 0 12px; font-size:12px; color:var(--muted); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.ufav-actions { display:flex; gap:8px; }
.ufav-remove-btn { 
    flex: 1; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    gap: 5px; 
    padding: 7px; 
    border-radius: 8px; 
    border: 1px solid var(--line); 
    background: #fff; 
    font-size: 12px; 
    font-weight: 600; 
    color: var(--danger); 
    cursor: pointer; 
    transition: all .2s; 
}
.ufav-remove-btn:hover { background: var(--danger-soft); border-color: var(--danger); }
.ufav-remove-btn:disabled { opacity: 0.6; cursor: not-allowed; }
.ufav-remove-btn svg { width:13px; height:13px; }

/* Refined collection cards */
.ufav-page-shell { width:min(100% - 40px,1180px); margin:0 auto; padding:32px 0 60px; }
.ufav-page-header { display:flex; align-items:flex-end; justify-content:space-between; gap:24px; margin-bottom:26px; }
.ufav-heading h1 { margin:0; color:#172b36; font-size:clamp(28px,3vw,36px); line-height:1.15; letter-spacing:-.035em; }
.ufav-kicker { margin:0 0 7px; color:#0f766e; font-size:11px; font-weight:800; letter-spacing:.12em; }
.ufav-summary { margin:10px 0 0; color:#64748b; font-size:14px; }
.ufav-add-link { flex:0 0 auto; display:inline-flex; align-items:center; justify-content:center; min-height:42px; padding:0 16px; border:1px solid #cbdedb; border-radius:10px; color:#176b66; background:#fff; text-decoration:none; font-size:13px; font-weight:700; transition:background .18s ease,border-color .18s ease,transform .18s ease; }
.ufav-add-link:hover { background:#f0faf8; border-color:#9bc9c3; transform:translateY(-1px); }
.ufav-grid { grid-template-columns:repeat(auto-fill,minmax(min(100%,260px),280px)); justify-content:start; gap:18px; }
.ufav-card { display:flex; flex-direction:column; min-width:0; border:1px solid #e1e8e7; border-radius:14px; box-shadow:0 2px 8px rgba(15,23,42,.035); transition:transform .24s ease,border-color .2s ease,box-shadow .22s ease,opacity .34s ease,filter .34s ease; }
.ufav-card:hover { transform:translateY(-3px); border-color:#bfd8d4; box-shadow:0 8px 22px rgba(20,53,51,.08); }
.ufav-card-open { display:flex; flex:1; flex-direction:column; min-width:0; color:inherit; text-decoration:none; outline-offset:-3px; cursor:pointer; }
.ufav-card-open:focus-visible { outline:3px solid #70b8ac; border-radius:12px; }
.ufav-cover { height:300px; aspect-ratio:auto; display:flex; align-items:center; justify-content:center; padding:8px; background:#f4f7f6; }
.ufav-cover img { object-fit:contain; transition:transform .28s ease; }
.ufav-card:hover .ufav-cover img,.ufav-card-open:focus-visible .ufav-cover img { transform:scale(1.035); }
.ufav-cover::after { content:'Lihat detail'; position:absolute; right:12px; bottom:12px; padding:7px 10px; border:1px solid rgba(212,231,227,.9); border-radius:8px; background:rgba(255,255,255,.96); color:#176b66; font-size:11px; font-weight:700; opacity:0; transform:translateY(4px); transition:opacity .18s ease,transform .18s ease; pointer-events:none; }
.ufav-card:hover .ufav-cover::after,.ufav-card-open:focus-visible .ufav-cover::after { opacity:1; transform:translateY(0); }
.ufav-cover-ph { border:1px dashed #cbd5d1; border-radius:8px; background:#edf4f2; color:#52726e; font-size:14px; }
.ufav-cover-ph[hidden] { display:none !important; }
.ufav-badge { top:12px; left:12px; padding:5px 9px; font-size:11px; box-shadow:0 1px 3px rgba(15,23,42,.12); }
.ufav-info { display:flex; flex:1; flex-direction:column; padding:15px 17px 12px; }
.ufav-cat { width:fit-content; max-width:100%; margin-bottom:7px; padding:4px 8px; border:1px solid #d4e7e3; border-radius:999px; background:#f0f8f6; color:#176b66; font-size:10px; letter-spacing:.04em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.ufav-title { margin:0 0 5px; color:#172b36; font-size:16px; line-height:1.35; }
.ufav-author { margin:0; color:#667781; font-size:13px; line-height:1.45; }
.ufav-stock { margin-top:13px; color:#176b66; font-size:12px; font-weight:700; }
.ufav-stock.is-empty { color:#b45345; }
.ufav-meta-badges { display:contents; }
.ufav-mobile-status,.ufav-detail-btn { display:none; }
.ufav-mobile-toolbar { display:none; }
.ufav-mobile-add-row { display:none; }
.ufav-actions { padding:0 17px 16px; }
.ufav-remove-btn { padding:9px; border:1px solid #eadad6; border-radius:9px; color:#a84b3f; font-weight:650; }
.ufav-remove-btn:hover { background:#fff7f5; border-color:#d6a49d; }
.ufav-remove-btn:active { transform:scale(.98); }
.ufav-remove-btn span { transition:color .18s ease; }
.ufav-remove-btn.is-loading { background:#fff7f5; border-color:#d6a49d; cursor:wait; }
.ufav-remove-btn.is-loading svg { animation:ufavTrashWiggle .42s ease-in-out infinite alternate; }
.ufav-remove-btn.is-loading span { color:#8e4037; }
@keyframes ufavTrashWiggle { from { transform:rotate(-9deg) scale(.94); } to { transform:rotate(9deg) scale(1.04); } }
@media (max-width:620px) {
    .ufav-mobile-toolbar {
        position:relative; display:flex; min-height:64px; align-items:center; justify-content:space-between; gap:8px;
        margin:0 -12px 12px; padding:8px 12px; border-bottom:1px solid #e5ebef; background:#fff; box-sizing:border-box;
    }
    .ufav-mobile-toolbar-back,.ufav-mobile-toolbar-add {
        display:inline-flex; min-height:34px; flex:0 0 auto; align-items:center; justify-content:center; gap:5px;
        padding:0 9px; border:1px solid #dce8e6; border-radius:999px; background:#f7fafb; color:#176b66;
        font-size:11px; font-weight:700; line-height:1; text-decoration:none; white-space:nowrap;
    }
    .ufav-mobile-toolbar-back { width:40px; height:40px; min-height:40px; margin-left:-5px; padding:0; border-radius:50%; }
    .ufav-mobile-toolbar-back svg { width:20px; height:20px; flex:0 0 20px; transform:translateX(-3px); }
    .ufav-mobile-add-row { display:flex; height:46px; align-items:center; justify-content:flex-end; margin:0; padding:0; }
    .ufav-mobile-toolbar-add { position:relative; top:-5px; min-height:30px; padding:0 10px; border-color:#bfe3dc; background:#effbf8; font-size:10px; }
    .ufav-mobile-toolbar-add .ufav-add-plus { display:inline-flex; height:10px; align-items:center; justify-content:center; font-size:14px; line-height:10px; transform:translateY(-1px); }
    .ufav-mobile-toolbar-title { position:absolute; left:50%; width:max-content; max-width:calc(100% - 150px); transform:translateX(-50%); text-align:center; }
    .ufav-mobile-toolbar-title strong { display:block; color:#173c3b; font-size:16px; line-height:1.2; }
    .ufav-mobile-toolbar-title span { display:block; margin-top:2px; color:#287b78; font-size:12px; line-height:1.2; white-space:nowrap; }
    .ufav-page-shell { width:min(100% - 36px,500px); padding:16px 0 44px; }
    .ufav-page-shell.favorites-empty-state { display:flex; flex:1; flex-direction:column; width:min(100% - 28px,520px); min-height:0; margin:0 auto; padding-bottom:12px; box-sizing:border-box; }
    .ufav-page-shell:has(.ufav-grid) { padding-top:0; }
    .ufav-empty-card { margin-top:0; }
    #favEmptyStateContainer.favorites-empty-state { display:flex; flex:1; align-items:center; justify-content:center; transform:translateY(-17px); }
    #favEmptyStateContainer.favorites-empty-state-after-delete { transform:translateY(-37px); }
    #favEmptyStateContainer.ufav-fade-in { animation:ufavEmptyFadeInMobile .42s cubic-bezier(.16,1,.3,1) both; }
    @keyframes ufavEmptyFadeInMobile { from { opacity:0; } to { opacity:1; } }
    .ufav-page-header { display:none; }
    .ufav-page-header { align-items:flex-start; flex-direction:column; gap:16px; margin-bottom:22px; }
    .ufav-kicker { margin-bottom:5px; font-size:10px; }
    .ufav-heading h1 { font-size:18px; line-height:1.2; }
    .ufav-summary { margin-top:7px; font-size:12px; }
    .ufav-empty-kicker { margin-bottom:6px; font-size:10px; letter-spacing:1px; }
    .ufav-empty-title { margin-bottom:8px; font-size:20px; line-height:1.2; }
    .ufav-empty-desc { margin-bottom:20px; font-size:13px; line-height:1.45; }
    .ufav-empty-btn { font-size:13px; }
    .ufav-empty-btn svg { width:20px; height:20px; }
    .ufav-empty-arrow { font-size:16px; }
    .ufav-add-link { width:100%; }
    .ufav-grid { grid-template-columns:minmax(0,1fr); justify-content:stretch; gap:14px; }
    .ufav-card { display:grid; grid-template-columns:clamp(72px,24vw,96px) minmax(0,1fr); align-items:center; column-gap:9px; padding:10px; box-sizing:border-box; }
    .ufav-card-open { display:contents; cursor:default; }
    .ufav-cover { grid-column:1; grid-row:1 / 3; width:100%; height:auto; aspect-ratio:2/3; min-height:0; padding:4px; border:1px solid #d1ddda; border-radius:10px; background:#e9efed; box-sizing:border-box; }
    .ufav-cover img { width:100%; height:100%; border:1px solid #b9cac6; border-radius:6px; background:#fff; box-shadow:0 2px 6px rgba(23,60,59,.12); box-sizing:border-box; object-fit:contain; }
    .ufav-cover::after { display:none; }
    .ufav-badge { top:8px; left:8px; padding:5px 10px; }
    .ufav-info { grid-column:2; grid-row:1; min-width:0; padding:0; }
    .ufav-meta-badges { position:relative; top:0; display:flex; order:0; align-items:center; flex-wrap:wrap; gap:6px; margin:0 0 8px; }
    .ufav-mobile-status { display:inline-flex; align-items:center; min-height:18px; padding:2px 7px; border-radius:999px; color:#fff; font-size:9px; font-weight:700; line-height:1; }
    .ufav-cover .ufav-badge { display:none; }
    .ufav-title { order:1; margin:0 0 5px; font-size:15px; line-height:1.3; }
    .ufav-author { order:2; font-size:12px; line-height:1.4; }
    .ufav-cat { margin:0; padding:3px 7px; font-size:9px; }
    .ufav-stock { display:none; }
    .ufav-actions { grid-column:2; grid-row:2; display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); align-items:center; gap:6px; min-width:0; margin:7px 0 0; padding:0; border:0; }
    #favGrid .ufav-detail-btn,#favGrid .ufav-remove-btn { display:inline-flex; width:100%; height:28px; min-height:28px; align-items:center; justify-content:center; gap:4px; margin:0; padding:3px; border:1px solid #cbdedb; border-radius:8px; background:#effbf8; color:#176b66; font-size:10px; font-weight:700; line-height:1.15; box-sizing:border-box; }
    #favGrid .ufav-detail-btn svg,#favGrid .ufav-remove-btn svg { display:block; width:14px; height:14px; flex:0 0 14px; align-self:center; transform:translateY(-1px); }
    #favGrid .ufav-detail-btn span,#favGrid .ufav-remove-btn span { display:block; line-height:1; }
    #favGrid .ufav-remove-btn { border-color:#f0d4cf; background:#fff5f3; color:#b42318; }
    #favGrid .ufav-remove-btn:hover { background:#fff7f5; border-color:#d6a49d; }
}
[data-theme="dark"] .ufav-heading h1 { color:#e7efef; }
[data-theme="dark"] .ufav-summary,[data-theme="dark"] .ufav-author { color:#a3b4b8; }
[data-theme="dark"] .ufav-card,[data-theme="dark"] .ufav-add-link,[data-theme="dark"] .ufav-detail-btn,[data-theme="dark"] .ufav-remove-btn { background:#162625; border-color:#2b4442; }
[data-theme="dark"] .ufav-card:hover { border-color:#47736e; }
[data-theme="dark"] .ufav-cover { background:#1d302f; }
[data-theme="dark"] .ufav-title { color:#e7efef; }
[data-theme="dark"] .ufav-cat { background:#1d3633; border-color:#365650; color:#9ed8cd; }
[data-theme="dark"] .ufav-stock { color:#75d2b6; }
[data-theme="dark"] .ufav-stock.is-empty { color:#f2a49a; }
[data-theme="dark"] .ufav-remove-btn { border-color:#70413b; background:#2b2423; color:#f0a49a; }
[data-theme="dark"] .ufav-detail-btn { color:#9ed8cd; }
[data-theme="dark"] .ufav-remove-btn:hover { background:#2b2423; border-color:#84564f; }
[data-theme="dark"] .ufav-cover::after { background:rgba(22,38,37,.96); border-color:#365650; color:#9ed8cd; }
@media (prefers-reduced-motion:reduce) { .ufav-card,.ufav-cover img,.ufav-cover::after,.ufav-remove-btn,.ufav-remove-btn svg { transition:none; animation:none !important; } }
</style>
@endpush

@section('content')

<header class="ufav-mobile-toolbar" aria-label="Header Favorit">
    <a class="ufav-mobile-toolbar-back" href="{{ route('user.catalog') }}" aria-label="Kembali ke katalog">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/><path d="M9 12h11"/></svg>
    </a>
    <div class="ufav-mobile-toolbar-title">
        <strong>Buku Favorit</strong>
        <span>Perpustakaan Tiga Serangkai</span>
    </div>
</header>

<div class="ufav-page-shell {{ $books->isEmpty() ? 'favorites-empty-state' : '' }}">
    @if($books->isNotEmpty())
        <div class="ufav-mobile-add-row">
            <a class="ufav-mobile-toolbar-add" id="favMobileAddBtn" href="{{ route('user.catalog') }}"><span class="ufav-add-plus" aria-hidden="true">+</span> Tambah dari Katalog</a>
        </div>
    @endif
<header class="ufav-page-header">
    <div class="ufav-heading">
        <p class="ufav-kicker">KOLEKSI SAYA</p>
        <h1>Favorit Saya</h1>
        <p class="ufav-summary"><span id="favCountNum">{{ $books->count() }}</span> buku tersimpan</p>
    </div>
    @if($books->isNotEmpty())
        <a href="{{ route('user.catalog') }}" class="ufav-add-link" id="favHeaderAddBtn">+ Tambah dari Katalog</a>
    @endif
</header>

{{-- Container Empty State (Tampil jika kosong, atau muncul dengan animasi saat buku terakhir dihapus) --}}
<div id="favEmptyStateContainer" class="{{ $books->isEmpty() ? 'favorites-empty-state' : 'ufav-hidden' }}">
    <div class="ufav-empty-card">
        <div class="ufav-illustration-wrap">
            <svg class="ufav-illustration-svg" width="220" height="190" viewBox="0 0 220 190" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Soft Ambient Backdrop -->
                <circle cx="110" cy="95" r="82" fill="#f0fdfa"/>
                <circle cx="110" cy="95" r="60" fill="#e6f7f4"/>
                
                <!-- Ground Contact Shadow -->
                <ellipse cx="110" cy="156" rx="66" ry="7" fill="#0f172a" fill-opacity="0.05"/>
                <ellipse cx="108" cy="154" rx="48" ry="4.5" fill="#0f172a" fill-opacity="0.07"/>

                <!-- Book Composition -->
                <g transform="translate(18, 6)">
                    <!-- Base Foundation Book (Laying Flat) -->
                    <g id="book-base">
                        <!-- Bottom Cover -->
                        <path d="M42 124 L128 142 L152 134 L66 116 Z" fill="#134e4a"/>
                        <!-- Pages Block Thickness -->
                        <path d="M45 122 L127 139 L127 129 L45 112 Z" fill="#fcfaf6"/>
                        <path d="M127 139 L150 131 L150 121 L127 129 Z" fill="#e2ded6"/>
                        <!-- Top Cover of Base Book -->
                        <path d="M40 112 L126 129 L150 121 L64 104 Z" fill="#1d5c59"/>
                        <!-- Spine Edge -->
                        <path d="M40 112 L42 124 L66 128 L64 116 Z" fill="#134e4a"/>
                    </g>

                    <!-- Main Hardcover Book (Gracefully Resting at Angle) -->
                    <g id="book-main">
                        <!-- Inter-book Soft Contact Shadow -->
                        <ellipse cx="94" cy="114" rx="40" ry="6" fill="#000000" fill-opacity="0.12"/>

                        <!-- Hardcover Back -->
                        <rect x="52" y="44" width="76" height="100" rx="4" fill="#0f3d3a" transform="rotate(-12 52 44)"/>

                        <!-- Book Pages Block -->
                        <g transform="rotate(-12 52 44)">
                            <rect x="58" y="46" width="68" height="96" rx="2" fill="#fcfaf6"/>
                            <!-- Fine Paper Edge Lines -->
                            <line x1="124" y1="52" x2="124" y2="138" stroke="#e6e1d8" stroke-width="1.2"/>
                            <line x1="122" y1="50" x2="122" y2="140" stroke="#e6e1d8" stroke-width="1.2"/>
                            <line x1="120" y1="48" x2="120" y2="141" stroke="#e6e1d8" stroke-width="1.2"/>
                        </g>

                        <!-- Hardcover Front -->
                        <g transform="rotate(-12 52 44)">
                            <rect x="50" y="42" width="74" height="100" rx="4" fill="#1d5c59"/>
                            <!-- Spine Band -->
                            <rect x="50" y="42" width="10" height="100" rx="2" fill="#154946"/>
                            <line x1="60" y1="42" x2="60" y2="142" stroke="#0f3d3a" stroke-width="1"/>
                            
                            <!-- Elegant Debossed Frame -->
                            <rect x="66" y="52" width="50" height="80" rx="2" fill="none" stroke="#2dd4bf" stroke-width="1" stroke-opacity="0.35"/>
                            
                            <!-- Debossed Monogram / Heart Emblem -->
                            <circle cx="91" cy="92" r="13" fill="#144643" fill-opacity="0.6"/>
                            <path d="M91 96 C87.8 93.7 85.5 91.4 85.5 89 C85.5 87.4 86.8 86.2 88.4 86.2 C89.4 86.2 90.3 86.8 91 87.7 C91.7 86.8 92.6 86.2 93.6 86.2 C95.2 86.2 96.5 87.4 96.5 89 C96.5 91.4 94.2 93.7 91 96 Z" fill="#2dd4bf"/>
                        </g>

                        <!-- Silk Bookmark Ribbon -->
                        <g transform="rotate(-12 52 44)">
                            <!-- Top Headband Ribbon -->
                            <path d="M85 36 L94 36 L94 44 L85 44 Z" fill="#c27803"/>
                            <!-- Bottom Ribbon Tails with Notch -->
                            <path d="M85 138 L94 138 L94 154 L89.5 149 L85 154 Z" fill="#d97706"/>
                            <path d="M85 138 L88 138 L88 151 L85 154 Z" fill="#b45309"/>
                        </g>
                    </g>

                    <!-- Refined Floating Heart Badge (Clean Modern Glassmorphic Pill) -->
                    <g transform="translate(126, 38)">
                        <rect x="0" y="0" width="38" height="38" rx="12" fill="#ffffff" stroke="#ccfbf1" stroke-width="1.5"/>
                        <path d="M19 25 C14.5 22 11.5 19 11.5 16 C11.5 13.8 13.2 12.2 15.4 12.2 C16.8 12.2 18.1 13 19 14.1 C19.9 13 21.2 12.2 22.6 12.2 C24.8 12.2 26.5 13.8 26.5 16 C26.5 19 23.5 22 19 25 Z" fill="#0f766e"/>
                    </g>
                </g>
            </svg>
        </div>

        <div class="ufav-empty-content">
            <div class="ufav-empty-kicker">BELUM ADA BUKU FAVORIT</div>
            <h2 class="ufav-empty-title">Koleksi favoritmu masih kosong</h2>
            <p class="ufav-empty-desc">Simpan buku-buku favorit dari Katalog agar mudah ditemukan kembali.</p>
            <a href="{{ route('user.catalog') }}" class="ufav-empty-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                </svg>
                <span>Jelajahi Katalog</span>
                <span class="ufav-empty-arrow">&rarr;</span>
            </a>
        </div>
    </div>
</div>

@if($books->isNotEmpty())
<div id="favListContainer">
    <div class="ufav-grid" id="favGrid">
        @foreach($books as $book)
        <article class="ufav-card" id="favCard{{ $book->id }}">
            <div class="ufav-card-open"
                 role="button"
                 tabindex="0"
                 aria-haspopup="dialog"
                 aria-controls="saasBookModalDialog"
                 aria-label="Lihat detail {{ $book->title }}"
                 data-id="{{ $book->id }}"
                 data-title="{{ $book->title }}"
                 data-author="{{ $book->author ?? '-' }}"
                 data-category="{{ $book->category?->name ?? 'Umum' }}"
                 data-main-category="{{ $book->category?->name ?? 'Umum' }}"
                 data-sub-category="{{ $book->subcategory?->name ?? '' }}"
                 data-publisher="{{ $book->publisher ?? '-' }}"
                 data-year="{{ $book->publication_year ?? '-' }}"
                 data-isbn="{{ $book->isbn ?? '-' }}"
                 data-ddc="{{ $book->ddc ?? '-' }}"
                 data-rak="{{ $book->rak ?? '-' }}"
                 data-stock="{{ $book->available_stock ?? 0 }}"
                 data-description="{{ $book->description ?? 'Deskripsi buku belum tersedia.' }}"
                 data-cover="{{ $book->cover ? asset('storage/'.$book->cover) : '' }}"
                 data-fav="1"
                 data-borrowed="0"
                 data-reserved="0"
                 onclick="if (window.matchMedia('(min-width: 621px)').matches) openFavoriteBook(this)"
                 onkeydown="if (window.matchMedia('(min-width: 621px)').matches && (event.key === 'Enter' || event.key === ' ')) { event.preventDefault(); openFavoriteBook(this); }">
                <div class="ufav-cover">
                    @if($book->cover)
                        <img src="{{ asset('storage/'.$book->cover) }}" alt="Sampul {{ $book->title }}" loading="lazy" decoding="async" onerror="this.hidden=true; this.nextElementSibling.hidden=false">
                        <div class="ufav-cover-ph" hidden>{{ Str::limit($book->title, 35) }}</div>
                    @else
                        <div class="ufav-cover-ph">{{ Str::limit($book->title, 35) }}</div>
                    @endif
                    @if(($book->available_stock ?? 0) > 0)
                        <div class="ufav-badge" style="background:#167461">Tersedia</div>
                    @else
                        <div class="ufav-badge" style="background:#b45345">Habis</div>
                    @endif
                </div>
                <div class="ufav-info">
                    <div class="ufav-meta-badges">
                        @if(($book->available_stock ?? 0) > 0)
                            <span class="ufav-mobile-status" style="background:#167461">Tersedia</span>
                        @else
                            <span class="ufav-mobile-status" style="background:#b45345">Habis</span>
                        @endif
                        <span class="ufav-cat">{{ $book->category?->name ?? 'Buku Umum' }}</span>
                    </div>
                    <h2 class="ufav-title">{{ $book->title }}</h2>
                    <p class="ufav-author">{{ $book->author ?? 'Penulis tidak diketahui' }}</p>
                    <span class="ufav-stock {{ ($book->available_stock ?? 0) > 0 ? '' : 'is-empty' }}">
                        {{ ($book->available_stock ?? 0) > 0 ? $book->available_stock . ' eksemplar tersedia' : 'Stok sedang habis' }}
                    </span>
                </div>
            </div>
            <div class="ufav-actions">
                <button type="button" class="ufav-detail-btn" onclick="event.stopPropagation(); openFavoriteBook(this.closest('.ufav-card').querySelector('.ufav-card-open'))">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    <span>Lihat Detail</span>
                </button>
                <button type="button" class="ufav-remove-btn" onclick="event.stopPropagation(); removeFav(this, {{ $book->id }})" onkeydown="event.stopPropagation()" aria-label="Hapus {{ $book->title }} dari favorit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/>
                        </svg>
                        <span>Hapus</span>
                </button>
            </div>
        </article>
        @endforeach
    </div>
</div>
@endif

</div>
@include('user.partials.catalog-book-modal')

@endsection

@push('scripts')
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;

const favoriteCardDesktopActivation = window.matchMedia('(min-width: 621px)');
function syncFavoriteCardActivation() {
    document.querySelectorAll('.ufav-card-open').forEach((card) => {
        if (favoriteCardDesktopActivation.matches) {
            card.setAttribute('role', 'button');
            card.setAttribute('tabindex', '0');
            card.setAttribute('aria-haspopup', 'dialog');
            card.setAttribute('aria-controls', 'saasBookModalDialog');
            card.setAttribute('aria-label', `Lihat detail ${card.dataset.title || 'buku'}`);
        } else {
            card.removeAttribute('role');
            card.removeAttribute('tabindex');
            card.removeAttribute('aria-haspopup');
            card.removeAttribute('aria-controls');
            card.removeAttribute('aria-label');
        }
    });
}
syncFavoriteCardActivation();
favoriteCardDesktopActivation.addEventListener('change', syncFavoriteCardActivation);

function revealFavoriteEmptyState(emptyContainer) {
    if (!emptyContainer) return;
    document.querySelector('.ul-content')?.classList.add('favorites-empty-state');
    document.querySelector('.ufav-page-shell')?.classList.add('favorites-empty-state');
    emptyContainer.classList.add('favorites-empty-state');
    emptyContainer.classList.add('favorites-empty-state-after-delete');
    emptyContainer.classList.remove('ufav-hidden');
    emptyContainer.style.removeProperty('transform');

    if (window.matchMedia('(max-width: 620px)').matches) {
        emptyContainer.classList.remove('ufav-fade-in');
        emptyContainer.style.animation = 'none';
        emptyContainer.style.opacity = '1';
        const resetEmptyFavoritesScroll = () => {
            const scrollingElement = document.scrollingElement;
            if (scrollingElement) scrollingElement.scrollTop = 0;
            document.documentElement.scrollTop = 0;
            document.body.scrollTop = 0;
        };
        requestAnimationFrame(() => {
            emptyContainer.style.removeProperty('animation');
            resetEmptyFavoritesScroll();
            requestAnimationFrame(resetEmptyFavoritesScroll);
        });
        window.setTimeout(resetEmptyFavoritesScroll, 80);
    } else {
        emptyContainer.classList.add('ufav-fade-in');
    }
}

function removeFav(btn, bookId) {
    if (btn) {
        btn.disabled = true;
        btn.classList.add('is-loading');
        btn.setAttribute('aria-busy', 'true');
        const label = btn.querySelector('span');
        if (label) label.textContent = 'Menghapus...';
    }
    const card = document.getElementById('favCard' + bookId);

    fetch('/user/favorites/toggle', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ book_id: bookId }),
    })
    .then(r => {
        if (!r.ok) throw new Error('Request favorit gagal');
        return r.json();
    })
    .then(data => {
        if (!card) return;
        if (data.favorited !== false) throw new Error('Status favorit tidak berubah menjadi nonaktif');

        // Animate the card out after the server confirms the removal.
        card.classList.add('ufav-card-exit');

        setTimeout(() => {
            card.remove();

            const remainingCards = document.querySelectorAll('.ufav-card');
            const countNum = document.getElementById('favCountNum');
            if (countNum) countNum.textContent = remainingCards.length;

            // 2. Jika seluruh buku favorit telah dihapus, transisi halus ke empty state (tanpa reload layar)
            if (remainingCards.length === 0) {
                document.getElementById('favHeaderAddBtn')?.remove();
                document.getElementById('favMobileAddBtn')?.remove();
                const listContainer = document.getElementById('favListContainer');
                const emptyContainer = document.getElementById('favEmptyStateContainer');
                if (listContainer) {
                    listContainer.style.transition = 'opacity 0.22s ease, transform 0.22s ease';
                    listContainer.style.opacity = '0';
                    listContainer.style.transform = 'translateY(-10px)';
                    setTimeout(() => {
                        listContainer.remove();
                        revealFavoriteEmptyState(emptyContainer);
                    }, 220);
                }
            }
        }, 340);

        showToast('Buku dihapus dari favorit', 'success');
        const removedToast = [...document.querySelectorAll('#ulToastContainer .ul-toast')]
            .find((toast) => toast.textContent.trim() === 'Buku dihapus dari favorit');
        const removedToastIcon = removedToast?.querySelector('svg');
        if (removedToastIcon) {
            removedToastIcon.innerHTML = '<circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/>';
        }
    })
    .catch(() => {
        if (card) card.classList.remove('ufav-card-exit');
        if (btn) {
            btn.disabled = false;
            btn.classList.remove('is-loading');
            btn.removeAttribute('aria-busy');
            const label = btn.querySelector('span');
            if (label) label.textContent = 'Hapus';
        }
        showToast('Gagal menghapus favorit', 'error');
    });
}

function removeFavoriteCardFromList(card) {
    if (!card) return;
    card.classList.add('ufav-card-exit');

    setTimeout(() => {
        card.remove();
        const remainingCards = document.querySelectorAll('.ufav-card');
        const countNum = document.getElementById('favCountNum');
        if (countNum) countNum.textContent = remainingCards.length;

        if (remainingCards.length === 0) {
            document.getElementById('favHeaderAddBtn')?.remove();
            document.getElementById('favMobileAddBtn')?.remove();
            const listContainer = document.getElementById('favListContainer');
            const emptyContainer = document.getElementById('favEmptyStateContainer');
            if (listContainer) {
                listContainer.style.transition = 'opacity 0.22s ease, transform 0.22s ease';
                listContainer.style.opacity = '0';
                listContainer.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    listContainer.remove();
                    revealFavoriteEmptyState(emptyContainer);
                }, 220);
            }
        }
    }, 340);
}

function openFavoriteBook(card) {
    if (!card) return;

    // Show the shared catalog popup immediately using data already on this favorite card.
    openCatalogModal(card);
    refreshFavoriteBookModalData(card);
}

async function refreshFavoriteBookModalData(card) {
    try {
        const params = new URLSearchParams({ ajax: '1', search: card.dataset.title || '' });
        const response = await fetch(`{{ route('user.catalog') }}?${params.toString()}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        });
        if (response.ok) {
            const result = await response.json();
            if (result.success && result.grid_html) {
                const catalogDoc = new DOMParser().parseFromString(result.grid_html, 'text/html');
                const catalogCard = Array.from(catalogDoc.querySelectorAll('.saas-book-card'))
                    .find(item => item.dataset.id === card.dataset.id);
                if (catalogCard) {
                    Object.assign(card.dataset, catalogCard.dataset, { fav: '1' });

                    // Refresh exact availability details only if the user still has this book open.
                    const modalIsOpen = document.getElementById('saasBookModalBackdrop')?.classList.contains('active');
                    if (modalIsOpen && String(activeBookId) === String(card.dataset.id)) {
                        openCatalogModal(card);
                    }
                }
            }
        }
    } catch (error) {
        // Fall back to the favorite card's current book fields if catalog data cannot be refreshed.
    }
}
</script>
@include('user.partials.catalog-book-modal-scripts')
@endpush
