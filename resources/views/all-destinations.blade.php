<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>All Destinations | letsgo.com</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&amp;family=Inter:wght@400;600&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "tertiary-container": "#592300",
                      "secondary-fixed-dim": "#ffb77a",
                      "inverse-surface": "#313030",
                      "background": "#fcf9f8",
                      "on-surface": "#1c1b1b",
                      "surface-container": "#f0eded",
                      "on-tertiary-container": "#d8885c",
                      "on-tertiary": "#ffffff",
                      "primary-fixed": "#d5e3ff",
                      "on-secondary-fixed": "#2e1500",
                      "on-primary-fixed": "#001b3c",
                      "surface-bright": "#fcf9f8",
                      "on-tertiary-fixed": "#341100",
                      "tertiary-fixed": "#ffdbca",
                      "tertiary": "#381300",
                      "on-surface-variant": "#43474f",
                      "surface-dim": "#dcd9d9",
                      "surface-tint": "#3a5f94",
                      "error-container": "#ffdad6",
                      "on-tertiary-fixed-variant": "#723610",
                      "on-secondary": "#ffffff",
                      "on-error": "#ffffff",
                      "on-background": "#1c1b1b",
                      "on-primary-fixed-variant": "#1f477b",
                      "surface-container-high": "#eae7e7",
                      "surface-container-highest": "#e5e2e1",
                      "secondary-container": "#fe9832",
                      "tertiary-fixed-dim": "#ffb690",
                      "secondary-fixed": "#ffdcc2",
                      "surface-variant": "#e5e2e1",
                      "surface-container-lowest": "#ffffff",
                      "primary": "#001e40",
                      "on-secondary-fixed-variant": "#6d3a00",
                      "error": "#ba1a1a",
                      "outline-variant": "#c3c6d1",
                      "primary-fixed-dim": "#a7c8ff",
                      "on-error-container": "#93000a",
                      "inverse-primary": "#a7c8ff",
                      "outline": "#737780",
                      "on-secondary-container": "#683700",
                      "surface-container-low": "#f6f3f2",
                      "surface": "#fcf9f8",
                      "on-primary": "#ffffff",
                      "inverse-on-surface": "#f3f0ef",
                      "secondary": "#8f4e00",
                      "primary-container": "#003366",
                      "on-primary-container": "#799dd6"
              },
              "borderRadius": {
                      "DEFAULT": "0.25rem",
                      "lg": "0.5rem",
                      "xl": "0.75rem",
                      "full": "9999px"
              },
              "spacing": {
                      "gutter": "24px",
                      "base": "8px",
                      "lg": "48px",
                      "md": "24px",
                      "margin-mobile": "16px",
                      "margin-desktop": "64px",
                      "xl": "80px",
                      "sm": "12px",
                      "xs": "4px"
              },
              "fontFamily": {
                      "headline-lg-mobile": ["Montserrat"],
                      "label-md": ["Inter"],
                      "headline-lg": ["Montserrat"],
                      "display": ["Montserrat"],
                      "caption": ["Inter"],
                      "headline-md": ["Montserrat"],
                      "body-md": ["Inter"],
                      "body-lg": ["Inter"]
              },
              "fontSize": {
                      "headline-lg-mobile": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                      "label-md": ["14px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                      "headline-lg": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                      "display": ["48px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                      "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}],
                      "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                      "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                      "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}]
              }
            },
          },
        }
      </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .scrim-gradient {
            background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0) 100%);
        }
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md">
<!-- TopNavBar -->
<header class="bg-surface dark:bg-surface-container-low docked full-width top-0 shadow-sm sticky z-50">
<nav class="flex justify-between items-center w-full px-margin-desktop py-4 max-w-7xl mx-auto">
<a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><div class="font-display text-headline-md font-bold text-primary dark:text-primary-fixed">letsgo.com</div></a></a></a></a>
<div class="hidden md:flex items-center gap-md">
<a class="text-primary dark:text-primary-fixed border-b-2 border-primary dark:border-primary-fixed pb-1 font-label-md text-label-md" href="/all-destinations" href="/all-destinations">Destinations</a>
<a class="text-on-surface-variant dark:text-outline hover:text-primary dark:hover:text-primary-fixed transition-colors font-label-md text-label-md" href="/stays">Stays</a>
<a class="text-on-surface-variant dark:text-outline hover:text-primary dark:hover:text-primary-fixed transition-colors font-label-md text-label-md" href="/packages">Packages</a>
</div>
            <div class="flex items-center gap-sm">
                @auth
                <span class="text-sm font-semibold text-primary dark:text-primary-fixed mr-2">Hello, {{ auth()->user()->name }}</span>
                <button class="hidden md:flex items-center px-4 py-2 text-primary dark:text-primary-fixed font-label-md text-label-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest rounded-lg transition-all scale-98 active:scale-95 duration-200" onclick="window.location.href='/profile'">
                    Profile
                </button>
                <form action="/sign-out" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2">Sign Out</button>
                </form>
                @else
                <button class="hidden md:flex items-center px-4 py-2 text-primary dark:text-primary-fixed font-label-md text-label-md hover:bg-surface-container-high dark:hover:bg-surface-container-highest rounded-lg transition-all scale-98 active:scale-95 duration-200" onclick="window.location.href='/sign-in'">
                    Sign In
                </button>
                <button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2" onclick="window.location.href='/sign-up'">Sign Up</button>
                @endauth
                <button class="md:hidden p-2 text-on-surface-variant">
                    <span class="material-symbols-outlined">menu</span>
                </button>
            </div>
