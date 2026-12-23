<ul data-menu-level="{{ $level }}">
    @foreach ($menus as $menu)
        <li @class(['menu-item', 'has-parent' => $menu->parent_id !== null]) data-sort-order="{{ $menu->sort_order }}" @if ($menu->parent_id !== null) data-parent-id="{{ $menu->parent_id }}" @endif>
            <div
                class="grid gap-3 border-b border-zinc-100 px-5 py-4 transition-colors last:border-b-0 hover:bg-zinc-50/80 dark:border-zinc-800 dark:hover:bg-zinc-800/40 md:grid-cols-[minmax(0,1fr)_100px_120px_64px_160px] md:items-center md:gap-4">
                {{-- Menu information --}}
                <div class="min-w-0" @if ($level > 0) style="padding-left: {{ $level * 1.5 }}rem;" @endif>
                    <div class="flex min-w-0 items-center gap-3">
                        @if ($level > 0)
                            <span class="shrink-0 text-zinc-300 dark:text-zinc-600" aria-hidden="true">
                                └
                            </span>
                        @endif

                        <div
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg border border-zinc-200 bg-zinc-50 text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">
                            @if ($menu->icon)
                                <span class="max-w-full truncate px-1 text-xs font-medium">
                                    {{ $menu->icon }}
                                </span>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-zinc-900 dark:text-white">
                                {{ $menu->label }}
                            </p>

                            <p class="mt-0.5 truncate text-xs text-zinc-500 dark:text-zinc-400">
                                {{ $menu->name }}
                            </p>
                        </div>
                    </div>

                    {{-- Menu details --}}
                    <div class="mt-2.5 space-y-1 pl-12 text-xs">
                        <p class="break-all text-zinc-500 dark:text-zinc-400">
                            <span class="font-medium text-zinc-600 dark:text-zinc-300">
                                Tujuan:
                            </span>

                            {{ $menu->route_name ?? ($menu->url ?? 'Tidak ditentukan') }}
                        </p>

                        <p class="text-zinc-500 dark:text-zinc-400">
                            <span class="font-medium text-zinc-600 dark:text-zinc-300">
                                Target:
                            </span>

                            {{ $menu->target ?: '_self' }}
                        </p>
                    </div>
                </div>

                {{-- Type --}}
                <div class="flex items-center justify-between gap-3 md:block">
                    <span class="text-xs font-medium text-zinc-500 md:hidden dark:text-zinc-400">
                        Tipe
                    </span>

                    <span
                        class="inline-flex w-fit items-center rounded-md border border-zinc-200 bg-white px-2 py-1 text-xs font-medium text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">
                        {{ $menu->type }}
                    </span>
                </div>

                {{-- Status --}}
                <div class="flex items-center justify-between gap-3 md:block">
                    <span class="text-xs font-medium text-zinc-500 md:hidden dark:text-zinc-400">
                        Status
                    </span>

                    <span @class([
                        'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium',
                        'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' =>
                            $menu->is_active,
                        'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400' => !$menu->is_active,
                    ])>
                        <span @class([
                            'mr-1.5 size-1.5 rounded-full',
                            'bg-emerald-500' => $menu->is_active,
                            'bg-zinc-400' => !$menu->is_active,
                        ])></span>

                        {{ $menu->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                {{-- Sort order --}}
                <div class="flex items-center justify-between gap-3 md:block">
                    <span class="text-xs font-medium text-zinc-500 md:hidden dark:text-zinc-400">
                        Urutan
                    </span>

                    <span class="text-sm font-medium tabular-nums text-zinc-600 dark:text-zinc-300">
                        {{ $menu->sort_order }}
                    </span>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-between gap-3 border-t border-zinc-100 pt-3 md:justify-end md:border-0 md:pt-0 dark:border-zinc-800">
                    <span class="text-xs font-medium text-zinc-500 md:hidden dark:text-zinc-400">
                        Tindakan
                    </span>

                    <div class="flex items-center gap-2">
                        @if ($menu->trashed())
                            @can('menus.restore')
                                <form action="{{ route('admin.menus.restore', $menu) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="inline-flex items-center justify-center rounded-lg border border-zinc-200 bg-white px-3 py-2 text-xs font-medium text-zinc-700 transition hover:bg-zinc-50 focus:outline-none focus:ring-2 focus:ring-zinc-500/30 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700">
                                        Pulihkan
                                    </button>
                                </form>
                            @endcan
                        @else
                            @can('menus.update')
                                <a href="{{ route('admin.menus.edit', $menu) }}"
                                    class="inline-flex items-center justify-center rounded-lg border border-zinc-200 bg-white px-3 py-2 text-xs font-medium text-zinc-700 transition hover:bg-zinc-50 focus:outline-none focus:ring-2 focus:ring-zinc-500/30 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700">
                                    Edit
                                </a>
                            @endcan

                            @can('menus.delete')
                                <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Menu ini akan dipindahkan ke tempat sampah. Lanjutkan?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500/30 dark:text-red-400 dark:hover:bg-red-500/10">
                                        Hapus
                                    </button>
                                </form>
                            @endcan
                        @endif
                    </div>
                </div>
            </div>

            {{-- Child menus --}}
            @if ($menu->children->isNotEmpty())
                @include('admin.menus._tree', [
                    'menus' => $menu->children,
                    'level' => $level + 1,
                ])
            @endif
        </li>
    @endforeach
</ul>
