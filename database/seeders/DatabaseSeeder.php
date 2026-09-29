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
use App\Models\ProductReview;
use App\Models\ProductVariant;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@safecell.com'],
            [
                'name' => 'SafeCell Admin',
                'phone' => '+91 98765 43210',
                'role' => 'admin',
                'status' => 'active',
                'password' => Hash::make('password'),
            ]
        );

        $customer = User::firstOrCreate(
            ['email' => 'customer@safecell.com'],
            [
                'name' => 'Aarav Sharma',
                'phone' => '+91 91234 56789',
                'role' => 'customer',
                'status' => 'active',
                'password' => Hash::make('password'),
            ]
        );

        UserAddress::firstOrCreate(
            ['user_id' => $customer->id, 'address_type' => 'home'],
            [
                'name' => 'Aarav Sharma',
                'phone' => '+91 91234 56789',
                'email' => 'customer@safecell.com',
                'address_line_1' => 'Flat 402, Lotus Grandeur, Bandra West',
                'address_line_2' => 'Near Hill Road',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'postal_code' => '400050',
                'country' => 'India',
                'is_default' => true,
            ]
        );

        // 2. Site Settings
        $settings = [
            'site_name' => 'SafeCell',
            'site_tagline' => 'Your Skin. Your Confidence. Your Everyday Ritual.',
            'site_description' => 'SafeCell is a science-backed, dermatologically formulated luxury skincare and cosmetics brand designed for healthy, glowing skin.',
            'announcement_bar' => 'Free Express Shipping on Orders Above ₹499 | Use Code SAFECELL10 for 10% OFF',
            'contact_email' => 'care@safecell.com',
            'contact_phone' => '+91 (022) 8000-SAFE',
            'contact_address' => 'SafeCell Skin Science Labs, 14th Floor, Horizon Tower, BKC, Mumbai 400051',
            'currency_code' => 'INR',
            'currency_symbol' => '₹',
            'free_shipping_min' => '499',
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

        // 3. Payment Methods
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

        // 4. Coupons
        Coupon::updateOrCreate(
            ['code' => 'SAFECELL10'],
            [
                'title' => 'Welcome 10% Off',
                'type' => 'percent',
                'value' => 10,
                'min_purchase' => 499,
                'max_discount' => 200,
                'start_date' => now()->subDays(10),
                'end_date' => now()->addMonths(6),
                'usage_limit' => 1000,
                'status' => true,
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'GLOW20'],
            [
                'title' => 'Glow Routine Special 20% Off',
                'type' => 'percent',
                'value' => 20,
                'min_purchase' => 999,
                'max_discount' => 500,
                'start_date' => now()->subDays(5),
                'end_date' => now()->addMonths(3),
                'usage_limit' => 500,
                'status' => true,
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'FLAT100'],
            [
                'title' => 'Flat ₹100 Off on First Purchase',
                'type' => 'flat',
                'value' => 100,
                'min_purchase' => 699,
                'max_discount' => 100,
                'start_date' => now()->subDays(5),
                'end_date' => now()->addMonths(6),
                'usage_limit' => 2000,
                'status' => true,
            ]
        );

        // 5. Brands
        $brandsData = [
            ['name' => 'SafeCell Derma', 'slug' => 'safecell-derma', 'logo' => '/storage/brand/brand-1.png', 'description' => 'Clinical formulations targeting cellular repair and barrier defense.'],
            ['name' => 'SafeCell Botanicals', 'slug' => 'safecell-botanicals', 'logo' => '/storage/brand/brand-2.png', 'description' => 'Pure plant botanicals and gentle active botanicals.'],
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

        // 6. Categories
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

        // 7. Banners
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
        ];

        foreach ($bannersData as $b) {
            Banner::updateOrCreate(
                ['title' => $b['title'], 'banner_type' => $b['banner_type']],
                $b
            );
        }

        // 8. Products
        $products = [
            [
                'name' => 'SafeCell Cellular Barrier Recovery Serum',
                'slug' => 'safecell-cellular-barrier-recovery-serum',
                'sku' => 'SC-SER-01',
                'category_slug' => 'face-serum',
                'brand_slug' => 'safecell-derma',
                'thumbnail' => '/storage/product/serum-prod-1.png',
                'price' => 1299.00,
                'discount_type' => 'percent',
                'discount' => 15.00,
                'unit' => '30ml',
                'skin_type' => 'Dry & Sensitive Skin',
                'routine_step' => 'Treat',
                'short_description' => 'Triple-peptide restorative elixir formulated with 5 biomimetic ceramides and Centella Asiatica to restore damaged skin barriers within 7 days.',
                'description' => "Our signature Cellular Barrier Recovery Serum delivers bio-active lipids directly into the epidermal matrix. Formulated with 2% pure ceramide complex, copper tripeptides, and high-purity Centella Asiatica extract, this silky serum relieves redness, repairs damaged skin barrier, and locks in moisture for lasting firmness and glow.\n\nSuitable for use following retinoids, AHA/BHA exfoliants, or intense sun exposure.",
                'key_benefits' => "• 72-Hour continuous cellular hydration\n• Restores compromised moisture barrier in 7 days\n• Calms irritation and redness instantly\n• Non-comedogenic and hypoallergenic",
                'ingredients' => 'Water, Glycerin, Ceramide NP, Ceramide AP, Ceramide EOP, Copper Tripeptide-1, Centella Asiatica Leaf Extract, Sodium Hyaluronate, Panthenol, Niacinamide, Allantoin, Phenoxyethanol.',
                'how_to_use' => 'Apply 3-4 drops morning and night to clean, damp face and neck. Gently press with palms until fully absorbed. Follow with moisturizer.',
                'stock' => 85,
                'rating' => 4.9,
                'reviews_count' => 124,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell 15% Vitamin C + Ferulic Radiance Elixir',
                'slug' => 'safecell-15-vitamin-c-ferulic-radiance-elixir',
                'sku' => 'SC-SER-02',
                'category_slug' => 'face-serum',
                'brand_slug' => 'safecell-glow',
                'thumbnail' => '/storage/product/serum-prod-2.png',
                'price' => 1499.00,
                'discount_type' => 'percent',
                'discount' => 20.00,
                'unit' => '30ml',
                'skin_type' => 'All Skin Types',
                'routine_step' => 'Treat',
                'short_description' => 'Stabilized L-Ascorbic Acid combined with Ferulic Acid and Vitamin E for potent antioxidant defense against UV and environmental dullness.',
                'description' => "Brighten dark spots and even skin tone with SafeCell's clinically proven Vitamin C serum. Engineered with 15% ultra-pure L-Ascorbic Acid, 0.5% Ferulic Acid, and 1% Alpha-Tocopherol, it enhances collagen synthesis and delivers a glass-skin luminosity within 2 weeks of daily use.",
                'key_benefits' => "• Fades hyperpigmentation and sun spots\n• Stimulates natural collagen production\n• 8x environmental antioxidant protection\n• Promotes an even, glass-like radiance",
                'ingredients' => 'Aqua, Ethoxydiglycol, L-Ascorbic Acid, Propylene Glycol, Glycerin, Ferulic Acid, Tocopherol, Sodium Hyaluronate, Panthenol, Triethanolamine.',
                'how_to_use' => 'In the morning after cleansing, apply 4-5 drops to a dry face, neck and chest. Follow with SafeCell SPF 50+ Sunscreen.',
                'stock' => 60,
                'rating' => 4.85,
                'reviews_count' => 98,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell 10% Niacinamide + Zinc Clarifying Serum',
                'slug' => 'safecell-10-niacinamide-zinc-clarifying-serum',
                'sku' => 'SC-SER-03',
                'category_slug' => 'face-serum',
                'brand_slug' => 'safecell-clinical',
                'thumbnail' => '/storage/product/serum-prod-3.png',
                'price' => 899.00,
                'discount_type' => 'percent',
                'discount' => 10.00,
                'unit' => '30ml',
                'skin_type' => 'Oily & Acne-Prone Skin',
                'routine_step' => 'Treat',
                'short_description' => 'Pore-refining, sebum-balancing formulation that controls breakouts, minimizes enlarged pores and fades post-blemish marks.',
                'description' => "Say goodbye to excess shine and congested pores. This lightweight water-based serum combines 10% ultra-pure Niacinamide (Vitamin B3) with 1% Zinc PCA to visibly reduce sebum activity and soothe inflamed breakouts without drying out the skin.",
                'key_benefits' => "• Controls excess sebum and reduces midday shine\n• Visibly minimizes pore diameter\n• Fades acne blemishes and redness\n• Strengthens skin texture",
                'ingredients' => 'Aqua, Niacinamide, Zinc PCA, Pentylene Glycol, Tamarindus Indica Seed Gum, Xanthan Gum, Isoceteth-20, Ethoxydiglycol, Phenoxyethanol.',
                'how_to_use' => 'Apply a few drops across the face morning and evening before heavier creams. Can be paired with salicylic acid.',
                'stock' => 110,
                'rating' => 4.75,
                'reviews_count' => 142,
                'is_featured' => true,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'SafeCell Multi-Hyaluronic Dewy Moisture Cream',
                'slug' => 'safecell-multi-hyaluronic-dewy-moisture-cream',
                'sku' => 'SC-MOI-01',
                'category_slug' => 'moisturizer',
                'brand_slug' => 'safecell-derma',
                'thumbnail' => '/storage/product/serum-prod-4.png',
                'price' => 1149.00,
                'discount_type' => 'percent',
                'discount' => 12.00,
                'unit' => '50g',
                'skin_type' => 'Normal to Dry Skin',
                'routine_step' => 'Moisturize',
                'short_description' => 'Lightweight cloud-cream featuring 7 molecular weights of hyaluronic acid and squalane for deep, non-greasy all-day bounce.',
                'description' => "Quench thirsty skin with our Multi-Hyaluronic Dewy Cream. Infused with olive squalane, beta-glucan and hydrolyzed hyaluronic acid, it delivers sustained hydration down through skin layers while preventing trans-epidermal water loss.",
                'key_benefits' => "• 48-Hour continuous deep moisture reservoir\n• Plumps fine lines and smooths rough patches\n• Non-sticky velvet finish under makeup\n• Free of artificial fragrances and dyes",
                'ingredients' => 'Aqua, Caprylic/Capric Triglyceride, Squalane, Glycerin, Sodium Hyaluronate, Hydrolyzed Hyaluronic Acid, Beta-Glucan, Shea Butter, Dimethicone, Tocopheryl Acetate.',
                'how_to_use' => 'Smooth an almond-sized amount over face and neck in upward circular strokes until fully absorbed. Use AM & PM.',
                'stock' => 75,
                'rating' => 4.92,
                'reviews_count' => 84,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell Cica Calm Oil-Free Water Gel',
                'slug' => 'safecell-cica-calm-oil-free-water-gel',
                'sku' => 'SC-MOI-02',
                'category_slug' => 'moisturizer',
                'brand_slug' => 'safecell-botanicals',
                'thumbnail' => '/storage/product/serum-prod-5.png',
                'price' => 999.00,
                'discount_type' => 'percent',
                'discount' => 15.00,
                'unit' => '50g',
                'skin_type' => 'Oily & Combination Skin',
                'routine_step' => 'Moisturize',
                'short_description' => 'Refreshing cooling gel moisturizer loaded with 80% Centella Asiatica Water and Madecassoside to calm acne and redness.',
                'description' => "Specifically crafted for humid climates and oily skin types, this cooling water gel absorbs instantly into the skin. It leaves an ultra-fresh matte finish while flooding the barrier with healing botanicals and calming madecassoside.",
                'key_benefits' => "• Instant cooling relief upon application\n• Zero heavy oils or clogged pores\n• Calms acne inflammation and burning sensations\n• Keeps skin comfortably balanced throughout the day",
                'ingredients' => 'Centella Asiatica Leaf Water, Glycerin, Butylene Glycol, Madecassoside, Asiaticoside, Tea Tree Extract, Carbomer, Arginine, Betaine.',
                'how_to_use' => 'Apply gently over cleansed face morning and night. Can also be stored in the refrigerator for an extra cooling effect.',
                'stock' => 90,
                'rating' => 4.7,
                'reviews_count' => 67,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'SafeCell Invisible Fluid Sunscreen SPF 50+ PA++++',
                'slug' => 'safecell-invisible-fluid-sunscreen-spf-50-pa',
                'sku' => 'SC-SUN-01',
                'category_slug' => 'sunscreen',
                'brand_slug' => 'safecell-derma',
                'thumbnail' => '/storage/product/serum-prod-6.png',
                'price' => 799.00,
                'discount_type' => 'percent',
                'discount' => 10.00,
                'unit' => '50ml',
                'skin_type' => 'All Skin Types',
                'routine_step' => 'Protect',
                'short_description' => 'Ultra-sheer, invisible sunscreen with new-gen UV filters that melts into the skin without white cast, greasiness, or eye sting.',
                'description' => "Our most beloved sun care innovation. SafeCell Invisible Fluid combines Broad Spectrum SPF 50+ with maximum PA++++ rating to protect against UVA, UVB, infrared radiation, and digital blue light. Leaves a natural skin-like satin glow.",
                'key_benefits' => "• 100% Invisible on all Indian skin tones\n• Water & sweat resistant for up to 80 minutes\n• Does not sting eyes or pill under makeup\n• Enriched with Vitamin E and green tea antioxidants",
                'ingredients' => 'Aqua, Ethylhexyl Methoxycinnamate, Diethylamino Hydroxybenzoyl Hexyl Benzoate, Bis-Ethylhexyloxyphenol Methoxyphenyl Triazine, Niacinamide, Camellia Sinensis Leaf Extract, Silica, Tocopherol.',
                'how_to_use' => 'Apply two finger lengths evenly to face, ears, and neck 15 minutes before sun exposure. Reapply every 2 hours during continuous outdoor activity.',
                'stock' => 150,
                'rating' => 4.95,
                'reviews_count' => 210,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell Mineral Matte Sunscreen SPF 50 PA+++',
                'slug' => 'safecell-mineral-matte-sunscreen-spf-50-pa',
                'sku' => 'SC-SUN-02',
                'category_slug' => 'sunscreen',
                'brand_slug' => 'safecell-clinical',
                'thumbnail' => '/storage/product/serum-prod-7.png',
                'price' => 849.00,
                'discount_type' => 'percent',
                'discount' => 15.00,
                'unit' => '50ml',
                'skin_type' => 'Sensitive & Acne-Prone Skin',
                'routine_step' => 'Protect',
                'short_description' => '100% Zinc Oxide mineral sunscreen that blurs pores, controls oil, and provides physical protection for sensitive reactive skin.',
                'description' => "Designed for hyper-sensitive, rosacea-prone, and reactive skin, this physical mineral filter uses micro-encapsulated Zinc Oxide. It offers a velvety matte finish that doubles as a primer for foundation.",
                'key_benefits' => "• 100% Mineral physical UV barrier\n• Mattifies skin for up to 8 hours\n• Safe for eczema, rosacea, and post-procedure skin\n• Reef safe and ocean friendly",
                'ingredients' => 'Zinc Oxide, Titanium Dioxide, Dimethicone, Cyclopentasiloxane, Caprylic/Capric Triglyceride, Silica, Iron Oxides, Bisabolol.',
                'how_to_use' => 'Shake well before use. Apply liberally across face and neck. Blend gently until absorbed into a soft matte finish.',
                'stock' => 65,
                'rating' => 4.65,
                'reviews_count' => 52,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell Amino Acid Gentle Foaming Face Wash',
                'slug' => 'safecell-amino-acid-gentle-foaming-face-wash',
                'sku' => 'SC-FW-01',
                'category_slug' => 'face-wash',
                'brand_slug' => 'safecell-botanicals',
                'thumbnail' => '/storage/product/serum-prod-8.png',
                'price' => 599.00,
                'discount_type' => 'percent',
                'discount' => 10.00,
                'unit' => '120ml',
                'skin_type' => 'All Skin Types',
                'routine_step' => 'Cleanse',
                'short_description' => 'Sulfate-free pH 5.5 daily cleanser with Apple Amino Acids and Chamomile that washes away makeup, oil and grime without tightness.',
                'description' => "A luxurious cloud foam that respects your natural skin mantle. Formulated at skin-friendly pH 5.5, it lifts away environmental pollutants, sunscreen, and daily debris while preserving natural lipid barriers.",
                'key_benefits' => "• Zero squeaky tightness or dryness\n• 100% Sulfate-free and biodegradable surfactants\n• Infused with soothing German Chamomile\n• Suitable for twice-daily cleansing",
                'ingredients' => 'Aqua, Sodium Cocoyl Glycinate, Potassium Cocoate, Glycerin, Apple Amino Acids, Chamomilla Recutita Flower Extract, Allantoin, Citric Acid, Disodium EDTA.',
                'how_to_use' => 'Pump 1-2 times onto wet palms. Massage over damp face in gentle circular motions for 60 seconds. Rinse thoroughly with lukewarm water.',
                'stock' => 120,
                'rating' => 4.8,
                'reviews_count' => 135,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell 2% Salicylic Acid Clarifying Cleanser',
                'slug' => 'safecell-2-salicylic-acid-clarifying-cleanser',
                'sku' => 'SC-FW-02',
                'category_slug' => 'face-wash',
                'brand_slug' => 'safecell-clinical',
                'thumbnail' => '/storage/product/serum-prod-9.png',
                'price' => 649.00,
                'discount_type' => 'percent',
                'discount' => 12.00,
                'unit' => '100ml',
                'skin_type' => 'Oily & Blemish-Prone Skin',
                'routine_step' => 'Cleanse',
                'short_description' => 'Targeted BHA cleanser that exfoliates deep inside pores to dissolve blackheads, whiteheads, and prevent active breakout cycles.',
                'description' => "Unclog congested pores from deep within. Powered by 2% micro-encapsulated Salicylic Acid and Tea Tree Extract, this clarifying wash clears stubborn blackheads, regulates sebum production, and smooths bumpy texture.",
                'key_benefits' => "• Clears blackheads and minimizes breakout recurrence\n• Gently exfoliates dead skin buildup\n• Contains calming Tea Tree and Aloe Vera\n• Non-irritating daily clarifying formula",
                'ingredients' => 'Aqua, Cocamidopropyl Betaine, Salicylic Acid, Glycerin, Melaleuca Alternifolia (Tea Tree) Leaf Oil, Aloe Barbadensis Leaf Juice, Sodium Hydroxide, Phenoxyethanol.',
                'how_to_use' => 'Massage onto damp skin focusing on the T-zone and areas with blackheads for 1 minute. Rinse with water. Use once daily initially.',
                'stock' => 80,
                'rating' => 4.75,
                'reviews_count' => 78,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'SafeCell Peptide Firming Body Milk',
                'slug' => 'safecell-peptide-firming-body-milk',
                'sku' => 'SC-BL-01',
                'category_slug' => 'body-lotion',
                'brand_slug' => 'safecell-luxe',
                'thumbnail' => '/storage/product/serum-prod-10.png',
                'price' => 899.00,
                'discount_type' => 'percent',
                'discount' => 15.00,
                'unit' => '250ml',
                'skin_type' => 'Dry to Very Dry Skin',
                'routine_step' => 'Body Care',
                'short_description' => 'Fast-absorbing luxury body lotion with Palmitoyl Tripeptide-5, Shea Butter, and Niacinamide for firm, supple skin from shoulders to toes.',
                'description' => "Elevate your post-shower ritual. SafeCell Peptide Firming Body Milk envelopes the body in velvet hydration. Infused with biomimetic firming peptides and organic cold-pressed shea butter, it combats crepiness and restores skin elasticity.",
                'key_benefits' => "• 48-Hour intensive skin nourishment\n• Improves skin elasticity and firmness\n• Non-greasy dry-oil texture that absorbs in seconds\n• Subtle warm vanilla and cedarwood scent",
                'ingredients' => 'Aqua, Butyrospermum Parkii (Shea) Butter, Caprylic/Capric Triglyceride, Palmitoyl Tripeptide-5, Niacinamide, Sweet Almond Oil, Cetearyl Alcohol, Fragrance, Vitamin E.',
                'how_to_use' => 'Generously smooth all over the body after showering while skin is still slightly damp. Concentrate on dry zones like elbows, knees, and ankles.',
                'stock' => 95,
                'rating' => 4.88,
                'reviews_count' => 64,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell 10% AHA + BHA Smoothing Body Exfoliator',
                'slug' => 'safecell-10-aha-bha-smoothing-body-exfoliator',
                'sku' => 'SC-BC-01',
                'category_slug' => 'body-care',
                'brand_slug' => 'safecell-derma',
                'thumbnail' => '/storage/product/serum-prod-11.png',
                'price' => 949.00,
                'discount_type' => 'percent',
                'discount' => 10.00,
                'unit' => '200ml',
                'skin_type' => 'Rough & Bumpy Skin',
                'routine_step' => 'Body Care',
                'short_description' => 'Chemical exfoliating body wash targeting Keratosis Pilaris (strawberry skin), back acne, and rough texture with Lactic and Salicylic acids.',
                'description' => "Transform rough, uneven texture across arms, legs, and back. Formulated with 8% Lactic Acid and 2% Salicylic Acid, this medical-grade body wash sweeps away keratin plugs and rough patches to reveal silky, baby-soft skin.",
                'key_benefits' => "• Visibly reduces Keratosis Pilaris bumps in 2 weeks\n• Clears back and chest breakouts\n• Promotes smooth, luminous body complexion\n• Infused with soothing colloidal oatmeal",
                'ingredients' => 'Aqua, Lactic Acid, Salicylic Acid, Sodium C14-16 Olefin Sulfonate, Glycerin, Avena Sativa (Oat) Kernel Flour, Panthenol, Sodium Hydroxide.',
                'how_to_use' => 'Apply to wet skin and lather across rough areas. Leave on for 2-3 minutes before rinsing. Use 2-3 times weekly.',
                'stock' => 70,
                'rating' => 4.79,
                'reviews_count' => 45,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'SafeCell Ceramide Lip Butter Rescue Balm',
                'slug' => 'safecell-ceramide-lip-butter-rescue-balm',
                'sku' => 'SC-LIP-01',
                'category_slug' => 'lip-balm',
                'brand_slug' => 'safecell-botanicals',
                'thumbnail' => '/storage/product/serum-prod-12.png',
                'price' => 399.00,
                'discount_type' => 'percent',
                'discount' => 10.00,
                'unit' => '15g',
                'skin_type' => 'All Lips',
                'routine_step' => 'Treat',
                'short_description' => 'Ultra-melting cushion balm with Ceramide NP, Murumuru Butter and Peptides that heals dry, chapped lips and seals high-shine moisture.',
                'description' => "Our beloved lip ritual. This concentrated butter glides on effortlessly, providing instant relief to parched lips with a mirror-glass sheen that is never sticky. Use as an overnight lip sleeping mask or daily gloss.",
                'key_benefits' => "• Instant cushion comfort for cracked lips\n• Restores the natural lip barrier overnight\n• Glossy sheer tint without stickiness\n• Free of petroleum, parabens, and synthetic waxes",
                'ingredients' => 'Bis-Diglyceryl Polyacyladipate-2, Murumuru Seed Butter, Ceramide NP, Palmitoyl Oligopeptide, Jojoba Seed Oil, Tocopherol, Natural Vanilla Extract.',
                'how_to_use' => 'Glide over bare lips anytime hydration is needed. Apply a generous layer before bed as an intensive overnight treatment.',
                'stock' => 180,
                'rating' => 4.93,
                'reviews_count' => 175,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell 0.3% Retinol + Bakuchiol Youth Serum',
                'slug' => 'safecell-03-retinol-bakuchiol-youth-serum',
                'sku' => 'SC-SER-04',
                'category_slug' => 'face-serum',
                'brand_slug' => 'safecell-clinical',
                'thumbnail' => '/storage/product/serum-prod-13.png',
                'price' => 1399.00,
                'discount_type' => 'percent',
                'discount' => 18.00,
                'unit' => '30ml',
                'skin_type' => 'All Skin Types (Anti-Aging)',
                'routine_step' => 'Treat',
                'short_description' => 'Gentle encapsulated pure retinol paired with plant-derived bakuchiol to accelerate cellular turnover, soften lines and refine texture without irritation.',
                'description' => "Experience the anti-aging gold standard without the dreaded peeling or redness. Our encapsulated time-release system pairs 0.3% pure retinol with 1% botanical bakuchiol and squalane to smooth fine lines, boost firmness, and stimulate overnight cell renewal.",
                'key_benefits' => "• Visibly reduces fine lines and smile wrinkles\n• Zero redness thanks to soothing squalane base\n• Refines coarse pore texture\n• Time-released overnight delivery",
                'ingredients' => 'Caprylic/Capric Triglyceride, Squalane, Retinol, Bakuchiol, Phospholipids, Tocopheryl Acetate, Bisabolol, Polysorbate 20.',
                'how_to_use' => 'Use PM only. Dispense 3 drops onto clean dry skin 2-3 nights per week, gradually increasing to nightly. Always wear SPF 50 during daytime.',
                'stock' => 55,
                'rating' => 4.87,
                'reviews_count' => 88,
                'is_featured' => true,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'SafeCell Everyday Radiant Glass Skin Discovery Kit',
                'slug' => 'safecell-everyday-radiant-glass-skin-discovery-kit',
                'sku' => 'SC-SET-01',
                'category_slug' => 'skincare-essentials',
                'brand_slug' => 'safecell-derma',
                'thumbnail' => '/storage/product/serum-prod-14.png',
                'price' => 2499.00,
                'discount_type' => 'percent',
                'discount' => 25.00,
                'unit' => 'Set of 4',
                'skin_type' => 'All Skin Types',
                'routine_step' => 'Routine Kit',
                'short_description' => 'The complete 4-step dermatological regimen: Gentle Foaming Cleanser (50ml), Vitamin C Elixir (15ml), Dewy Cream (30g), and Invisible SPF 50 (30ml).',
                'description' => "Curated by dermatologists for maximum synergy. This comprehensive 4-piece ritual includes everything you need for clean, radiant, hydrated, and UV-protected skin. Packaged in our signature SafeCell keepsake vanity box.",
                'key_benefits' => "• Complete AM & PM science-backed ritual\n• 25% savings compared to individual products\n• Travel-friendly TSA-approved sizes\n• Guaranteed visible glow in 14 days",
                'ingredients' => 'See individual product packaging for complete full ingredient breakdown.',
                'how_to_use' => 'Step 1: Cleanse with Amino Acid Wash. Step 2: Treat with Vitamin C Elixir. Step 3: Hydrate with Dewy Cream. Step 4: Protect with Invisible SPF 50.',
                'stock' => 45,
                'rating' => 4.96,
                'reviews_count' => 112,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'SafeCell 2% BHA Pore Clarifying Tonic',
                'slug' => 'safecell-2-bha-pore-clarifying-tonic',
                'sku' => 'SC-TON-01',
                'category_slug' => 'skincare-essentials',
                'brand_slug' => 'safecell-clinical',
                'thumbnail' => '/storage/product/serum-prod-15.png',
                'price' => 749.00,
                'discount_type' => 'percent',
                'discount' => 10.00,
                'unit' => '150ml',
                'skin_type' => 'Oily & Combination Skin',
                'routine_step' => 'Tone',
                'short_description' => 'Leave-on liquid exfoliant with 2% Salicylic Acid and Green Tea to dissolve dead skin cells, shrink pore appearance, and brighten complexion.',
                'description' => "Swipe your way to clarity. This alcohol-free exfoliating toner penetrates deep into congested pores to melt trapped sebum and debris, while green tea polyphenols soothe and protect.",
                'key_benefits' => "• Dramatically clears blackheads & whiteheads\n• Evens out rough skin texture\n• Alcohol-free and non-drying\n• Enhances absorption of subsequent serums",
                'ingredients' => 'Aqua, Methylpropanediol, Butylene Glycol, Salicylic Acid, Polysorbate 20, Camellia Oleifera (Green Tea) Leaf Extract, Sodium Hydroxide, Tetrasodium EDTA.',
                'how_to_use' => 'After cleansing, apply with a cotton pad or palms over face and neck. Do not rinse off. Follow with serums and moisturizer.',
                'stock' => 85,
                'rating' => 4.73,
                'reviews_count' => 59,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'SafeCell Deep Barrier Restorative Night Mask',
                'slug' => 'safecell-deep-barrier-restorative-night-mask',
                'sku' => 'SC-MSK-01',
                'category_slug' => 'skincare-essentials',
                'brand_slug' => 'safecell-luxe',
                'thumbnail' => '/storage/product/serum-prod-16.png',
                'price' => 1249.00,
                'discount_type' => 'percent',
                'discount' => 15.00,
                'unit' => '50g',
                'skin_type' => 'Dry, Stressed & Tired Skin',
                'routine_step' => 'Moisturize',
                'short_description' => 'Overnight repair jelly infused with Polyglutamic Acid, Peptides and Rosehip Oil to recharge tired, fatigued skin while you sleep.',
                'description' => "Wake up to rested, pillowy skin. This luxurious melt-in sleeping mask creates a breathable bio-mesh that infuses peptides and polyglutamic acid (which holds 4x more water than hyaluronic acid) throughout the night.",
                'key_benefits' => "• Reverses signs of fatigue and dehydration\n• Strengthens cell cohesion overnight\n• Pillow-safe non-sticky formulation\n• Calming organic rose and chamomile aroma",
                'ingredients' => 'Aqua, Glycerin, Polyglutamic Acid, Rosa Canina (Rosehip) Fruit Oil, Palmitoyl Tetrapeptide-7, Sodium Hyaluronate, Carbomer, Phenoxyethanol.',
                'how_to_use' => 'As the final step in your evening routine, smooth an even layer over face and neck. Allow to absorb for 5 minutes before sleep. Rinse in the morning.',
                'stock' => 60,
                'rating' => 4.89,
                'reviews_count' => 41,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new_arrival' => true,
            ],
        ];

        foreach ($products as $pData) {
            $catId = $categoryMap[$pData['category_slug']] ?? null;
            $brandId = $brandMap[$pData['brand_slug']] ?? null;

            unset($pData['category_slug']);
            unset($pData['brand_slug']);

            $pData['category_id'] = $catId;
            $pData['brand_id'] = $brandId;

            $product = Product::updateOrCreate(['slug' => $pData['slug']], $pData);

            // Product Images
            ProductImage::firstOrCreate(
                ['product_id' => $product->id, 'image' => $product->thumbnail],
                ['is_primary' => true, 'sort_order' => 1]
            );

            // Variants (e.g. 30ml vs 50ml)
            ProductVariant::firstOrCreate(
                ['product_id' => $product->id, 'variant_name' => $product->unit],
                [
                    'sku' => $product->sku,
                    'price' => $product->price,
                    'stock' => $product->stock,
                ]
            );

            // Attributes
            ProductAttribute::firstOrCreate(
                ['product_id' => $product->id, 'name' => 'Skin Type'],
                ['value' => $product->skin_type ?? 'All Skin Types']
            );
            ProductAttribute::firstOrCreate(
                ['product_id' => $product->id, 'name' => 'Routine Step'],
                ['value' => $product->routine_step ?? 'Treat']
            );

            // Inventory
            Inventory::updateOrCreate(
                ['product_id' => $product->id],
                ['current_stock' => $product->stock, 'low_stock_threshold' => 10]
            );

            // Sample Review
            ProductReview::firstOrCreate(
                ['product_id' => $product->id, 'user_id' => $customer->id],
                [
                    'rating' => 5,
                    'title' => 'Transformed my skin texture completely!',
                    'comment' => 'I have been using this SafeCell product for over three weeks and the results are phenomenal. Absorbs beautifully without any residue. Highly recommended!',
                    'status' => 'approved',
                ]
            );
        }
    }
}
