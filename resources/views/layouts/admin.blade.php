<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-app-background text-app-text">

    <flux:sidebar sticky collapsible="mobile" class="border-r border-app-border bg-app-surface">

        <flux:sidebar.header class="border-b border-app-border">
            <x-app-logo :sidebar="true" href="{{ route('admin.dashboard') }}" wire:navigate />

            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>


        <flux:sidebar.nav class="px-2 py-3">

            {{-- Dashboard --}}
            @can('dashboard.view')
                <flux:sidebar.item icon="layout-grid" :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')" wire:navigate>
                    {{ __('Dashboard') }}
                </flux:sidebar.item>
            @endcan

            {{-- Konten --}}
            @canany(['content.view'])
                <flux:sidebar.group heading="Konten" expandable :expanded="request()->routeIs('admin.contents.*')" class="grid">
                    @can('content.view')
                        <flux:sidebar.item icon="document-text" :href="route('admin.contents.index')" :current="request()->routeIs('admin.contents.*')" wire:navigate>
                            Konten
                        </flux:sidebar.item>
                    @endcan
                </flux:sidebar.group>
            @endcanany

            {{-- Tampilan dan Situs --}}
            @canany(['menus.view', 'homepage-ctas.view', 'settings.view'])
                <flux:sidebar.group heading="Tampilan dan Situs" expandable :expanded="request()->routeIs('admin.menus.*', 'admin.homepage-ctas.*', 'admin.settings.*')" class="grid">
                    @can('menus.view')
                        <flux:sidebar.item icon="bars-3" :href="route('admin.menus.index')" :current="request()->routeIs('admin.menus.*')" wire:navigate>
                            Menu Navigasi
                        </flux:sidebar.item>
                    @endcan

                    @can('homepage-ctas.view')
                        <flux:sidebar.item icon="megaphone" :href="route('admin.homepage-ctas.index')" :current="request()->routeIs('admin.homepage-ctas.*')" wire:navigate>
                            CTA Beranda
                        </flux:sidebar.item>
                    @endcan

                    @can('settings.view')
                        <flux:sidebar.item icon="cog-6-tooth" :href="route('admin.settings.index')" :current="request()->routeIs('admin.settings.*')" wire:navigate>
                            Pengaturan Situs
                        </flux:sidebar.item>
                    @endcan
                </flux:sidebar.group>
            @endcanany

            {{-- Media --}}
            @canany(['media.view'])
                <flux:sidebar.group heading="Media" expandable :expanded="request()->routeIs('admin.media.*')" class="grid">
                    @can('media.view')
                        <flux:sidebar.item icon="photo" :href="route('admin.media.index')" :current="request()->routeIs('admin.media.*')" wire:navigate>
                            Pustaka Media
                        </flux:sidebar.item>
                    @endcan
                </flux:sidebar.group>
            @endcanany

            {{-- Pengguna dan Akses --}}
            @canany(['users.view'])
                <flux:sidebar.group heading="Pengguna dan Akses" expandable :expanded="request()->routeIs('admin.users.*')" class="grid">
                    @can('users.view')
                        <flux:sidebar.item icon="users" :href="route('admin.users.index')" :current="request()->routeIs('admin.users.*')" wire:navigate>
                            Pengguna
                        </flux:sidebar.item>
                    @endcan
                </flux:sidebar.group>
            @endcanany

        </flux:sidebar.nav>


        <flux:spacer />

        @auth
            <div class="border-t border-app-border p-2">
                <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
            </div>
        @endauth

    </flux:sidebar>

    <flux:header class="border-b border-app-border bg-app-surface lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />
    </flux:header>

    <flux:main>
        <div class="mx-auto w-full max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div role="alert" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-900 dark:bg-green-950 dark:text-green-200">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        {{ $slot }}
    </flux:main>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>

</html>