</nav>
</header>
<main class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop py-lg">
<!-- Header Section -->
<section class="mb-xl">
<h1 class="font-display text-display mb-xs">Explore India</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">From the snow-capped peaks of Manali to the tranquil backwaters of Kerala, discover the magic of the subcontinent.</p>
</section>
<div class="flex flex-col md:flex-row gap-lg">
<!-- Filter Sidebar -->
<aside class="w-full md:w-64 flex-shrink-0 space-y-lg">
<div>
<h3 class="font-headline-md text-headline-md mb-md">Filters</h3>
<!-- Search Input -->
<div class="mb-lg">
<label class="font-label-md text-label-md text-on-surface-variant mb-xs block">Search Destination</label>
<div class="relative">
<input id="search-input" class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-4 py-3 focus:outline-none focus:border-primary transition-colors font-body-md" placeholder="Where to?" type="text"/>
<span class="material-symbols-outlined absolute right-3 top-3 text-outline">search</span>
</div>
</div>
<!-- Price Range -->
<div class="mb-lg">
<div class="flex justify-between items-center mb-md">
<label class="font-label-md text-label-md text-on-surface-variant block">Price Range (per night)</label>
<span id="price-value" class="text-sm font-semibold text-primary">₹25,000</span>
</div>
<input id="price-range" class="w-full h-1 bg-surface-container-highest rounded-lg appearance-none cursor-pointer accent-primary" max="25000" min="1000" step="500" value="25000" type="range"/>
<div class="flex justify-between mt-2 font-caption text-caption text-outline">
<span>₹1,000</span>
<span>₹25,000+</span>
</div>
</div>
<!-- Categories -->
<div class="mb-lg">
<label class="font-label-md text-label-md text-on-surface-variant mb-md block">Categories</label>
<div class="flex flex-wrap gap-xs" id="category-filters">
<button class="bg-primary text-on-primary px-3 py-1.5 rounded-lg font-label-md text-caption" data-category="all">All</button>
<button class="bg-surface-container-highest text-on-surface-variant px-3 py-1.5 rounded-lg font-label-md text-caption hover:bg-outline-variant transition-colors" data-category="heritage">Heritage</button>
<button class="bg-surface-container-highest text-on-surface-variant px-3 py-1.5 rounded-lg font-label-md text-caption hover:bg-outline-variant transition-colors" data-category="beach">Beach</button>
<button class="bg-surface-container-highest text-on-surface-variant px-3 py-1.5 rounded-lg font-label-md text-caption hover:bg-outline-variant transition-colors" data-category="adventure">Adventure</button>
<button class="bg-surface-container-highest text-on-surface-variant px-3 py-1.5 rounded-lg font-label-md text-caption hover:bg-outline-variant transition-colors" data-category="spiritual">Spiritual</button>
</div>
</div>
<!-- Rating Filter -->
<div>
<label class="font-label-md text-label-md text-on-surface-variant mb-md block">Min Rating</label>
<div class="space-y-2">
<label class="flex items-center gap-2 font-body-md text-on-surface-variant cursor-pointer group">
<input id="rating-45" class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary" type="checkbox"/>
<span class="group-hover:text-primary transition-colors">4.5+ ★ Stars</span>
</label>
<label class="flex items-center gap-2 font-body-md text-on-surface-variant cursor-pointer group">
<input id="rating-40" class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary" type="checkbox"/>
<span class="group-hover:text-primary transition-colors">4.0+ ★ Stars</span>
</label>
</div>
</div>
</div>
</aside>
<!-- Destination Grid -->
<div class="flex-grow">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-md">
<!-- Delhi -->
<div data-name="Delhi" data-price="5500" data-rating="4.8" data-categories="heritage" class="destination-card group bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] overflow-hidden hover:shadow-[0px_10px_30px_rgba(0,0,0,0.1)] transition-all duration-300">
<div class="relative h-64 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="A wide panoramic shot of the majestic Red Fort in Delhi under a clear, bright blue sky. The ancient sandstone architecture is bathed in warm sunlight, highlighting the intricate carvings and imposing walls. The surrounding landscape features lush green lawns, creating a vibrant contrast against the red stone. The overall mood is epic and historic, captured in a clean, modern travel photography style with high saturation." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAfZQ5wRBXBlkACwXsxqWrQFRyI20onmaFY-l8v3cuFhQQkWwtBERzN9pFXZTSxzPq2BM_iXS0v2QFD7rIqC47sBScjJCFeXoQmiLkaRj7GhFFHTVNWsTFmsi7VcEWyXqdV3455SRSczx9Unw7nUGaAofOAytjlJenBcQEUfJcxW9TS5khbWoQdc6rYpVSrjjMlJeLRyG_t0Qbf9SB4-j_m_-rgZSoMWx-KtwT1zB3W9D5EzFQx84Kk6rTpO-TWZX-Gx0Xr3yzutm-9"/>
<div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-2 py-1 rounded-lg flex items-center gap-1 shadow-sm">
<span class="material-symbols-outlined text-secondary-container scale-75" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-caption text-primary">4.8</span>
</div>
</div>
<div class="p-md">
<h3 class="font-headline-md text-headline-md text-primary mb-1">Delhi</h3>
<p class="font-body-md text-on-surface-variant mb-md h-12 line-clamp-2">The Heart of India, where history meets the buzzing pace of a modern metropolis.</p>
<div class="flex justify-between items-end">
<div>
<span class="font-caption text-caption text-outline block">Starting From</span>
<span class="font-headline-md text-headline-md text-secondary">₹5,500</span>
</div>
<button onclick="window.location.href='/delhi'" class="bg-primary text-on-primary px-4 py-2 rounded-lg font-label-md text-label-md hover:opacity-90 transition-opacity active:scale-95 duration-200">Explore</button>
</div>
</div>
</div>
<!-- Mumbai -->
<div data-name="Mumbai" data-price="6200" data-rating="4.7" data-categories="beach heritage" class="destination-card group bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] overflow-hidden hover:shadow-[0px_10px_30px_rgba(0,0,0,0.1)] transition-all duration-300">
<div class="relative h-64 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="The Gateway of India in Mumbai at sunset, with golden light reflecting off the Arabian Sea. The monumental arch stands tall as pigeons take flight in the foreground. The atmosphere is energetic yet soulful, with soft orange and purple hues in the sky. The image is crisp and editorial, emphasizing the grandeur of the architecture and the coastal breeze of the city of dreams." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAavz0GR7AkvP7pPRUqhTVxoB95nCGhxdgTLEhlFyzUYQ5KbYHPQNKr8mVOiuLq06_V9gvHiiJf67ONdsDoow8egjW9K3aSBxECpj4KJuEOYH51cGEGJ047lKL-QMtlHaNk7WDnsqCQamfinH1q3l32-9YyWFNHMidMFGrsWLsBqDgqVp1OFi6PxcgkuqIvFhAvu_5uoSRUJgaoB9nCsq6qIYH0Cp4ViR9RkRr79XhQuLsZJV3fxWy5XG4JaTK2cFH9k20gXAI3M35R"/>
<div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-2 py-1 rounded-lg flex items-center gap-1 shadow-sm">
<span class="material-symbols-outlined text-secondary-container scale-75" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-caption text-primary">4.7</span>
</div>
</div>
<div class="p-md">
<h3 class="font-headline-md text-headline-md text-primary mb-1">Mumbai</h3>
<p class="font-body-md text-on-surface-variant mb-md h-12 line-clamp-2">The Gateway to India, a vibrant blend of colonial architecture and seaside glamour.</p>
<div class="flex justify-between items-end">
<div>
<span class="font-caption text-caption text-outline block">Starting From</span>
<span class="font-headline-md text-headline-md text-secondary">₹6,200</span>
</div>
<button onclick="window.location.href='/mumbai'" class="bg-primary text-on-primary px-4 py-2 rounded-lg font-label-md text-label-md hover:opacity-90 transition-opacity active:scale-95 duration-200">Explore</button>
</div>
</div>
</div>
<!-- Varanasi -->
<div data-name="Varanasi" data-price="4800" data-rating="4.9" data-categories="spiritual heritage" class="destination-card group bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] overflow-hidden hover:shadow-[0px_10px_30px_rgba(0,0,0,0.1)] transition-all duration-300">
<div class="relative h-64 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="A spiritual scene of the Ganges river ghats in Varanasi during the blue hour. Rows of ancient stone buildings line the riverbank, illuminated by the warm glow of flickering oil lamps and temple lights. Small wooden boats drift peacefully on the water. The mood is deeply serene, mystical, and timeless, captured with a soft-focus background and high-contrast night lighting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAPkNlOf-TIzt09DD-yia_SYN-adLBOLBSJXOmoHkW7P4g0K4Wo3_Aip1epCyS2x12w2mky8aXKbNDDAZ2HyXia8hZ7PxhdLp0Z_qX08gZrb3Jb9NwdQZ1QbY7TA154jTwqHi81Z1EIFxMTVI3leIArT0KMWlGzQOLxxex-9OAJk6wRAbDB8YIgtW6vilQ4CR2o1cwVCVbVANVe2OdipJv_71kA8koq-QBh8nJl9BbcfQb_CKEvLnY62Ny1-OrlvOlIp7Uv5cCals5S"/>
<div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-2 py-1 rounded-lg flex items-center gap-1 shadow-sm">
<span class="material-symbols-outlined text-secondary-container scale-75" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-caption text-primary">4.9</span>
</div>
</div>
<div class="p-md">
<h3 class="font-headline-md text-headline-md text-primary mb-1">Varanasi</h3>
<p class="font-body-md text-on-surface-variant mb-md h-12 line-clamp-2">The Spiritual Capital, where time stands still on the banks of the sacred Ganges.</p>
<div class="flex justify-between items-end">
<div>
<span class="font-caption text-caption text-outline block">Starting From</span>
<span class="font-headline-md text-headline-md text-secondary">₹4,800</span>
</div>
<button onclick="window.location.href='/varanasi'" class="bg-primary text-on-primary px-4 py-2 rounded-lg font-label-md text-label-md hover:opacity-90 transition-opacity active:scale-95 duration-200">Explore</button>
</div>
</div>
</div>
<!-- Goa -->
<div data-name="Goa" data-price="7000" data-rating="4.6" data-categories="beach adventure" class="destination-card group bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] overflow-hidden hover:shadow-[0px_10px_30px_rgba(0,0,0,0.1)] transition-all duration-300">
<div class="relative h-64 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="A pristine, sun-drenched beach in Goa with swaying palm trees and white sand. The turquoise waters of the Arabian Sea gently lap the shore under a bright, cloudless sky. A few colorful beach shacks are visible in the distance. The overall aesthetic is tropical, bright, and relaxing, with a high-brightness light-mode feel that evokes a sense of pure vacation bliss." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDzI-K_44CTcwlUa8jwSz7xLkCeO6vt9zkFofx8w2UorcW5G1Umi9LS5jZjpwzn5xdOlOF8sJiba-E8F6QBQczuxObxUqPaoyInLSfxSCyoK7kc57ytHY9Xw0ywElK23A0Yl6ShQsj5qizasTChQlYUfTmHMjsBsKB3Lclet4WQZtZ787wg1lzG542HRUKd7-G8lo-mPeOzO30cydFwB3U9pdX9rxJ6lMH7IKKG63HUgdRcoNshi3b-Ccc8RUDoWuRyPSDiCmRpRucV"/>
<div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-2 py-1 rounded-lg flex items-center gap-1 shadow-sm">
<span class="material-symbols-outlined text-secondary-container scale-75" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-caption text-primary">4.6</span>
</div>
</div>
<div class="p-md">
<h3 class="font-headline-md text-headline-md text-primary mb-1">Goa</h3>
<p class="font-body-md text-on-surface-variant mb-md h-12 line-clamp-2">The Sunshine State, offering golden beaches, vibrant nightlife, and Portuguese soul.</p>
<div class="flex justify-between items-end">
<div>
<span class="font-caption text-caption text-outline block">Starting From</span>
<span class="font-headline-md text-headline-md text-secondary">₹7,000</span>
</div>
<button onclick="window.location.href='/goa'" class="bg-primary text-on-primary px-4 py-2 rounded-lg font-label-md text-label-md hover:opacity-90 transition-opacity active:scale-95 duration-200">Explore</button>
</div>
</div>
</div>
<!-- Jaipur -->
<div data-name="Jaipur" data-price="5200" data-rating="4.8" data-categories="heritage" class="destination-card group bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] overflow-hidden hover:shadow-[0px_10px_30px_rgba(0,0,0,0.1)] transition-all duration-300">
<div class="relative h-64 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="The Hawa Mahal, 'Palace of Winds', in Jaipur featuring its signature pink sandstone and intricate honeycomb windows. The lighting is mid-afternoon, casting soft shadows that emphasize the texture of the facade. The image is clean and geometric, following a minimalist travel aesthetic with a focused palette of terracottas and sky blues. The mood is regal and culturally rich." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBuhLeHcUXwoefuxrnUPgSBL9ME-wNLyMmi9o8Dn-M9kjJp26MLKwG_O6ZxrtX9pHwCiBNMK_Cx0MMmxNBCxt18ut4i-hd5c9MyOEAm6MGB_ItH5BBjX3m5TdGFoKBDYlgj7w5gosJQMzf4zOh38CPn7j3TpuIeqXTkowAo0f0tRQq3-zGJRUs0VfsYYq_82V5VV4Z2uLhEQptWuB-BY2Kr4vJ6cYf8WvqafTVgv8FrmcTvmoW6HbiFco0vhBz1tMMYTkKayPyPVsKH"/>
<div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-2 py-1 rounded-lg flex items-center gap-1 shadow-sm">
<span class="material-symbols-outlined text-secondary-container scale-75" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-caption text-primary">4.8</span>
</div>
</div>
<div class="p-md">
<h3 class="font-headline-md text-headline-md text-primary mb-1">Jaipur</h3>
<p class="font-body-md text-on-surface-variant mb-md h-12 line-clamp-2">The Pink City, a royal legacy of magnificent forts and ornate palaces.</p>
<div class="flex justify-between items-end">
<div>
<span class="font-caption text-caption text-outline block">Starting From</span>
<span class="font-headline-md text-headline-md text-secondary">₹5,200</span>
</div>
<button onclick="window.location.href='/jaipur'" class="bg-primary text-on-primary px-4 py-2 rounded-lg font-label-md text-label-md hover:opacity-90 transition-opacity active:scale-95 duration-200">Explore</button>
</div>
</div>
</div>
<!-- Manali -->
<div data-name="Manali" data-price="4500" data-rating="4.7" data-categories="adventure" class="destination-card group bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] overflow-hidden hover:shadow-[0px_10px_30px_rgba(0,0,0,0.1)] transition-all duration-300">
<div class="relative h-64 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="The majestic snow-capped peaks of the Himalayas surrounding the lush Beas River valley in Manali. The morning mist clings to the pine-covered slopes, and the air looks crisp and fresh. The color palette is dominated by deep greens and brilliant whites under a soft, overcast sky. The mood is adventurous and serene, captured in a high-resolution, breath-taking landscape photography style." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBgWDoyvdBuv_8CoUUisFSVIoaVuZRK7u-45vDWptrfv3_aMQnv2qfFDIUax_XPHcZdS68dIEJBrwPotxzl7cKH8OylatOkHS09YiDaVg0gJ3Gq-AHCwZ6L-xlJylMlQINznVCG--fRiKmhPQVqVd5ghQAyosmjDVQ5LfE1t-VBNKvit7a8ZfM0yU4Ou9t2izIW03xYgLqwyjW0sslHJdO2E5DvDtBkAFMP-V5gywZTvhx9HzCRlP4VAwj6xuoCTdtgV69sHZ-Lhkoi"/>
<div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-2 py-1 rounded-lg flex items-center gap-1 shadow-sm">
<span class="material-symbols-outlined text-secondary-container scale-75" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-caption text-primary">4.7</span>
</div>
</div>
<div class="p-md">
<h3 class="font-headline-md text-headline-md text-primary mb-1">Manali</h3>
<p class="font-body-md text-on-surface-variant mb-md h-12 line-clamp-2">The High-Altitude Haven, a gateway for adventure and Himalayan serenity.</p>
<div class="flex justify-between items-end">
<div>
<span class="font-caption text-caption text-outline block">Starting From</span>
<span class="font-headline-md text-headline-md text-secondary">₹4,500</span>
</div>
<button onclick="window.location.href='/manali'" class="bg-primary text-on-primary px-4 py-2 rounded-lg font-label-md text-label-md hover:opacity-90 transition-opacity active:scale-95 duration-200">Explore</button>
</div>
</div>
</div>
<!-- Kerala -->
<div data-name="Kerala" data-price="6800" data-rating="4.9" data-categories="adventure beach" class="destination-card group bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] overflow-hidden hover:shadow-[0px_10px_30px_rgba(0,0,0,0.1)] transition-all duration-300">
<div class="relative h-64 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="A traditional houseboat gliding slowly through the lush, palm-fringed backwaters of Alleppey, Kerala. The water is calm and mirrors the emerald green foliage on the banks. The sunlight filters through the leaves, creating a dappled, dreamy effect. The overall mood is peaceful and idyllic, emphasizing a slow-travel lifestyle with vibrant saturations and high-key brightness." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAIrbUAAS8BMmFPOmhrhiNo0dCxWSom7HyBXVbFYhW6N6x_-mpmoloqctpnbRpe9AxJ-8gG6S89RQtTYgLyHjyyja-6H3mRfdaXe0WwvCOKNHVeZBSQ0awAQED8De3HC6sL8WJWPeEFG50x8b0qEXmjNHLFSuACrt0qa_ImDLv4JR54ui2lfw0DY8XyR25L50B4cxRfXh79EdZaB0xJMrpd1NIUPfgIJpXKe66_xQsuoVYGJY0vErpZUuWOT8_8O_B1dfeIxfMKhAGA"/>
<div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-2 py-1 rounded-lg flex items-center gap-1 shadow-sm">
<span class="material-symbols-outlined text-secondary-container scale-75" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-caption text-primary">4.9</span>
</div>
</div>
<div class="p-md">
<h3 class="font-headline-md text-headline-md text-primary mb-1">Kerala</h3>
<p class="font-body-md text-on-surface-variant mb-md h-12 line-clamp-2">God's Own Country, defined by tranquil backwaters and lush emerald landscapes.</p>
<div class="flex justify-between items-end">
<div>
<span class="font-caption text-caption text-outline block">Starting From</span>
<span class="font-headline-md text-headline-md text-secondary">₹6,800</span>
</div>
<button onclick="window.location.href='/kerala'" class="bg-primary text-on-primary px-4 py-2 rounded-lg font-label-md text-label-md hover:opacity-90 transition-opacity active:scale-95 duration-200">Explore</button>
</div>
</div>
</div>
<div id="no-results" class="col-span-full py-12 text-center hidden">
    <span class="material-symbols-outlined text-outline text-6xl mb-4">search_off</span>
    <p class="font-headline-md text-primary mb-2">No destinations match your filters</p>
    <p class="font-body-md text-on-surface-variant">Try resetting your filters or adjusting your search term.</p>
