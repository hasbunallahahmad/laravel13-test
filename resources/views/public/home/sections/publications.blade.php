@php
    $publications = [
        [
            'number' => '01',
            'category' => 'Profil',
            'title' => 'Profil Instansi',
            'description' => 'Mengenal tugas, fungsi, dan peran Dinas Arsip dan Perpustakaan Kota Semarang.',
            'type' => 'DOKUMEN INSTANSI',
            'visual' => 'profile',
        ],
        [
            'number' => '02',
            'category' => 'Laporan',
            'title' => 'Laporan Kinerja',
            'description' => 'Dokumentasi pelaksanaan program dan capaian kinerja penyelenggaraan urusan kearsipan dan perpustakaan.',
            'type' => 'LAPORAN RESMI',
            'visual' => 'report',
        ],
        [
            'number' => '03',
            'category' => 'Panduan',
            'title' => 'Panduan Pengelolaan Arsip',
            'description' => 'Panduan praktis untuk membantu masyarakat menjaga dan mengelola arsip keluarga.',
            'type' => 'PANDUAN',
            'visual' => 'guide',
        ],
        [
            'number' => '04',
            'category' => 'Literasi',
            'title' => 'Publikasi Literasi',
            'description' => 'Materi edukasi untuk mendukung peningkatan minat baca dan budaya literasi masyarakat.',
            'type' => 'MATERI EDUKASI',
            'visual' => 'literacy',
        ],
    ];
@endphp

<section id="publikasi" class="public-section public-publications-section" aria-labelledby="publications-heading">

    <div class="public-container">

        <div class="public-section-heading public-publications-heading">
            <div>
                <p class="public-eyebrow">Dokumen dan Pengetahuan</p>

                <h2 id="publications-heading" class="public-section-title">
                    Publikasi
                </h2>

                <p class="public-publications-intro">
                    Jelajahi dokumen, panduan, dan materi publikasi
                    Dinas Arsip dan Perpustakaan Kota Semarang.
                </p>
            </div>

            <span class="public-publications-mark" aria-hidden="true">
                ARSIP
                <strong>&amp; LITERASI</strong>
            </span>
        </div>

        <div class="public-publications-grid">
            @foreach ($publications as $item)
                <article class="public-publication-card public-publication-card--{{ $item['visual'] }}">

                    <div class="public-publication-cover">
                        <span class="public-publication-cover-number">
                            {{ $item['number'] }}
                        </span>

                        <span class="public-publication-cover-label">
                            {{ $item['type'] }}
                        </span>

                        <span class="public-publication-cover-decoration" aria-hidden="true"></span>
                    </div>

                    <div class="public-publication-content">
                        <span class="public-publication-category">
                            {{ $item['category'] }}
                        </span>

                        <h3>{{ $item['title'] }}</h3>

                        <p>{{ $item['description'] }}</p>

                        <span class="public-publication-link">
                            Segera tersedia
                            <span aria-hidden="true">→</span>
                        </span>
                    </div>

                </article>
            @endforeach
        </div>

    </div>
</section>
