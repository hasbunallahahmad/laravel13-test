<?php

declare(strict_types=1);

use App\Enums\ContentStatus;
use App\Enums\ContentType;
use App\Models\Content;
use App\Models\HomepageSection;
use App\Models\Menu;
use App\Models\Setting;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;

it('displays the public homepage', function (): void {
    $this->get(route('home'))
        ->assertOk()
        ->assertViewIs('public.home');
});

it('displays only published news on the homepage', function (): void {
    $publishedNews = Content::factory()->create([
        'type' => ContentType::NEWS,
        'title' => 'Berita yang Dipublikasikan',
        'slug' => 'berita-yang-dipublikasikan',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => now()->subDay(),
    ]);

    $publishedWithoutDate = Content::factory()->create([
        'type' => ContentType::NEWS,
        'title' => 'Berita Tanpa Tanggal Publikasi',
        'slug' => 'berita-tanpa-tanggal-publikasi',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => null,
    ]);

    Content::factory()->create([
        'type' => ContentType::NEWS,
        'title' => 'Berita Draft',
        'status' => ContentStatus::DRAFT,
    ]);

    Content::factory()->create([
        'type' => ContentType::NEWS,
        'title' => 'Berita Terjadwal',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => now()->addDay(),
    ]);

    Content::factory()->create([
        'type' => ContentType::ARTICLE,
        'title' => 'Artikel Bukan Berita',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => now()->subDay(),
    ]);

    $deletedNews = Content::factory()->create([
        'type' => ContentType::NEWS,
        'title' => 'Berita yang Dihapus',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => now()->subDay(),
    ]);

    $deletedNews->delete();

    $this->get(route('home'))
        ->assertOk()
        ->assertSee($publishedNews->title)
        ->assertSee($publishedWithoutDate->title)
        ->assertDontSee('Berita Draft')
        ->assertDontSee('Berita Terjadwal')
        ->assertDontSee('Artikel Bukan Berita')
        ->assertDontSee('Berita yang Dihapus');
});

it('displays only active non-deleted menus on the homepage', function (): void {
    $activeMenu = Menu::factory()->create([
        'label' => 'Profil Dinas',
        'is_active' => true,
        'sort_order' => 1,
    ]);

    Menu::factory()->create([
        'label' => 'Menu Nonaktif',
        'is_active' => false,
        'sort_order' => 2,
    ]);

    $deletedMenu = Menu::factory()->create([
        'label' => 'Menu Terhapus',
        'is_active' => true,
        'sort_order' => 3,
    ]);

    $deletedMenu->delete();

    $this->get(route('home'))
        ->assertOk()
        ->assertSee($activeMenu->label)
        ->assertDontSee('Menu Nonaktif')
        ->assertDontSee('Menu Terhapus');
});

it('displays public settings but does not expose private settings', function (): void {
    Setting::factory()->create([
        'group' => 'contact',
        'key' => 'public_contact_test',
        'value' => 'Kontak Publik Contoh',
        'type' => 'string',
        'is_public' => true,
    ]);

    Setting::factory()->private()->create([
        'group' => 'system',
        'key' => 'private_secret_test',
        'value' => 'RAHASIA-JANGAN-TAMPILKAN',
        'type' => 'string',
    ]);

    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertViewHas('settings', function ($settings): bool {
            return $settings->has('contact.public_contact_test')
                && ! $settings->has('system.private_secret_test');
        })
        ->assertDontSee('RAHASIA-JANGAN-TAMPILKAN');
});

