<section class="public-section public-news-section" aria-labelledby="publications-heading">

    <div class="public-container">

        <div class="public-section-heading">

            <div>

                <p class="public-eyebrow">
                    Koleksi dokumen
                </p>

                <h2 id="publications-heading" class="public-section-title">
                    Publikasi
                </h2>

            </div>

            <a href="#" class="public-section-link">
                Lihat semua
                <span aria-hidden="true">→</span>
            </a>

        </div>

        @if ($publications->isNotEmpty())

            <div class="public-news-grid">

                @foreach ($publications as $publication)
                    <article class="public-news-card">

                        <div class="public-news-image">

                            <div class="public-news-image-placeholder" aria-hidden="true">
                                <span>Publikasi</span>
                            </div>

                        </div>

                        <div class="public-news-body">

                            @if ($publication->published_at)
                                <time datetime="{{ $publication->published_at->toIso8601String() }}" class="public-news-date">
                                    {{ $publication->published_at->translatedFormat('d F Y') }}
                                </time>
                            @endif

                            <h3 class="public-news-title">

                                <a href="{{ route('public.publication.show', ['slug' => $publication->slug]) }}">
                                    {{ $publication->title }}
                                </a>

                            </h3>

                            @if ($publication->excerpt)
                                <p class="public-news-excerpt">
                                    {{ $publication->excerpt }}
                                </p>
                            @endif

                        </div>

                    </article>
                @endforeach

            </div>
        @else
            <div class="public-empty-state">
                Belum ada publikasi yang tersedia.
            </div>

        @endif

    </div>

</section>
