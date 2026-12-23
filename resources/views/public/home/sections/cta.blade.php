@if ($homepageCta)

    <section class="public-section public-cta-section" aria-labelledby="homepage-cta-heading">

        <div class="public-container">

            <div class="public-cta-content">

                <h2 id="homepage-cta-heading" class="public-cta-title">
                    {{ $homepageCta->title }}
                </h2>

                @if ($homepageCta->description)
                    <p class="public-cta-description">
                        {{ $homepageCta->description }}
                    </p>
                @endif

            </div>

        </div>

    </section>

@endif
