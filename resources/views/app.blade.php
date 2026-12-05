<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SafeCell – Your Skin. Your Confidence. Your Everyday Ritual.</title>
    
    <link rel="icon" type="image/png" href="/storage/company/safecell-fav-icon.png">
    
    <!-- Google Fonts: Plus Jakarta Sans (body) + Cormorant Garamond (display serif) + JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF9F7] text-[#292323] antialiased selection:bg-[#E8BFC3]/50 selection:text-[#292323]">
    <div id="app"></div>
</body>
</html>
