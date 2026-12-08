<section class="public-home-hero">

    <div class="public-home-hero-background" aria-hidden="true">
        <img src="{{ asset('images/home/panorama-semarang.png') }}" alt="" loading="eager">
    </div>

    <div class="public-container public-home-hero-inner">

        <div class="public-home-hero-content">
            <p class="public-eyebrow">
                Pemerintah Kota Semarang
            </p>

            <h1 id="home-hero-heading" class="public-home-hero-title">
                {{ $settings->get('appearance.home_hero_title')?->value ?? 'Merawat Ingatan, Membangun Masa Depan' }}
            </h1>

            <p id="home-hero-subtitle" class="public-home-hero-description">
                {{ $settings->get('appearance.home_hero_subtitle')?->value ?? 'Mengelola arsip dan mengembangkan budaya literasi untuk masyarakat Kota Semarang.' }}
            </p>

            <div class="public-home-hero-actions">
                <a href="#layanan-utama" class="public-button public-button-primary">
                    <span>Jelajahi Layanan</span>
                    <span aria-hidden="true">→</span>
                </a>

                <a href="#informasi" class="public-button public-button-secondary">
                    Profil Dinas
                </a>
            </div>
        </div>

        <div class="public-home-hero-visual">
            <div class="public-hero-photo-frame">
                <img src="{{ asset('images/home/gedung-arpus-semarang.webp') }}" alt="Gedung Dinas Arsip dan Perpustakaan Kota Semarang" class="public-hero-photo" fetchpriority="high">

                <div class="public-hero-photo-caption">
                    <span class="public-hero-photo-caption-label">
                        Mengenal lebih dekat
                    </span>
                    <strong>Gedung Arpus Kota Semarang</strong>
                </div>
            </div>

            <div class="public-hero-photo-accent" aria-hidden="true"></div>
        </div>

    </div>
</section>
