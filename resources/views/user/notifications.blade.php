@extends('layouts.user')
@section('title', 'Notifikasi – Perpustakaan Tiga Serangkai')
@section('page-title', 'Notifikasi')

@push('styles')
<style>
.notif-page-container {
    max-width: 900px;
    margin: 0 auto;
    padding: 24px 16px 48px;
}

/* Header Section */
.notif-page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border, #e2e8f0);
}

.notif-header-title-group h1 {
    font-size: 26px;
    font-weight: 800;
    font-family: 'Poppins', sans-serif;
    color: var(--text, #0f172a);
    margin: 0 0 4px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.notif-header-title-group p {
    font-size: 14px;
    color: var(--text-muted, #64748b);
    margin: 0;
}

.notif-mark-all-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    font-size: 13.5px;
    font-weight: 700;
    color: #0f766e;
    background: rgba(15, 118, 110, 0.08);
    border: 1.5px solid rgba(15, 118, 110, 0.2);
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    font-family: inherit;
}

.notif-mark-all-btn:hover {
    background: #0f766e;
    color: #ffffff;
    box-shadow: 0 4px 14px rgba(15, 118, 110, 0.25);
    transform: translateY(-1px);
}

.notif-mark-all-btn:active {
    transform: translateY(0);
}
[data-theme="dark"] .notif-mark-all-btn {
    color: #a6e8df;
    background: rgba(57, 143, 136, .2);
    border-color: rgba(166, 232, 223, .42);
}
[data-theme="dark"] .notif-mark-all-btn:hover,
[data-theme="dark"] .notif-mark-all-btn:focus-visible {
    color: #ffffff;
    background: #278f87;
    border-color: #65d8ca;
    box-shadow: 0 4px 14px rgba(45, 212, 191, .22);
    outline: none;
}

/* Tabs */
.notif-tabs {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 24px;
    overflow-x: auto;
    padding-bottom: 4px;
}

.notif-tab {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 18px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--text-muted, #64748b);
    background: var(--surface, #ffffff);
    border: 1.5px solid var(--border, #e2e8f0);
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.notif-tab:hover {
    background: rgba(15, 118, 110, 0.05);
    color: #0f766e;
    border-color: rgba(15, 118, 110, 0.3);
}

.notif-tab.active {
    background: linear-gradient(135deg, #0f766e, #14b8a6);
    color: #ffffff;
    border-color: transparent;
    font-weight: 700;
    box-shadow: 0 4px 12px rgba(15, 118, 110, 0.25);
}

.notif-tab-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 2px 7px;
    font-size: 11.5px;
    font-weight: 700;
    border-radius: 9999px;
    background: rgba(0, 0, 0, 0.08);
    color: inherit;
}

.notif-tab.active .notif-tab-badge {
    background: rgba(255, 255, 255, 0.25);
    color: #ffffff;
}

/* Card List */
.notif-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

/* Card item */
.notif-card {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 18px 22px;
    background: var(--surface, #ffffff);
    border: 1px solid var(--border, #e2e8f0);
    border-left: 4px solid transparent;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    position: relative;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

.notif-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
}

.notif-card.unread {
    background: rgba(15, 118, 110, 0.025);
}

.notif-card.is-read {
    opacity: 0.88;
}

/* Status colors */
/* 1. HIJAU = Disetujui */
.notif-card.status-approved {
    border-left-color: #16a34a;
}
.notif-card.status-approved .notif-icon-box {
    background: rgba(22, 163, 74, 0.12);
    color: #16a34a;
}
.notif-card.status-approved .notif-status-pill {
    background: rgba(22, 163, 74, 0.12);
    color: #16a34a;
    border: 1px solid rgba(22, 163, 74, 0.25);
}

/* 2. KUNING = Menunggu */
.notif-card.status-pending {
    border-left-color: #f59e0b;
}
.notif-card.status-pending .notif-icon-box {
    background: rgba(245, 158, 11, 0.12);
    color: #d97706;
}
.notif-card.status-pending .notif-status-pill {
    background: rgba(245, 158, 11, 0.12);
    color: #b45309;
    border: 1px solid rgba(245, 158, 11, 0.25);
}

/* 3. MERAH = Ditolak */
.notif-card.status-rejected {
    border-left-color: #dc2626;
}
.notif-card.status-rejected .notif-icon-box {
    background: rgba(220, 38, 38, 0.12);
    color: #dc2626;
}
.notif-card.status-rejected .notif-status-pill {
    background: rgba(220, 38, 38, 0.12);
    color: #dc2626;
    border: 1px solid rgba(220, 38, 38, 0.25);
}

/* 4. BIRU = Informasi / Pengumuman */
.notif-card.status-info {
    border-left-color: #2563eb;
}
.notif-card.status-info .notif-icon-box {
    background: rgba(37, 99, 235, 0.12);
    color: #2563eb;
}
.notif-card.status-info .notif-status-pill {
    background: rgba(37, 99, 235, 0.12);
    color: #1d4ed8;
    border: 1px solid rgba(37, 99, 235, 0.25);
}

[data-theme="dark"] .notif-card.status-approved .notif-icon-box,
[data-theme="dark"] .notif-card.status-approved .notif-status-pill {
    background: rgba(34, 197, 94, .18);
    color: #4ade80;
    border-color: rgba(74, 222, 128, .38);
}
[data-theme="dark"] .notif-card.status-pending .notif-icon-box,
[data-theme="dark"] .notif-card.status-pending .notif-status-pill {
    background: rgba(245, 158, 11, .18);
    color: #fbbf24;
    border-color: rgba(251, 191, 36, .4);
}
[data-theme="dark"] .notif-card.status-rejected .notif-icon-box,
[data-theme="dark"] .notif-card.status-rejected .notif-status-pill {
    background: rgba(239, 68, 68, .18);
    color: #f87171;
    border-color: rgba(248, 113, 113, .4);
}
[data-theme="dark"] .notif-card.status-info .notif-icon-box,
[data-theme="dark"] .notif-card.status-info .notif-status-pill {
    background: rgba(59, 130, 246, .18);
    color: #93c5fd;
    border-color: rgba(147, 197, 253, .38);
}

/* Icon Box */
.notif-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.notif-icon-box svg {
    width: 22px;
    height: 22px;
}

/* Content Area */
.notif-content {
    flex: 1;
    min-width: 0;
}

.notif-content-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 6px;
    flex-wrap: wrap;
}

.notif-title-row {
    display: flex;
    align-items: center;
    gap: 8px;
}

.notif-card-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--text, #0f172a);
    margin: 0;
    line-height: 1.35;
}

.notif-unread-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #0f766e;
    box-shadow: 0 0 6px rgba(15, 118, 110, 0.6);
    flex-shrink: 0;
}

.notif-status-pill {
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    flex-shrink: 0;
}

.notif-card-desc {
    font-size: 13.5px;
    color: var(--text-muted, #475569);
    line-height: 1.55;
    margin: 0 0 10px;
    word-break: break-word;
}

.notif-meta-row {
    display: flex;
    align-items: center;
    gap: 16px;
    font-size: 12px;
    color: var(--text-muted, #94a3b8);
}

.notif-time-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-weight: 500;
}

/* Empty State */
.notif-empty-box {
    text-align: center;
    padding: 64px 24px;
    background: var(--surface, #ffffff);
    border: 1px solid var(--border, #e2e8f0);
    border-radius: 20px;
    margin-top: 12px;
}

.notif-empty-icon {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: rgba(15, 118, 110, 0.1);
    color: #0f766e;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
}

.notif-empty-icon svg {
    width: 32px;
    height: 32px;
}

.notif-empty-box h3 {
    font-size: 18px;
    font-weight: 800;
    color: var(--text, #0f172a);
    margin: 0 0 6px;
    font-family: 'Poppins', sans-serif;
}

.notif-empty-box p {
    font-size: 14px;
    color: var(--text-muted, #64748b);
    max-width: 360px;
    margin: 0 auto;
}

/* Pagination container */
.notif-pagination {
    margin-top: 28px;
    display: flex;
    justify-content: center;
}
.notif-pagination .ucat-pagination-nav {
    margin-top: 0;
}
.notif-pagination .ucat-pagination-nav > :first-child,
.notif-pagination .ucat-pagination-nav > :last-child {
    width: 92px;
    padding: 0 14px;
}


.notif-back-wrap {
    display: flex;
    justify-content: center;
    margin-top: 32px;
}

.notif-back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 18px;
    border: 1px solid rgba(15, 118, 110, 0.35);
    border-radius: 9999px;
    background: #ffffff;
    color: #0f766e;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    text-decoration: none;
    cursor: pointer;
    transition: background 0.25s ease, color 0.25s ease, box-shadow 0.25s ease;
}

.notif-back-btn span:first-child {
    transition: transform 0.25s ease;
}

.notif-back-btn:hover {
    background: #0f766e;
    color: #ffffff;
    box-shadow: 0 6px 16px rgba(15, 118, 110, 0.2);
}

.notif-back-btn:hover span:first-child {
    transform: translateX(-3px);
}

.notif-day-divider { display: flex; align-items: center; justify-content: space-between; min-height: 40px; padding: 0 14px; color: #263c55; background: #f8fafc; font: 700 11px 'Inter', sans-serif; letter-spacing: .04em; }
.notif-day-count { padding: 4px 8px; border-radius: 999px; color: #079779; background: #e7faf3; font-size: 10px; font-weight: 600; letter-spacing: 0; }
.notif-loaded-status { display: flex; justify-content: center; align-items: center; gap: 8px; padding: 22px 12px 12px; color: #94a3b8; font: 500 12px 'Inter', sans-serif; }
.notif-loaded-status svg { width: 13px; height: 13px; flex: 0 0 auto; color: #00a77d; }
.notif-mobile-toolbar, .notif-mobile-controls { display: none; }
.notif-scroll-area, .notif-scroll-content { display: contents; }

@media (max-width: 680px) {
    .notif-empty-box[hidden],
    .notif-loaded-status[hidden],
    .notif-filter-empty[hidden],
    .notif-day-divider[hidden],
    .notif-day-count[hidden],
    .notif-card[hidden] { display: none !important; }
    .notif-filter-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin: auto;
        padding: 24px 18px;
        text-align: center;
        color: #64748b;
    }
    .notif-filter-empty-icon {
        display: grid;
        width: 44px;
        height: 44px;
        margin-bottom: 12px;
        place-items: center;
        border-radius: 50%;
        background: #edf5f2;
        color: #718b82;
    }
    .notif-filter-empty-icon svg { width: 22px; height: 22px; }
    .notif-filter-empty h3 {
        margin: 0 0 5px;
        color: #344b49;
        font: 650 15px/1.35 'Inter', sans-serif;
    }
    .notif-filter-empty p {
        max-width: 300px;
        margin: 0;
        color: #82908f;
        font: 400 12px/1.5 'Inter', sans-serif;
    }
    html:has(.notif-page-container),
    body:has(.notif-page-container) { height: 100%; overflow: hidden; }
    body:has(.notif-page-container) .eg-navbar,
    body:has(.notif-page-container) .user-mobile-bottom-nav,
    body:has(.notif-page-container) .user-mobile-copyright,
    body:has(.notif-page-container) .site-footer { display: none !important; }
    body:has(.notif-page-container) .ul-content { min-height: 0 !important; padding: 0 !important; }
    .notif-page-container { position: fixed; inset: 0; display: flex; width: 100%; height: 100vh; height: 100dvh; min-height: 0; max-width: none; flex-direction: column; box-sizing: border-box; margin: 0; padding: env(safe-area-inset-top, 0px) 0 0; overflow: hidden; background: #fff; }
    .notif-page-header { display: none; }
    .notif-mobile-toolbar { position: relative; z-index: 30; display: grid; flex: 0 0 54px; grid-template-columns: 36px minmax(0, 1fr) auto; align-items: center; gap: 8px; height: 54px; min-height: 54px; box-sizing: border-box; padding: 6px 12px; background: rgba(255,255,255,.98); border-bottom: 1px solid #edf1f5; }
    .notif-mobile-controls { position: relative; z-index: 29; display: block; flex: 0 0 auto; box-sizing: border-box; padding: 8px 12px 9px; background: #fff; border-bottom: 0; }
    .notif-mobile-controls::after { content: ''; position: absolute; right: 12px; bottom: 0; left: 12px; height: 1px; background: #edf1f5; }
    .notif-mobile-back { display: grid; place-items: center; width: 34px; height: 34px; border: 0; border-radius: 50%; color: #334b64; background: #fff; box-shadow: none; text-decoration: none; }
    .notif-mobile-title { display: flex; align-items: center; gap: 7px; min-width: 0; margin: 0; color: #172b43; font: 700 16px/1.2 'Inter', sans-serif; white-space: nowrap; }
    .notif-mobile-total { padding: 4px 8px; border-radius: 999px; color: #fff; background: #00977f; font-size: 11px; font-weight: 700; }
    .notif-mobile-mark-all { display: inline-flex; align-items: center; gap: 4px; padding: 6px 0 6px 4px; border: 0; color: #008b79; background: transparent; font: 600 11px/1.2 'Inter', sans-serif; white-space: nowrap; }
    .notif-mobile-tabs { display: flex; width: 100%; min-width: 0; gap: 4px; margin-bottom: 10px; overflow-x: auto; overscroll-behavior-x: contain; touch-action: pan-x; scrollbar-width: none; }
    .notif-mobile-tabs::-webkit-scrollbar { display: none; }
    .notif-mobile-tab { display: inline-flex; box-sizing: border-box; flex: 0 0 auto; width: auto; height: 32px; min-height: 32px; align-items: center; justify-content: center; gap: 5px; padding: 0 10px; border: 0; border-radius: 999px; color: #465a72; background: #f0f4f8; font: 500 11px/1 'Inter', sans-serif; text-decoration: none; white-space: nowrap; }
    .notif-mobile-controls .notif-mobile-tab { height: 32px !important; min-height: 32px !important; max-height: 32px !important; }
    .notif-mobile-tab.active { color: #fff; background: #008f7b; font-weight: 700; }
    .notif-mobile-tab-count { opacity: .85; }
    .notif-unread-indicator { color: #13b98b; font-size: 12px; line-height: 0; }
    .notif-primary-tabs { display: flex; flex: 0 0 auto; justify-content: flex-start; gap: 6px; }
    .notif-secondary-tabs { display: flex; flex: 0 0 auto; gap: 4px; }
    .notif-mobile-search { display: flex; box-sizing: border-box; width: 100%; min-width: 0; align-items: center; gap: 9px; height: 36px; padding: 0 12px; border-radius: 10px; color: #91a0b5; background: #f1f5f9; }
    .notif-mobile-search svg { width: 16px; height: 16px; flex: 0 0 auto; }
    .notif-mobile-search input { width: 100%; height: 100% !important; min-width: 0; min-height: 0 !important; border: 0; outline: 0; color: #24364d; background: transparent; font: 12px/1.2 'Inter', sans-serif !important; }
    .notif-mobile-search input:focus, .notif-mobile-search input:focus-visible { outline: none !important; outline-offset: 0 !important; border: 0 !important; box-shadow: none !important; }
    .notif-mobile-search input::placeholder { color: #91a0b5; }
    body.user-app-body .notif-page-container .notif-mobile-search input { font-size: 12px !important; line-height: 1.2 !important; }
    body.user-app-body .notif-page-container .notif-mobile-search input::placeholder { font-size: 12px !important; line-height: 1.2 !important; }
    .notif-scroll-area { display: block; box-sizing: border-box; flex: 1 1 0; min-height: 0; overflow-x: hidden; overflow-y: auto; overscroll-behavior-y: contain; -webkit-overflow-scrolling: touch; scrollbar-width: none; padding-bottom: env(safe-area-inset-bottom, 0px); }
    .notif-scroll-area::-webkit-scrollbar { display: none; }
    .notif-scroll-content { display: flex; min-height: 100%; flex-direction: column; }
    .notif-list { flex: 0 0 auto; gap: 0; }
    .notif-day-divider { min-height: 34px; padding: 0 12px; font: 600 10px 'Inter', sans-serif; }
    .notif-day-count { padding: 4px 7px; font-size: 9px; }
    .notif-card { gap: 9px; padding: 11px 12px 11px 8px; border: 0; border-left: 4px solid transparent; border-bottom: 1px solid #edf2f6; border-radius: 0; box-shadow: none; }
    .notif-card:hover { transform: none; box-shadow: none; }
    .notif-icon-box { width: 30px; height: 30px; border-radius: 14px; }
    .notif-icon-box svg { width: 16px; height: 16px; }
    .notif-content-header { gap: 5px; margin-bottom: 3px; }
    .notif-title-row { min-width: 0; padding-right: 14px; }
    .notif-card-title { font-size: 12px; line-height: 1.3; }
    .notif-status-pill { padding: 3px 6px; font-size: 8px; }
    .notif-card-desc { margin-bottom: 5px; font-size: 11px; line-height: 1.4; }
    .notif-meta-row { gap: 8px; font-size: 10px; }
    .notif-time-badge { gap: 4px; flex-wrap: wrap; }
    .notif-unread-dot { position: absolute; top: 20px; right: 14px; width: 7px; height: 7px; }
    .notif-back-wrap { display: none; }
    .notif-pagination { padding: 0 12px; }
    .notif-loaded-status { min-height: 50px; box-sizing: border-box; flex: 0 0 auto; margin-top: auto; padding: 12px 12px; border-top: 1px solid #f1f5f9; font-size: 11px; }
    .notif-empty-box h3 { font-size: 17px; line-height: 1.3; }
    .notif-empty-box p { font-size: 13px; line-height: 1.5; }
}
</style>
@endpush

@section('content')
<div class="notif-page-container">
    {{-- Header --}}
    <div class="notif-page-header">
        <div class="notif-header-title-group">
            <h1>
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#0f766e" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
                Notifikasi
            </h1>
            <p>Kelola seluruh aktivitas akun Anda</p>
        </div>

        <div>
            <button type="button" class="notif-mark-all-btn" id="btnPageMarkAll" onclick="pageMarkAllAsRead()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span>Tandai Semua Dibaca</span>
            </button>
        </div>
    </div>

    <div class="notif-mobile-toolbar">
        <a href="{{ $returnUrl }}" class="notif-mobile-back" aria-label="Kembali">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"></path></svg>
        </a>
        <h1 class="notif-mobile-title">Notifikasi <span class="notif-mobile-total">{{ $totalCount }} Total</span></h1>
        <button type="button" class="notif-mobile-mark-all" onclick="pageMarkAllAsRead()" aria-label="Tandai semua dibaca">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M22 10.5V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12.5"></path>
                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                <path d="m16 19 2 2 4-4"></path>
            </svg>
            <span>Tandai Dibaca</span>
        </button>
    </div>

    @php
    $reservationCount = $notifications->filter(function ($item) {
            $text = strtolower(($item->type ?? '') . ' ' . ($item->title ?? '') . ' ' . ($item->message ?? ''));
            return str_contains($text, 'reserv');
        })->count();
    $borrowingCount = $notifications->filter(function ($item) {
            $text = strtolower(($item->type ?? '') . ' ' . ($item->title ?? '') . ' ' . ($item->message ?? ''));
            return !str_contains($text, 'reserv') && (str_contains($text, 'pinjam') || str_contains($text, 'kembali') || str_contains($text, 'perpanjang'));
        })->count();
    $informationCount = $notifications->count() - $reservationCount - $borrowingCount;
    @endphp
    <div class="notif-mobile-controls">
        <nav class="notif-mobile-tabs" aria-label="Filter notifikasi" data-server-tab="{{ ($tab ?? 'all') === 'unread' ? 'unread' : 'all' }}">
            <div class="notif-primary-tabs">
                <a class="notif-mobile-tab {{ ($tab ?? 'all') === 'all' ? 'active' : '' }}" data-notif-all href="{{ route('user.notifications', array_filter(['tab' => 'all', 'from' => request('from')])) }}">Semua <span class="notif-mobile-tab-count">(&nbsp;{{ $totalCount }}&nbsp;)</span></a>
                <a class="notif-mobile-tab {{ ($tab ?? '') === 'unread' ? 'active' : '' }}" data-notif-filter="unread" href="{{ route('user.notifications', array_filter(['tab' => 'unread', 'from' => request('from')])) }}">Belum Dibaca @if($unreadCount > 0)<span class="notif-unread-indicator" aria-hidden="true">●</span>@endif<span class="notif-mobile-tab-count">(&nbsp;<span data-notif-unread-count>{{ $unreadCount }}</span>&nbsp;)</span></a>
                <button type="button" class="notif-mobile-tab" data-notif-filter="reservation">Reservasi <span class="notif-mobile-tab-count">(&nbsp;<span data-notif-category-count="reservation">{{ $reservationCount }}</span>&nbsp;)</span></button>
            </div>
            <div class="notif-secondary-tabs">
                <button type="button" class="notif-mobile-tab" data-notif-filter="borrowing">Peminjaman <span class="notif-mobile-tab-count">(&nbsp;<span data-notif-category-count="borrowing">{{ $borrowingCount }}</span>&nbsp;)</span></button>
                <button type="button" class="notif-mobile-tab" data-notif-filter="information">Informasi <span class="notif-mobile-tab-count">(&nbsp;<span data-notif-category-count="information">{{ $informationCount }}</span>&nbsp;)</span></button>
            </div>
        </nav>
        <label class="notif-mobile-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
            <input id="notifMobileSearch" type="search" placeholder="Cari judul buku atau riwayat notifikasi..." autocomplete="off">
        </label>
    </div>

    <div class="notif-scroll-area">
        <div class="notif-scroll-content">
    {{-- Notification List --}}
    @if($notifications->count() > 0)
        <div class="notif-list" id="notificationsList" data-load-state="complete" data-loaded-count="{{ $notifications->count() }}">
            @php $previousGroup = null; @endphp
            @foreach($notifications as $n)
                @php
                    $date = $n->created_at;
                    if (!$date || $date->isToday()) {
                        $dateGroup = 'HARI INI';
                    } elseif ($date->isYesterday()) {
                        $dateGroup = 'KEMARIN';
                    } elseif ($date->greaterThan(now()->subWeek())) {
                        $dateGroup = 'MINGGU INI';
                    } else {
                        $dateGroup = 'BULAN LALU';
                    }
                    $rawType = strtolower($n->type ?? '');
                    $rawTitle = strtolower($n->title ?? '');
                    $rawMsg = strtolower($n->message ?? '');
                    $toneClass = '';
                    $isOverdueNotification = str_contains($rawType, 'terlambat')
                        || str_contains($rawTitle, 'terlambat')
                        || str_contains($rawMsg, 'terlambat')
                        || str_contains($rawTitle, 'jatuh tempo')
                        || str_contains($rawMsg, 'jatuh tempo')
                        || str_contains($rawType, 'reminder')
                        || str_contains($rawTitle, 'pengingat');

                    // Determine Status: approved, pending, rejected, info
                    if (str_contains($rawType, 'approved') || str_contains($rawTitle, 'disetujui') || str_contains($rawMsg, 'disetujui') || str_contains($rawType, 'ready') || str_contains($rawTitle, 'siap')) {
                        $statusClass = 'status-approved';
                        $statusLabel = 'Disetujui';
                    } elseif (str_contains($rawType, 'pending') || str_contains($rawType, 'waiting') || str_contains($rawTitle, 'menunggu') || str_contains($rawMsg, 'menunggu')) {
                        $statusClass = 'status-pending';
                        $statusLabel = 'Menunggu';
                    } elseif (str_contains($rawType, 'rejected') || str_contains($rawTitle, 'ditolak') || str_contains($rawMsg, 'ditolak')) {
                        $statusClass = 'status-rejected';
                        $statusLabel = 'Ditolak';
                    } elseif ($isOverdueNotification) {
                        $statusClass = 'status-rejected';
                        $toneClass = 'status-overdue';
                        $statusLabel = 'Terlambat';
                    } elseif (str_contains($rawType, 'success') || str_contains($rawTitle, 'berhasil') || str_contains($rawMsg, 'berhasil')) {
                        $statusClass = 'status-info';
                        $toneClass = 'status-success';
                        $statusLabel = 'Berhasil';
                    } else {
                        $statusClass = 'status-info';
                        $statusLabel = 'Informasi';
                    }
                    if (str_contains($rawType . ' ' . $rawTitle . ' ' . $rawMsg, 'reserv')) {
                        $categoryLabel = 'Reservasi';
                    } elseif (str_contains($rawType . ' ' . $rawTitle . ' ' . $rawMsg, 'pinjam') || str_contains($rawType . ' ' . $rawTitle . ' ' . $rawMsg, 'kembali') || str_contains($rawType . ' ' . $rawTitle . ' ' . $rawMsg, 'perpanjang')) {
                        $categoryLabel = 'Peminjaman';
                    } else {
                        $categoryLabel = 'Informasi';
                    }
                @endphp

                @if($dateGroup !== $previousGroup)
                    <div class="notif-day-divider">{{ $dateGroup }}@if($dateGroup === 'HARI INI' && $unreadCount > 0)<span class="notif-day-count">{{ $unreadCount }} Notifikasi Baru</span>@endif</div>
                    @php $previousGroup = $dateGroup; @endphp
                @endif

                <div class="notif-card {{ $statusClass }} {{ $toneClass }} {{ $n->is_read ? 'is-read' : 'unread' }}"
                     id="notifCard-{{ $n->id }}"
                     data-id="{{ $n->id }}"
                     data-category="{{ $categoryLabel === 'Reservasi' ? 'reservation' : ($categoryLabel === 'Peminjaman' ? 'borrowing' : 'information') }}">
                    <div class="notif-icon-box">
                        @if($statusClass === 'status-approved')
                            {{-- Check circle --}}
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        @elseif($statusClass === 'status-pending')
                            {{-- Clock / Waiting --}}
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        @elseif($statusClass === 'status-rejected')
                            {{-- X Circle / Alert --}}
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="15" y1="9" x2="9" y2="15"></line>
                                <line x1="9" y1="9" x2="15" y2="15"></line>
                            </svg>
                        @else
                            {{-- Info / Announcement --}}
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                        @endif
                    </div>

                    <div class="notif-content">
                        <div class="notif-content-header">
                            <div class="notif-title-row">
                                <h3 class="notif-card-title">{{ $n->title }}</h3>
                                @if(!$n->is_read)
                                    <span class="notif-unread-dot" title="Notifikasi baru"></span>
                                @endif
                            </div>
                        </div>

                        <p class="notif-card-desc">{{ $n->message }}</p>

                        <div class="notif-meta-row">
                            <span class="notif-time-badge">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                {{ $n->created_at ? $n->created_at->diffForHumans() : 'Baru saja' }}
                            </span>
                            <span aria-hidden="true">•</span>
                            <span class="notif-status-pill">{{ $categoryLabel }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="notif-loaded-status"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="m8.5 12 2.2 2.2 4.8-4.8"></path></svg> Semua notifikasi telah dimuat</div>
    @else
        <div class="notif-empty-box">
            <div class="notif-empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
            </div>
            <h3>Tidak Ada Notifikasi</h3>
            <p>
                Belum ada pemberitahuan aktivitas akun untuk Anda saat ini.
            </p>
        </div>
    @endif
    <div class="notif-filter-empty" id="notifFilterEmpty" role="status" aria-live="polite" hidden>
        <div class="notif-filter-empty-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"></path>
                <path d="M10 21h4"></path>
            </svg>
        </div>
        <h3 id="notifFilterEmptyTitle">Tidak ada notifikasi</h3>
        <p id="notifFilterEmptyDescription">Belum ada notifikasi untuk ditampilkan.</p>
    </div>
        </div>
    </div>

    <div class="notif-back-wrap">
        <a href="{{ $returnUrl }}" class="notif-back-btn">
            <span aria-hidden="true">←</span>
            <span>Kembali</span>
        </a>
    </div>
</div>

<script>
function pageMarkAllAsRead() {
    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';

    fetch('/api/notifications/read-all', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(res => {
        if (res && res.success) {
            // Update UI on page
            document.querySelectorAll('.notif-card.unread').forEach(card => {
                card.classList.remove('unread');
                card.classList.add('is-read');
                const dot = card.querySelector('.notif-unread-dot');
                if (dot) dot.remove();
            });

            // Also update navbar badge
            const badgeCountEl = document.getElementById('egNotifBadgeCount');
            if (badgeCountEl) {
                badgeCountEl.textContent = '0';
                badgeCountEl.style.display = 'none';
            }
            const headerBadgeEl = document.getElementById('egNotifHeaderBadge');
            if (headerBadgeEl) {
                headerBadgeEl.style.display = 'none';
            }
            const unreadCount = document.querySelector('[data-notif-unread-count]');
            if (unreadCount) unreadCount.textContent = '0';
            document.querySelector('.notif-unread-indicator')?.remove();
            if (document.querySelector('.notif-mobile-tabs')?.dataset.serverTab === 'unread') {
                document.querySelectorAll('[data-notif-category-count]').forEach(count => { count.textContent = '0'; });
            }
            window.refreshNotificationFilters?.();

            if (window.showToast) {
                window.showToast('Notifikasi berhasil ditandai sudah dibaca', 'success');
            }
        }
    })
    .catch(() => {});
}

document.addEventListener('DOMContentLoaded', () => {
    const isMobileView = window.matchMedia('(max-width: 680px)').matches;
    if (!isMobileView) return;

    const search = document.getElementById('notifMobileSearch');
    const list = document.getElementById('notificationsList');
    const cards = [...(list?.querySelectorAll('.notif-card') || [])];
    const categoryButtons = [...document.querySelectorAll('[data-notif-filter]')];
    const categoryTabs = document.querySelector('.notif-mobile-tabs');
    const firstVisibleCategory = document.querySelector('[data-notif-filter="reservation"]');
    const allTab = document.querySelector('[data-notif-all]');
    const unreadTab = document.querySelector('.notif-mobile-tabs [data-notif-filter="unread"]');
    const serverEmptyBox = document.querySelector('.notif-empty-box');
    const filterEmptyBox = document.getElementById('notifFilterEmpty');
    const filterEmptyTitle = document.getElementById('notifFilterEmptyTitle');
    const filterEmptyDescription = document.getElementById('notifFilterEmptyDescription');
    const loadedStatus = document.querySelector('.notif-loaded-status');
    const serverTab = categoryTabs?.dataset.serverTab || 'all';
    let activeFilter = serverTab === 'unread' ? 'unread' : 'all';

    if (categoryTabs && firstVisibleCategory) {
        const tabsRect = categoryTabs.getBoundingClientRect();
        const categoryRect = firstVisibleCategory.getBoundingClientRect();
        categoryTabs.scrollLeft = Math.max(0, categoryTabs.scrollLeft + categoryRect.left - tabsRect.left - 38);
    }

    const updateActiveTab = () => {
        categoryButtons.forEach(item => item.classList.toggle('active', activeFilter === item.dataset.notifFilter));
        allTab?.classList.toggle('active', activeFilter === 'all' && serverTab === 'all');
        unreadTab?.classList.toggle('active', activeFilter === 'unread' || (activeFilter === 'all' && serverTab === 'unread'));
    };

    const applyFilters = () => {
        const query = (search?.value || '').trim().toLocaleLowerCase('id');
        let visibleCount = 0;
        cards.forEach(card => {
            const searchable = card.textContent.toLocaleLowerCase('id');
            const matchesQuery = !query || searchable.includes(query);
            const matchesFilter = activeFilter === 'all'
                || (activeFilter === 'unread' && card.classList.contains('unread'))
                || card.dataset.category === activeFilter;
            card.hidden = !(matchesQuery && matchesFilter);
            if (!card.hidden) visibleCount++;
        });
        list?.querySelectorAll('.notif-day-divider').forEach(divider => {
            let next = divider.nextElementSibling;
            let hasVisibleCard = false;
            let visibleUnreadCount = 0;
            while (next && !next.classList.contains('notif-day-divider')) {
                if (next.classList.contains('notif-card') && !next.hidden) {
                    hasVisibleCard = true;
                    if (next.classList.contains('unread')) visibleUnreadCount++;
                }
                next = next.nextElementSibling;
            }
            divider.hidden = !hasVisibleCard;
            const dayCount = divider.querySelector('.notif-day-count');
            if (dayCount) {
                dayCount.hidden = visibleUnreadCount === 0;
                dayCount.textContent = `${visibleUnreadCount} Notifikasi Baru`;
            }
        });

        const emptyMessages = {
            all: ['Tidak ada notifikasi', 'Belum ada notifikasi untuk ditampilkan.'],
            unread: ['Tidak ada notifikasi yang belum dibaca', 'Semua notifikasi sudah dibaca.'],
            reservation: ['Tidak ada notifikasi reservasi', 'Belum ada notifikasi reservasi untuk ditampilkan.'],
            borrowing: ['Tidak ada notifikasi peminjaman', 'Belum ada notifikasi peminjaman untuk ditampilkan.'],
            information: ['Tidak ada notifikasi informasi', 'Belum ada notifikasi informasi untuk ditampilkan.']
        };
        const emptyMessage = emptyMessages[activeFilter] || emptyMessages.all;
        if (filterEmptyTitle) filterEmptyTitle.textContent = emptyMessage[0];
        if (filterEmptyDescription) {
            filterEmptyDescription.textContent = query
                ? 'Tidak ada notifikasi yang cocok dengan pencarian ini.'
                : emptyMessage[1];
        }

        if (list) {
            if (filterEmptyBox) filterEmptyBox.hidden = visibleCount !== 0;
            const loadedCount = Number(list.dataset.loadedCount);
            const allNotificationsLoaded = list.dataset.loadState === 'complete'
                && Number.isFinite(loadedCount)
                && cards.length === loadedCount;
            if (loadedStatus) loadedStatus.hidden = !allNotificationsLoaded || visibleCount === 0;
        } else {
            const needsFilteredEmptyState = activeFilter !== 'all' || Boolean(query) || isMobileView;
            if (serverEmptyBox) serverEmptyBox.hidden = needsFilteredEmptyState;
            if (filterEmptyBox) filterEmptyBox.hidden = !needsFilteredEmptyState;
        }
    };

    search?.addEventListener('input', applyFilters);
    categoryButtons.forEach(button => button.addEventListener('click', event => {
        const selectedFilter = button.dataset.notifFilter;
        if (button.tagName === 'A') event.preventDefault();
        activeFilter = selectedFilter;
        updateActiveTab();
        applyFilters();
    }));
    updateActiveTab();
    window.refreshNotificationFilters = applyFilters;
    applyFilters();
});
</script>
@endsection
