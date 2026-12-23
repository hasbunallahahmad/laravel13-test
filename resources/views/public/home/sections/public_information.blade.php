@php
    $publicSettings = $settings->filter(fn($setting) => str_starts_with($setting->key, 'public_'))->take(4);
@endphp

@if ($publicSettings->isNotEmpty())
    <section id="informasi" class="public-section public-information-section" aria-labelledby="information-heading">
        <div class="public-container">

            <div class="public-information-panel">

                <div class="public-section-heading">

                    <div>

                        <p class="public-eyebrow">
                            Transparansi
                        </p>

                        <h2 id="information-heading" class="public-section-title">
                            Informasi Publik
                        </h2>

                    </div>

                </div>

                <div class="public-information-list">

                    @foreach ($publicSettings as $setting)
                        <div class="public-information-item">

                            <div>

                                <span class="public-information-key">
                                    {{ $setting->key }}
                                </span>

                                <span class="public-information-value">
                                    {{ $setting->value }}
                                </span>

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

        </div>
    </section>
@endif
