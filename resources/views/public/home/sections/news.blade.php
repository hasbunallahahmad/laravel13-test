<section class="public-section public-news-section" aria-labelledby="news-heading">

    <div class="public-container">

        <div class="public-section-heading">

            <div>

                <p class="public-eyebrow">
                    Informasi terkini
                </p>

                <h2 id="news-heading" class="public-section-title">
                    Berita Terbaru
                </h2>

            </div>

            <a href="#" class="public-section-link">
                Lihat semua
                <span aria-hidden="true">→</span>
            </a>

        </div>

        @if ($news->isNotEmpty())

            <div class="public-news-grid">

                @foreach ($news as $item)
                    <article class="public-news-card">

                        <div class="public-news-image">

                            <div class="public-news-image-placeholder" aria-hidden="true">
                                <span>Berita</span>
                            </div>

                        </div>

                        <div class="public-news-body">

                            @if ($item->published_at)
                                <time datetime="{{ $item->published_at->toIso8601String() }}" class="public-news-date">
                                    {{ $item->published_at->translatedFormat('d F Y') }}
                                </time>
                            @endif

                            <h3 class="public-news-title">

                                <a href="{{ route('public.news.show', ['slug' => $item->slug]) }}">
                                    {{ $item->title }}
                                </a>

                            </h3>

                            @if ($item->excerpt)
                                <p class="public-news-excerpt">
                                    {{ $item->excerpt }}
                                </p>
                            @endif

                        </div>

                    </article>
                @endforeach

            </div>
        @else
            <div class="public-empty-state">
                Belum ada berita yang tersedia.
            </div>

        @endif

    </div>

</section>
