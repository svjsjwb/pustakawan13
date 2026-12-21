<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Perpustakaan Tiga Serangkai</title>
    <meta name="description"
        content="Perpustakaan Tiga Serangkai – Temukan pengetahuan, jelajahi cerita, dan mulai perjalanan membacamu.">
    <meta name="theme-color" content="#020f10">
    <meta name="color-scheme" content="dark light">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="preload" as="image" href="{{ asset('images/bg-ts.jpeg') }}" fetchpriority="high">
    <link rel="stylesheet"
        href="{{ asset('css/landing.css') }}?v={{ file_exists(public_path('css/landing.css')) ? filemtime(public_path('css/landing.css')) : '1.0' }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/register.css') }}?v={{ file_exists(public_path('css/register.css')) ? filemtime(public_path('css/register.css')) : '1.0' }}">

    <style nonce="{{ $cspNonce }}">
        /* ============================================================
           CANVA PRESENTATION SEAMLESS STAGE ARCHITECTURE
           ============================================================ */
        html,
        body {
            width: 100%;
            height: 100%;
            height: 100vh;
            height: 100dvh;
            margin: 0;
            padding: 0;
            overflow: hidden !important;
            overscroll-behavior: none;
            background: #020f10;
            /* Asli Landing Page */
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
        }

        .viewport-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
            background: #020f10;
            /* Asli Landing Page */
        }

        /* ── Stage 1: Landing Stage (Desain Asli Utuh) ── */
        #landing-stage {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            height: 100vh;
            height: 100dvh;
            z-index: 10;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #020f10;
            cursor: pointer;
            touch-action: manipulation;
        }

        /* Elemen hero dimulai invisible — GSAP animasikan saat masuk */
        #landing-stage .hero-decor,
        #landing-stage .site-footer {
            opacity: 0;
        }

        /* Cross-document transition: fade antar halaman */
        @view-transition {
            navigation: auto;
        }

        ::view-transition-old(root) {
            animation: pageFadeOut 450ms ease-in both;
        }

        ::view-transition-new(root) {
            animation: pageFadeIn 450ms ease-out both;
        }

        @keyframes pageFadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }

        @keyframes pageFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @media (prefers-reduced-motion: reduce) {
            ::view-transition-old(root),
            ::view-transition-new(root) {
                animation: none;
            }
        }

        /* Mobile landing footer: retain only the copyright bar. */
        @media (max-width: 680px) {
            #landing-stage .site-footer {
                height: auto !important;
                min-height: 36px;
                flex: 0 0 auto !important;
                opacity: 1 !important;
                visibility: visible !important;
            }

            #landing-stage .site-footer::before,
            #landing-stage .site-footer .footer-top-wave,
            #landing-stage .site-footer .footer-main,
            #landing-stage .site-footer .footer-leaf-decor {
                display: none !important;
            }

            #landing-stage .site-footer .footer-bottom-wrap {
                display: flex;
                height: 36px;
                min-height: 36px;
                flex: 0 0 36px;
                padding: 5px 8px;
            }

            #landing-stage .site-footer .footer-copyright {
                font-size: 10px;
                letter-spacing: 0;
                opacity: 1 !important;
                visibility: visible !important;
            }
        }
    </style>
</head>

