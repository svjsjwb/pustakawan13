<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title', 'Perpustakaan Tiga Serangkai')
    </title>

    {{-- =====================================================
         GLOBAL STYLE
    ====================================================== --}}

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/activity-popup.css') }}">

    {{-- Admin pages keep the default light theme; user theme preference is separate. --}}
    <script nonce="{{ $cspNonce }}">
        document.documentElement.removeAttribute('data-theme');
        document.documentElement.removeAttribute('data-density');
    </script>

    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/responsive-overrides.css') }}?v={{ file_exists(public_path('css/responsive-overrides.css')) ? filemtime(public_path('css/responsive-overrides.css')) : time() }}">
    <link rel="stylesheet" href="{{ asset('css/dark-theme.css') }}?v={{ file_exists(public_path('css/dark-theme.css')) ? filemtime(public_path('css/dark-theme.css')) : time() }}">

</head>


<body>

<div class="app">

    {{-- =====================================================
         ADMIN NAVBAR
    ====================================================== --}}

    @include('partials.navbar')


    {{-- =====================================================
         MAIN CONTENT
    ====================================================== --}}

    <main class="content">

        @yield('content')

    </main>


    {{-- =====================================================
         FOOTER
    ====================================================== --}}

    @include('partials.footer')

</div>

{{-- Shopee-Style Activity / Announcement Popup --}}
@include('partials.activity-popup')

{{-- =====================================================
     GLOBAL JAVASCRIPT
====================================================== --}}

<script src="{{ asset('js/app.js') }}"></script>
@vite(['resources/js/echo.js'])


{{-- =====================================================
     PAGE JAVASCRIPT
====================================================== --}}

@stack('scripts')


{{-- =====================================================
     PROTECTED PAGE
====================================================== --}}

<script nonce="{{ $cspNonce }}">

window.addEventListener('pageshow', function (event) {

    if (event.persisted) {

        window.location.reload();

    }

});

</script>


</body>

</html>