<x-layouts::admin :title="__('Sampah Menu')">
    <div class="space-y-6">

        {{-- Page header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                    @can('menus.view')
                        <a href="{{ route('admin.menus.index') }}" class="transition hover:text-zinc-900 dark:hover:text-white">
                            Manajemen Menu
                        </a>
                    @else
                        <span>Manajemen Menu</span>
                    @endcan

                    <span class="text-zinc-300 dark:text-zinc-600">/</span>

                    <span class="text-zinc-700 dark:text-zinc-300">
                        Sampah
                    </span>
                </div>

                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-zinc-900 dark:text-white">
                    Sampah Menu
                </h1>

                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                    Kelola menu yang telah dihapus, pulihkan kembali, atau hapus secara permanen.
                </p>
            </div>

            @can('menus.view')
                <a href="{{ route('admin.menus.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-zinc-200 bg-white px-4 py-2.5 text-sm font-medium text-zinc-700 shadow-sm transition hover:bg-zinc-50 focus:outline-none focus:ring-2 focus:ring-zinc-500/30 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>

                    Kembali ke Menu
                </a>
            @endcan
        </div>

        {{-- Trash content --}}
        <section class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">

            {{-- Section heading --}}
            <div class="flex flex-col gap-2 border-b border-zinc-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between dark:border-zinc-700">
                <div class="flex items-center gap-3">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-lg border border-zinc-200 bg-zinc-50 text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m20.25 7.5-.88 11.38a2.25 2.25 0 0 1-2.24 2.12H6.87a2.25 2.25 0 0 1-2.24-2.12L3.75 7.5m3.75 0V5.25A2.25 2.25 0 0 1 9.75 3h4.5a2.25 2.25 0 0 1 2.25 2.25V7.5m-9.75 0h12.5" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold text-zinc-900 dark:text-white">
                            Menu Terhapus
                        </h2>

                        <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                            Daftar menu yang telah dipindahkan ke tempat sampah.
                        </p>
                    </div>
                </div>

                <span class="inline-flex w-fit items-center rounded-md bg-zinc-100 px-2.5 py-1 text-xs font-medium text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
                    {{ $menus->count() }} menu terhapus
                </span>
            </div>

            @if ($menus->isEmpty())
                {{-- Empty state --}}
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                    <div class="flex size-14 items-center justify-center rounded-xl bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5h18M9.75 3h4.5l1.5 4.5h-9L8.25 3Zm-3 4.5h10.5l-.75 12h-8.5l-.75-12Z" />
                        </svg>
                    </div>

                    <h3 class="mt-4 text-sm font-semibold text-zinc-900 dark:text-white">
                        Tidak ada menu terhapus
                    </h3>

                    <p class="mt-1 max-w-sm text-sm text-zinc-500 dark:text-zinc-400">
                        Tempat sampah masih kosong. Menu yang dihapus nantinya akan muncul di halaman ini.
                    </p>

                    @can('menus.view')
                        <a href="{{ route('admin.menus.index') }}"
                            class="mt-5 inline-flex items-center justify-center rounded-lg bg-zinc-900 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-500/30 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200">
                            Kembali ke Menu
                        </a>
                    @endcan
                </div>
            @else
                {{-- Trash list --}}
                <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($menus as $menu)
                        <div class="flex flex-col gap-4 px-5 py-5 transition-colors hover:bg-zinc-50/80 sm:flex-row sm:items-center sm:justify-between dark:hover:bg-zinc-800/40">

                            {{-- Menu information --}}
                            <div class="flex min-w-0 items-start gap-3">
                                <div
                                    class="flex size-9 shrink-0 items-center justify-center rounded-lg border border-zinc-200 bg-zinc-50 text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="truncate text-sm font-semibold text-zinc-900 dark:text-white">
                                            {{ $menu->label }}
                                        </p>

                                        <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-0.5 text-[10px] font-medium text-red-600 dark:bg-red-500/10 dark:text-red-400">
                                            Terhapus
                                        </span>
                                    </div>

                                    <p class="mt-0.5 truncate text-xs text-zinc-500 dark:text-zinc-400">
                                        {{ $menu->name }}
                                    </p>

                                    <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-zinc-500 dark:text-zinc-400">
                                        <span>
                                            Tipe: {{ ucfirst($menu->type) }}
                                        </span>

                                        <span class="hidden text-zinc-300 sm:inline dark:text-zinc-600">•</span>

                                        <span class="break-all">
                                            Tujuan: {{ $menu->route_name ?? ($menu->url ?? 'Tidak ditentukan') }}
                                        </span>
                                    </div>

                                    @if ($menu->deleted_at)
                                        <p class="mt-1 text-xs text-zinc-400 dark:text-zinc-500">
                                            Dihapus pada {{ $menu->deleted_at->format('d M Y, H:i') }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex shrink-0 flex-col gap-2 sm:flex-row">
                                @can('menus.restore')
                                    <form action="{{ route('admin.menus.restore', $menu) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-zinc-200 bg-white px-4 py-2.5 text-sm font-medium text-zinc-700 shadow-sm transition hover:bg-zinc-50 focus:outline-none focus:ring-2 focus:ring-zinc-500/30 sm:w-auto dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h11.25a6.75 6.75 0 0 1 6.75 6.75v.75" />
                                            </svg>

                                            Pulihkan
                                        </button>
                                    </form>
                                @endcan

                                @can('menus.force-delete')
                                    <form action="{{ route('admin.menus.force-delete', $menu) }}" method="POST"
                                        onsubmit="return confirm('Menu ini akan dihapus secara permanen. Tindakan ini tidak dapat dibatalkan. Lanjutkan?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-red-200 bg-white px-4 py-2.5 text-sm font-medium text-red-600 shadow-sm transition hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500/30 sm:w-auto dark:border-red-900/60 dark:bg-zinc-800 dark:text-red-400 dark:hover:bg-red-950/30">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m9.75 9.75.5 6m4-6-.5 6M6.75 6.75h10.5m-9 0 .75-2.25h4.5l.75 2.25m-7.5 0 .75 12.75a1.5 1.5 0 0 0 1.5 1.5h4.5a1.5 1.5 0 0 0 1.5-1.5l.75-12.75" />
                                            </svg>

                                            Hapus Permanen
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <p class="text-xs text-zinc-500 dark:text-zinc-400">
            Menu yang dipulihkan akan dikembalikan ke daftar navigasi. Penghapusan permanen tidak dapat dibatalkan.
        </p>

    </div>
</x-layouts::admin>
