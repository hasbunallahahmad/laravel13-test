<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class FooterMenuSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            [
                'name' => 'footer-jelajahi',
                'label' => 'Jelajahi',
                'sort_order' => 10,
                'children' => [
                    [
                        'name' => 'footer-beranda',
                        'label' => 'Beranda',
                        'url' => '/',
                        'sort_order' => 10,
                    ],
                    [
                        'name' => 'footer-berita',
                        'label' => 'Berita',
                        'url' => '/#news-heading',
                        'sort_order' => 20,
                    ],
                    [
                        'name' => 'footer-agenda',
                        'label' => 'Agenda',
                        'url' => '/#agenda-heading',
                        'sort_order' => 30,
                    ],
                    [
                        'name' => 'footer-layanan-digital',
                        'label' => 'Layanan Digital',
                        'url' => '/#external-services-heading',
                        'sort_order' => 40,
                    ],
                ],
            ],
            [
                'name' => 'footer-layanan-publik',
                'label' => 'Layanan Publik',
                'sort_order' => 20,
                'children' => [
                    [
                        'name' => 'footer-ppid',
                        'label' => 'PPID Kota Semarang',
                        'url' => 'https://ppid.semarangkota.go.id/',
                        'target' => '_blank',
                        'sort_order' => 10,
                    ],
                    [
                        'name' => 'footer-laporsemar',
                        'label' => 'LaporSemar',
                        'url' => 'https://laporsemar.semarangkota.go.id/',
                        'target' => '_blank',
                        'sort_order' => 20,
                    ],
                    [
                        'name' => 'footer-silintas',
                        'label' => 'SILINTAS',
                        'url' => 'https://silintas.semarangkota.go.id/',
                        'target' => '_blank',
                        'sort_order' => 30,
                    ],
                ],
            ],
            [
                'name' => 'footer-pemerintahan',
                'label' => 'Pemerintahan',
                'sort_order' => 30,
                'children' => [
                    [
                        'name' => 'footer-pemkot-semarang',
                        'label' => 'Pemerintah Kota Semarang',
                        'url' => 'https://semarangkota.go.id/',
                        'target' => '_blank',
                        'sort_order' => 10,
                    ],
                ],
            ],
        ];

        foreach ($groups as $groupData) {
            $parent = $this->findOrCreateMenu(
                $groupData['name'],
                [
                    'label' => $groupData['label'],
                    'parent_id' => null,
                    'type' => 'url',
                    'url' => null,
                    'route_name' => null,
                    'target' => '_self',
                    'icon' => null,
                    'location' => 'footer',
                    'sort_order' => $groupData['sort_order'],
                    'is_active' => true,
                ],
            );

            foreach ($groupData['children'] as $childData) {
                $this->findOrCreateMenu(
                    $childData['name'],
                    [
                        'parent_id' => $parent->id,
                        'label' => $childData['label'],
                        'type' => 'url',
                        'url' => $childData['url'],
                        'route_name' => null,
                        'target' => $childData['target'] ?? '_self',
                        'icon' => null,
                        'location' => 'footer',
                        'sort_order' => $childData['sort_order'],
                        'is_active' => true,
                    ],
                );
            }
        }
    }

    private function findOrCreateMenu(
        string $name,
        array $attributes,
    ): Menu {
        $existing = Menu::withTrashed()
            ->where('name', $name)
            ->first();

        if ($existing !== null) {
            return $existing;
        }

        return Menu::query()->create([
            'name' => $name,
            ...$attributes,
        ]);
    }
}
