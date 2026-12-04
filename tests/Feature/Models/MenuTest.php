<?php

declare(strict_types=1);

use App\Models\Menu;

test('menu automatically generates name from label', function () {
    $menu = Menu::factory()->create([
        'label' => 'Tentang Kami',
        'name' => null,
    ]);

    expect($menu->name)
        ->toBe('tentang-kami');
});

test('menu normalizes manually provided name', function () {
    $menu = Menu::factory()->create([
        'label' => 'Tentang Kami',
        'name' => 'Profil Dinas',
    ]);

    expect($menu->name)
        ->toBe('profil-dinas');
});

test('menu generates a unique name when label is duplicated', function () {
    Menu::factory()->create([
        'label' => 'Tentang Kami',
        'name' => null,
    ]);

    $menu = Menu::factory()->create([
        'label' => 'Tentang Kami',
        'name' => null,
    ]);

    expect($menu->name)
        ->toBe('tentang-kami-2');
});

test('menu preserves name when label is updated', function () {
    $menu = Menu::factory()->create([
        'label' => 'Tentang Kami',
        'name' => null,
    ]);

    $originalName = $menu->name;

    $menu->update([
        'label' => 'Profil Dinas Arsip dan Perpustakaan',
    ]);

    expect($menu->fresh()->name)
        ->toBe($originalName);
});

test('menu generates a unique name when manually provided name is duplicated', function () {
    Menu::factory()->create([
        'label' => 'Tentang Kami',
        'name' => 'profil',
    ]);

    $menu = Menu::factory()->create([
        'label' => 'Profil Dinas',
        'name' => 'profil',
    ]);

    expect($menu->name)
        ->toBe('profil-2');
});

test('menu generates a unique name when a matching menu is soft deleted', function () {
    $deletedMenu = Menu::factory()->create([
        'label' => 'Tentang Kami',
        'name' => null,
    ]);

    $deletedMenu->delete();

    $menu = Menu::factory()->create([
        'label' => 'Tentang Kami',
        'name' => null,
    ]);

    expect($menu->name)
        ->toBe('tentang-kami-2');
});
