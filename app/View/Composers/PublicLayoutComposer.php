<?php

declare(strict_types=1);

namespace App\View\Composers;

use App\Models\Setting;
use App\Services\Menu\PublicMenuService;
use App\Services\Settings\SettingsManager;
use Illuminate\View\View;

final class PublicLayoutComposer
{
    public function __construct(
        private readonly PublicMenuService $publicMenuService,
        private readonly SettingsManager $settingsManager,
    ) {}

    public function compose(View $view): void
    {
        $footerDefaults = [
            'enabled' => true,
            'description' => 'Dinas Arsip dan Perpustakaan Kota Semarang berkomitmen meningkatkan budaya literasi dan pelestarian arsip.',
            'address' => null,
            'phone' => null,
            'email' => null,
            'service_hours' => null,
            'copyright' => 'Dinas Arsip dan Perpustakaan Kota Semarang',
            'government_url' => 'https://semarangkota.go.id',
        ];

        $footerSettings = $this->settingsManager
            ->group('footer')
            ->mapWithKeys(
                fn (Setting $setting): array => [
                    $setting->key => $setting->value,
                ],
            )
            ->all();

        if (! is_bool($footerSettings['enabled'] ?? null)) {
            $footerSettings['enabled'] = true;
        }

        foreach (['description', 'copyright', 'government_url'] as $key) {
            $value = $footerSettings[$key] ?? null;

            if (! is_string($value) || trim($value) === '') {
                $footerSettings[$key] = $footerDefaults[$key];
            }
        }

        $view->with([
            'footerMenus' => $this->publicMenuService->getMenus('footer'),
            'footerSettings' => array_replace(
                $footerDefaults,
                $footerSettings,
            ),
        ]);
    }
}
