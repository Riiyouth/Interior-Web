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
                ['label' => 'Home', 'href' => 'home', 'pattern' => '/', 'position' => 0, 'is_visible' => true],
            ];
        });

        // Computed values used by the navbar view
        $base = 'block py-2 md:py-0 md:pb-0.5 border-b transform transition-transform duration-200 ease-out';
        $desktopExtras = 'group relative inline-flex items-center gap-2 px-2 py-1 transition';
        $activeExtra = 'text-white border-white';
        $inactiveExtra = 'text-gray-400 border-transparent hover:text-white hover:border-white hover:-translate-y-0.5';

        foreach ($links as &$l) {
            // Generate URL from route name using route() helper
            // If href contains a route name like 'home', 'produk.index', etc.
            if (! empty($l['href'])) {
                try {
                    $l['href'] = route($l['href']);
                } catch (\Exception $e) {
                    // Fallback: if route() fails, keep the stored href
                    $l['href'] = $l['href'];
                }
            }
            $pattern = $l['pattern'] ?? '/';
            $l['isActive'] = $pattern === '/' ? request()->url() === url('/') : request()->is($pattern);
            $l['classes'] = $base . ' ' . $desktopExtras . ' ' . ($l['isActive'] ? $activeExtra : $inactiveExtra);
            $l['mobileClasses'] = str_replace(['md:py-0','md:pb-1','md:'], ['', '', ''], $base) . ' ' . ($l['isActive'] ? 'text-white font-semibold' : 'text-white/80');
        }
        unset($l);

        $view->with('links', $links);
    }
}
