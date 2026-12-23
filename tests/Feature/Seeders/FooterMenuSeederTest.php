<?php

declare(strict_types=1);

use App\Models\Menu;
use Database\Seeders\FooterMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates all default footer menu groups and children', function () {
    $this->seed(FooterMenuSeeder::class);

    expect(Menu::query()->where('location', 'footer')->count())
        ->toBe(11);

    $groups = [
        'footer-jelajahi' => [
            'footer-beranda',
            'footer-berita',
            'footer-agenda',
            'footer-layanan-digital',
        ],
        'footer-layanan-publik' => [
            'footer-ppid',
            'footer-laporsemar',
            'footer-silintas',
        ],
        'footer-pemerintahan' => [
            'footer-pemkot-semarang',
        ],
    ];

    foreach ($groups as $parentName => $children) {
        $parent = Menu::query()
            ->where('name', $parentName)
            ->first();

        expect($parent)->not->toBeNull()
            ->and($parent->location)->toBe('footer');

        foreach ($children as $childName) {
            $child = Menu::query()
                ->where('name', $childName)
                ->first();

            expect($child)->not->toBeNull()
                ->and($child->parent_id)->toBe($parent->id)
                ->and($child->location)->toBe('footer');
        }
    }
});

it('does not create duplicate menus when seeded repeatedly', function () {
    $this->seed(FooterMenuSeeder::class);
    $this->seed(FooterMenuSeeder::class);

    expect(Menu::query()->where('location', 'footer')->count())
        ->toBe(11);
});

it('preserves administrator changes when seeded repeatedly', function () {
    $this->seed(FooterMenuSeeder::class);

    $menu = Menu::query()
        ->where('name', 'footer-berita')
        ->firstOrFail();

    $menu->update([
        'label' => 'Berita dan Informasi',
        'url' => '/informasi',
        'sort_order' => 99,
        'is_active' => false,
    ]);

    $this->seed(FooterMenuSeeder::class);

    $menu->refresh();

    expect($menu->label)->toBe('Berita dan Informasi')
        ->and($menu->url)->toBe('/informasi')
        ->and($menu->sort_order)->toBe(99)
        ->and($menu->is_active)->toBeFalse();
});

it('does not recreate a soft deleted child menu', function () {
    $this->seed(FooterMenuSeeder::class);

    $menu = Menu::query()
        ->where('name', 'footer-berita')
        ->firstOrFail();

    $menu->delete();

    $this->seed(FooterMenuSeeder::class);

    expect(Menu::withTrashed()->where('name', 'footer-berita')->count())
        ->toBe(1)
        ->and(Menu::withTrashed()->where('name', 'footer-berita-2')->exists())
        ->toBeFalse()
        ->and(Menu::query()->where('name', 'footer-berita')->exists())
        ->toBeFalse();
});

it('does not recreate a soft deleted parent menu', function () {
    $this->seed(FooterMenuSeeder::class);

    $parent = Menu::query()
        ->where('name', 'footer-jelajahi')
        ->firstOrFail();

    $parent->delete();

    $this->seed(FooterMenuSeeder::class);

    expect(Menu::withTrashed()->where('name', 'footer-jelajahi')->count())
        ->toBe(1)
        ->and(Menu::withTrashed()->where('name', 'footer-jelajahi-2')->exists())
        ->toBeFalse()
        ->and(Menu::query()->where('name', 'footer-jelajahi')->exists())
        ->toBeFalse();
});
