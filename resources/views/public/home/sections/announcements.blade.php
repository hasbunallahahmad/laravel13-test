<section class="public-section public-announcements-section" aria-labelledby="announcements-heading">

    <div class="public-container">

        <div class="public-information-panel">

            <div class="public-section-heading">

                <div>

                    <p class="public-eyebrow">
                        Pemberitahuan
                    </p>

                    <h2 id="announcements-heading" class="public-section-title">
                        Pengumuman
                    </h2>

                </div>

                <a href="#" class="public-section-link">
                    Lihat semua
                    <span aria-hidden="true">→</span>
                </a>

            </div>

            @if ($announcements->isNotEmpty())

                <div class="public-announcement-list">

                    @foreach ($announcements as $announcement)
                        <div class="public-announcement-item">

                            <span class="public-announcement-icon">
                                !
                            </span>

                            <div>

                                <h3>
                                    {{ $announcement->title }}
                                </h3>

                                @if ($announcement->excerpt)
                                    <p>
                                        {{ $announcement->excerpt }}
                                    </p>
                                @endif

                            </div>

                        </div>
                    @endforeach

                </div>
            @else
                <div class="public-empty-state">
                    Belum ada pengumuman yang tersedia.
                </div>

            @endif

        </div>

    </div>

</section>
