<x-layouts::admin :title="__('Manajemen Menu')">
    <div class="space-y-6">

        {{-- Page header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                    <span>Pengelolaan Situs</span>
                    <span class="text-zinc-300 dark:text-zinc-600">/</span>
                    <span class="text-zinc-700 dark:text-zinc-300">Navigasi</span>
                </div>

                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-zinc-900 dark:text-white">
                    Manajemen Menu
                </h1>

                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                    Kelola navigasi dan struktur menu website.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @can('menus.view')
                    <a href="{{ route('admin.menus.trash') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-zinc-200 bg-white px-4 py-2.5 text-sm font-medium text-zinc-700 shadow-sm transition hover:bg-zinc-50 focus:outline-none focus:ring-2 focus:ring-zinc-500/30 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6" />
                        </svg>

                        Sampah
                    </a>
                @endcan

                @can('menus.create')
                    <a href="{{ route('admin.menus.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-500/30 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>

                        Tambah Menu
                    </a>
                @endcan
            </div>
        </div>

        {{-- Menu list --}}
        <section class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">

            {{-- Section heading --}}
            <div class="flex flex-col gap-2 border-b border-zinc-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between dark:border-zinc-700">
                <div>
                    <h2 class="text-sm font-semibold text-zinc-900 dark:text-white">
                        Daftar Navigasi
                    </h2>

                    <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                        Struktur menu utama dan submenu website.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center rounded-md bg-zinc-100 px-2.5 py-1 text-xs font-medium text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
                    {{ $menus->count() }} menu utama
                </span>
            </div>

            @if ($menus->isEmpty())
                {{-- Empty state --}}
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto flex size-12 items-center justify-center rounded-xl bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </div>

                    <h3 class="mt-4 text-sm font-semibold text-zinc-900 dark:text-white">
                        Belum ada menu
                    </h3>

                    <p class="mx-auto mt-1 max-w-md text-sm text-zinc-500 dark:text-zinc-400">
                        Belum terdapat navigasi website. Tambahkan menu pertama untuk mulai membangun struktur navigasi.
                    </p>

                    @can('menus.create')
                        <a href="{{ route('admin.menus.create') }}"
                            class="mt-5 inline-flex items-center gap-2 rounded-lg bg-zinc-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>

                            Tambah Menu
                        </a>
                    @endcan
                </div>
            @else
                {{-- Table header --}}
                <div
                    class="hidden border-b border-zinc-200 bg-zinc-50 px-5 py-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800/60 dark:text-zinc-400 md:grid md:grid-cols-[minmax(0,1fr)_100px_120px_64px_160px] md:items-center md:gap-4">
                    <div>Menu</div>
                    <div>Tipe</div>
                    <div>Status</div>
                    <div>Urutan</div>
                    <div class="text-right">Tindakan</div>
                </div>

                {{-- Hierarchical menu rows --}}
                <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @include('admin.menus._tree', [
                        'menus' => $menus,
                        'level' => 0,
                    ])
                </div>
            @endif
        </section>

        <p class="text-xs text-zinc-500 dark:text-zinc-400">
            Menu yang dinonaktifkan tidak ditampilkan sebagai navigasi aktif pada website publik.
        </p>

    </div>
</x-layouts::admin>
