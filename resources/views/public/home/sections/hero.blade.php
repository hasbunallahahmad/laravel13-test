<section class="public-home-hero">

    <div class="public-container public-home-hero-inner">

        <div class="public-home-hero-content">

            <p class="public-eyebrow">
                Pemerintah Kota Semarang
            </p>

            <h1 id="home-hero-heading" class="public-home-hero-title">
                {{ $settings->get('appearance.home_hero_title')?->value ?? 'Dinas Arsip...' }}
            </h1>

            <p id="home-hero-subtitle" class="public-home-hero-description">
                {{ $settings->get('appearance.home_hero_subtitle')?->value ?? 'Menjaga...' }}
            </p>

            <div class="public-home-hero-actions">

                <a href="#layanan-utama" class="public-button public-button-primary">
                    <span>Jelajahi Layanan</span>

                    <span aria-hidden="true">
                        →
                    </span>
                </a>

                <a href="#informasi" class="public-button public-button-secondary">
                    Profil Dinas
                </a>

            </div>

        </div>

        <div class="public-home-hero-visual" aria-hidden="true">

            <div class="public-hero-building">
                <div class="public-hero-building-top"></div>

                <div class="public-hero-building-body">

                    <div class="public-hero-building-window"></div>
                    <div class="public-hero-building-window"></div>
                    <div class="public-hero-building-window"></div>

                    <div class="public-hero-building-window"></div>
                    <div class="public-hero-building-window"></div>
                    <div class="public-hero-building-window"></div>

                    <div class="public-hero-building-window"></div>
                    <div class="public-hero-building-window"></div>
                    <div class="public-hero-building-window"></div>

                </div>
            </div>

            <div class="public-hero-circle public-hero-circle-one"></div>
            <div class="public-hero-circle public-hero-circle-two"></div>

        </div>

    </div>

</section>
