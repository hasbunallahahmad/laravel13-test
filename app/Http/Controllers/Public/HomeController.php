<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Enums\ContentType;
use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\HomepageCta;
use App\Models\Setting;
use App\Services\Homepage\HomepageSectionConfigurationResolver;
use App\Services\Menu\PublicMenuService;
use Illuminate\Contracts\View\View;

final class HomeController extends Controller
{
    public function __construct(
        private readonly PublicMenuService $publicMenuService,
        private readonly HomepageSectionConfigurationResolver $sectionResolver,
    ) {}

    public function __invoke(): View
    {
        $sections = $this->sectionResolver->resolve();

        $enabledSections = collect($sections)
            ->filter(
                static fn (array $section): bool => $section['is_enabled'],
            )
            ->keyBy('key');

        $news = $enabledSections->has('news')
            ? Content::query()
                ->published()
                ->where('type', ContentType::NEWS)
                ->orderByDesc('published_at')
                ->orderByDesc('created_at')
                ->limit(6)
                ->get()
            : collect();

        $events = $enabledSections->has('agenda')
            ? Content::query()
                ->published()
                ->where('type', ContentType::EVENT)
                ->orderByDesc('published_at')
                ->orderByDesc('created_at')
                ->limit(4)
                ->get()
            : collect();

        $announcements = $enabledSections->has('announcements')
            ? Content::query()
                ->published()
                ->where('type', ContentType::ANNOUNCEMENT)
                ->orderByDesc('published_at')
                ->orderByDesc('created_at')
                ->limit(4)
                ->get()
            : collect();

        $publications = $enabledSections->has('publications')
            ? Content::query()
                ->published()
                ->where('type', ContentType::PUBLICATION)
                ->orderByDesc('published_at')
                ->orderByDesc('created_at')
                ->limit(6)
                ->get()
            : collect();

        $homepageCta = $enabledSections->has('cta')
            ? HomepageCta::query()
                ->active()
                ->ordered()
                ->with([
                    'buttons' => function ($query) {
                        $query->active()->ordered();
                    },
                ])
                ->first()
            : null;

        $menus = $enabledSections->has('services')
            ? $this->publicMenuService->getMenus()
            : collect();

        $settings = $enabledSections->has('hero')
            || $enabledSections->has('public_information')
            || $enabledSections->has('profile')
            ? Setting::query()
                ->where('is_public', true)
                ->get()
                ->keyBy(
                    fn (Setting $setting): string => $setting->group
                        .'.'
                        .$setting->key,
                )
            : collect();

        return view('public.home', [
            'sections' => $sections,
            'news' => $news,
            'events' => $events,
            'announcements' => $announcements,
            'publications' => $publications,
            'menus' => $menus,
            'settings' => $settings,
            'homepageCta' => $homepageCta,
        ]);
    }
}
