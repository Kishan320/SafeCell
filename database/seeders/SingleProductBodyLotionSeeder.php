<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductReview;
use App\Models\ProductVariant;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class SingleProductBodyLotionSeeder extends Seeder
{
    /**
     * Configure the store to highlight only the SafeCell Advanced Daily Moisturising Body Lotion
     * across 3 pack listings (Pack of 1, Pack of 2, Pack of 3) matching the owner's Amazon.in listings.
     */
    public function run(): void
    {
        $galleryImages = [
            '/storage/product/body-lotion/safecell-body-lotion-soft-supple-hero.jpg',
            '/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-avocado.jpg',
            '/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-splash.jpg',
            '/storage/product/body-lotion/safecell-body-lotion-texture-lightweight.jpg',
            '/storage/product/body-lotion/safecell-body-lotion-5-advanced-actives.jpg',
            '/storage/product/body-lotion/safecell-body-lotion-6-in-1-benefits.jpg',
            '/storage/product/body-lotion/safecell-body-lotion-glow-all-day-48h.jpg',
            '/storage/product/body-lotion/safecell-body-lotion-before-after.jpg',
            '/storage/product/body-lotion/safecell-body-lotion-how-to-use.jpg',
            '/storage/product/body-lotion/safecell-body-lotion-ingredients-chart.jpg',
            '/storage/product/body-lotion/safecell-body-lotion-everything-in-one.jpg',
            '/storage/product/body-lotion/safecell-body-lotion-actives-overview.jpg',
            '/storage/product/body-lotion/safecell-body-lotion-lifestyle-glow.jpg',
            '/storage/product/body-lotion/safecell-body-lotion-search-solution.jpg',
        ];

        $this->updateSiteSettings();
        $this->updateCoupons();

        $brand = Brand::updateOrCreate(
            ['slug' => 'safecell-derma'],
            [
                'name' => 'SafeCell',
                'logo' => '/storage/company/safecell-web-logo.png',
                'description' => 'Rejuvenation • Protection • Purity — Dermatologist-tested daily body lotion with 2% Niacinamide, Avocado Oil, Pro-Vitamin B5, Glycerin & Vitamin E.',
                'status' => true,
            ]
        );

        Category::query()->update(['is_featured' => false, 'status' => false]);

        $category = Category::updateOrCreate(
            ['slug' => 'body-lotion'],
            [
                'name' => 'Body Lotion',
                'parent_id' => null,
                'icon' => 'Droplets',
                'image' => '/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-avocado.jpg',
                'description' => 'SafeCell Body Lotion | Dry & Combination Skin | 2% Niacinamide, Avocado Oil, 48H Hydration (300 ml).',
                'is_featured' => true,
                'priority' => 1,
                'status' => true,
            ]
        );

        $packSlugs = [
            'safecell-body-lotion-pack-of-1',
            'safecell-body-lotion-pack-of-2',
            'safecell-body-lotion-pack-of-3',
        ];

        // Deactivate legacy multi-product catalog items without breaking order item history
        Product::whereNotIn('slug', $packSlugs)->update([
            'status' => false,
            'is_featured' => false,
            'is_bestseller' => false,
            'is_new_arrival' => false,
        ]);

        // Refresh banners for the single flagship product
        Banner::query()->update(['status' => false]);

        $banners = [
            [
                'title' => '48H Deep Hydration. Zero Greasy Feel.',
                'subtitle' => 'SafeCell Body Lotion | Dry & Combination Skin | 2% Niacinamide, Avocado Oil, Pro-Vitamin B5, Glycerin & Vitamin E (300 ml).',
                'banner_type' => 'hero',
                'image' => '/storage/product/body-lotion/safecell-body-lotion-soft-supple-hero.jpg',
                'url' => '/#choose-pack',
                'resource_type' => 'category',
                'resource_id' => $category->id,
                'sort_order' => 1,
                'status' => true,
            ],
            [
                'title' => 'Barrier Repair with 5 Advanced Actives',
                'subtitle' => 'Avocado Oil, 2% Niacinamide (B3), Pro-Vitamin B5, Glycerin & Vitamin E for soft, supple, glowing skin.',
                'banner_type' => 'section',
                'image' => '/storage/product/body-lotion/safecell-body-lotion-5-advanced-actives.jpg',
                'url' => '/#ingredients',
                'resource_type' => null,
                'resource_id' => null,
                'sort_order' => 1,
                'status' => true,
            ],
            [
                'title' => 'Paraben Free • Cruelty Free • In Vivo Tested',
                'subtitle' => 'Dermatologist tested daily body care designed for dry & combination skin and suitable for all skin types.',
                'banner_type' => 'footer',
                'image' => '/storage/product/body-lotion/safecell-body-lotion-6-in-1-benefits.jpg',
                'url' => '/#choose-pack',
                'resource_type' => null,
                'resource_id' => null,
                'sort_order' => 1,
                'status' => true,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::updateOrCreate(
                ['title' => $banner['title'], 'banner_type' => $banner['banner_type']],
                $banner
            );
        }

        $sharedDescription = "SafeCell Advanced Daily Moisturising Body Lotion (300 ml) is specially formulated for Dry & Combination Skin (and suitable for all skin types) to deliver lightweight, non-greasy 48-hour deep hydration.\n\nPowered by 5 advanced actives—2% Niacinamide (Vitamin B3), Avocado Oil, Pro-Vitamin B5 (Panthenol), Glycerin, and Vitamin E (Tocopheryl Acetate)—plus nourishing Sunflower Seed Oil and silky Dimethicone, it repairs damaged skin barriers, revives dullness, and locks in lasting moisture from morning to night.\n\nFree from parabens and cruelty-free, this dermatologist-tested, in vivo tested daily body lotion absorbs in seconds with zero sticky residue.";

        $sharedBenefits = "• 48-Hour intense deep moisturisation without stickiness\n• Powered by 2% Niacinamide (Vitamin B3) & Avocado Oil\n• Lightweight whipped creamy texture that absorbs in seconds\n• Specially suited for Dry & Combination Skin (all skin types)\n• Repairs and strengthens the natural skin barrier\n• Brightens dull skin for a healthy natural radiant glow\n• Dermatologist tested, Paraben Free, Cruelty Free & In Vivo Tested";

        $sharedIngredients = 'Aqua (Pure Water), Glycerin, Persea Gratissima (Avocado) Oil, Helianthus Annuus (Sunflower) Seed Oil, Niacinamide (2%, Vitamin B3), Panthenol (Pro-Vitamin B5), Tocopheryl Acetate (Vitamin E), Dimethicone.';

        $sharedHowToUse = "Step 1: Apply on clean skin daily — take an ample amount after bathing or cleansing.\nStep 2: Massage gently — spread evenly across the body in circular upward motions until fully absorbed.\nStep 3: Use daily for best results — apply morning and night for continuous deep hydration.";

        $packs = [
            [
                'name' => 'SafeCell Body Lotion | Dry & Combination Skin | 2% Niacinamide, Avocado Oil, 48H Hydration – Pack of 1 (300 ml)',
                'slug' => 'safecell-body-lotion-pack-of-1',
                'sku' => 'SC-BL-300-P1',
                'thumbnail' => '/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-avocado.jpg',
                'short_description' => '1 × 300 ml pump bottle (₹133/100 ml). Save 36% off MRP ₹620 — get it for ₹359.10 with 10% coupon SAFECELL10! Lightweight 48H hydration with 2% Niacinamide & Avocado Oil.',
                'price' => 620.00,
                'discount_type' => 'flat',
                'discount' => 221.00,
                'unit' => '300 ml (Pack of 1)',
                'stock' => 150,
                'rating' => 5.00,
                'reviews_count' => 5,
                'is_featured' => true,
                'is_bestseller' => false,
                'is_new_arrival' => true,
                'pack_label' => 'Pack of 1 • 300 ml (₹133/100 ml)',
                'per_100ml' => '₹133 / 100 ml',
                'shelf_life' => '24 Months',
                'review_seed' => [
                    'title' => 'Lightweight, silky & actually keeps my skin soft all day',
                    'comment' => 'I hate sticky body lotions in humid weather, so I was amazed how quickly this melts in. My arms and legs feel velvety soft from morning till night without any greasy layer.',
                    'rating' => 5,
                ],
            ],
            [
                'name' => 'SafeCell Body Lotion | Dry & Combination Skin | 2% Niacinamide, Avocado Oil, 48H Hydration – Pack of 2 (600 ml)',
                'slug' => 'safecell-body-lotion-pack-of-2',
                'sku' => 'SC-BL-300-P2',
                'thumbnail' => '/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-splash.jpg',
                'short_description' => '2 × 300 ml pump bottles (600 ml, ₹102/100 ml). Save 51% off MRP ₹1,240 — get it for ₹550.80 with 10% coupon SAFECELL10! Free delivery included.',
                'price' => 1240.00,
                'discount_type' => 'flat',
                'discount' => 628.00,
                'unit' => '600 ml (Pack of 2)',
                'stock' => 120,
                'rating' => 5.00,
                'reviews_count' => 0,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
                'pack_label' => 'Pack of 2 • 600 ml (₹102/100 ml)',
                'per_100ml' => '₹102 / 100 ml',
                'shelf_life' => '24 Months',
                'review_seed' => null,
            ],
            [
                'name' => 'SafeCell Body Lotion | Dry & Combination Skin | 2% Niacinamide, Avocado Oil, 48H Hydration – Pack of 3 (900 ml)',
                'slug' => 'safecell-body-lotion-pack-of-3',
                'sku' => 'SC-BL-300-P3',
                'thumbnail' => '/storage/product/body-lotion/safecell-body-lotion-soft-supple-hero.jpg',
                'short_description' => '3 × 300 ml pump bottles (900 ml, ₹88.78/100 ml). Save 57% off MRP ₹1,860 — get it for ₹719.10 with 10% coupon SAFECELL10! Best value family pack with free delivery.',
                'price' => 1860.00,
                'discount_type' => 'flat',
                'discount' => 1061.00,
                'unit' => '900 ml (Pack of 3)',
                'stock' => 90,
                'rating' => 5.00,
                'reviews_count' => 0,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
                'pack_label' => 'Pack of 3 • 900 ml (₹88.78/100 ml)',
                'per_100ml' => '₹88.78 / 100 ml',
                'shelf_life' => '24 Months',
                'review_seed' => null,
            ],
        ];

        $customer = User::where('role', 'customer')->first() ?? User::first();

        foreach ($packs as $packData) {
            $packLabel = $packData['pack_label'];
            $per100ml = $packData['per_100ml'];
            $shelfLife = $packData['shelf_life'];
            $reviewSeed = $packData['review_seed'];
            unset($packData['pack_label'], $packData['per_100ml'], $packData['shelf_life'], $packData['review_seed']);

            $product = Product::updateOrCreate(
                ['slug' => $packData['slug']],
                [
                    ...$packData,
                    'brand_id' => $brand->id,
                    'category_id' => $category->id,
                    'sub_category_id' => null,
                    'description' => $sharedDescription,
                    'skin_type' => 'Dry & Combination Skin (All Skin Types)',
                    'routine_step' => 'Body Care',
                    'key_benefits' => $sharedBenefits,
                    'ingredients' => $sharedIngredients,
                    'how_to_use' => $sharedHowToUse,
                    'status' => true,
                ]
            );

            $product->images()->delete();
            foreach ($galleryImages as $idx => $imgPath) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $imgPath,
                    'is_primary' => $imgPath === $product->thumbnail || ($idx === 0 && ! in_array($product->thumbnail, $galleryImages, true)),
                    'sort_order' => $idx + 1,
                ]);
            }

            ProductVariant::updateOrCreate(
                ['product_id' => $product->id, 'sku' => $product->sku],
                [
                    'variant_name' => $product->unit,
                    'price' => $product->final_price,
                    'stock' => $product->stock,
                    'image' => $product->thumbnail,
                ]
            );

            $attributes = [
                'Pack Option' => $packLabel,
                'Volume' => $product->unit,
                'Unit Price' => $per100ml,
                'Key Actives' => '2% Niacinamide (B3), Avocado Oil, Pro-Vitamin B5, Glycerin, Vitamin E',
                'Skin Type' => 'Dry & Combination Skin (All Skin Types)',
                'Texture' => 'Lightweight & Non-Greasy Whipped Lotion',
                'Hydration' => 'Up to 48 Hours',
                'Safety' => 'Dermatologist Tested • Paraben Free • Cruelty Free • In Vivo Tested',
                'Shelf Life' => $shelfLife,
            ];

            foreach ($attributes as $attrName => $attrValue) {
                ProductAttribute::updateOrCreate(
                    ['product_id' => $product->id, 'name' => $attrName],
                    ['value' => $attrValue]
                );
            }

            Inventory::updateOrCreate(
                ['product_id' => $product->id],
                ['current_stock' => $product->stock, 'low_stock_threshold' => 15]
            );

            if ($customer && $reviewSeed) {
                ProductReview::updateOrCreate(
                    ['product_id' => $product->id, 'user_id' => $customer->id, 'title' => $reviewSeed['title']],
                    [
                        'rating' => $reviewSeed['rating'],
                        'comment' => $reviewSeed['comment'],
                        'status' => 'approved',
                    ]
                );
            }
        }
    }

    /**
     * Update promotional coupon thresholds so SAFECELL10 (10% off) works on Pack of 1 (₹399 -> ₹359.10) too.
     */
    private function updateCoupons(): void
    {
        Coupon::updateOrCreate(
            ['code' => 'SAFECELL10'],
            [
                'title' => '10% Off Coupon (All Packs)',
                'type' => 'percent',
                'value' => 10,
                'min_purchase' => 0,
                'max_discount' => 200,
                'start_date' => now()->subDays(30)->toDateString(),
                'end_date' => now()->addYear()->toDateString(),
                'usage_limit' => 5000,
                'status' => true,
            ]
        );
    }

    /**
     * Update global site settings for the flagship body lotion store.
     */
    private function updateSiteSettings(): void
    {
        $settings = [
            'site_name' => 'SafeCell',
            'site_tagline' => 'Rejuvenation • Protection • Purity',
            'site_description' => 'SafeCell Body Lotion | Dry & Combination Skin | 2% Niacinamide, Avocado Oil, 48H Hydration (300 ml). Shop Pack of 1 (₹399), Pack of 2 (₹612) & Pack of 3 (₹799) with Free Delivery.',
            'announcement_bar' => 'FREE Delivery on All 3 Packs | Pack of 1 ₹399 • Pack of 2 ₹612 • Pack of 3 ₹799 | Extra 10% OFF Code: SAFECELL10',
            'announcement_text' => 'FREE Delivery on All 3 Packs | Pack of 1 ₹399 • Pack of 2 ₹612 • Pack of 3 ₹799 | Extra 10% OFF Code: SAFECELL10',
            'free_shipping_min' => '0',
            'free_shipping_threshold' => '0',
            'shipping_fee' => '0',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'general']
            );
        }
    }
}
