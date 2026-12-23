<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="@yield('meta_description', 'Website resmi Dinas Arsip dan Perpustakaan Kota Semarang.')">

    <link rel="canonical" href="@yield('canonical_url', url()->current())">

    <meta property="og:title" content="@yield('og_title', 'Dinas Arsip dan Perpustakaan Kota Semarang')">

    <meta property="og:description" content="@yield('meta_description', 'Website resmi Dinas Arsip dan Perpustakaan Kota Semarang.')">

    <meta property="og:type" content="@yield('og_type', 'website')">

    <meta property="og:url" content="@yield('canonical_url', url()->current())">

    <title>
        @yield('title', 'Dinas Arsip dan Perpustakaan Kota Semarang')
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="public-site">

    {{-- Skip link untuk aksesibilitas --}}
    <a href="#main-content" class="public-skip-link">
        Lewati ke konten utama
    </a>

    {{-- =====================================================
         HEADER
         ===================================================== --}}
    <header class="public-header">

        <div class="public-container public-header-inner">

            {{-- Brand --}}
            <a href="{{ url('/') }}" class="public-brand" aria-label="Beranda Dinas Arsip dan Perpustakaan Kota Semarang">

                <img src="{{ asset('images/brand/logo-pemkot-semarang.png') }}" alt="Lambang Pemerintah Kota Semarang" class="public-brand-logo" width="56" height="56">

                <div class="public-brand-text">
                    <span class="public-brand-government">
                        Pemerintah Kota Semarang
                    </span>

                    <span class="public-brand-name">
                        Dinas Arsip dan Perpustakaan
                    </span>

                    <span class="public-brand-city">
                        Kota Semarang
                    </span>
                </div>

            </a>


            {{-- =================================================
                 DESKTOP NAVIGATION
                 ================================================= --}}
            <nav class="public-navigation" aria-label="Navigasi utama">

                @foreach ($menus as $menu)
                    @if ($menu->children->isNotEmpty())
                        <div class="public-nav-group">

                            @if ($menu->public_url !== null)
                                <a href="{{ $menu->public_url }}" @if ($menu->target === '_blank') target="_blank" rel="noopener noreferrer" @endif class="public-nav-link">
                                    {{ $menu->label }}

                                    <span class="public-nav-chevron" aria-hidden="true">
                                        ▾
                                    </span>
                                </a>
                            @else
                                <span class="public-nav-link">
                                    {{ $menu->label }}

                                    <span class="public-nav-chevron" aria-hidden="true">
                                        ▾
                                    </span>
                                </span>
                            @endif


                            <div class="public-dropdown">
                                @foreach ($menu->children as $child)
                                    @if ($child->public_url !== null)
                                        <a href="{{ $child->public_url }}" @if ($child->target === '_blank') target="_blank" rel="noopener noreferrer" @endif class="public-dropdown-link">
                                            {{ $child->label }}
                                        </a>
                                    @else
                                        <span class="public-dropdown-link">
                                            {{ $child->label }}
                                        </span>
                                    @endif
                                @endforeach
                            </div>

                        </div>
                    @else
                        @if ($menu->public_url !== null)
                            <a href="{{ $menu->public_url }}" @if ($menu->target === '_blank') target="_blank" rel="noopener noreferrer" @endif class="public-nav-link">
                                {{ $menu->label }}
                            </a>
                        @else
                            <span class="public-nav-link">
                                {{ $menu->label }}
                            </span>
                        @endif
                    @endif
                @endforeach

            </nav>


            {{-- Mobile menu button --}}
            <button type="button" class="public-mobile-menu-button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="public-mobile-navigation" data-public-menu-toggle>
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div>


        {{-- =====================================================
             MOBILE NAVIGATION
             ===================================================== --}}
        <nav id="public-mobile-navigation" class="public-mobile-navigation" aria-label="Navigasi mobile" hidden>

            <div class="public-container public-mobile-navigation-inner">

                @foreach ($menus as $menu)
                    <div class="public-mobile-menu-item">

                        @if ($menu->public_url !== null)
                            <a href="{{ $menu->public_url }}" @if ($menu->target === '_blank') target="_blank" rel="noopener noreferrer" @endif>
                                {{ $menu->label }}
                            </a>
                        @else
                            <span>
                                {{ $menu->label }}
                            </span>
                        @endif


                        @if ($menu->children->isNotEmpty())
                            <div class="public-mobile-children">

                                @foreach ($menu->children as $child)
                                    @if ($child->public_url !== null)
                                        <a href="{{ $child->public_url }}" @if ($child->target === '_blank') target="_blank" rel="noopener noreferrer" @endif>
                                            {{ $child->label }}
                                        </a>
                                    @else
                                        <span>
                                            {{ $child->label }}
                                        </span>
                                    @endif
                                @endforeach

                            </div>
                        @endif

                    </div>
                @endforeach

            </div>

        </nav>

    </header>


    {{-- =====================================================
         MAIN CONTENT
         ===================================================== --}}
    <main id="main-content" class="public-main">

        @yield('content')

    </main>


    {{-- =====================================================
         FOOTER
         ===================================================== --}}
    @if ($footerSettings['enabled'])
        <footer class="public-footer">
            <div class="public-container">

                <div class="public-footer-grid">

                    {{-- Identitas instansi --}}
                    <div class="public-footer-brand">

                        <a href="{{ url('/') }}" class="public-footer-brand-link" aria-label="Beranda Dinas Arsip dan Perpustakaan Kota Semarang">
                            <img src="{{ asset('images/brand/logo-pemkot-semarang.png') }}" alt="Lambang Pemerintah Kota Semarang" class="public-footer-logo" width="64" height="64"
                                loading="lazy">

                            <div>
                                <p class="public-footer-title">
                                    Dinas Arsip dan Perpustakaan
                                </p>

                                <p class="public-footer-subtitle">
                                    Kota Semarang
                                </p>
                            </div>
                        </a>

                        <p class="public-footer-description">
                            {{ $footerSettings['description'] }}
                        </p>

                    </div>

                    {{-- Navigasi Footer dari database --}}
                    @forelse ($footerMenus as $menu)
                        <div class="public-footer-column">

                            <h2 class="public-footer-heading">
                                {{ $menu->label }}
                            </h2>

                            @if ($menu->children->isNotEmpty())
                                <ul class="public-footer-list">
                                    @foreach ($menu->children as $child)
                                        @if ($child->public_url !== null)
                                            <li>
                                                <a href="{{ $child->public_url }}"
                                                    @if ($child->target === '_blank') target="_blank"
                                                rel="noopener noreferrer" @endif>
                                                    {{ $child->label }}
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @elseif ($menu->public_url !== null)
                                <ul class="public-footer-list">
                                    <li>
                                        <a href="{{ $menu->public_url }}" @if ($menu->target === '_blank') target="_blank"
                                        rel="noopener noreferrer" @endif>
                                            {{ $menu->label }}
                                        </a>
                                    </li>
                                </ul>
                            @endif

                        </div>
                    @empty
                        <div class="public-footer-column">
                            <h2 class="public-footer-heading">
                                Navigasi
                            </h2>

                            <p class="public-footer-description">
                                Informasi navigasi belum tersedia.
                            </p>
                        </div>
                    @endforelse

                </div>

                {{-- Copyright --}}
                <div class="public-footer-bottom">

                    <p>
                        &copy; {{ date('Y') }}
                        {{ $footerSettings['copyright'] }}.
                        Seluruh hak cipta dilindungi.
                    </p>

                    <a href="{{ $footerSettings['government_url'] }}" target="_blank" rel="noopener noreferrer">
                        Pemerintah Kota Semarang
                    </a>

                </div>

            </div>
        </footer>
    @endif
    {{-- =====================================================
         PUBLIC JAVASCRIPT
         ===================================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggle = document.querySelector(
                '[data-public-menu-toggle]'
            );

            const navigation = document.getElementById(
                'public-mobile-navigation'
            );

            if (!toggle || !navigation) {
                return;
            }

            toggle.addEventListener('click', () => {
                const isOpen =
                    toggle.getAttribute('aria-expanded') === 'true';

                toggle.setAttribute(
                    'aria-expanded',
                    String(!isOpen)
                );

                navigation.hidden = isOpen;

                toggle.setAttribute(
                    'aria-label',
                    isOpen ?
                    'Buka menu navigasi' :
                    'Tutup menu navigasi'
                );
            });
        });
    </script>

    @stack('scripts')

</body>

</html>
