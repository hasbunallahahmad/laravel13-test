<x-layouts::admin>
    <div class="mx-auto max-w-5xl space-y-6">

        <div>
            <flux:heading size="xl">Edit Menu</flux:heading>
            <flux:subheading>
                Perbarui informasi, lokasi, dan struktur menu navigasi.
            </flux:subheading>
        </div>
        <form method="POST" action="{{ route('admin.menus.update', $menu) }}" data-menu-form>
            @csrf
            @method('PATCH')

            <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">

                <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-700">
                    <h2 class="text-base font-semibold text-zinc-900 dark:text-white">
                        Informasi Menu
                    </h2>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                        Perbarui nama, label, dan tujuan tautan menu.
                    </p>
                </div>

                <div class="grid gap-6 p-6 md:grid-cols-2">

                    <div>
                        <label for="name" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Nama Menu (Slug)
                        </label>

                        <input id="name" type="text" name="name" value="{{ old('name', $menu->name) }}" required maxlength="255"
                            class="mt-2 block w-full rounded-lg border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-zinc-500 focus:ring-2 focus:ring-zinc-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">

                        @error('name')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="label" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Label Menu
                        </label>

                        <input id="label" type="text" name="label" value="{{ old('label', $menu->label) }}" required maxlength="255"
                            class="mt-2 block w-full rounded-lg border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-zinc-500 focus:ring-2 focus:ring-zinc-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">

                        @error('label')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="type" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Tipe Menu
                        </label>

                        <select id="type" name="type" required data-menu-type
                            class="mt-2 block w-full rounded-lg border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-zinc-500 focus:ring-2 focus:ring-zinc-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                            <option value="route" @selected(old('type', $menu->type) === 'route')>
                                Route Aplikasi
                            </option>
                            <option value="url" @selected(old('type', $menu->type) === 'url')>
                                URL Eksternal
                            </option>
                        </select>

                        @error('type')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div data-menu-route-field>
                        <label for="route_name" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Nama Route
                        </label>

                        <input id="route_name" type="text" name="route_name" value="{{ old('route_name', $menu->route_name) }}" data-menu-route-input placeholder="Contoh: home"
                            class="mt-2 block w-full rounded-lg border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-zinc-500 focus:ring-2 focus:ring-zinc-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">

                        @error('route_name')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div data-menu-url-field>
                        <label for="url" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            URL Tujuan
                        </label>

                        <input id="url" type="url" name="url" value="{{ old('url', $menu->url) }}" data-menu-url-input placeholder="https://contoh.go.id"
                            class="mt-2 block w-full rounded-lg border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-zinc-500 focus:ring-2 focus:ring-zinc-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">

                        @error('url')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="icon" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Icon (Opsional)
                        </label>

                        <input id="icon" type="text" name="icon" value="{{ old('icon', $menu->icon) }}" maxlength="100" placeholder="Contoh: home"
                            class="mt-2 block w-full rounded-lg border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-zinc-500 focus:ring-2 focus:ring-zinc-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">

                        @error('icon')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="target" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Target Tautan
                        </label>

                        <select id="target" name="target"
                            class="mt-2 block w-full rounded-lg border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-zinc-500 focus:ring-2 focus:ring-zinc-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                            <option value="_self" @selected(old('target', $menu->target) === '_self')>
                                Same Window
                            </option>
                            <option value="_blank" @selected(old('target', $menu->target) === '_blank')>
                                New Window
                            </option>
                        </select>

                        @error('target')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="border-t border-zinc-200 px-6 py-5 dark:border-zinc-700">
                    <h2 class="text-base font-semibold text-zinc-900 dark:text-white">
                        Lokasi dan Struktur Menu
                    </h2>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                        Atur lokasi menu dan posisinya dalam struktur navigasi.
                    </p>
                </div>

                <div class="grid gap-6 p-6 md:grid-cols-2">

                    <div>
                        <label for="location" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Lokasi Menu
                        </label>

                        <select id="location" name="location" required
                            class="mt-2 block w-full rounded-lg border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-zinc-500 focus:ring-2 focus:ring-zinc-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                            <option value="header" @selected(old('location', $menu->location ?? 'header') === 'header')>
                                Header — Navigasi Utama
                            </option>
                            <option value="footer" @selected(old('location', $menu->location ?? 'header') === 'footer')>
                                Footer — Navigasi Bawah
                            </option>
                        </select>

                        @error('location')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="parent_id" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Parent Menu
                        </label>

                        <select id="parent_id" name="parent_id"
                            class="mt-2 block w-full rounded-lg border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-zinc-500 focus:ring-2 focus:ring-zinc-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                            <option value="">-- No Parent --</option>

                            @foreach ($parentMenus as $parentMenu)
                                @if (!in_array($parentMenu->id, $descendantIds, true))
                                    <option value="{{ $parentMenu->id }}" @selected((string) old('parent_id', $menu->parent_id) === (string) $parentMenu->id)>
                                        {{ $parentMenu->label }} ({{ $parentMenu->location }})
                                    </option>
                                @endif
                            @endforeach
                        </select>

                        @error('parent_id')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Urutan Menu
                        </label>

                        <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $menu->sort_order) }}"
                            class="mt-2 block w-full rounded-lg border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-zinc-500 focus:ring-2 focus:ring-zinc-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">

                        @error('sort_order')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="is_active" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Status
                        </label>

                        <select id="is_active" name="is_active"
                            class="mt-2 block w-full rounded-lg border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-zinc-500 focus:ring-2 focus:ring-zinc-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                            <option value="1" @selected((string) old('is_active', $menu->is_active ? '1' : '0') === '1')>
                                Aktif
                            </option>
                            <option value="0" @selected((string) old('is_active', $menu->is_active ? '1' : '0') === '0')>
                                Tidak Aktif
                            </option>
                        </select>

                        @error('is_active')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-zinc-200 bg-zinc-50 px-6 py-4 dark:border-zinc-700 dark:bg-zinc-800/40 sm:flex-row sm:justify-end">
                    <a href="{{ route('admin.menus.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-zinc-200 bg-white px-4 py-2.5 text-sm font-medium text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700">
                        Batal
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-zinc-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200">
                        Perbarui Menu
                    </button>
                </div>

            </div>
        </form>
    </div>

    <script>
        (() => {
            const form = document.querySelector('[data-menu-form]');

            if (!form) {
                return;
            }

            const type = form.querySelector('[data-menu-type]');
            const routeField = form.querySelector('[data-menu-route-field]');
            const routeInput = form.querySelector('[data-menu-route-input]');
            const urlField = form.querySelector('[data-menu-url-field]');
            const urlInput = form.querySelector('[data-menu-url-input]');

            const syncDestinationFields = () => {
                const isRoute = type?.value === 'route';

                routeField?.classList.toggle('hidden', !isRoute);
                urlField?.classList.toggle('hidden', isRoute);

                if (routeInput) {
                    routeInput.disabled = !isRoute;
                }

                if (urlInput) {
                    urlInput.disabled = isRoute;
                }
            };

            type?.addEventListener('change', syncDestinationFields);

            syncDestinationFields();
        })();
    </script>
</x-layouts::admin>