<body>

    <div class="viewport-wrapper">

        {{-- ============================================================
         STAGE 1: LANDING PAGE (Desain asli 100% utuh)
    ============================================================ --}}
        <div id="landing-stage">
            <div class="landing">
                <div class="landing-hero">
                    {{-- Background photo asli Landing Page --}}
                    <div class="hero-bg"></div>

                    {{-- Dark cinematic layer asli --}}
                    <div class="hero-overlay-dark"></div>

                    {{-- Teal color-grade asli --}}
                    <div class="hero-overlay-teal"></div>

                    {{-- Teal glow edges (vignette) asli --}}
                    <div class="hero-glow-edge"></div>

                    {{-- Futuristic corner decorations --}}
                    <div class="hero-decor" aria-hidden="true">
                        {{-- Top-left arcs --}}
                        <svg class="decor-arc decor-arc--tl" viewBox="0 0 200 200" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 180 Q0 0 180 0" stroke="rgba(94,234,212,0.22)" stroke-width="1.5"
                                fill="none" />
                            <path d="M0 140 Q0 0 140 0" stroke="rgba(94,234,212,0.14)" stroke-width="1"
                                fill="none" />
                            <path d="M0 100 Q0 0 100 0" stroke="rgba(94,234,212,0.09)" stroke-width="0.8"
                                fill="none" />
                            <circle cx="0" cy="0" r="6" fill="rgba(94,234,212,0.5)" />
                            <circle cx="0" cy="0" r="3" fill="rgba(94,234,212,0.9)" />
                        </svg>

                        {{-- Bottom-right arcs --}}
                        <svg class="decor-arc decor-arc--br" viewBox="0 0 200 200" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M200 20 Q200 200 20 200" stroke="rgba(94,234,212,0.22)" stroke-width="1.5"
                                fill="none" />
                            <path d="M200 60 Q200 200 60 200" stroke="rgba(94,234,212,0.14)" stroke-width="1"
                                fill="none" />
                            <path d="M200 100 Q200 200 100 200" stroke="rgba(94,234,212,0.09)" stroke-width="0.8"
                                fill="none" />
                            <circle cx="200" cy="200" r="6" fill="rgba(94,234,212,0.5)" />
                            <circle cx="200" cy="200" r="3" fill="rgba(94,234,212,0.9)" />
                        </svg>
                    </div>

                    {{-- Hero Content --}}
                    <div class="hero-content">
                        {{-- Logo TS putih besar --}}
                        <div class="hero-logo-wrap">
                            <img src="{{ asset('images/logo-ts-white.png') }}" alt="Logo TS Perpustakaan Tiga Serangkai"
                                class="hero-logo" draggable="false">
                        </div>

                        {{-- Title block --}}
                        <div class="hero-title-wrap">
                            <p class="hero-subtitle-top">PERPUSTAKAAN</p>
                            <h1 class="hero-title">TIGA SERANGKAI</h1>
                        </div>

                        {{-- Tagline --}}
                        <p class="hero-tagline">
                            Temukan pengetahuan, jelajahi cerita,<br>
                            dan mulai perjalanan membacamu.
                        </p>

                        {{-- Ornament ─── 📖 ─── --}}
                        <div class="hero-ornament" aria-hidden="true">
                            <span class="orn-line"></span>
                            <svg class="orn-book" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M2 4h6a4 4 0 0 1 4 4v12.5a5.5 5.5 0 0 0-4-1.5H2V4Z" />
                                <path d="M22 4h-6a4 4 0 0 0-4 4v12.5a5.5 5.5 0 0 1 4-1.5h6V4Z" />
                            </svg>
                            <span class="orn-line"></span>
                        </div>
                    </div>
                </div>

                {{-- FOOTER --}}
                @include('partials.footer')
            </div>
        </div>

        {{-- Login stage removed - users redirected to /login --}}

    </div>

    <script src="{{ asset('js/gsap.min.js') }}"></script>

    <script nonce="{{ $cspNonce }}">
        /* ── LANDING: Entrance + Direct Redirect to /login ── */
        (function() {
            'use strict';

            var landingStage = document.getElementById('landing-stage');
            var heroLogoWrap = document.querySelector('.hero-logo-wrap');
            var heroTitle = document.querySelector('.hero-title-wrap');
            var heroTagline = document.querySelector('.hero-tagline');
            var heroOrnament = document.querySelector('.hero-ornament');
            var heroDecor = document.querySelector('.hero-decor');
            var footer = document.querySelector('#landing-stage .site-footer');

            var isGsapReady = typeof gsap !== 'undefined';
            var isReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // ══════════════════════════════════════════════════════════
            // LANDING ENTRANCE (hero elements fade-in saat load)
            // ══════════════════════════════════════════════════════════
            if (isGsapReady && !isReducedMotion) {
                var entranceTl = gsap.timeline({
                    defaults: {
                        ease: 'power3.out',
                        force3D: true
                    }
                });

                if (heroDecor) {
                    entranceTl.fromTo(heroDecor, {
                        opacity: 0
                    }, {
                        opacity: 1,
                        duration: 0.6
                    }, 0);
                }
                if (footer) {
                    entranceTl.fromTo(footer, {
                        opacity: 0
                    }, {
                        opacity: 1,
                        duration: 0.7
                    }, 0.1);
                }
                if (heroLogoWrap) {
                    entranceTl.fromTo(heroLogoWrap, {
                        opacity: 0,
                        scale: 0.92,
                        y: 10
                    }, {
                        opacity: 1,
                        scale: 1,
                        y: 0,
                        duration: 0.75
                    }, 0.1);
                }
                if (heroTitle) {
                    entranceTl.fromTo(heroTitle, {
                        opacity: 0,
                        y: 18
                    }, {
                        opacity: 1,
                        y: 0,
                        duration: 0.65
                    }, 0.28);
                }
                if (heroTagline) {
                    entranceTl.fromTo(heroTagline, {
                        opacity: 0,
                        y: 14
                    }, {
                        opacity: 1,
                        y: 0,
                        duration: 0.55
                    }, 0.44);
                }
                if (heroOrnament) {
                    entranceTl.fromTo(heroOrnament, {
                        opacity: 0,
                        y: 8
                    }, {
                        opacity: 1,
                        y: 0,
                        duration: 0.45
                    }, 0.56);
                }
            } else {
                [heroLogoWrap, heroTitle, heroTagline, heroOrnament, heroDecor, footer].forEach(function(el) {
                    if (el) el.style.opacity = '1';
                });
            }

            // AUTO REDIRECT TO LOGIN (cross-document transition ditangani CSS)
            window.setTimeout(function() {
                window.location.replace("{{ route('login') }}");
            }, 1500);

        })();
    </script>

</body>

</html>
