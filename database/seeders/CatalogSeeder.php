<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedSiteSettings();
        $this->seedPaymentMethods();
        $this->seedCoupons();
        $brandMap = $this->seedBrands();
        $categoryMap = $this->seedCategories();
        $this->seedBanners($categoryMap);
        $this->seedProducts($brandMap, $categoryMap);
    }

    /**
     * Seed global storefront and administrative site settings.
     */
    private function seedSiteSettings(): void
    {
        $settings = [
            'site_name' => 'SafeCell',
            'site_tagline' => 'Your Skin. Your Confidence. Your Everyday Ritual.',
            'site_description' => 'SafeCell is a science-backed, dermatologically formulated luxury skincare and cosmetics brand designed for healthy, glowing skin.',
            'announcement_bar' => 'Free Express Shipping on Orders Above ₹499 | Use Code SAFECELL10 for 10% OFF',
            'announcement_text' => 'Free Express Shipping on Orders Above ₹499 | Use Code SAFECELL10 for 10% OFF',
            'contact_email' => 'care@safecell.com',
            'contact_phone' => '+91 (022) 8000-SAFE',
            'contact_address' => 'SafeCell Skin Science Labs, 14th Floor, Horizon Tower, BKC, Mumbai 400051',
            'currency_code' => 'INR',
            'currency_symbol' => '₹',
            'free_shipping_min' => '499',
            'free_shipping_threshold' => '499',
            'shipping_fee' => '50',
            'logo' => '/storage/company/safecell-web-logo.png',
            'footer_logo' => '/storage/company/safecell-footer-logo.png',
            'favicon' => '/storage/company/safecell-fav-icon.png',
            'instagram_url' => 'https://instagram.com/safecellofficial',
            'facebook_url' => 'https://facebook.com/safecellofficial',
            'twitter_url' => 'https://twitter.com/safecellskin',
            'youtube_url' => 'https://youtube.com/@safecell',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'general']);
        }
    }

    /**
     * Seed available checkout payment methods.
     */
    private function seedPaymentMethods(): void
    {
        PaymentMethod::updateOrCreate(
            ['code' => 'cod'],
            [
                'name' => 'Cash on Delivery (COD)',
                'is_active' => true,
                'description' => 'Pay cash or UPI upon package delivery at your doorstep.',
            ]
        );

        PaymentMethod::updateOrCreate(
            ['code' => 'razorpay'],
            [
                'name' => 'Razorpay (Cards, UPI, NetBanking, Wallets)',
                'is_active' => true,
                'description' => 'Secure online payments via Razorpay Gateway.',
                'credentials_json' => [
                    'key_id' => 'rzp_test_safecell_key',
                    'key_secret' => 'rzp_test_safecell_secret',
                ],
            ]
        );
    }

    /**
     * Seed promotional discount coupons.
     */
    private function seedCoupons(): void
    {
        $coupons = [
            [
                'code' => 'SAFECELL10',
                'title' => 'Welcome 10% Off',
                'type' => 'percent',
                'value' => 10,
                'min_purchase' => 499,
                'max_discount' => 200,
                'start_date' => now()->subDays(30)->toDateString(),
                'end_date' => now()->addMonths(6)->toDateString(),
                'usage_limit' => 1000,
                'status' => true,
            ],
            [
                'code' => 'GLOW20',
                'title' => 'Glow Routine Special 20% Off',
                'type' => 'percent',
                'value' => 20,
                'min_purchase' => 999,
                'max_discount' => 500,
                'start_date' => now()->subDays(20)->toDateString(),
                'end_date' => now()->addMonths(3)->toDateString(),
                'usage_limit' => 500,
                'status' => true,
            ],
            [
                'code' => 'FLAT100',
                'title' => 'Flat ₹100 Off on First Purchase',
                'type' => 'flat',
                'value' => 100,
                'min_purchase' => 699,
                'max_discount' => 100,
                'start_date' => now()->subDays(20)->toDateString(),
                'end_date' => now()->addMonths(6)->toDateString(),
                'usage_limit' => 2000,
                'status' => true,
            ],
            [
                'code' => 'RADIANCE15',
                'title' => 'Seasonal Radiance 15% Off',
                'type' => 'percent',
                'value' => 15,
                'min_purchase' => 799,
                'max_discount' => 300,
                'start_date' => now()->subDays(10)->toDateString(),
                'end_date' => now()->addMonths(4)->toDateString(),
                'usage_limit' => 750,
                'status' => true,
            ],
            [
                'code' => 'SUMMER50',
                'title' => 'Summer Flash ₹50 Off (Expired)',
                'type' => 'flat',
                'value' => 50,
                'min_purchase' => 499,
                'max_discount' => 50,
                'start_date' => now()->subMonths(4)->toDateString(),
                'end_date' => now()->subMonths(1)->toDateString(),
                'usage_limit' => 300,
                'status' => false,
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::updateOrCreate(['code' => $coupon['code']], $coupon);
        }
    }

    /**
     * Seed product brands and return a slug-to-id lookup map.
     *
     * @return array<string, int>
     */
    private function seedBrands(): array
    {
        $brandsData = [
            ['name' => 'SafeCell Derma', 'slug' => 'safecell-derma', 'logo' => '/storage/brand/brand-1.png', 'description' => 'Clinical formulations targeting cellular repair and barrier defense.'],
            ['name' => 'SafeCell Botanicals', 'slug' => 'safecell-botanicals', 'logo' => '/storage/brand/brand-2.png', 'description' => 'Pure plant botanicals and gentle active extracts.'],
            ['name' => 'SafeCell Glow', 'slug' => 'safecell-glow', 'logo' => '/storage/brand/brand-3.png', 'description' => 'High-potency brightening and radiance solutions.'],
            ['name' => 'SafeCell Clinical', 'slug' => 'safecell-clinical', 'logo' => '/storage/brand/brand-4.png', 'description' => 'Dermatologist backed treatments with clinically proven actives.'],
            ['name' => 'SafeCell Organics', 'slug' => 'safecell-organics', 'logo' => '/storage/brand/brand-5.png', 'description' => 'Certified organic ingredients for sensitive skin rituals.'],
            ['name' => 'SafeCell Luxe', 'slug' => 'safecell-luxe', 'logo' => '/storage/brand/brand-6.png', 'description' => 'Indulgent anti-aging formulations with peptide complexes.'],
        ];

        $brandMap = [];
        foreach ($brandsData as $b) {
            $brand = Brand::updateOrCreate(['slug' => $b['slug']], $b);
            $brandMap[$b['slug']] = $brand->id;
        }

        return $brandMap;
    }

    /**
     * Seed top-level categories and subcategories, returning a slug-to-id map.
     *
     * @return array<string, int>
     */
    private function seedCategories(): array
    {
        $categoriesData = [
            [
                'name' => 'Face Serum',
                'slug' => 'face-serum',
                'icon' => 'Sparkles',
                'image' => '/storage/category/cat-1.png',
                'description' => 'Concentrated active serums for targeted skin concerns and deep cellular renewal.',
                'is_featured' => true,
                'priority' => 1,
            ],
            [
                'name' => 'Moisturizer',
                'slug' => 'moisturizer',
                'icon' => 'Droplets',
                'image' => '/storage/category/cat-2.png',
                'description' => 'Barrier-strengthening hydration creams and lightweight gel moisturizers.',
                'is_featured' => true,
                'priority' => 2,
            ],
            [
                'name' => 'Sunscreen',
                'slug' => 'sunscreen',
                'icon' => 'Sun',
                'image' => '/storage/category/cat-3.png',
                'description' => 'Broad spectrum SPF 50+ PA++++ invisible fluid sunscreens that leave zero white cast.',
                'is_featured' => true,
                'priority' => 3,
            ],
            [
                'name' => 'Face Wash',
                'slug' => 'face-wash',
                'icon' => 'Flame',
                'image' => '/storage/category/cat-4.png',
                'description' => 'Gentle pH-balanced gel and foam cleansers to purify without stripping natural oils.',
                'is_featured' => true,
                'priority' => 4,
            ],
            [
                'name' => 'Body Lotion',
                'slug' => 'body-lotion',
                'icon' => 'Heart',
                'image' => '/storage/category/cat-5.png',
                'description' => 'Silky body milk and deep nourishing peptide lotions for 48h moisture.',
                'is_featured' => true,
                'priority' => 5,
            ],
            [
                'name' => 'Lip Balm',
                'slug' => 'lip-balm',
                'icon' => 'Smile',
                'image' => '/storage/category/subcat-1-1.png',
                'description' => 'Ultra-conditioning peptides and ceramide lip butter for soft, supple lips.',
                'is_featured' => true,
                'priority' => 6,
            ],
            [
                'name' => 'Body Care',
                'slug' => 'body-care',
                'icon' => 'Shield',
                'image' => '/storage/category/subcat-6-1.png',
                'description' => 'Exfoliating body washes, soothing body serums and brightening body polishes.',
                'is_featured' => false,
                'priority' => 7,
            ],
            [
                'name' => 'Skincare Essentials',
                'slug' => 'skincare-essentials',
                'icon' => 'Award',
                'image' => '/storage/category/subcat-11-1.png',
                'description' => 'Curated morning and evening starter kits, travel sets and everyday beauty rituals.',
                'is_featured' => true,
                'priority' => 8,
            ],
        ];

        $categoryMap = [];
        foreach ($categoriesData as $c) {
            $cat = Category::updateOrCreate(['slug' => $c['slug']], $c);
            $categoryMap[$c['slug']] = $cat->id;
        }

        $subCategoriesData = [
            [
                'name' => 'Vitamin C & Brightening Serums',
                'slug' => 'vitamin-c-serums',
                'parent_slug' => 'face-serum',
                'icon' => 'Sun',
                'image' => '/storage/category/subcat-1-2.png',
                'description' => 'Antioxidant-rich serums formulated to boost luminosity and fade dark spots.',
                'is_featured' => false,
                'priority' => 9,
            ],
            [
                'name' => 'Peptide & Barrier Serums',
                'slug' => 'peptide-barrier-serums',
                'parent_slug' => 'face-serum',
                'icon' => 'Sparkles',
                'image' => '/storage/category/subcat-1-3.png',
                'description' => 'Cellular repair concentrates with biomimetic ceramides and copper peptides.',
                'is_featured' => false,
                'priority' => 10,
            ],
            [
                'name' => 'Barrier Repair Creams',
                'slug' => 'barrier-repair-creams',
                'parent_slug' => 'moisturizer',
                'icon' => 'Droplets',
                'image' => '/storage/category/subcat-16-1.png',
                'description' => 'Rich ceramide and hyaluronic formulations for lasting moisture retention.',
                'is_featured' => false,
                'priority' => 11,
            ],
            [
                'name' => 'Invisible Sun Fluids',
                'slug' => 'invisible-sun-fluids',
                'parent_slug' => 'sunscreen',
                'icon' => 'Sun',
                'image' => '/storage/category/subcat-21-1.png',
                'description' => 'Weightless broad-spectrum daily UV shields with zero white cast.',
                'is_featured' => false,
                'priority' => 12,
            ],
        ];

        foreach ($subCategoriesData as $sc) {
            $parentId = $categoryMap[$sc['parent_slug']] ?? null;
            unset($sc['parent_slug']);
            $sc['parent_id'] = $parentId;
            $subCat = Category::updateOrCreate(['slug' => $sc['slug']], $sc);
            $categoryMap[$sc['slug']] = $subCat->id;
        }

        return $categoryMap;
    }

    /**
     * Seed promotional banners across storefront placements.
     *
     * @param  array<string, int>  $categoryMap
     */
    private function seedBanners(array $categoryMap): void
    {
        $bannersData = [
            [
                'title' => 'Radiance Starts at the Cellular Level',
                'subtitle' => 'Formulated with stabilized Niacinamide & Multi-Peptide Complex for luminous, youthful skin.',
                'banner_type' => 'hero',
                'image' => '/storage/banner/banner-hero-1.png',
                'url' => '/shop?category=face-serum',
                'resource_type' => 'category',
                'resource_id' => $categoryMap['face-serum'],
                'sort_order' => 1,
                'status' => true,
            ],
            [
                'title' => 'Deep Barrier Hydration Therapy',
                'subtitle' => '72-Hour Moisture Barrier Cream infused with 5 essential ceramides and Centella Asiatica.',
                'banner_type' => 'hero',
                'image' => '/storage/banner/banner-hero-2.png',
                'url' => '/shop?category=moisturizer',
                'resource_type' => 'category',
                'resource_id' => $categoryMap['moisturizer'],
                'sort_order' => 2,
                'status' => true,
            ],
            [
                'title' => 'Ultra-Light Invisible Sun Defense',
                'subtitle' => 'SPF 50+ PA++++ with blue light shield and weightless water-gel texture.',
                'banner_type' => 'hero',
                'image' => '/storage/banner/banner-hero-3.png',
                'url' => '/shop?category=sunscreen',
                'resource_type' => 'category',
                'resource_id' => $categoryMap['sunscreen'],
                'sort_order' => 3,
                'status' => true,
            ],
            [
                'title' => 'The SafeCell Golden Hour Glow',
                'subtitle' => 'Discover dermatologically formulated skincare essentials designed for all skin tones.',
                'banner_type' => 'section',
                'image' => '/storage/banner/banner-section-1.png',
                'url' => '/shop',
                'resource_type' => null,
                'resource_id' => null,
                'sort_order' => 1,
                'status' => true,
            ],
            [
                'title' => 'Everyday Clean Beauty Ritual',
                'subtitle' => 'Zero parabens, zero sulfates, cruelty-free and dermatologically tested.',
                'banner_type' => 'topside',
                'image' => '/storage/banner/banner-topside-1.png',
                'url' => '/about',
                'resource_type' => null,
                'resource_id' => null,
                'sort_order' => 1,
                'status' => true,
            ],
            [
                'title' => 'Join the SafeCell Beauty Club',
                'subtitle' => 'Unlock exclusive member rewards, early access to new launches, and skincare consultations.',
                'banner_type' => 'footer',
                'image' => '/storage/banner/banner-footer-1.png',
                'url' => '/register',
                'resource_type' => null,
                'resource_id' => null,
                'sort_order' => 1,
                'status' => true,
            ],
            [
                'title' => 'Dermatologist-Tested Guarantee',
                'subtitle' => 'Clinically backed formulas crafted in small batches for maximum active potency.',
                'banner_type' => 'footer',
                'image' => '/storage/banner/banner-footer-2.png',
                'url' => '/shop',
                'resource_type' => null,
                'resource_id' => null,
                'sort_order' => 2,
                'status' => true,
            ],
        ];

        foreach ($bannersData as $b) {
            Banner::updateOrCreate(
                ['title' => $b['title'], 'banner_type' => $b['banner_type']],
                $b
            );
        }
    }

    /**
     * Seed skincare products along with gallery images, variants, attributes, and inventory records.
     *
     * @param  array<string, int>  $brandMap
     * @param  array<string, int>  $categoryMap
     */
    private function seedProducts(array $brandMap, array $categoryMap): void
    {
        $products = [
            [
                'name' => 'SafeCell Cellular Barrier Recovery Serum',
                'slug' => 'safecell-cellular-barrier-recovery-serum',
                'sku' => 'SC-SER-01',
                'category_slug' => 'face-serum',
                'sub_category_slug' => 'peptide-barrier-serums',
                'brand_slug' => 'safecell-derma',
                'thumbnail' => '/storage/product/serum-prod-1.png',
                'price' => 1299.00,
                'discount_type' => 'percent',
                'discount' => 15.00,
                'unit' => '30ml',
                'alt_variant' => '50ml Value Bottle',
                'alt_price' => 1899.00,
                'skin_type' => 'Dry & Sensitive Skin',
                'routine_step' => 'Treat',
                'key_active' => '5 Ceramides + Copper Tripeptide-1',
                'short_description' => 'Triple-peptide restorative elixir formulated with 5 biomimetic ceramides and Centella Asiatica to restore damaged skin barriers within 7 days.',
                'description' => "Our signature Cellular Barrier Recovery Serum delivers bio-active lipids directly into the epidermal matrix. Formulated with 2% pure ceramide complex, copper tripeptides, and high-purity Centella Asiatica extract, this silky serum relieves redness, repairs damaged skin barrier, and locks in moisture for lasting firmness and glow.\n\nSuitable for use following retinoids, AHA/BHA exfoliants, or intense sun exposure.",
                'key_benefits' => "• 72-Hour continuous cellular hydration\n• Restores compromised moisture barrier in 7 days\n• Calms irritation and redness instantly\n• Non-comedogenic and hypoallergenic",
                'ingredients' => 'Water, Glycerin, Ceramide NP, Ceramide AP, Ceramide EOP, Copper Tripeptide-1, Centella Asiatica Leaf Extract, Sodium Hyaluronate, Panthenol, Niacinamide, Allantoin, Phenoxyethanol.',
                'how_to_use' => 'Apply 3-4 drops morning and night to clean, damp face and neck. Gently press with palms until fully absorbed. Follow with moisturizer.',
                'stock' => 85,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell 15% Vitamin C + Ferulic Radiance Elixir',
                'slug' => 'safecell-15-vitamin-c-ferulic-radiance-elixir',
                'sku' => 'SC-SER-02',
                'category_slug' => 'face-serum',
                'sub_category_slug' => 'vitamin-c-serums',
                'brand_slug' => 'safecell-glow',
                'thumbnail' => '/storage/product/serum-prod-2.png',
                'price' => 1499.00,
                'discount_type' => 'percent',
                'discount' => 20.00,
                'unit' => '30ml',
                'alt_variant' => '15ml Travel Dropper',
                'alt_price' => 849.00,
                'skin_type' => 'All Skin Types',
                'routine_step' => 'Treat',
                'key_active' => '15% L-Ascorbic Acid + 0.5% Ferulic Acid',
                'short_description' => 'Stabilized L-Ascorbic Acid combined with Ferulic Acid and Vitamin E for potent antioxidant defense against UV and environmental dullness.',
                'description' => "Brighten dark spots and even skin tone with SafeCell's clinically proven Vitamin C serum. Engineered with 15% ultra-pure L-Ascorbic Acid, 0.5% Ferulic Acid, and 1% Alpha-Tocopherol, it enhances collagen synthesis and delivers a glass-skin luminosity within 2 weeks of daily use.",
                'key_benefits' => "• Fades hyperpigmentation and sun spots\n• Stimulates natural collagen production\n• 8x environmental antioxidant protection\n• Promotes an even, glass-like radiance",
                'ingredients' => 'Aqua, Ethoxydiglycol, L-Ascorbic Acid, Propylene Glycol, Glycerin, Ferulic Acid, Tocopherol, Sodium Hyaluronate, Panthenol, Triethanolamine.',
                'how_to_use' => 'In the morning after cleansing, apply 4-5 drops to a dry face, neck and chest. Follow with SafeCell SPF 50+ Sunscreen.',
                'stock' => 60,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell 10% Niacinamide + Zinc Clarifying Serum',
                'slug' => 'safecell-10-niacinamide-zinc-clarifying-serum',
                'sku' => 'SC-SER-03',
                'category_slug' => 'face-serum',
                'sub_category_slug' => 'peptide-barrier-serums',
                'brand_slug' => 'safecell-clinical',
                'thumbnail' => '/storage/product/serum-prod-3.png',
                'price' => 899.00,
                'discount_type' => 'percent',
                'discount' => 10.00,
                'unit' => '30ml',
                'alt_variant' => '60ml Pro Size',
                'alt_price' => 1499.00,
                'skin_type' => 'Oily & Acne-Prone Skin',
                'routine_step' => 'Treat',
                'key_active' => '10% Niacinamide + 1% Zinc PCA',
                'short_description' => 'Pore-refining, sebum-balancing formulation that controls breakouts, minimizes enlarged pores and fades post-blemish marks.',
                'description' => 'Say goodbye to excess shine and congested pores. This lightweight water-based serum combines 10% ultra-pure Niacinamide (Vitamin B3) with 1% Zinc PCA to visibly reduce sebum activity and soothe inflamed breakouts without drying out the skin.',
                'key_benefits' => "• Controls excess sebum and reduces midday shine\n• Visibly minimizes pore diameter\n• Fades acne blemishes and redness\n• Strengthens skin texture",
                'ingredients' => 'Aqua, Niacinamide, Zinc PCA, Pentylene Glycol, Tamarindus Indica Seed Gum, Xanthan Gum, Isoceteth-20, Ethoxydiglycol, Phenoxyethanol.',
                'how_to_use' => 'Apply a few drops across the face morning and evening before heavier creams. Can be paired with salicylic acid.',
                'stock' => 110,
                'is_featured' => true,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'SafeCell Multi-Hyaluronic Dewy Moisture Cream',
                'slug' => 'safecell-multi-hyaluronic-dewy-moisture-cream',
                'sku' => 'SC-MOI-01',
                'category_slug' => 'moisturizer',
                'sub_category_slug' => 'barrier-repair-creams',
                'brand_slug' => 'safecell-derma',
                'thumbnail' => '/storage/product/serum-prod-4.png',
                'price' => 1149.00,
                'discount_type' => 'percent',
                'discount' => 12.00,
                'unit' => '50g',
                'alt_variant' => '100g Family Jar',
                'alt_price' => 1949.00,
                'skin_type' => 'Normal to Dry Skin',
                'routine_step' => 'Moisturize',
                'key_active' => '7-Weight Hyaluronic Acid + Squalane',
                'short_description' => 'Lightweight cloud-cream featuring 7 molecular weights of hyaluronic acid and squalane for deep, non-greasy all-day bounce.',
                'description' => 'Quench thirsty skin with our Multi-Hyaluronic Dewy Cream. Infused with olive squalane, beta-glucan and hydrolyzed hyaluronic acid, it delivers sustained hydration down through skin layers while preventing trans-epidermal water loss.',
                'key_benefits' => "• 48-Hour continuous deep moisture reservoir\n• Plumps fine lines and smooths rough patches\n• Non-sticky velvet finish under makeup\n• Free of artificial fragrances and dyes",
                'ingredients' => 'Aqua, Caprylic/Capric Triglyceride, Squalane, Glycerin, Sodium Hyaluronate, Hydrolyzed Hyaluronic Acid, Beta-Glucan, Shea Butter, Dimethicone, Tocopheryl Acetate.',
                'how_to_use' => 'Smooth an almond-sized amount over face and neck in upward circular strokes until fully absorbed. Use AM & PM.',
                'stock' => 75,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell Cica Calm Oil-Free Water Gel',
                'slug' => 'safecell-cica-calm-oil-free-water-gel',
                'sku' => 'SC-MOI-02',
                'category_slug' => 'moisturizer',
                'sub_category_slug' => 'barrier-repair-creams',
                'brand_slug' => 'safecell-botanicals',
                'thumbnail' => '/storage/product/serum-prod-5.png',
                'price' => 999.00,
                'discount_type' => 'percent',
                'discount' => 15.00,
                'unit' => '50g',
                'alt_variant' => '100g Refill Pack',
                'alt_price' => 1699.00,
                'skin_type' => 'Oily & Combination Skin',
                'routine_step' => 'Moisturize',
                'key_active' => '80% Centella Asiatica + Madecassoside',
                'short_description' => 'Refreshing cooling gel moisturizer loaded with 80% Centella Asiatica Water and Madecassoside to calm acne and redness.',
                'description' => 'Specifically crafted for humid climates and oily skin types, this cooling water gel absorbs instantly into the skin. It leaves an ultra-fresh matte finish while flooding the barrier with healing botanicals and calming madecassoside.',
                'key_benefits' => "• Instant cooling relief upon application\n• Zero heavy oils or clogged pores\n• Calms acne inflammation and burning sensations\n• Keeps skin comfortably balanced throughout the day",
                'ingredients' => 'Centella Asiatica Leaf Water, Glycerin, Butylene Glycol, Madecassoside, Asiaticoside, Tea Tree Extract, Carbomer, Arginine, Betaine.',
                'how_to_use' => 'Apply gently over cleansed face morning and night. Can also be stored in the refrigerator for an extra cooling effect.',
                'stock' => 90,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'SafeCell Invisible Fluid Sunscreen SPF 50+ PA++++',
                'slug' => 'safecell-invisible-fluid-sunscreen-spf-50-pa',
                'sku' => 'SC-SUN-01',
                'category_slug' => 'sunscreen',
                'sub_category_slug' => 'invisible-sun-fluids',
                'brand_slug' => 'safecell-derma',
                'thumbnail' => '/storage/product/serum-prod-6.png',
                'price' => 799.00,
                'discount_type' => 'percent',
                'discount' => 10.00,
                'unit' => '50ml',
                'alt_variant' => '100ml Twin Pack',
                'alt_price' => 1449.00,
                'skin_type' => 'All Skin Types',
                'routine_step' => 'Protect',
                'key_active' => 'New-Gen UV Filters + Niacinamide',
                'short_description' => 'Ultra-sheer, invisible sunscreen with new-gen UV filters that melts into the skin without white cast, greasiness, or eye sting.',
                'description' => 'Our most beloved sun care innovation. SafeCell Invisible Fluid combines Broad Spectrum SPF 50+ with maximum PA++++ rating to protect against UVA, UVB, infrared radiation, and digital blue light. Leaves a natural skin-like satin glow.',
                'key_benefits' => "• 100% Invisible on all Indian skin tones\n• Water & sweat resistant for up to 80 minutes\n• Does not sting eyes or pill under makeup\n• Enriched with Vitamin E and green tea antioxidants",
                'ingredients' => 'Aqua, Ethylhexyl Methoxycinnamate, Diethylamino Hydroxybenzoyl Hexyl Benzoate, Bis-Ethylhexyloxyphenol Methoxyphenyl Triazine, Niacinamide, Camellia Sinensis Leaf Extract, Silica, Tocopherol.',
                'how_to_use' => 'Apply two finger lengths evenly to face, ears, and neck 15 minutes before sun exposure. Reapply every 2 hours during continuous outdoor activity.',
                'stock' => 150,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell Mineral Matte Sunscreen SPF 50 PA+++',
                'slug' => 'safecell-mineral-matte-sunscreen-spf-50-pa',
                'sku' => 'SC-SUN-02',
                'category_slug' => 'sunscreen',
                'sub_category_slug' => 'invisible-sun-fluids',
                'brand_slug' => 'safecell-clinical',
                'thumbnail' => '/storage/product/serum-prod-7.png',
                'price' => 849.00,
                'discount_type' => 'percent',
                'discount' => 15.00,
                'unit' => '50ml',
                'alt_variant' => '30ml Pocket Tube',
                'alt_price' => 549.00,
                'skin_type' => 'Sensitive & Acne-Prone Skin',
                'routine_step' => 'Protect',
                'key_active' => 'Micro-Encapsulated Zinc Oxide + Bisabolol',
                'short_description' => '100% Zinc Oxide mineral sunscreen that blurs pores, controls oil, and provides physical protection for sensitive reactive skin.',
                'description' => 'Designed for hyper-sensitive, rosacea-prone, and reactive skin, this physical mineral filter uses micro-encapsulated Zinc Oxide. It offers a velvety matte finish that doubles as a primer for foundation.',
                'key_benefits' => "• 100% Mineral physical UV barrier\n• Mattifies skin for up to 8 hours\n• Safe for eczema, rosacea, and post-procedure skin\n• Reef safe and ocean friendly",
                'ingredients' => 'Zinc Oxide, Titanium Dioxide, Dimethicone, Cyclopentasiloxane, Caprylic/Capric Triglyceride, Silica, Iron Oxides, Bisabolol.',
                'how_to_use' => 'Shake well before use. Apply liberally across face and neck. Blend gently until absorbed into a soft matte finish.',
                'stock' => 65,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell Amino Acid Gentle Foaming Face Wash',
                'slug' => 'safecell-amino-acid-gentle-foaming-face-wash',
                'sku' => 'SC-FW-01',
                'category_slug' => 'face-wash',
                'sub_category_slug' => null,
                'brand_slug' => 'safecell-botanicals',
                'thumbnail' => '/storage/product/serum-prod-8.png',
                'price' => 599.00,
                'discount_type' => 'percent',
                'discount' => 10.00,
                'unit' => '120ml',
                'alt_variant' => '200ml Pump Refill',
                'alt_price' => 899.00,
                'skin_type' => 'All Skin Types',
                'routine_step' => 'Cleanse',
                'key_active' => 'Apple Amino Acids + German Chamomile',
                'short_description' => 'Sulfate-free pH 5.5 daily cleanser with Apple Amino Acids and Chamomile that washes away makeup, oil and grime without tightness.',
                'description' => 'A luxurious cloud foam that respects your natural skin mantle. Formulated at skin-friendly pH 5.5, it lifts away environmental pollutants, sunscreen, and daily debris while preserving natural lipid barriers.',
                'key_benefits' => "• Zero squeaky tightness or dryness\n• 100% Sulfate-free and biodegradable surfactants\n• Infused with soothing German Chamomile\n• Suitable for twice-daily cleansing",
                'ingredients' => 'Aqua, Sodium Cocoyl Glycinate, Potassium Cocoate, Glycerin, Apple Amino Acids, Chamomilla Recutita Flower Extract, Allantoin, Citric Acid, Disodium EDTA.',
                'how_to_use' => 'Pump 1-2 times onto wet palms. Massage over damp face in gentle circular motions for 60 seconds. Rinse thoroughly with lukewarm water.',
                'stock' => 120,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell 2% Salicylic Acid Clarifying Cleanser',
                'slug' => 'safecell-2-salicylic-acid-clarifying-cleanser',
                'sku' => 'SC-FW-02',
                'category_slug' => 'face-wash',
                'sub_category_slug' => null,
                'brand_slug' => 'safecell-clinical',
                'thumbnail' => '/storage/product/serum-prod-9.png',
                'price' => 649.00,
                'discount_type' => 'percent',
                'discount' => 12.00,
                'unit' => '100ml',
                'alt_variant' => '200ml Value Tube',
                'alt_price' => 1099.00,
                'skin_type' => 'Oily & Blemish-Prone Skin',
                'routine_step' => 'Cleanse',
                'key_active' => '2% Encapsulated Salicylic Acid + Tea Tree',
                'short_description' => 'Targeted BHA cleanser that exfoliates deep inside pores to dissolve blackheads, whiteheads, and prevent active breakout cycles.',
                'description' => 'Unclog congested pores from deep within. Powered by 2% micro-encapsulated Salicylic Acid and Tea Tree Extract, this clarifying wash clears stubborn blackheads, regulates sebum production, and smooths bumpy texture.',
                'key_benefits' => "• Clears blackheads and minimizes breakout recurrence\n• Gently exfoliates dead skin buildup\n• Contains calming Tea Tree and Aloe Vera\n• Non-irritating daily clarifying formula",
                'ingredients' => 'Aqua, Cocamidopropyl Betaine, Salicylic Acid, Glycerin, Melaleuca Alternifolia (Tea Tree) Leaf Oil, Aloe Barbadensis Leaf Juice, Sodium Hydroxide, Phenoxyethanol.',
                'how_to_use' => 'Massage onto damp skin focusing on the T-zone and areas with blackheads for 1 minute. Rinse with water. Use once daily initially.',
                'stock' => 80,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'SafeCell Peptide Firming Body Milk',
                'slug' => 'safecell-peptide-firming-body-milk',
                'sku' => 'SC-BL-01',
                'category_slug' => 'body-lotion',
                'sub_category_slug' => null,
                'brand_slug' => 'safecell-luxe',
                'thumbnail' => '/storage/product/serum-prod-10.png',
                'price' => 899.00,
                'discount_type' => 'percent',
                'discount' => 15.00,
                'unit' => '250ml',
                'alt_variant' => '400ml Pump Bottle',
                'alt_price' => 1299.00,
                'skin_type' => 'Dry to Very Dry Skin',
                'routine_step' => 'Body Care',
                'key_active' => 'Palmitoyl Tripeptide-5 + Shea Butter',
                'short_description' => 'Fast-absorbing luxury body lotion with Palmitoyl Tripeptide-5, Shea Butter, and Niacinamide for firm, supple skin from shoulders to toes.',
                'description' => 'Elevate your post-shower ritual. SafeCell Peptide Firming Body Milk envelopes the body in velvet hydration. Infused with biomimetic firming peptides and organic cold-pressed shea butter, it combats crepiness and restores skin elasticity.',
                'key_benefits' => "• 48-Hour intensive skin nourishment\n• Improves skin elasticity and firmness\n• Non-greasy dry-oil texture that absorbs in seconds\n• Subtle warm vanilla and cedarwood scent",
                'ingredients' => 'Aqua, Butyrospermum Parkii (Shea) Butter, Caprylic/Capric Triglyceride, Palmitoyl Tripeptide-5, Niacinamide, Sweet Almond Oil, Cetearyl Alcohol, Fragrance, Vitamin E.',
                'how_to_use' => 'Generously smooth all over the body after showering while skin is still slightly damp. Concentrate on dry zones like elbows, knees, and ankles.',
                'stock' => 95,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell 10% AHA + BHA Smoothing Body Exfoliator',
                'slug' => 'safecell-10-aha-bha-smoothing-body-exfoliator',
                'sku' => 'SC-BC-01',
                'category_slug' => 'body-care',
                'sub_category_slug' => null,
                'brand_slug' => 'safecell-derma',
                'thumbnail' => '/storage/product/serum-prod-11.png',
                'price' => 949.00,
                'discount_type' => 'percent',
                'discount' => 10.00,
                'unit' => '200ml',
                'alt_variant' => '350ml Value Bottle',
                'alt_price' => 1499.00,
                'skin_type' => 'Rough & Bumpy Skin',
                'routine_step' => 'Body Care',
                'key_active' => '8% Lactic Acid + 2% Salicylic Acid',
                'short_description' => 'Chemical exfoliating body wash targeting Keratosis Pilaris (strawberry skin), back acne, and rough texture with Lactic and Salicylic acids.',
                'description' => 'Transform rough, uneven texture across arms, legs, and back. Formulated with 8% Lactic Acid and 2% Salicylic Acid, this medical-grade body wash sweeps away keratin plugs and rough patches to reveal silky, baby-soft skin.',
                'key_benefits' => "• Visibly reduces Keratosis Pilaris bumps in 2 weeks\n• Clears back and chest breakouts\n• Promotes smooth, luminous body complexion\n• Infused with soothing colloidal oatmeal",
                'ingredients' => 'Aqua, Lactic Acid, Salicylic Acid, Sodium C14-16 Olefin Sulfonate, Glycerin, Avena Sativa (Oat) Kernel Flour, Panthenol, Sodium Hydroxide.',
                'how_to_use' => 'Apply to wet skin and lather across rough areas. Leave on for 2-3 minutes before rinsing. Use 2-3 times weekly.',
                'stock' => 70,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'SafeCell Ceramide Lip Butter Rescue Balm',
                'slug' => 'safecell-ceramide-lip-butter-rescue-balm',
                'sku' => 'SC-LIP-01',
                'category_slug' => 'lip-balm',
                'sub_category_slug' => null,
                'brand_slug' => 'safecell-botanicals',
                'thumbnail' => '/storage/product/serum-prod-12.png',
                'price' => 399.00,
                'discount_type' => 'percent',
                'discount' => 10.00,
                'unit' => '15g',
                'alt_variant' => 'Duo Pack (2 x 15g)',
                'alt_price' => 699.00,
                'skin_type' => 'All Lips',
                'routine_step' => 'Treat',
                'key_active' => 'Ceramide NP + Murumuru Butter',
                'short_description' => 'Ultra-melting cushion balm with Ceramide NP, Murumuru Butter and Peptides that heals dry, chapped lips and seals high-shine moisture.',
                'description' => 'Our beloved lip ritual. This concentrated butter glides on effortlessly, providing instant relief to parched lips with a mirror-glass sheen that is never sticky. Use as an overnight lip sleeping mask or daily gloss.',
                'key_benefits' => "• Instant cushion comfort for cracked lips\n• Restores the natural lip barrier overnight\n• Glossy sheer tint without stickiness\n• Free of petroleum, parabens, and synthetic waxes",
                'ingredients' => 'Bis-Diglyceryl Polyacyladipate-2, Murumuru Seed Butter, Ceramide NP, Palmitoyl Oligopeptide, Jojoba Seed Oil, Tocopherol, Natural Vanilla Extract.',
                'how_to_use' => 'Glide over bare lips anytime hydration is needed. Apply a generous layer before bed as an intensive overnight treatment.',
                'stock' => 180,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell 0.3% Retinol + Bakuchiol Youth Serum',
                'slug' => 'safecell-03-retinol-bakuchiol-youth-serum',
                'sku' => 'SC-SER-04',
                'category_slug' => 'face-serum',
                'sub_category_slug' => 'peptide-barrier-serums',
                'brand_slug' => 'safecell-clinical',
                'thumbnail' => '/storage/product/serum-prod-13.png',
                'price' => 1399.00,
                'discount_type' => 'percent',
                'discount' => 18.00,
                'unit' => '30ml',
                'alt_variant' => '15ml Starter Size',
                'alt_price' => 799.00,
                'skin_type' => 'All Skin Types (Anti-Aging)',
                'routine_step' => 'Treat',
                'key_active' => '0.3% Encapsulated Retinol + 1% Bakuchiol',
                'short_description' => 'Gentle encapsulated pure retinol paired with plant-derived bakuchiol to accelerate cellular turnover, soften lines and refine texture without irritation.',
                'description' => 'Experience the anti-aging gold standard without the dreaded peeling or redness. Our encapsulated time-release system pairs 0.3% pure retinol with 1% botanical bakuchiol and squalane to smooth fine lines, boost firmness, and stimulate overnight cell renewal.',
                'key_benefits' => "• Visibly reduces fine lines and smile wrinkles\n• Zero redness thanks to soothing squalane base\n• Refines coarse pore texture\n• Time-released overnight delivery",
                'ingredients' => 'Caprylic/Capric Triglyceride, Squalane, Retinol, Bakuchiol, Phospholipids, Tocopheryl Acetate, Bisabolol, Polysorbate 20.',
                'how_to_use' => 'Use PM only. Dispense 3 drops onto clean dry skin 2-3 nights per week, gradually increasing to nightly. Always wear SPF 50 during daytime.',
                'stock' => 55,
                'is_featured' => true,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'SafeCell Everyday Radiant Glass Skin Discovery Kit',
                'slug' => 'safecell-everyday-radiant-glass-skin-discovery-kit',
                'sku' => 'SC-SET-01',
                'category_slug' => 'skincare-essentials',
                'sub_category_slug' => null,
                'brand_slug' => 'safecell-derma',
                'thumbnail' => '/storage/product/serum-prod-14.png',
                'price' => 2499.00,
                'discount_type' => 'percent',
                'discount' => 25.00,
                'unit' => 'Set of 4',
                'alt_variant' => 'Deluxe Full-Size Vanity Box',
                'alt_price' => 3899.00,
                'skin_type' => 'All Skin Types',
                'routine_step' => 'Routine Kit',
                'key_active' => 'Vitamin C + Ceramides + Broad Spectrum UV',
                'short_description' => 'The complete 4-step dermatological regimen: Gentle Foaming Cleanser (50ml), Vitamin C Elixir (15ml), Dewy Cream (30g), and Invisible SPF 50 (30ml).',
                'description' => 'Curated by dermatologists for maximum synergy. This comprehensive 4-piece ritual includes everything you need for clean, radiant, hydrated, and UV-protected skin. Packaged in our signature SafeCell keepsake vanity box.',
                'key_benefits' => "• Complete AM & PM science-backed ritual\n• 25% savings compared to individual products\n• Travel-friendly TSA-approved sizes\n• Guaranteed visible glow in 14 days",
                'ingredients' => 'See individual product packaging for complete full ingredient breakdown.',
                'how_to_use' => 'Step 1: Cleanse with Amino Acid Wash. Step 2: Treat with Vitamin C Elixir. Step 3: Hydrate with Dewy Cream. Step 4: Protect with Invisible SPF 50.',
                'stock' => 8,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell 2% BHA Pore Clarifying Tonic',
                'slug' => 'safecell-2-bha-pore-clarifying-tonic',
                'sku' => 'SC-TON-01',
                'category_slug' => 'skincare-essentials',
                'sub_category_slug' => null,
                'brand_slug' => 'safecell-clinical',
                'thumbnail' => '/storage/product/serum-prod-15.png',
                'price' => 749.00,
                'discount_type' => 'percent',
                'discount' => 10.00,
                'unit' => '150ml',
                'alt_variant' => '50ml Travel Mist',
                'alt_price' => 349.00,
                'skin_type' => 'Oily & Combination Skin',
                'routine_step' => 'Tone',
                'key_active' => '2% Salicylic Acid + Green Tea Polyphenols',
                'short_description' => 'Leave-on liquid exfoliant with 2% Salicylic Acid and Green Tea to dissolve dead skin cells, shrink pore appearance, and brighten complexion.',
                'description' => 'Swipe your way to clarity. This alcohol-free exfoliating toner penetrates deep into congested pores to melt trapped sebum and debris, while green tea polyphenols soothe and protect.',
                'key_benefits' => "• Dramatically clears blackheads & whiteheads\n• Evens out rough skin texture\n• Alcohol-free and non-drying\n• Enhances absorption of subsequent serums",
                'ingredients' => 'Aqua, Methylpropanediol, Butylene Glycol, Salicylic Acid, Polysorbate 20, Camellia Oleifera (Green Tea) Leaf Extract, Sodium Hydroxide, Tetrasodium EDTA.',
                'how_to_use' => 'After cleansing, apply with a cotton pad or palms over face and neck. Do not rinse off. Follow with serums and moisturizer.',
                'stock' => 85,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'SafeCell Deep Barrier Restorative Night Mask',
                'slug' => 'safecell-deep-barrier-restorative-night-mask',
                'sku' => 'SC-MSK-01',
                'category_slug' => 'skincare-essentials',
                'sub_category_slug' => null,
                'brand_slug' => 'safecell-luxe',
                'thumbnail' => '/storage/product/serum-prod-16.png',
                'price' => 1249.00,
                'discount_type' => 'percent',
                'discount' => 15.00,
                'unit' => '50g',
                'alt_variant' => '100g Spa Edition',
                'alt_price' => 2149.00,
                'skin_type' => 'Dry, Stressed & Tired Skin',
                'routine_step' => 'Moisturize',
                'key_active' => 'Polyglutamic Acid + Palmitoyl Tetrapeptide-7',
                'short_description' => 'Overnight repair jelly infused with Polyglutamic Acid, Peptides and Rosehip Oil to recharge tired, fatigued skin while you sleep.',
                'description' => 'Wake up to rested, pillowy skin. This luxurious melt-in sleeping mask creates a breathable bio-mesh that infuses peptides and polyglutamic acid (which holds 4x more water than hyaluronic acid) throughout the night.',
                'key_benefits' => "• Reverses signs of fatigue and dehydration\n• Strengthens cell cohesion overnight\n• Pillow-safe non-sticky formulation\n• Calming organic rose and chamomile aroma",
                'ingredients' => 'Aqua, Glycerin, Polyglutamic Acid, Rosa Canina (Rosehip) Fruit Oil, Palmitoyl Tetrapeptide-7, Sodium Hyaluronate, Carbomer, Phenoxyethanol.',
                'how_to_use' => 'As the final step in your evening routine, smooth an even layer over face and neck. Allow to absorb for 5 minutes before sleep. Rinse in the morning.',
                'stock' => 60,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'SafeCell Under-Eye Peptide Brightening Gel',
                'slug' => 'safecell-under-eye-peptide-brightening-gel',
                'sku' => 'SC-EYE-01',
                'category_slug' => 'face-serum',
                'sub_category_slug' => 'vitamin-c-serums',
                'brand_slug' => 'safecell-luxe',
                'thumbnail' => '/storage/product/serum-prod-17.png',
                'price' => 949.00,
                'discount_type' => 'percent',
                'discount' => 12.00,
                'unit' => '15ml',
                'alt_variant' => '30ml Clinical Pump',
                'alt_price' => 1599.00,
                'skin_type' => 'All Skin Types',
                'routine_step' => 'Treat',
                'key_active' => '5% Caffeine + Matrixyl 3000 Peptides',
                'short_description' => 'Cooling ceramic-tip eye concentrate that visibly depuffs tired under-eyes, softens crow’s feet, and brightens stubborn dark circles.',
                'description' => 'Target fatigue right where it shows first. Powered by 5% micro-filtered green coffee caffeine, Matrixyl 3000 peptides, and Vitamin K, this fast-absorbing serum awakens delicate under-eye skin without milia.',
                'key_benefits' => "• Depuffs morning under-eye bags in minutes\n• Brightens vascular and pigmented dark circles\n• Smooths fine dehydration lines\n• Ophthalmologist tested and fragrance-free",
                'ingredients' => 'Aqua, Caffeine, Glycerin, Palmitoyl Tripeptide-1, Palmitoyl Tetrapeptide-7, Niacinamide, Sodium Hyaluronate, Escin, Phenoxyethanol.',
                'how_to_use' => 'Gently tap a rice-grain amount along the orbital bone morning and night using your ring finger.',
                'stock' => 7,
                'is_featured' => true,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'SafeCell Organic Squalane + Rosehip Glow Facial Oil',
                'slug' => 'safecell-organic-squalane-rosehip-glow-facial-oil',
                'sku' => 'SC-OIL-01',
                'category_slug' => 'face-serum',
                'sub_category_slug' => 'vitamin-c-serums',
                'brand_slug' => 'safecell-organics',
                'thumbnail' => '/storage/product/serum-prod-18.png',
                'price' => 1199.00,
                'discount_type' => 'percent',
                'discount' => 10.00,
                'unit' => '30ml',
                'alt_variant' => '50ml Luxury Dropper',
                'alt_price' => 1799.00,
                'skin_type' => 'Dry & Normal Skin',
                'routine_step' => 'Moisturize',
                'key_active' => '100% Sugarcane Squalane + Cold-Pressed Rosehip',
                'short_description' => 'Weightless dry facial oil crafted with bio-fermented squalane and wild Andean rosehip seed oil for instant dewy radiance.',
                'description' => 'Seal in serums and creams with botanical lipid nourishment. Cold-pressed organic rosehip oil rich in natural trans-retinoic acid pairs with weightless sugarcane squalane to restore elasticity without clogging pores.',
                'key_benefits' => "• Locks in moisture as final PM step\n• Imparts an instant lit-from-within glow\n• Rich in Omega-3, 6, and 9 fatty acids\n• 100% Certified organic botanicals",
                'ingredients' => 'Squalane, Rosa Canina Seed Oil, Simmondsia Chinensis (Jojoba) Seed Oil, Tocopherol, Hippophae Rhamnoides (Sea Buckthorn) Oil.',
                'how_to_use' => 'Warm 2-3 drops between palms and press gently over moisturizer as the final step of your evening skincare ritual.',
                'stock' => 42,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'SafeCell Oat & Ceramide Soothing Body Cream',
                'slug' => 'safecell-oat-ceramide-soothing-body-cream',
                'sku' => 'SC-BL-02',
                'category_slug' => 'body-lotion',
                'sub_category_slug' => null,
                'brand_slug' => 'safecell-organics',
                'thumbnail' => '/storage/product/serum-prod-19.png',
                'price' => 799.00,
                'discount_type' => 'flat',
                'discount' => 100.00,
                'unit' => '250g',
                'alt_variant' => '450g Family Tub',
                'alt_price' => 1299.00,
                'skin_type' => 'Sensitive & Eczema-Prone Skin',
                'routine_step' => 'Body Care',
                'key_active' => '2% Colloidal Oatmeal + Ceramide Complex',
                'short_description' => 'Fragrance-free comforting body cream with colloidal oatmeal and shea lipids to relieve itching, flaking, and winter dryness.',
                'description' => 'Formulated for compromised, reactive body skin. Rich colloidal oatmeal calms dry flare-ups on contact while biomimetic ceramides rebuild the lipid barrier for 48 hours of soothing comfort.',
                'key_benefits' => "• Instant relief for tight, itchy dry skin\n• Safe for sensitive and reactive skin\n• Fragrance-free, steroid-free, paraben-free\n• Rich whipped texture with rapid absorption",
                'ingredients' => 'Aqua, Colloidal Oatmeal, Glycerin, Butyrospermum Parkii Butter, Ceramide NP, Ceramide AP, Panthenol, Caprylic/Capric Triglyceride.',
                'how_to_use' => 'Apply generously all over clean skin after bathing or whenever skin feels dry and tight.',
                'stock' => 68,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell Peptide Sheer Rose Lip & Cheek Tint Balm',
                'slug' => 'safecell-peptide-sheer-rose-lip-cheek-tint-balm',
                'sku' => 'SC-LIP-02',
                'category_slug' => 'lip-balm',
                'sub_category_slug' => null,
                'brand_slug' => 'safecell-glow',
                'thumbnail' => '/storage/product/serum-prod-20.png',
                'price' => 499.00,
                'discount_type' => 'percent',
                'discount' => 10.00,
                'unit' => '12g',
                'alt_variant' => 'Berry + Rose Twin Set',
                'alt_price' => 849.00,
                'skin_type' => 'All Skin Types',
                'routine_step' => 'Treat',
                'key_active' => 'Tripeptide-1 + Shea + Rosehip Seed Oil',
                'short_description' => 'Buildable rosy flush meets peptide lip treatment in a cushiony, pocket-friendly multi-tasking balm.',
                'description' => 'Skincare-infused color for effortless everyday glow. Enriched with conditioning shea butter, squalane, and plumping peptides, this sheer rose balm nourishes lips and cheeks with a dewy flush.',
                'key_benefits' => "• Hydrates like a balm, tints like a luxury stain\n• Zero stickiness or synthetic fragrance\n• Buildable natural rose pigment\n• Doubles as a dewy cream blush",
                'ingredients' => 'Ricinus Communis Seed Oil, Squalane, Butyrospermum Parkii Butter, Palmitoyl Tripeptide-1, Rosa Canina Fruit Oil, Tocopherol, Iron Oxides.',
                'how_to_use' => 'Swipe directly onto lips for a sheer rosy sheen, or tap gently onto apples of cheeks and blend with fingertips.',
                'stock' => 92,
                'is_featured' => true,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
        ];

        foreach ($products as $index => $pData) {
            $catId = $categoryMap[$pData['category_slug']] ?? null;
            $subCatId = ! empty($pData['sub_category_slug']) ? ($categoryMap[$pData['sub_category_slug']] ?? null) : null;
            $brandId = $brandMap[$pData['brand_slug']] ?? null;

            $altVariant = $pData['alt_variant'];
            $altPrice = $pData['alt_price'];
            $keyActive = $pData['key_active'];

            unset(
                $pData['category_slug'],
                $pData['sub_category_slug'],
                $pData['brand_slug'],
                $pData['alt_variant'],
                $pData['alt_price'],
                $pData['key_active']
            );

            $pData['category_id'] = $catId;
            $pData['sub_category_id'] = $subCatId;
            $pData['brand_id'] = $brandId;
            $pData['status'] = true;

            $product = Product::updateOrCreate(['slug' => $pData['slug']], $pData);

            // Primary + 2 gallery product images (existing files serum-prod-21..60.png)
            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'sort_order' => 1],
                ['image' => $product->thumbnail, 'is_primary' => true]
            );

            $galleryOne = '/storage/product/serum-prod-'.(($index * 2) + 21).'.png';
            $galleryTwo = '/storage/product/serum-prod-'.(($index * 2) + 22).'.png';

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'sort_order' => 2],
                ['image' => $galleryOne, 'is_primary' => false]
            );
            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'sort_order' => 3],
                ['image' => $galleryTwo, 'is_primary' => false]
            );

            // Standard & secondary variants
            ProductVariant::updateOrCreate(
                ['product_id' => $product->id, 'variant_name' => $product->unit],
                [
                    'sku' => $product->sku,
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'image' => $product->thumbnail,
                ]
            );

            ProductVariant::updateOrCreate(
                ['product_id' => $product->id, 'variant_name' => $altVariant],
                [
                    'sku' => $product->sku.'-V2',
                    'price' => $altPrice,
                    'stock' => max(5, (int) floor($product->stock * 0.6)),
                    'image' => $galleryOne,
                ]
            );

            // Product Attributes
            $attributes = [
                'Skin Type' => $product->skin_type ?? 'All Skin Types',
                'Routine Step' => $product->routine_step ?? 'Treat',
                'Key Active' => $keyActive,
                'Shelf Life' => '24 Months',
            ];

            foreach ($attributes as $attrName => $attrValue) {
                ProductAttribute::updateOrCreate(
                    ['product_id' => $product->id, 'name' => $attrName],
                    ['value' => $attrValue]
                );
            }

            // Inventory record synced with product stock
            Inventory::updateOrCreate(
                ['product_id' => $product->id],
                ['current_stock' => $product->stock, 'low_stock_threshold' => 10]
            );
        }
    }
}
