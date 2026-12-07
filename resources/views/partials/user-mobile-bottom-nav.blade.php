@php
    $mobileNavHome = request()->routeIs('user.home', 'user.search', 'dashboard');
    $mobileNavCatalog = request()->routeIs('user.catalog*', 'catalog');
    $mobileNavLoans = request()->routeIs('user.loans*', 'user.borrowings', 'pinjam', 'borrowings.index', 'borrowings.extend');
    $mobileNavReservations = request()->routeIs('user.reservations*', 'reservations.index');
    $mobileNavHistory = request()->routeIs('user.history', 'history');
@endphp
<nav class="user-mobile-bottom-nav" aria-label="Navigasi utama">
    <a href="{{ route('user.home') }}" @class(['is-active' => $mobileNavHome]) @if($mobileNavHome) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 10 9-7 9 7"/><path d="M5 9v12h14V9M9 21v-7h6v7"/></svg><span>Beranda</span><i></i>
    </a>
    <a href="{{ route('user.catalog') }}" @class(['is-active' => $mobileNavCatalog]) @if($mobileNavCatalog) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg><span>Katalog</span><i></i>
    </a>
    <a href="{{ route('user.loans') }}" @class(['is-active' => $mobileNavLoans]) @if($mobileNavLoans) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h8M8 11h8M8 15h5"/></svg><span>Pinjam</span><i></i>
    </a>
    <a href="{{ route('user.reservations') }}" @class(['is-active' => $mobileNavReservations]) @if($mobileNavReservations) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18"/><circle cx="16.5" cy="15.5" r="2.5"/></svg><span>Reservasi</span><i></i>
    </a>
    <a href="{{ route('user.history') }}" @class(['is-active' => $mobileNavHistory]) @if($mobileNavHistory) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><span>Riwayat</span><i></i>
    </a>
</nav>
