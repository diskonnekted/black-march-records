<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)->with('category')->firstOrFail();

        // Related products: same category or overlapping tags
        $relatedProducts = Product::where('id', '!=', $product->id)
            ->where(function($query) use ($product) {
                $query->where('category_id', $product->category_id);
                $tags = is_array($product->tags)
                    ? $product->tags
                    : array_filter(array_map('trim', explode(',', (string) $product->tags)));
                if (!empty($tags)) {
                    foreach ($tags as $tag) {
                        $query->orWhere('tags', 'like', "%{$tag}%");
                    }
                }
            })
            ->limit(4)
            ->get();

        // Get Store configuration
        $siteName = Setting::getValue('site_name', 'Black March');
        $whatsappNumber = Setting::getValue('whatsapp_number', '6281328128315');
        
        // Build WhatsApp text
        $priceFormatted = number_format($product->price, 0, ',', '.');
        $productUrl = route('product.show', $product->slug);
        
        $waMessage = "*Black March Inquiry* 🖤\n";
        $waMessage .= "──────────────\n";
        $waMessage .= "📦 Produk: {$product->name}\n";
        $waMessage .= "💰 Harga: Rp {$priceFormatted}\n";
        $waMessage .= "🔗 Link: {$productUrl}\n";
        $waMessage .= "──────────────\n";
        $waMessage .= "Halo diskonnekted, saya tertarik dengan produk di atas.\n";
        $waMessage .= "Mohon info ketersediaan dan proses pemesanan. 🙏";

        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . rawurlencode($waMessage);

        // Share helpers
        $shareImage = !empty($product->media) && !empty($product->media[0])
            ? (str_starts_with($product->media[0], 'http') ? $product->media[0] : url($product->media[0]))
            : url('img/favicon.svg');
        $shareText = "{$product->name} — Rp {$priceFormatted} | {$siteName}";

        return view('frontend.product-detail', compact(
            'product',
            'relatedProducts',
            'whatsappUrl',
            'siteName',
            'productUrl',
            'shareImage'
        ));
    }
}
