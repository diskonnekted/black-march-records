<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Get Categories
        $categories = Category::whereNull('parent_id')->with('children')->get();
        $allCategories = Category::all();

        // 2. Query Products
        $query = Product::query()->with('category');

        // Apply filters
        // A. Search Query
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('tags', 'like', "%{$search}%");
            });
        }

        // B. Category Filter
        if ($request->filled('category')) {
            $catSlug = $request->input('category');
            $category = Category::where('slug', $catSlug)->first();
            if ($category) {
                // Include children category ids if it's a parent category
                $categoryIds = $category->children->pluck('id')->push($category->id);
                $query->whereIn('category_id', $categoryIds);
            }
        }

        // C. Condition Filter
        if ($request->filled('condition')) {
            $conditions = $request->input('condition');
            if (is_array($conditions)) {
                $query->whereIn('condition', $conditions);
            } else {
                $query->where('condition', $conditions);
            }
        }

        // D. Price Range Filter
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        // E. Specs filters (JSON fields)
        if ($request->filled('genre')) {
            $genres = (array) $request->input('genre');
            $query->where(function($q) use ($genres) {
                foreach ($genres as $genre) {
                    $q->orWhere(function($qq) use ($genre) {
                        $qq->where('specs->genre', 'like', "%{$genre}%")
                           ->orWhere('specs->style', 'like', "%{$genre}%");
                    });
                }
            });
        }

        if ($request->filled('format')) {
            $formats = (array) $request->input('format');
            $query->where(function($q) use ($formats) {
                foreach ($formats as $format) {
                    $q->orWhere('specs->format', 'like', "%{$format}%");
                }
            });
        }

        // Decade filter (from specs->year)
        if ($request->filled('era')) {
            $eras = (array) $request->input('era');
            $query->where(function($q) use ($eras) {
                foreach ($eras as $era) {
                    // era value like "1990" means 1990-1999
                    $from = (int) $era;
                    $to = $from + 9;
                    $q->orWhereBetween('specs->year', [$from, $to]);
                }
            });
        }

        // Label filter
        if ($request->filled('label')) {
            $labels = (array) $request->input('label');
            $query->where(function($q) use ($labels) {
                foreach ($labels as $label) {
                    $q->orWhere('specs->label', 'like', "%{$label}%");
                }
            });
        }

        // In-stock only
        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        // F. Sorting
        $sort = $request->input('sort', 'latest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'latest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $products = $query->paginate(20)->withQueryString();

        // 3. Featured Products for Hero/Highlights
        $featuredProducts = Product::where('is_featured', true)->get();

        // 4. Facet counts for sidebar (computed on full catalog, ignoring current filters except category/search)
        $facetBase = Product::query();
        if ($request->filled('search')) {
            $s = $request->input('search');
            $facetBase->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")->orWhere('description', 'like', "%{$s}%")->orWhere('tags', 'like', "%{$s}%");
            });
        }
        $facetProducts = $facetBase->get(['specs', 'price', 'stock']);

        $formatCounts = $facetProducts
            ->flatMap(fn($p) => array_slice((array)($p->specs['format'] ?? []), 0, 1))
            ->map(fn($f) => ['CDr' => 'Cassette', 'LP' => 'Vinyl', 'Cassette' => 'Cassette', 'CD' => 'CD', 'Vinyl' => 'Vinyl'][$f] ?? $f)
            ->countBy()->sortDesc();

        $eraCounts = $facetProducts
            ->map(fn($p) => isset($p->specs['year']) ? floor($p->specs['year'] / 10) * 10 : null)
            ->filter()->countBy()->sortKeys();

        $labelCounts = $facetProducts
            ->map(fn($p) => $p->specs['label'] ?? '')
            ->filter()
            ->flatMap(fn($l) => is_array($l) ? $l : array_map('trim', explode(',', $l)))
            ->countBy()->sortDesc()->take(8);

        $inStockCount = $facetProducts->where('stock', '>', 0)->count();

        // Instagram latest post shortcodes (cached 30 min) - embed individual photos
        // Source 1: manual override via Setting 'instagram_posts' (array of shortcodes)
        $igShortcodes = array_values(array_filter((array) Setting::getValue('instagram_posts', [])));

        // Source 2: auto-fetch from profile embed page (may be rate-limited by IG)
        if (empty($igShortcodes)) {
            $igShortcodes = cache()->remember('ig_latest_posts', now()->addMinutes(30), function () {
                try {
                    $ctx = stream_context_create(['http' => [
                        'method' => 'GET',
                        'header' => "User-Agent: Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Safari/537.36\r\n" .
                                    "Accept-Encoding: gzip\r\n",
                        'timeout' => 10,
                        'ignore_errors' => true,
                    ]]);
                    $raw = @file_get_contents('https://www.instagram.com/blackmarch1990/embed/', false, $ctx);
                    if ($raw && substr($raw, 0, 2) === "\x1f\x8b") {
                        $raw = gzdecode($raw);
                    }
                    if ($raw) {
                        $codes = [];
                        // post links inside embed page
                        if (preg_match_all('/instagram\.com\/(?:p|reel)\/([\w-]{10,12})/', $raw, $m)) {
                            $codes = $m[1];
                        }
                        // escaped shortcode fields
                        if (empty($codes)) {
                            foreach ([
                                '/"shortcode\\\\":\\\\"([\w-]{10,12})\\\\"/',
                                '/"shortcode":\s*"([\w-]{10,12})"/',
                                '/"code\\\\":\\\\"([\w-]{10,12})\\\\"/',
                            ] as $rx) {
                                if (preg_match_all($rx, $raw, $m)) { $codes = $m[1]; break; }
                            }
                        }
                        $codes = array_values(array_unique(array_filter($codes,
                            fn($c) => preg_match('/^[A-Za-z0-9_-]{10,12}$/', $c))));
                        return array_slice($codes, 0, 3);
                    }
                } catch (\Throwable $e) {}
                return []; // graceful empty - view shows fallback
            });
        }
        $igShortcodes = array_slice($igShortcodes, 0, 3);

        // 5. Get active configuration
        $siteName = Setting::getValue('site_name', 'Black March');
        $whatsappNumber = Setting::getValue('whatsapp_number', '6281328128315');
        $themeConfig = Setting::getValue('theme_config', [
            'glow' => true,
            'accents' => '#8b0000',
            'particles' => true,
            'tagline' => 'Where antiquity meets darkness'
        ]);
        $inlineBanner = Setting::getValue('inline_banner', [
            'image' => '',
            'link' => '',
            'alt' => '',
            'is_active' => false
        ]);
        $sidebarBanner = Setting::getValue('sidebar_banner', [
            'image' => '',
            'link' => '',
            'alt' => '',
            'is_active' => false
        ]);

        return view('frontend.home', compact(
            'products',
            'categories',
            'allCategories',
            'featuredProducts',
            'siteName',
            'whatsappNumber',
            'themeConfig',
            'inlineBanner',
            'sidebarBanner',
            'formatCounts',
            'eraCounts',
            'labelCounts',
            'inStockCount',
            'facetProducts',
            'igShortcodes'
        ));
    }
}