it('renders a valid public named route as a menu link', function (): void {
    Menu::factory()->route('home')->create([
        'label' => 'Beranda',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('href="'.route('home').'"', false)
        ->assertSee('Beranda');
});

it('renders a valid HTTP URL as a menu link', function (): void {
    Menu::factory()->url('https://example.org/profil')->create([
        'label' => 'Profil Eksternal',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('href="https://example.org/profil"', false)
        ->assertSee('Profil Eksternal');
});

it('does not render unsafe or non-public menu destinations as links', function (): void {
    Menu::factory()->url('javascript:alert(1)')->create([
        'label' => 'Menu Tidak Aman',
    ]);

    Menu::factory()->route('admin.dashboard')->create([
        'label' => 'Dashboard Admin',
    ]);

    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertDontSee('href="javascript:alert(1)"', false)
        ->assertDontSee('href="'.route('admin.dashboard').'"', false);
});

it('displays active child menus with validated public links', function (): void {
    $parent = Menu::factory()->url('/profil')->create([
        'label' => 'Profil',
        'sort_order' => 1,
    ]);

    Menu::factory()
        ->childOf($parent)
        ->url('/profil/sejarah')
        ->create([
            'label' => 'Sejarah',
            'sort_order' => 1,
        ]);

    Menu::factory()
        ->childOf($parent)
        ->url('javascript:alert(1)')
        ->create([
            'label' => 'Submenu Tidak Aman',
            'sort_order' => 2,
        ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Profil')
        ->assertSee('Sejarah')
        ->assertSee('href="/profil/sejarah"', false)
        ->assertDontSee('href="javascript:alert(1)"', false);
});

it('adds safe rel attributes to external menus opened in a new tab', function (): void {
    $parent = Menu::factory()
        ->url('https://example.org/profil')
        ->create([
            'label' => 'Profil Eksternal',
            'target' => '_blank',
        ]);

    Menu::factory()
        ->childOf($parent)
        ->url('https://example.org/sejarah')
        ->create([
            'label' => 'Sejarah Eksternal',
            'target' => '_blank',
        ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Profil Eksternal')
        ->assertSee('Sejarah Eksternal');

    $html = $response->getContent();

    $document = new DOMDocument;

    libxml_use_internal_errors(true);

    $document->loadHTML($html);

    libxml_clear_errors();

    $xpath = new DOMXPath($document);

    $secureHeaderLinks = $xpath->query(
        '//header//a[@target="_blank" and @rel="noopener noreferrer"]'
    );

    expect($secureHeaderLinks->length)->toBe(4);
});

it('rejects external menu URLs containing user credentials', function (): void {
    Menu::factory()
        ->url('https://dinas.go.id@evil.example/profil')
        ->create([
            'label' => 'Tautan Menyesatkan',
        ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee(
            'href="https://dinas.go.id@evil.example/profil"',
            false,
        );
});

it('rejects encoded protocol-relative menu destinations', function (): void {
    Menu::factory()
        ->url('/%2F%2Fevil.example')
        ->create([
            'label' => 'Path Terenkode',
        ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee(
            'href="/%2F%2Fevil.example"',
            false,
        );
});

it('rejects double-encoded protocol-relative menu destinations', function (): void {
    Menu::factory()
        ->url('/%252F%252Fevil.example')
        ->create([
            'label' => 'URL Encoding Berlapis',
        ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee(
            'href="/%252F%252Fevil.example"',
            false,
        );
});

it('allows valid local menu paths with query strings and fragments', function (): void {
    Menu::factory()
        ->url('/profil?bagian=sejarah#arsip')
        ->create([
            'label' => 'Sejarah dan Arsip',
        ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee(
            'href="/profil?bagian=sejarah#arsip"',
            false,
        )
        ->assertSee('Sejarah dan Arsip');
});

it('allows valid external HTTP and HTTPS menu URLs', function (): void {
    Menu::factory()
        ->url('http://example.org/profil')
        ->create([
            'label' => 'Profil HTTP',
        ]);

    Menu::factory()
        ->url('https://example.org/layanan')
        ->create([
            'label' => 'Layanan HTTPS',
        ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('href="http://example.org/profil"', false)
        ->assertSee('href="https://example.org/layanan"', false)
        ->assertSee('Profil HTTP')
        ->assertSee('Layanan HTTPS');
});

it('displays dated published news before published news without a publication date', function (): void {
    $undatedNews = Content::factory()->create([
        'type' => ContentType::NEWS,
        'status' => ContentStatus::PUBLISHED,
        'title' => 'Berita Tanpa Tanggal Terbit',
        'published_at' => null,
    ]);

    $datedNews = Content::factory()->create([
        'type' => ContentType::NEWS,
        'status' => ContentStatus::PUBLISHED,
        'title' => 'Berita Dengan Tanggal Terbit',
        'published_at' => now()->subDay(),
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Berita Dengan Tanggal Terbit')
        ->assertSee('Berita Tanpa Tanggal Terbit');

    $content = $response->getContent();

    expect(
        strpos($content, 'Berita Dengan Tanggal Terbit'),
    )->toBeLessThan(
        strpos($content, 'Berita Tanpa Tanggal Terbit'),
    );
});

it('displays only the six most recent published news items', function (): void {
    $newsItems = collect();

    for ($i = 1; $i <= 7; $i++) {
        $newsItems->push(
            Content::factory()->create([
                'type' => ContentType::NEWS,
                'status' => ContentStatus::PUBLISHED,
                'title' => "Berita Batas {$i}",
                'published_at' => now()->subDays($i),
            ]),
        );
    }

    $response = $this->get(route('home'));

    $response->assertOk();

    // Berita 1 adalah yang terbaru, sedangkan berita 7 paling lama.
    for ($i = 1; $i <= 6; $i++) {
        $response->assertSee("Berita Batas {$i}");
    }

    $response->assertDontSee('Berita Batas 7');
});

it('does not display active child menus when their parent is inactive or deleted', function (): void {
    $inactiveParent = Menu::factory()->inactive()->create([
        'label' => 'Induk Nonaktif',
    ]);

    Menu::factory()
        ->childOf($inactiveParent)
        ->active()
        ->create([
            'label' => 'Submenu dari Induk Nonaktif',
        ]);

    $deletedParent = Menu::factory()->create([
        'label' => 'Induk Terhapus',
    ]);

    Menu::factory()
        ->childOf($deletedParent)
        ->active()
        ->create([
            'label' => 'Submenu dari Induk Terhapus',
        ]);

    $deletedParent->delete();

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Induk Nonaktif')
        ->assertDontSee('Submenu dari Induk Nonaktif')
        ->assertDontSee('Induk Terhapus')
        ->assertDontSee('Submenu dari Induk Terhapus');
});

it('does not render administrative or authenticated local paths as public links', function (): void {
    foreach (
        [
            '/admin',
            '/admin/dashboard',
            '/admin/menus',
            '/dashboard',
            '/settings/profile',
            '/%61dmin/dashboard',
            '/%2Fadmin/dashboard',
            '/public/../admin/dashboard',
            '/%2e%2e/admin/dashboard',
        ] as $path
    ) {
        Menu::factory()->url($path)->create([
            'label' => 'Tautan Terproteksi '.$path,
        ]);
    }

    $response = $this->get(route('home'));

    $response->assertOk();

    foreach (
        [
            '/admin',
            '/admin/dashboard',
            '/admin/menus',
            '/dashboard',
            '/settings/profile',
            '/%61dmin/dashboard',
            '/%2Fadmin/dashboard',
            '/public/../admin/dashboard',
            '/%2e%2e/admin/dashboard',
        ] as $path
    ) {
        $response->assertDontSee('href="'.$path.'"', false);
    }
});

it('renders balanced section elements on the homepage', function (): void {
    $response = $this->get(route('home'));

    $response->assertOk();

    $html = $response->getContent();

    expect(substr_count($html, '<section'))
        ->toBe(substr_count($html, '</section>'));
});

it('renders balanced section elements when no public settings exist', function (): void {
    Setting::factory()->private()->create([
        'group' => 'system',
        'key' => 'private_only_test',
        'value' => 'Tidak boleh ditampilkan',
        'type' => 'string',
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertDontSee('Informasi Publik')
        ->assertDontSee('Tidak boleh ditampilkan');

    $html = $response->getContent();

    expect(substr_count($html, '<section'))
        ->toBe(substr_count($html, '</section>'));
});

it('displays the homepage hero title from public settings', function (): void {
    $heroTitle = 'Arsip Semarang dalam Genggaman Anda';

    Setting::factory()->create([
        'group' => 'appearance',
        'key' => 'home_hero_title',
        'value' => $heroTitle,
        'type' => 'string',
        'is_public' => true,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('id="home-hero-heading"', false)
        ->assertSee($heroTitle);
});

it('displays the homepage hero subtitle from public settings', function (): void {
    $heroSubtitle = 'Menjaga memori, merawat sejarah, membangun masa depan.';

    Setting::factory()->create([
        'group' => 'appearance',
        'key' => 'home_hero_subtitle',
        'value' => $heroSubtitle,
        'type' => 'string',
        'is_public' => true,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('id="home-hero-subtitle"', false)
        ->assertSee($heroSubtitle);
});

it('escapes HTML in homepage hero title and subtitle', function (): void {
    Setting::factory()->create([
        'group' => 'appearance',
        'key' => 'home_hero_title',
        'value' => '<script>alert("xss-title")</script>',
        'type' => 'string',
        'is_public' => true,
    ]);

    Setting::factory()->create([
        'group' => 'appearance',
        'key' => 'home_hero_subtitle',
        'value' => '<img src=x onerror=alert("xss-subtitle")>',
        'type' => 'string',
        'is_public' => true,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('&lt;script&gt;alert(&quot;xss-title&quot;)&lt;/script&gt;', false)
        ->assertSee('&lt;img src=x onerror=alert(&quot;xss-subtitle&quot;)&gt;', false)
        ->assertDontSee('<script>alert("xss-title")</script>', false)
        ->assertDontSee('<img src=x onerror=alert("xss-subtitle")>', false);
});

it('does not query or render news when the news section is disabled', function (): void {
    HomepageSection::query()->forceCreate([
        'key' => 'news',
        'is_enabled' => false,
        'sort_order' => 30,
    ]);

    Content::factory()->create([
        'type' => ContentType::NEWS,
        'title' => 'Berita Section Disabled',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => now()->subDay(),
    ]);

    $newsQueries = [];

    DB::listen(
        function (QueryExecuted $query) use (&$newsQueries): void {
            if (
                str_contains(strtolower($query->sql), 'contents')
                && in_array(
                    ContentType::NEWS->value,
                    $query->bindings,
                    true,
                )
            ) {
                $newsQueries[] = $query;
            }
        },
    );

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Berita Section Disabled');

    expect($newsQueries)->toBeEmpty();
});

it('does not query or render agenda when the agenda section is disabled', function (): void {
    HomepageSection::query()->forceCreate([
        'key' => 'agenda',
        'is_enabled' => false,
        'sort_order' => 40,
    ]);

    Content::factory()->create([
        'type' => ContentType::EVENT,
        'title' => 'Agenda Section Disabled',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => now()->subDay(),
    ]);

    $agendaQueries = [];

    DB::listen(
        function (QueryExecuted $query) use (&$agendaQueries): void {
            if (
                str_contains(strtolower($query->sql), 'contents')
                && in_array(
                    ContentType::EVENT->value,
                    $query->bindings,
                    true,
                )
            ) {
                $agendaQueries[] = $query;
            }
        },
    );

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Agenda Section Disabled');

    expect($agendaQueries)->toBeEmpty();
});

it('does not query homepage CTA when the cta section is disabled', function (): void {
    HomepageSection::query()->forceCreate([
        'key' => 'cta',
        'is_enabled' => false,
        'sort_order' => 100,
    ]);

    $ctaQueries = [];

    DB::listen(
        function (QueryExecuted $query) use (&$ctaQueries): void {
            if (
                str_contains(strtolower($query->sql), 'homepage_ctas')
            ) {
                $ctaQueries[] = $query;
            }
        },
    );

    $this->get(route('home'))
        ->assertOk()
        ->assertViewHas('homepageCta', null);

    expect($ctaQueries)->toBeEmpty();
});

it('passes resolved homepage sections to the public homepage view', function (): void {
    HomepageSection::query()->forceCreate([
        'key' => 'news',
        'is_enabled' => false,
        'sort_order' => 5,
    ]);

    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertViewHas('sections', function (array $sections): bool {
            $news = collect($sections)->firstWhere('key', 'news');

            return $news !== null
                && $news['is_enabled'] === false
                && $news['sort_order'] === 5;
        });
});

it('does not render the news section when news is disabled', function (): void {
    HomepageSection::query()->forceCreate([
        'key' => 'news',
        'is_enabled' => false,
        'sort_order' => 30,
    ]);

    Content::factory()->create([
        'type' => ContentType::NEWS,
        'title' => 'Berita yang Seharusnya Tidak Muncul',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => now()->subDay(),
    ]);

    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertDontSee('Berita yang Seharusnya Tidak Muncul')
        ->assertDontSee('Berita Terbaru');
});

it('renders announcement content from published announcements', function (): void {
    Content::factory()->create([
        'type' => ContentType::ANNOUNCEMENT,
        'title' => 'Pengumuman Resmi Terbaru',
        'excerpt' => 'Isi pengumuman resmi.',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => now()->subDay(),
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Pengumuman Resmi Terbaru')
        ->assertSee('Isi pengumuman resmi.');
})->skip('Section pengumuman tidak digunakan pada konfigurasi homepage saat ini.');

it('does not render announcements when the announcements section is disabled', function (): void {
    HomepageSection::query()->forceCreate([
        'key' => 'announcements',
        'is_enabled' => false,
        'sort_order' => 70,
    ]);

    Content::factory()->create([
        'type' => ContentType::ANNOUNCEMENT,
        'title' => 'Pengumuman yang Tidak Boleh Muncul',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => now()->subDay(),
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Pengumuman yang Tidak Boleh Muncul')
        ->assertDontSee('Pengumuman');
})->skip('Section pengumuman tidak digunakan pada konfigurasi homepage saat ini.');

it('passes only published publications to the homepage view', function (): void {
    $publishedPublication = Content::factory()->create([
        'type' => ContentType::PUBLICATION,
        'title' => 'Publikasi yang Diterbitkan',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => now()->subDay(),
    ]);

    Content::factory()->create([
        'type' => ContentType::PUBLICATION,
        'title' => 'Publikasi Draft',
        'status' => ContentStatus::DRAFT,
        'published_at' => null,
    ]);

    Content::factory()->create([
        'type' => ContentType::PUBLICATION,
        'title' => 'Publikasi Terjadwal',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => now()->addDay(),
    ]);

    Content::factory()->create([
        'type' => ContentType::ARTICLE,
        'title' => 'Artikel Bukan Publikasi',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => now()->subDay(),
    ]);

    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertViewHas('publications', function ($publications) use ($publishedPublication): bool {
            return $publications->contains('id', $publishedPublication->id)
                && $publications->count() === 1;
        });
})->skip('Section publikasi sengaja tidak digunakan.');

it('passes only the six most recent published publications to the homepage view', function (): void {
    for ($i = 1; $i <= 7; $i++) {
        Content::factory()->create([
            'type' => ContentType::PUBLICATION,
            'title' => "Publikasi Batas {$i}",
            'status' => ContentStatus::PUBLISHED,
            'published_at' => now()->subDays($i),
        ]);
    }

    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertViewHas('publications', function ($publications): bool {
            return $publications->count() === 6
                && $publications->contains('title', 'Publikasi Batas 1')
                && $publications->contains('title', 'Publikasi Batas 6')
                && ! $publications->contains('title', 'Publikasi Batas 7');
        });
})->skip('Section publikasi sengaja tidak digunakan.');

it('passes dated published publications before publications without a publication date', function (): void {
    Content::factory()->create([
        'type' => ContentType::PUBLICATION,
        'title' => 'Publikasi Tanpa Tanggal',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => null,
    ]);

    Content::factory()->create([
        'type' => ContentType::PUBLICATION,
        'title' => 'Publikasi Dengan Tanggal',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => now()->subDay(),
    ]);

    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertViewHas('publications', function ($publications): bool {
            return $publications->first()?->title === 'Publikasi Dengan Tanggal'
                && $publications->last()?->title === 'Publikasi Tanpa Tanggal';
        });
})->skip('Section publikasi sengaja tidak digunakan.');

it('does not query publications when the publications section is disabled', function (): void {
    HomepageSection::query()->forceCreate([
        'key' => 'publications',
        'is_enabled' => false,
        'sort_order' => 50,
    ]);

    $publicationQueries = [];

    DB::listen(
        function (QueryExecuted $query) use (&$publicationQueries): void {
            if (
                str_contains(strtolower($query->sql), 'contents')
                && in_array(
                    ContentType::PUBLICATION->value,
                    $query->bindings,
                    true,
                )
            ) {
                $publicationQueries[] = $query;
            }
        },
    );

    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertViewHas(
            'publications',
            fn ($publications): bool => $publications->isEmpty(),
        );

    expect($publicationQueries)->toBeEmpty();
});

it('renders published publications on the homepage with detail links', function (): void {
    $publication = Content::factory()->create([
        'type' => ContentType::PUBLICATION,
        'title' => 'Laporan Kinerja Perpustakaan',
        'slug' => 'laporan-kinerja-perpustakaan',
        'excerpt' => 'Laporan kinerja tahunan.',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => now()->subDay(),
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Publikasi')
        ->assertSee($publication->title)
        ->assertSee($publication->excerpt)
        ->assertSee(
            route('public.publication.show', ['slug' => $publication->slug]),
            false,
        );
})->skip('Section publikasi sengaja tidak digunakan.');

it('does not render the publications section when it is disabled', function (): void {
    HomepageSection::query()->forceCreate([
        'key' => 'publications',
        'is_enabled' => false,
        'sort_order' => 50,
    ]);

    Content::factory()->create([
        'type' => ContentType::PUBLICATION,
        'title' => 'Publikasi Tidak Boleh Tampil',
        'status' => ContentStatus::PUBLISHED,
        'published_at' => now()->subDay(),
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Publikasi Tidak Boleh Tampil')
        ->assertDontSee('Koleksi dokumen');
});

it('displays footer menus separately from header menus', function (): void {
    $headerMenu = Menu::factory()->create([
        'label' => 'Menu Header Pengujian',
        'location' => 'header',
    ]);

    $footerMenu = Menu::factory()->create([
        'label' => 'Menu Footer Pengujian',
        'location' => 'footer',
        'url' => '/halaman/profil',
    ]);

    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertSee($headerMenu->label)
        ->assertSee($footerMenu->label)
        ->assertSee('href="/halaman/profil"', false);
});

it('displays the footer by default when footer setting is missing', function (): void {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('public-footer', false);
});

it('hides the entire footer when footer is disabled', function (): void {
    Setting::factory()->boolean(false)->create([
        'group' => 'footer',
        'key' => 'enabled',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('public-footer', false);
});

it('displays footer content from settings', function (): void {
    Setting::factory()->boolean(true)->create([
        'group' => 'footer',
        'key' => 'enabled',
    ]);

    Setting::factory()->create([
        'group' => 'footer',
        'key' => 'description',
        'value' => 'Deskripsi footer khusus pengujian.',
    ]);

    Setting::factory()->create([
        'group' => 'footer',
        'key' => 'copyright',
        'value' => 'Hak cipta khusus pengujian.',
    ]);

    Setting::factory()->create([
        'group' => 'footer',
        'key' => 'government_url',
        'value' => 'https://example.test/pemerintah',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Deskripsi footer khusus pengujian.')
        ->assertSee('Hak cipta khusus pengujian.')
        ->assertSee('href="https://example.test/pemerintah"', false);
});

it('does not query public settings when all dependent sections are disabled', function (): void {
    HomepageSection::query()->forceCreate([
        'key' => 'hero',
        'is_enabled' => false,
        'sort_order' => 10,
    ]);

    HomepageSection::query()->forceCreate([
        'key' => 'public_information',
        'is_enabled' => false,
        'sort_order' => 80,
    ]);

    HomepageSection::query()->forceCreate([
        'key' => 'profile',
        'is_enabled' => false,
        'sort_order' => 90,
    ]);

    $settingQueries = [];

    DB::listen(
        function (QueryExecuted $query) use (&$settingQueries): void {
            if (
                str_contains(strtolower($query->sql), 'settings')
            ) {
                $settingQueries[] = $query;
            }
        },
    );

    $this->get(route('home'))
        ->assertOk()
        ->assertViewHas(
            'settings',
            fn ($settings): bool => $settings->isEmpty(),
        );

    expect($settingQueries)->toHaveCount(1);

    expect($settingQueries[0]->bindings)->toContain('footer');
});

it('does not query menus when services section is disabled', function (): void {
    HomepageSection::query()->forceCreate([
        'key' => 'services',
        'is_enabled' => false,
        'sort_order' => 20,
    ]);

    $menuQueries = [];

    DB::listen(
        function (QueryExecuted $query) use (&$menuQueries): void {
            if (
                str_contains(strtolower($query->sql), 'menus')
                && in_array('header', $query->bindings, true)
            ) {
                $menuQueries[] = $query;
            }
        },
    );

    $this->get(route('home'))
        ->assertOk()
        ->assertViewHas(
            'menus',
            fn ($menus): bool => $menus->isEmpty(),
        );

    // dump(
    //     collect($menuQueries)
    //         ->map(fn(QueryExecuted $query): array => [
    //             'sql' => $query->sql,
    //             'bindings' => $query->bindings,
    //         ])
    //         ->all(),
    // );

    expect($menuQueries)->toBeEmpty();
});

it('does not render external services section when disabled', function (): void {
    HomepageSection::query()->forceCreate([
        'key' => 'external_services',
        'is_enabled' => false,
        'sort_order' => 60,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('public-external-services-section', false)
        ->assertDontSee('LaporSemar')
        ->assertDontSee('SILINTAS')
        ->assertDontSee('Sibaja')
        ->assertDontSee('senaraiistilahjawa.kemendikdasmen.go.id');
});

it('uses default footer content when configured values are empty', function (): void {
    Setting::factory()->create([
        'group' => 'footer',
        'key' => 'description',
        'value' => null,
    ]);

    Setting::factory()->create([
        'group' => 'footer',
        'key' => 'copyright',
        'value' => '   ',
    ]);

    Setting::factory()->create([
        'group' => 'footer',
        'key' => 'government_url',
        'value' => null,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee(
            'Dinas Arsip dan Perpustakaan Kota Semarang berkomitmen meningkatkan budaya literasi dan pelestarian arsip.'
        )
        ->assertSee(
            'href="https://semarangkota.go.id"',
            false,
        );
});