</div>
</div>
</div>
</div>
</main>
<!-- Footer -->
<footer class="bg-surface-container-lowest dark:bg-inverse-surface border-t border-outline-variant dark:border-outline py-xl mt-xl">
<div class="max-w-7xl mx-auto px-margin-desktop grid grid-cols-1 md:grid-cols-4 gap-md">
<div>
<a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><div class="font-display text-headline-md font-bold text-primary dark:text-primary-fixed mb-md">letsgo.com</div></a></a></a></a>
<p class="font-body-md text-on-surface-variant dark:text-outline">Defining modern travel experiences across the Indian subcontinent since 2024.</p>
</div>
<div>
<h4 class="font-label-md text-label-md text-primary dark:text-primary-fixed mb-md">Company</h4>
<ul class="space-y-2">
<li><a class="font-body-md text-on-surface-variant dark:text-outline hover:text-secondary dark:hover:text-secondary-fixed-dim underline transition-all opacity-80 hover:opacity-100" href="/about-us">About Us</a></li>
<li><a class="font-body-md text-on-surface-variant dark:text-outline hover:text-secondary dark:hover:text-secondary-fixed-dim underline transition-all opacity-80 hover:opacity-100" href="/careers">Careers</a></li>
<li><a class="font-body-md text-on-surface-variant dark:text-outline hover:text-secondary dark:hover:text-secondary-fixed-dim underline transition-all opacity-80 hover:opacity-100" href="/developer">Support</a></li>
</ul>
</div>
<div>
<h4 class="font-label-md text-label-md text-primary dark:text-primary-fixed mb-md">Legal</h4>
<ul class="space-y-2">
<li><a class="font-body-md text-on-surface-variant dark:text-outline hover:text-secondary dark:hover:text-secondary-fixed-dim underline transition-all opacity-80 hover:opacity-100" href="/developer">Privacy Policy</a></li>
<li><a class="font-body-md text-on-surface-variant dark:text-outline hover:text-secondary dark:hover:text-secondary-fixed-dim underline transition-all opacity-80 hover:opacity-100" href="#">Terms of Service</a></li>
</ul>
</div>
<div>
<h4 class="font-label-md text-label-md text-primary dark:text-primary-fixed mb-md">Stay Updated</h4>
<p class="font-body-md text-on-surface-variant dark:text-outline mb-4">Join our newsletter for exclusive travel deals.</p>
<div class="flex">
<input class="bg-surface border border-outline-variant rounded-l-lg px-3 py-2 w-full focus:outline-none font-body-md" placeholder="Email address" type="email"/>
<button class="bg-primary text-on-primary px-4 py-2 rounded-r-lg font-label-md text-label-md">Join</button>
</div>
</div>
</div>
<div class="max-w-7xl mx-auto px-margin-desktop mt-xl pt-md border-t border-outline-variant/30 text-center">
<p class="font-caption text-caption text-on-surface-variant dark:text-outline">© 2026 letsgo.com. All rights reserved.</p>
</div>
</footer>
<script>
        // Micro-interactions and effects
        document.querySelectorAll('.group').forEach(card => {
            card.addEventListener('mouseenter', () => {
                // Subtle lift or secondary effects can be added here
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search-input');
            const priceRange = document.getElementById('price-range');
            const priceValue = document.getElementById('price-value');
            const categoryButtons = document.querySelectorAll('#category-filters button');
            const rating45 = document.getElementById('rating-45');
            const rating40 = document.getElementById('rating-40');
            const cards = document.querySelectorAll('.destination-card');
            const noResults = document.getElementById('no-results');

            let currentCategory = 'all';

            function updateFilters() {
                const query = searchInput.value.toLowerCase().trim();
                const maxPrice = parseInt(priceRange.value, 10);
                priceValue.textContent = '₹' + maxPrice.toLocaleString();

                let showCount = 0;

                cards.forEach(card => {
                    const name = card.getAttribute('data-name').toLowerCase();
                    const price = parseInt(card.getAttribute('data-price'), 10);
                    const rating = parseFloat(card.getAttribute('data-rating'));
                    const categories = card.getAttribute('data-categories').split(' ');

                    // Match query
                    const matchesQuery = name.includes(query);

                    // Match price
                    const matchesPrice = price <= maxPrice;

                    // Match category
                    const matchesCategory = (currentCategory === 'all' || categories.includes(currentCategory));

                    // Match rating
                    let matchesRating = true;
                    if (rating45.checked && rating < 4.5) {
                        matchesRating = false;
                    }
                    if (rating40.checked && rating < 4.0) {
                        matchesRating = false;
                    }

                    if (matchesQuery && matchesPrice && matchesCategory && matchesRating) {
                        card.style.display = '';
                        showCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                if (showCount === 0) {
                    noResults.classList.remove('hidden');
                } else {
                    noResults.classList.add('hidden');
                }
            }

            // Event listeners
            searchInput.addEventListener('input', updateFilters);
            priceRange.addEventListener('input', updateFilters);

            categoryButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Remove active classes from all buttons
                    categoryButtons.forEach(b => {
                        b.classList.remove('bg-primary', 'text-on-primary');
                        b.classList.add('bg-surface-container-highest', 'text-on-surface-variant');
                    });
                    // Add active classes to clicked button
                    this.classList.remove('bg-surface-container-highest', 'text-on-surface-variant');
                    this.classList.add('bg-primary', 'text-on-primary');

                    currentCategory = this.getAttribute('data-category');
                    updateFilters();
                });
            });

            rating45.addEventListener('change', function() {
                if (this.checked) rating40.checked = false; // uncheck 4.0+ if 4.5+ is checked
                updateFilters();
            });

            rating40.addEventListener('change', function() {
                if (this.checked) rating45.checked = false; // uncheck 4.5+ if 4.0+ is checked
                updateFilters();
            });

            // Run initial filter
            updateFilters();
        });
    </script>
</body></html>