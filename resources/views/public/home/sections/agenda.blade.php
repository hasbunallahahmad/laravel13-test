{{-- <section class="public-section public-agenda-section" aria-labelledby="agenda-heading">
    <div class="public-container">

        <div class="public-section-heading">
            <div>
                <p class="public-eyebrow">Kegiatan Kota Semarang</p>
                <h2 id="agenda-heading" class="public-section-title">
                    Agenda Mendatang
                </h2>
                <p class="public-agenda-intro">
                    Informasi kegiatan dan aktivitas Dinas Arsip dan Perpustakaan Kota Semarang.
                </p>
            </div>
        </div>

        @if ($events->isNotEmpty())
            <div class="public-agenda-list">
                @foreach ($events as $event)
                    @php
                        $eventStartDate = data_get($event->metadata, 'start_date');
                        $eventDate = $eventStartDate ? \Illuminate\Support\Carbon::parse($eventStartDate) : null;
                    @endphp

                    <article class="public-agenda-card">
                        <div class="public-agenda-date">
                            @if ($eventDate)
                                <span class="public-agenda-day">
                                    {{ $eventDate->format('d') }}
                                </span>
                                <span class="public-agenda-month">
                                    {{ strtoupper($eventDate->translatedFormat('M')) }}
                                </span>
                                <span class="public-agenda-year">
                                    {{ $eventDate->format('Y') }}
                                </span>
                            @else
                                <span class="public-agenda-date-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <rect x="3.5" y="5" width="17" height="15.5" rx="2" stroke="currentColor" stroke-width="1.6" />
                                        <path d="M7.5 3.5V7M16.5 3.5V7M3.5 9.5H20.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                    </svg>
                                </span>
                                <span class="public-agenda-date-pending">
                                    Tanggal<br>menyusul
                                </span>
                            @endif
                        </div>

                        <div class="public-agenda-content">
                            <span class="public-agenda-label">Agenda Kegiatan</span>

                            <h3>
                                <a href="{{ route('public.event.show', ['slug' => $event->slug]) }}">
                                    {{ $event->title }}
                                </a>
                            </h3>

                            @if ($event->excerpt)
                                <p>{{ $event->excerpt }}</p>
                            @endif

                            <a href="{{ route('public.event.show', ['slug' => $event->slug]) }}" class="public-agenda-detail">
                                Lihat detail
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="public-agenda-empty">
                <div class="public-agenda-empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <rect x="3.5" y="5" width="17" height="15.5" rx="2" stroke="currentColor" stroke-width="1.5" />
                        <path d="M7.5 3.5V7M16.5 3.5V7M3.5 9.5H20.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                </div>
                <p>Belum ada agenda kegiatan yang tersedia.</p>
            </div>
        @endif

    </div>
</section> --}}


@php
    $agendas = [
        [
            'day' => '12',
            'month' => 'DES',
            'year' => '2026',
            'category' => 'Literasi',
            'title' => 'Festival Literasi Kota Semarang',
            'excerpt' => 'Kegiatan untuk mendorong budaya membaca dan meningkatkan minat literasi masyarakat Kota Semarang.',
            'date_label' => 'Sabtu, 12 Desember 2026',
        ],
        [
            'day' => '16',
            'month' => 'DES',
            'year' => '2026',
            'category' => 'Kearsipan',
            'title' => 'Sosialisasi Pengelolaan Arsip Dinamis',
            'excerpt' => 'Edukasi mengenai tata kelola arsip dinamis dan pentingnya tertib administrasi bagi perangkat daerah.',
            'date_label' => 'Rabu, 16 Desember 2026',
        ],
        [
            'day' => '19',
            'month' => 'DES',
            'year' => '2026',
            'category' => 'Perpustakaan',
            'title' => 'Gerakan Membaca Bersama',
            'excerpt' => 'Mengajak masyarakat untuk membangun kebiasaan membaca melalui kegiatan literasi bersama.',
            'date_label' => 'Sabtu, 19 Desember 2026',
        ],
        [
            'day' => '23',
            'month' => 'DES',
            'year' => '2026',
            'category' => 'Layanan Publik',
            'title' => 'Pengenalan Layanan Arsip dan Perpustakaan',
            'excerpt' => 'Pengenalan berbagai layanan kearsipan dan perpustakaan yang dapat dimanfaatkan masyarakat.',
            'date_label' => 'Rabu, 23 Desember 2026',
        ],
    ];
@endphp

<section class="public-section public-agenda-section" aria-labelledby="agenda-heading">
    <div class="public-container">

        <div class="public-section-heading">
            <div>
                <p class="public-eyebrow">Kegiatan Kota Semarang</p>

                <h2 id="agenda-heading" class="public-section-title">
                    Agenda Mendatang
                </h2>

                <p class="public-agenda-intro">
                    Informasi kegiatan dan aktivitas Dinas Arsip dan Perpustakaan Kota Semarang.
                </p>
            </div>
        </div>

        <div class="public-agenda-list">
            @foreach ($agendas as $agenda)
                <article class="public-agenda-card">

                    <div class="public-agenda-date">
                        <span class="public-agenda-day">
                            {{ $agenda['day'] }}
                        </span>

                        <span class="public-agenda-month">
                            {{ $agenda['month'] }}
                        </span>

                        <span class="public-agenda-year">
                            {{ $agenda['year'] }}
                        </span>
                    </div>

                    <div class="public-agenda-content">
                        <span class="public-agenda-label">
                            {{ $agenda['category'] }}
                        </span>

                        <h3>
                            <a href="#agenda-heading">
                                {{ $agenda['title'] }}
                            </a>
                        </h3>

                        <p>
                            {{ $agenda['excerpt'] }}
                        </p>

                        <span class="public-agenda-detail">
                            {{ $agenda['date_label'] }}
                        </span>
                    </div>

                </article>
            @endforeach
        </div>

    </div>
</section>
