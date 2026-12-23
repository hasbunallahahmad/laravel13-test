<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class DefaultSettingsSeeder extends Seeder
{
    /**
     * Register a default setting without overwriting
     * values that have already been configured.
     */
    private function register(
        string $group,
        string $key,
        mixed $value,
        string $type = 'string',
        bool $isPublic = false,
    ): void {
        $setting = Setting::query()->firstOrNew([
            'group' => $group,
            'key' => $key,
        ]);

        // Hanya mengisi nilai untuk setting yang belum terdaftar.
        if (! $setting->exists) {
            // Urutan penting: type harus ditetapkan sebelum value.
            $setting->type = $type;
            $setting->value = $value;
            $setting->is_public = $isPublic;

            $setting->save();

            return;
        }

        // Perbaiki tipe nullable lama tanpa mengubah nilainya.
        if ($setting->type === 'null' && $type === 'string') {
            $setting->type = 'string';
            $setting->save();
        }
    }

    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | General Website Settings
        |--------------------------------------------------------------------------
        */

        $this->register(
            'general',
            'site_name',
            'Dinas Arsip dan Perpustakaan Kota Semarang',
        );

        $this->register(
            'general',
            'site_description',
            'Website resmi Dinas Arsip dan Perpustakaan Kota Semarang',
        );

        $this->register('general', 'site_email', null);
        $this->register('general', 'site_phone', null);

        /*
        |--------------------------------------------------------------------------
        | Website Appearance
        |--------------------------------------------------------------------------
        */

        $this->register('appearance', 'logo', null);
        $this->register('appearance', 'favicon', null);

        /*
        |--------------------------------------------------------------------------
        | Website Maintenance
        |--------------------------------------------------------------------------
        */

        $this->register(
            'system',
            'maintenance_mode',
            false,
            'boolean',
        );

        /*
        |--------------------------------------------------------------------------
        | Footer
        |--------------------------------------------------------------------------
        */

        $this->register(
            'footer',
            'enabled',
            true,
            'boolean',
            true,
        );

        $this->register(
            'footer',
            'description',
            'Dinas Arsip dan Perpustakaan Kota Semarang berkomitmen meningkatkan budaya literasi dan pelestarian arsip.',
            'string',
            true,
        );

        $this->register('footer', 'address', null, 'string', true);
        $this->register('footer', 'phone', null, 'string', true);
        $this->register('footer', 'email', null, 'string', true);
        $this->register('footer', 'service_hours', null, 'string', true);

        $this->register(
            'footer',
            'copyright',
            'Dinas Arsip dan Perpustakaan Kota Semarang',
            'string',
            true,
        );

        $this->register(
            'footer',
            'government_url',
            'https://semarangkota.go.id',
            'string',
            true,
        );

        /*
        |--------------------------------------------------------------------------
        | Social Media
        |--------------------------------------------------------------------------
        */

        $this->register('social', 'facebook', null, 'string', true);
        $this->register('social', 'instagram', null, 'string', true);
        $this->register('social', 'youtube', null, 'string', true);
    }
}
