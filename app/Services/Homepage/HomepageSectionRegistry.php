<?php

declare(strict_types=1);

namespace App\Services\Homepage;

final class HomepageSectionRegistry
{
    /**
     * Daftar seluruh section homepage yang didukung aplikasi.
     *
     * Urutan menggunakan kelipatan 10 agar section baru
     * dapat disisipkan tanpa mengubah seluruh urutan.
     *
     * @var array<string, array{
     *     key: string,
     *     default_enabled: bool,
     *     default_sort_order: int,
     *     config_version: int,
     *     default_settings: array<string, mixed>
     * }>
     */
    private const SECTIONS = [
        'hero' => [
            'key' => 'hero',
            'default_enabled' => true,
            'default_sort_order' => 10,
            'config_version' => 1,
            'default_settings' => [],
        ],
        'services' => [
            'key' => 'services',
            'default_enabled' => true,
            'default_sort_order' => 20,
            'config_version' => 1,
            'default_settings' => [],
        ],
        'news' => [
            'key' => 'news',
            'default_enabled' => true,
            'default_sort_order' => 30,
            'config_version' => 1,
            'default_settings' => [],
        ],
        'agenda' => [
            'key' => 'agenda',
            'default_enabled' => true,
            'default_sort_order' => 40,
            'config_version' => 1,
            'default_settings' => [],
        ],
        'publications' => [
            'key' => 'publications',
            'default_enabled' => false,
            'default_sort_order' => 50,
            'config_version' => 1,
            'default_settings' => [],
        ],
        'external_services' => [
            'key' => 'external_services',
            'default_enabled' => true,
            'default_sort_order' => 60,
            'config_version' => 1,
            'default_settings' => [],
        ],
        'announcements' => [
            'key' => 'announcements',
            'default_enabled' => false,
            'default_sort_order' => 70,
            'config_version' => 1,
            'default_settings' => [],
        ],
        'public_information' => [
            'key' => 'public_information',
            'default_enabled' => false,
            'default_sort_order' => 80,
            'config_version' => 1,
            'default_settings' => [],
        ],
        'profile' => [
            'key' => 'profile',
            'default_enabled' => false,
            'default_sort_order' => 90,
            'config_version' => 1,
            'default_settings' => [],
        ],
        'cta' => [
            'key' => 'cta',
            'default_enabled' => false,
            'default_sort_order' => 100,
            'config_version' => 1,
            'default_settings' => [],
        ],
    ];

    /**
     * Mengambil seluruh definisi section.
     *
     * @return array<string, array{
     *     key: string,
     *     default_enabled: bool,
     *     default_sort_order: int,
     *     config_version: int,
     *     default_settings: array<string, mixed>
     * }>
     */
    public function all(): array
    {
        return self::SECTIONS;
    }

    /**
     * Mengambil definisi section berdasarkan key.
     *
     * @return array{
     *     key: string,
     *     default_enabled: bool,
     *     default_sort_order: int,
     *     config_version: int,
     *     default_settings: array<string, mixed>
     * }|null
     */
    public function get(string $key): ?array
    {
        return self::SECTIONS[$key] ?? null;
    }

    /**
     * Memeriksa apakah section didukung aplikasi.
     */
    public function has(string $key): bool
    {
        return array_key_exists($key, self::SECTIONS);
    }
}
