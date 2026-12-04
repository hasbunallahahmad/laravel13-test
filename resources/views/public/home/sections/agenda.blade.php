<section class="public-section public-agenda-section" aria-labelledby="agenda-heading">

    <div class="public-container">

        <div class="public-section-heading">

            <div>

                <p class="public-eyebrow">
                    Kegiatan
                </p>

                <h2 id="agenda-heading" class="public-section-title">
                    Agenda Mendatang
                </h2>

            </div>

            <a href="#" class="public-section-link">
                Lihat semua
                <span aria-hidden="true">→</span>
            </a>

        </div>

        @if ($events->isNotEmpty())

            <div class="public-agenda-list">

                @foreach ($events as $event)
                    <article class="public-agenda-card">

                        <div class="public-agenda-date">

                            @if ($event->published_at)
                                <span class="public-agenda-day">
                                    {{ $event->published_at->format('d') }}
                                </span>

                                <span class="public-agenda-month">
                                    {{ strtoupper($event->published_at->translatedFormat('M')) }}
                                </span>
                            @else
                                <span class="public-agenda-day">
                                    —
                                </span>

                                <span class="public-agenda-month">
                                    —
                                </span>
                            @endif

                        </div>

                        <div class="public-agenda-content">

                            <h3>

                                <a href="{{ route('public.event.show', ['slug' => $event->slug]) }}">
                                    {{ $event->title }}
                                </a>

                            </h3>

                            @if ($event->excerpt)
                                <p>
                                    {{ $event->excerpt }}
                                </p>
                            @endif

                        </div>

                        <a href="{{ route('public.event.show', ['slug' => $event->slug]) }}" class="public-agenda-arrow" aria-label="Lihat {{ $event->title }}">
                            →
                        </a>

                    </article>
                @endforeach

            </div>
        @else
            <div class="public-empty-state">
                Belum ada agenda yang tersedia.
            </div>

        @endif

    </div>

</section>
