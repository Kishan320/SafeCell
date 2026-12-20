<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', function () {
    $urls = [
        ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
        ['loc' => url('/shop'), 'priority' => '0.9', 'changefreq' => 'daily'],
        ['loc' => url('/about'), 'priority' => '0.7', 'changefreq' => 'monthly'],
        ['loc' => url('/contact'), 'priority' => '0.7', 'changefreq' => 'monthly'],
        ['loc' => url('/shipping-policy'), 'priority' => '0.4', 'changefreq' => 'yearly'],
        ['loc' => url('/refund-policy'), 'priority' => '0.4', 'changefreq' => 'yearly'],
        ['loc' => url('/privacy-policy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ['loc' => url('/terms-and-conditions'), 'priority' => '0.3', 'changefreq' => 'yearly'],
    ];

    $products = Product::where('status', true)->orderBy('price')->get(['slug', 'updated_at']);
    foreach ($products as $product) {
        $urls[] = [
            'loc' => url('/product/'.$product->slug),
            'lastmod' => $product->updated_at?->toAtomString(),
            'priority' => '0.9',
            'changefreq' => 'weekly',
        ];
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
    foreach ($urls as $item) {
        $xml .= "  <url>\n";
        $xml .= '    <loc>'.e($item['loc'])."</loc>\n";
        if (! empty($item['lastmod'])) {
            $xml .= '    <lastmod>'.e($item['lastmod'])."</lastmod>\n";
        }
        $xml .= '    <changefreq>'.$item['changefreq']."</changefreq>\n";
        $xml .= '    <priority>'.$item['priority']."</priority>\n";
        $xml .= "  </url>\n";
    }
    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'application/xml');
});

Route::get('/{any?}', function () {
    return view('app');
})->where('any', '^(?!api).*$');
