<?php

declare(strict_types=1);

namespace App\Services\Menu;

use App\Data\Menu\MenuData;
use App\Models\Menu;
use DomainException;
use Illuminate\Support\Facades\DB;

final class MenuService
{
    public function create(MenuData $data): Menu
    {
        $this->validateParentId(
            $data->parentId,
            $data->location,
        );

        return Menu::query()->create(
            $this->toAttributes($data),
        );
    }

    public function update(Menu $menu, MenuData $data): Menu
    {
        if (
            $menu->location !== $data->location
            && Menu::query()
                ->whereIn('id', $this->getDescendantIds($menu))
                ->exists()
        ) {
            throw new DomainException(
                'Lokasi menu tidak dapat diubah selama masih memiliki submenu. Pindahkan atau hapus hubungan submenu terlebih dahulu.',
            );
        }

        $this->validateParentRelationship(
            $menu,
            $data->parentId,
            $data->location,
        );

        $menu->update(
            $this->toAttributes($data),
        );

        return $menu->refresh();
    }

    public function delete(Menu $menu): void
    {
        DB::transaction(function () use ($menu): void {
            $menu->children()->update([
                'parent_id' => null,
            ]);

            $menu->delete();
        });
    }

    public function forceDelete(Menu $menu): void
    {
        DB::transaction(function () use ($menu): void {
            $menu->forceDelete();
        });
    }

    /**
     * @return list<int>
     */
    public function getDescendantIds(Menu $menu): array
    {
        $descendantIds = [];
        $parentIds = [$menu->id];

        while ($parentIds !== []) {
            $children = Menu::query()
                ->whereIn('parent_id', $parentIds)
                ->pluck('id');

            if ($children->isEmpty()) {
                break;
            }

            $childrenIds = $children
                ->map(static fn (mixed $id): int => (int) $id)
                ->all();

            $descendantIds = [
                ...$descendantIds,
                ...$childrenIds,
            ];

            $parentIds = $childrenIds;
        }

        return $descendantIds;
    }

    private function validateParentRelationship(
        Menu $menu,
        ?int $parentId,
        string $location,
    ): void {
        if ($parentId === null) {
            return;
        }

        $visited = [];

        while ($parentId !== null) {
            if ($menu->id === $parentId) {
                throw new DomainException(
                    'A menu cannot be assigned to one of its descendants.',
                );
            }

            if (isset($visited[$parentId])) {
                throw new DomainException(
                    'Ditemukan struktur hierarki menu yang melingkar.',
                );
            }

            $visited[$parentId] = true;

            $parent = Menu::query()->find($parentId);

            if ($parent === null) {
                throw new DomainException(
                    'The selected parent menu does not exist or has been deleted.',
                );
            }

            if ($parent->location !== $location) {
                throw new DomainException(
                    'Menu induk dan submenu harus berada pada lokasi navigasi yang sama.',
                );
            }

            $parentId = $parent->parent_id;
        }
    }

    private function validateParentId(
        ?int $parentId,
        string $location,
    ): void {
        if ($parentId === null) {
            return;
        }

        $parent = Menu::query()->find($parentId);

        if ($parent === null) {
            throw new DomainException(
                'The selected parent menu does not exist or has been deleted.',
            );
        }

        if ($parent->location !== $location) {
            throw new DomainException(
                'Menu induk dan submenu harus berada pada lokasi navigasi yang sama.',
            );
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function toAttributes(MenuData $data): array
    {
        return [
            'parent_id' => $data->parentId,
            'name' => $data->name,
            'label' => $data->label,
            'type' => $data->type,
            'url' => $data->url,
            'route_name' => $data->routeName,
            'target' => $data->target,
            'icon' => $data->icon,
            'sort_order' => $data->sortOrder,
            'is_active' => $data->isActive,
            'location' => $data->location,
        ];
    }
}
