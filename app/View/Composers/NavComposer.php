<?php

namespace App\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use App\Models\NavLink;

class NavComposer
{
    /**
     * Bind data to the view.
     *
     * @param  \Illuminate\View\View  $view
     * @return void
     */
    public function compose(View $view)
    {
        // Load from DB if available, otherwise fallback to default array
        $links = Cache::remember('navlinks', 3600, function () {
            if (Schema::hasTable('navlinks')) {
                return NavLink::where('is_visible', true)->orderBy('position')->get()->toArray();
            }

            return [
                ['label' => 'Home', 'href' => url('/'), 'pattern' => '/', 'position' => 0, 'is_visible' => true],
            ];
        });

        // Computed values used by the navbar view
        $base = 'block py-2 md:py-0 md:pb-1 border-b-2 transform transition-transform duration-200 ease-out';
        $activeExtra = 'text-white border-white';
        $inactiveExtra = 'text-gray-400 border-transparent hover:text-white hover:border-white hover:-translate-y-0.5';

        foreach ($links as &$l) {
            // Normalize stored hrefs: if a full URL was stored (e.g. during seeding
            // with an APP_URL that differs from current host), convert it to a
            // relative path so links use the current site host at render time.
            if (! empty($l['href']) && preg_match('#^https?://#', $l['href'])) {
                $parts = parse_url($l['href']);
                $href = $parts['path'] ?? '/';
                if (! empty($parts['query'])) {
                    $href .= '?'.$parts['query'];
                }
                if (! empty($parts['fragment'])) {
                    $href .= '#'.$parts['fragment'];
                }
                $l['href'] = $href;
            }
            $pattern = $l['pattern'] ?? '/';
            $l['isActive'] = $pattern === '/' ? request()->url() === url('/') : request()->is($pattern);
            $l['classes'] = $base . ' ' . ($l['isActive'] ? $activeExtra : $inactiveExtra);
            $l['mobileClasses'] = str_replace(['md:py-0','md:pb-1','md:'], ['', '', ''], $base) . ' ' . ($l['isActive'] ? 'text-white font-semibold' : 'text-white/80');
        }
        unset($l);

        $view->with('links', $links);
    }
}
