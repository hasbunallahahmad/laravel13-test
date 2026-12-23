<section class="public-section public-external-services-section" aria-labelledby="external-services-heading">
    <div class="public-container">

        <div class="public-section-heading public-external-services-heading">
            <div>
                <h2 id="external-services-heading" class="public-section-title">
                    Layanan Eksternal
                </h2>

                <p class="public-external-services-description">
                    Manfaatkan berbagai layanan digital untuk menyampaikan
                    pengaduan, memperoleh informasi publik, dan mengenal
                    kekayaan bahasa Jawa.
                </p>
            </div>
        </div>

        <div class="public-external-service-cards">

            {{-- Layanan Pengaduan --}}
            <a href="https://laporsemar.semarangkota.go.id/laporan" class="public-external-service-card" target="_blank" rel="noopener noreferrer"
                aria-label="Buka Layanan Pengaduan LaporSemar di tab baru">
                <span class="public-external-service-icon" aria-hidden="true">
                    <img src="{{ asset('images/brand/lapor-semar.png') }}" alt="Laporsemar" class="footer-service-logo" loading="lazy">
                </span>

                <span class="public-external-service-content">
                    <span class="public-external-service-label">
                        Layanan Pengaduan
                    </span>

                    <strong>LaporSemar</strong>

                    <span class="public-external-service-text">
                        Sampaikan laporan, keluhan, dan aspirasi
                        terkait pelayanan publik Kota Semarang.
                    </span>

                    <span class="public-external-service-action">
                        Kunjungi layanan
                        <span aria-hidden="true">↗</span>
                    </span>
                </span>
            </a>

            {{-- Permohonan Informasi --}}
            <a href="https://silintas.semarangkota.go.id/#layanan" class="public-external-service-card" target="_blank" rel="noopener noreferrer"
                aria-label="Buka layanan permohonan informasi SILINTAS di tab baru">
                <span class="public-external-service-icon" aria-hidden="true">
                    <img src="{{ asset('images/brand/logo-pemkot-semarang.png') }}" alt="SiLintas" class="footer-service-logo" loading="lazy">
                </span>

                <span class="public-external-service-content">
                    <span class="public-external-service-label">
                        Permohonan Informasi
                    </span>

                    <strong>SILINTAS</strong>

                    <span class="public-external-service-text">
                        Akses layanan permohonan informasi publik
                        melalui sistem layanan informasi.
                    </span>

                    <span class="public-external-service-action">
                        Kunjungi layanan
                        <span aria-hidden="true">↗</span>
                    </span>
                </span>
            </a>

        </div>

        {{-- Integrasi SIBaJa --}}
        <div class="public-sibaja-panel">

            <div class="public-sibaja-header">
                <div>
                    <p class="public-eyebrow">Referensi Kebahasaan</p>

                    <h3 class="public-sibaja-title">
                        Sibaja
                    </h3>

                    <p class="public-sibaja-description">
                        Senarai Istilah Bahasa Jawa untuk mengenal,
                        mencari, dan mempelajari kekayaan kosakata
                        bahasa Jawa.
                    </p>
                </div>

                <a href="https://senaraiistilahjawa.kemendikdasmen.go.id/" target="_blank" rel="noopener noreferrer" class="public-sibaja-external-link">
                    Buka situs Sibaja
                    <span aria-hidden="true">↗</span>
                </a>
            </div>

            <div class="public-sibaja-frame-wrapper">
                <iframe src="https://senaraiistilahjawa.kemendikdasmen.go.id/embed" title="SIBaJa - Senarai Istilah Bahasa Jawa" width="100%" height="450" loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>

            <p class="public-sibaja-note">
                layanan eksternal
                Kementerian Pendidikan Dasar dan Menengah.
            </p>

        </div>

    </div>
</section>
