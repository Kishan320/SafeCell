<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteUrl = rtrim(url('/'), '/');
        $pageTitle = 'SafeCell Body Lotion | Dry & Combination Skin | 2% Niacinamide, Avocado Oil, 48H Hydration';
        $pageDescription = 'Shop SafeCell Advanced Daily Moisturising Body Lotion (300 ml) — Pack of 1 (₹399, 36% off), Pack of 2 (₹612, 51% off) & Pack of 3 (₹799, 57% off). With 2% Niacinamide, Avocado Oil, Pro-Vitamin B5, Glycerin & Vitamin E. Free delivery & extra 10% off with SAFECELL10.';
        $heroImageUrl = url('/storage/product/body-lotion/safecell-body-lotion-soft-supple-hero.jpg');
        $logoUrl = url('/storage/company/safecell-web-logo.png');

        $structuredData = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    'name' => 'SafeCell',
                    'url' => $siteUrl,
                    'logo' => $logoUrl,
                    'slogan' => 'Rejuvenation • Protection • Purity',
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'contactType' => 'customer service',
                        'email' => 'care@safecell.com',
                    ],
                ],
                [
                    '@type' => 'Product',
                    'name' => 'SafeCell Body Lotion | Dry & Combination Skin | 2% Niacinamide, Avocado Oil, 48H Hydration (300 ml)',
                    'description' => $pageDescription,
                    'image' => [
                        url('/storage/product/body-lotion/safecell-body-lotion-soft-supple-hero.jpg'),
                        url('/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-avocado.jpg'),
                        url('/storage/product/body-lotion/safecell-body-lotion-5-advanced-actives.jpg'),
                        url('/storage/product/body-lotion/safecell-body-lotion-6-in-1-benefits.jpg'),
                    ],
                    'sku' => 'SC-BL-300',
                    'brand' => [
                        '@type' => 'Brand',
                        'name' => 'SafeCell',
                    ],
                    'category' => 'Body Lotion',
                    'aggregateRating' => [
                        '@type' => 'AggregateRating',
                        'ratingValue' => '5.0',
                        'reviewCount' => '5',
                        'bestRating' => '5',
                        'worstRating' => '1',
                    ],
                    'offers' => [
                        '@type' => 'AggregateOffer',
                        'priceCurrency' => 'INR',
                        'lowPrice' => '399.00',
                        'highPrice' => '799.00',
                        'offerCount' => '3',
                        'availability' => 'https://schema.org/InStock',
                        'offers' => [
                            [
                                '@type' => 'Offer',
                                'name' => 'Pack of 1 (300 ml)',
                                'sku' => 'SC-BL-300-P1',
                                'price' => '399.00',
                                'priceCurrency' => 'INR',
                                'availability' => 'https://schema.org/InStock',
                                'url' => url('/product/safecell-body-lotion-pack-of-1'),
                            ],
                            [
                                '@type' => 'Offer',
                                'name' => 'Pack of 2 (600 ml)',
                                'sku' => 'SC-BL-300-P2',
                                'price' => '612.00',
                                'priceCurrency' => 'INR',
                                'availability' => 'https://schema.org/InStock',
                                'url' => url('/product/safecell-body-lotion-pack-of-2'),
                            ],
                            [
                                '@type' => 'Offer',
                                'name' => 'Pack of 3 (900 ml)',
                                'sku' => 'SC-BL-300-P3',
                                'price' => '799.00',
                                'priceCurrency' => 'INR',
                                'availability' => 'https://schema.org/InStock',
                                'url' => url('/product/safecell-body-lotion-pack-of-3'),
                            ],
                        ],
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'Is SafeCell Advanced Daily Moisturising Body Lotion suitable for Dry & Combination Skin?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes. It is specially formulated for Dry & Combination Skin and is dermatologist tested, paraben free, cruelty free, and in vivo tested to suit all skin types.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Does it leave a sticky or greasy feeling on the skin?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'No. Its lightweight whipped creamy texture absorbs in seconds and leaves a silky, breathable, non-greasy finish.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'What are the 5 key active ingredients in SafeCell Body Lotion?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'SafeCell combines 2% Niacinamide (Vitamin B3), Avocado Oil, Pro-Vitamin B5 (Panthenol), Glycerin, and Vitamin E (Tocopheryl Acetate), supported by Aqua, Sunflower Seed Oil, and Dimethicone.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'How much do I save with Pack of 2 and Pack of 3?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Pack of 1 (300 ml) is ₹399 (MRP ₹620, 36% off — ₹359.10 with coupon SAFECELL10). Pack of 2 (600 ml) is ₹612 (MRP ₹1,240, 51% off — ₹550.80 with coupon). Pack of 3 (900 ml) is ₹799 (MRP ₹1,860, 57% off — ₹719.10 with coupon, just ₹88.78/100 ml).',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Do you offer Cash on Delivery and free shipping?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes! Every single pack (Pack of 1, 2 & 3) includes FREE express delivery across India and supports both Cash on Delivery (COD) and secure online payments via Razorpay.',
                            ],
                        ],
                    ],
                ],
            ],
        ];
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="keywords" content="SafeCell body lotion, Advanced Daily Moisturising Body Lotion 300 ml, non-greasy body lotion, 48 hour hydration lotion, niacinamide body lotion, avocado oil body lotion, vitamin E body lotion, pro-vitamin B5 body lotion, barrier repair body lotion, best body lotion India">
    <meta name="author" content="SafeCell">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#F8E6EA">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Social SEO -->
    <meta property="og:type" content="product">
    <meta property="og:site_name" content="SafeCell">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $heroImageUrl }}">
    <meta property="og:image:alt" content="SafeCell Advanced Daily Moisturising Body Lotion 300 ml">
    <meta property="product:price:amount" content="399.00">
    <meta property="product:price:currency" content="INR">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $heroImageUrl }}">

    <link rel="icon" type="image/png" href="/storage/company/safecell-fav-icon.png">
    <link rel="preload" as="image" href="/storage/product/body-lotion/safecell-body-lotion-soft-supple-hero.jpg">

    <!-- Google Fonts: Poppins (sans-serif) + JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,500&display=swap" rel="stylesheet">

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFFCFA] text-[#26201E] antialiased selection:bg-[#F3D7DE] selection:text-[#26201E]">
    <div id="app"></div>
</body>
</html>
