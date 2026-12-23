<?php

use App\Models\Setting;
use App\Services\Settings\SettingsManager;
use Database\Seeders\DefaultSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->settings = app(SettingsManager::class);
});

test('default settings seeder creates all required settings', function () {
    $this->seed(DefaultSettingsSeeder::class);

    expect(Setting::query()->count())->toBe(18);

    expect(
        Setting::query()
            ->where('group', 'general')
            ->where('key', 'site_name')
            ->exists()
    )->toBeTrue();

    expect(
        Setting::query()
            ->where('group', 'system')
            ->where('key', 'maintenance_mode')
            ->exists()
    )->toBeTrue();

    expect(
        Setting::query()
            ->where('group', 'social')
            ->where('key', 'instagram')
            ->exists()
    )->toBeTrue();
});

test('default website settings contain correct values', function () {
    $this->seed(DefaultSettingsSeeder::class);

    expect(
        $this->settings->get('general.site_name')
    )->toBe('Dinas Arsip dan Perpustakaan Kota Semarang');

    expect(
        $this->settings->get('general.site_description')
    )->toBe('Website resmi Dinas Arsip dan Perpustakaan Kota Semarang');
});

test('maintenance mode is stored and retrieved as boolean false', function () {
    $this->seed(DefaultSettingsSeeder::class);

    $setting = Setting::query()
        ->where('group', 'system')
        ->where('key', 'maintenance_mode')
        ->firstOrFail();

    expect($setting->type)->toBe('boolean');

    expect(
        $this->settings->get('system.maintenance_mode')
    )->toBeFalse();
});

test('nullable default settings remain null', function () {
    $this->seed(DefaultSettingsSeeder::class);

    expect(
        $this->settings->get('general.site_email')
    )->toBeNull();

    expect(
        $this->settings->get('appearance.logo')
    )->toBeNull();

    expect(
        $this->settings->get('social.instagram')
    )->toBeNull();
});

test('social media settings are public', function () {
    $this->seed(DefaultSettingsSeeder::class);

    $socialSettings = Setting::query()
        ->where('group', 'social')
        ->get();

    expect($socialSettings)->toHaveCount(3);

    expect(
        $socialSettings->every(
            fn (Setting $setting): bool => $setting->is_public === true
        )
    )->toBeTrue();
});

test('default settings seeder can run multiple times without duplicates', function () {
    $this->seed(DefaultSettingsSeeder::class);

    expect(Setting::query()->count())->toBe(18);

    $this->seed(DefaultSettingsSeeder::class);

    expect(Setting::query()->count())->toBe(18);

    expect(
        Setting::query()
            ->where('group', 'general')
            ->where('key', 'site_name')
            ->count()
    )->toBe(1);
});

test('default settings seeder preserves admin changes', function () {
    $this->seed(DefaultSettingsSeeder::class);

    $this->settings->set(
        'footer.description',
        'Deskripsi footer yang telah diubah Admin'
    );

    $this->settings->set(
        'social.instagram',
        'https://www.instagram.com/arpussemarang'
    );

    $this->seed(DefaultSettingsSeeder::class);

    expect($this->settings->get('footer.description'))
        ->toBe('Deskripsi footer yang telah diubah Admin');

    expect($this->settings->get('social.instagram'))
        ->toBe('https://www.instagram.com/arpussemarang');
});

test('default settings seeder preserves existing values and visibility', function () {
    $this->seed(DefaultSettingsSeeder::class);

    Setting::query()
        ->where('group', 'footer')
        ->where('key', 'description')
        ->update([
            'value' => 'Deskripsi khusus administrator',
            'is_public' => false,
        ]);

    $this->seed(DefaultSettingsSeeder::class);

    $setting = Setting::query()
        ->where('group', 'footer')
        ->where('key', 'description')
        ->firstOrFail();

    expect($setting->value)->toBe('Deskripsi khusus administrator')
        ->and($setting->is_public)->toBeFalse();
});

test('default footer settings are registered as public', function () {
    $this->seed(DefaultSettingsSeeder::class);

    $footerSettings = Setting::query()
        ->where('group', 'footer')
        ->get();

    expect($footerSettings)->toHaveCount(8)
        ->and(
            $footerSettings->every(
                fn (Setting $setting): bool => $setting->is_public === true
            )
        )->toBeTrue();
});

test('default settings seeder repairs legacy null type without overwriting value', function () {
    $this->seed(DefaultSettingsSeeder::class);

    Setting::query()
        ->where('group', 'general')
        ->where('key', 'site_name')
        ->update([
            'type' => 'null',
            'value' => 'Nama situs hasil konfigurasi administrator',
        ]);

    $this->seed(DefaultSettingsSeeder::class);

    $setting = Setting::query()
        ->where('group', 'general')
        ->where('key', 'site_name')
        ->firstOrFail();

    expect($setting->type)->toBe('string')
        ->and($setting->value)->toBe('Nama situs hasil konfigurasi administrator');
});
