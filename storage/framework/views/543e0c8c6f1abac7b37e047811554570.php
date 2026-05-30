<!DOCTYPE html>

<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Goa - The Sunshine State | letsgo.com</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&amp;family=Inter:wght@400;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-variant": "#e5e2e1",
                        "surface": "#fcf9f8",
                        "on-secondary-fixed": "#2e1500",
                        "error": "#ba1a1a",
                        "on-secondary-container": "#683700",
                        "on-primary-fixed-variant": "#1f477b",
                        "secondary-fixed": "#ffdcc2",
                        "primary-fixed": "#d5e3ff",
                        "tertiary-fixed-dim": "#ffb690",
                        "on-tertiary-fixed-variant": "#723610",
                        "on-surface": "#1c1b1b",
                        "surface-bright": "#fcf9f8",
                        "surface-container-low": "#f6f3f2",
                        "on-tertiary": "#ffffff",
                        "on-primary-fixed": "#001b3c",
                        "primary": "#001e40",
                        "tertiary-container": "#592300",
                        "secondary-container": "#fe9832",
                        "background": "#fcf9f8",
                        "surface-tint": "#3a5f94",
                        "on-error-container": "#93000a",
                        "primary-container": "#003366",
                        "on-primary-container": "#799dd6",
                        "secondary": "#8f4e00",
                        "on-tertiary-fixed": "#341100",
                        "surface-dim": "#dcd9d9",
                        "surface-container-high": "#eae7e7",
                        "tertiary": "#381300",
                        "on-secondary": "#ffffff",
                        "on-error": "#ffffff",
                        "error-container": "#ffdad6",
                        "on-secondary-fixed-variant": "#6d3a00",
                        "inverse-on-surface": "#f3f0ef",
                        "primary-fixed-dim": "#a7c8ff",
                        "on-surface-variant": "#43474f",
                        "on-primary": "#ffffff",
                        "outline-variant": "#c3c6d1",
                        "on-tertiary-container": "#d8885c",
                        "surface-container": "#f0eded",
                        "on-background": "#1c1b1b",
                        "inverse-primary": "#a7c8ff",
                        "outline": "#737780",
                        "secondary-fixed-dim": "#ffb77a",
                        "surface-container-highest": "#e5e2e1",
                        "inverse-surface": "#313030",
                        "tertiary-fixed": "#ffdbca",
                        "surface-container-lowest": "#ffffff"
                    },
                    "spacing": {
                        "margin-desktop": "64px",
                        "lg": "48px",
                        "base": "8px",
                        "margin-mobile": "16px",
                        "xl": "80px",
                        "md": "24px",
                        "xs": "4px",
                        "gutter": "24px",
                        "sm": "12px"
                    },
                    "fontFamily": {
                        "headline-lg": ["Montserrat"],
                        "body-md": ["Inter"],
                        "display": ["Montserrat"],
                        "headline-md": ["Montserrat"],
                        "label-md": ["Inter"]
                    },
                    "fontSize": {
                        "headline-lg": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "display": ["48px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                        "label-md": ["14px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}]
                    }
                }
            }
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .scrim-gradient {
            background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0) 100%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="bg-background text-on-surface font-body-md">
<!-- TopNavBar -->
<nav class="w-full top-0 sticky z-50 bg-surface shadow-[0px_4px_20px_rgba(0,0,0,0.05)]">
<div class="flex justify-between items-center h-20 px-margin-desktop max-w-full mx-auto">
<a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><div class="font-headline-md text-headline-md font-bold text-primary">letsgo.com</div></a></a></a></a>
<div class="hidden md:flex items-center gap-lg">
<a class="text-primary border-b-2 border-primary pb-1 font-label-md" href="/all-destinations" href="/all-destinations">Destinations</a>
<a class="text-on-surface-variant hover:text-primary transition-colors font-label-md" href="/stays">Stays</a>
<a class="text-on-surface-variant hover:text-primary transition-colors font-label-md" href="/packages">Packages</a>
</div>
            <div class="flex items-center gap-md">
                <button class="text-on-surface-variant hover:text-primary font-label-md px-md py-sm transition-all">Support</button>
                <?php if(auth()->guard()->check()): ?>
                <span class="text-sm font-semibold text-primary mr-2">Hello, <?php echo e(auth()->user()->name); ?></span>
                <button class="hidden md:block font-label-md text-label-md text-primary hover:opacity-80 transition-opacity" onclick="window.location.href='/profile'">Profile</button>
                <form action="/sign-out" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2">Sign Out</button>
                </form>
                <?php else: ?>
                <button class="bg-primary text-on-primary px-lg py-sm rounded-lg font-label-md shadow-sm cursor-pointer active:scale-95 transition-transform" onclick="window.location.href='/sign-in'">Sign In</button>
                <button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2" onclick="window.location.href='/sign-up'">Sign Up</button>
                <?php endif; ?>
                <button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2" onclick="window.location.href='/checkout'">Book Now</button>
            </div>
</div>
</nav>
<!-- Hero Section -->
<header class="relative h-[870px] w-full overflow-hidden">
<img class="absolute inset-0 w-full h-full object-cover" data-alt="A wide cinematic shot of Palolem Beach in Goa during the golden hour. The golden sand stretches along the turquoise Arabian Sea, with iconic colorful wooden shacks and leaning palm trees. The sky is a soft gradient of orange and warm yellow, casting a serene and inviting glow over the entire landscape. The visual style is premium and editorial with high saturation and bright light-mode vibes." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDAb4AkDlCquLNyRN7ls1IEfOk-UeHKll3P9k_UccwzG018Zd0-myWhdMi6hzIJwIEP8rWy88jdqAMh9XIIcrtdXB28XVaPF6IAOyzOZSOVSTcHf41MkXUx7zU-y1M9L_duvitfJwtzabScxlqrB4NhiYhDoZA6PmUZkid0274sDdljwyOU5Z26WE5PDymNhPgI4bWcwJk6JITm3PzlZ3MPYhdXRkov3aQcaFbtURItxocPU9mB1JwRg2EVv3Zd5Woy7Bze6VhPyzwC"/>
<div class="absolute inset-0 bg-black/20"></div>
<div class="relative h-full flex flex-col justify-end px-margin-desktop pb-xl max-w-full mx-auto">
<span class="text-white font-label-md uppercase tracking-widest mb-base">Featured Destination</span>
<h1 class="text-white font-display text-display mb-md max-w-3xl">Goa: The Sunshine State</h1>
<div class="flex gap-md">
<button class="bg-[#fe9832] text-white px-lg py-md rounded-lg font-label-md shadow-lg flex items-center gap-sm hover:brightness-110 transition-all" onclick="window.location.href='/checkout'">
                    Book Now <span class="material-symbols-outlined">arrow_forward</span>
</button>
</div>
</div>
</header>
<main class="max-w-full mx-auto px-margin-desktop py-xl">
<!-- Overview & Bento Grid Intro -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center mb-xl">
<div class="lg:col-span-5">
<h2 class="font-headline-lg text-headline-lg text-primary mb-md">Vibrant Spirit, Timeless Heritage</h2>
<p class="text-body-lg text-on-surface-variant mb-lg leading-relaxed">
                    Goa is more than just a destination; it's a state of mind. From the golden sands of Palolem to the intricate Portuguese-influenced architecture of Old Goa, every corner tells a story of cultural fusion and tropical bliss.
                </p>
<div class="flex gap-lg border-t border-outline-variant pt-lg">
<div>
<span class="block font-headline-md text-secondary">22°C</span>
<span class="text-caption text-on-surface-variant">Avg Temp</span>
</div>
<div>
<span class="block font-headline-md text-secondary">30+</span>
<span class="text-caption text-on-surface-variant">Beaches</span>
</div>
<div>
<span class="block font-headline-md text-secondary">UNESCO</span>
<span class="text-caption text-on-surface-variant">Sites</span>
</div>
</div>
</div>
<div class="lg:col-span-7 grid grid-cols-2 gap-md">
<div class="rounded-xl overflow-hidden shadow-[0px_4px_20px_rgba(0,0,0,0.05)] h-64 relative group">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="A close-up of Portuguese-influenced colonial architecture in Fontainhas, the Latin Quarter of Goa. Vibrant yellow and blue houses with white trim and terracotta roofs are bathed in bright, clear morning sunlight. The mood is nostalgic and colorful, showcasing the cultural heritage and Mediterranean feel of the region." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAdNoukXY1kIXkTt0MbBNw1_nEbw5y-cNzBeINEMhnaLwv4HQgRtfoNmZ5F9ZIQVyFLdWY_7AJTQjaozutQQ7VE4QHzZZTgCJeVSyaGRX7XeoXQlhm_rY5DRYV0FGxGFMs-RSnepTrJQAyKEIFU0R3IuEzuGXwVzWa9NuLGZyriXNFO8EPf3MY-kgZ6OTg-yiyM5G_MO_jonmZXnGGLsdyRZLVQevC81xQofxxJ_SndpKd9mEEbbVJ5bb2ZgNHMNMirYnWeSIG85SG5"/>
</div>
<div class="rounded-xl overflow-hidden shadow-[0px_4px_20px_rgba(0,0,0,0.05)] h-64 mt-lg relative group">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="A bird's eye view of a lush palm tree grove in Goa during mid-day. The deep green fronds create a dense tropical canopy under a bright blue sky. The lighting is direct and intense, highlighting the vibrant textures of the leaves and the rich natural beauty of the Konkan coast." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCfLBK3ZqsqKy4azVoDS4LnyXWNsppjsVkUDQuYvrxojP22biMBeVfweJQxEMQLJ8E2RfLtHL_jnADbtqz8hk6VBuHUco08yTR6N9J7e65O1FWyCDU7kRIuiE3UJ-KfH6KsazHAXw_ZujDQ5boGsRo1QK7Oq2i1JkruxnkWkNeRMe0Xa-WqtgwSMiyPKUd3YA7j1r87yxnEfMg03cjNzYoaSCR83wIVr3Ie-chOQGVxDJWyV9RfTKvmW5l4gajIpPs2NwiXPMG_W3RZ"/>
</div>
</div>
</section>
<!-- Must-See Sites (Asymmetric Cards) -->
<section class="mb-xl">
<div class="flex justify-between items-end mb-lg">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary">Must-See Sites</h2>
<p class="text-on-surface-variant">Handpicked wonders of the Konkan coast</p>
</div>
<button class="text-primary font-label-md flex items-center gap-xs hover:underline transition-all">
                    View Map <span class="material-symbols-outlined">map</span>
</button>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- Site 1 -->
<div class="group cursor-pointer">
<div class="relative rounded-xl overflow-hidden aspect-[4/5] mb-md shadow-[0px_4px_20px_rgba(0,0,0,0.05)]">
<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" data-alt="The majestic Dudhsagar Falls in Goa cascading down four tiers amidst a dense green jungle. The white misty water creates a powerful contrast against the dark rugged rocks and lush tropical vegetation. The lighting is soft and diffused through the forest canopy, creating a serene and magical natural wonder." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAu0AA8IPYKL0l-fnZLVQM8htN4IE6Wfyu59einwq-lpNI7mvDsHKPJWneVtGanEde8yONfLN_tZltYKVkPw-l1MKiFZjhcPJKpAj3S4QngjnJId1wuBjmjoGyaRHWPMClNpHS-jghZRrEtEB1igY3JSDi-7m9LxY3Fwx86q-J_kCDeey3icJoYb6I22TzGHJauX5lmhihigt-wJEfTktn1fGf6FhAFkjnI5KrrdIfQsIyL84XNV2ySttoaGVoWJo56_uDRBeDi3G2K"/>
<div class="absolute top-4 left-4 bg-white/90 backdrop-blur-md px-sm py-xs rounded-full">
<span class="text-caption font-semibold text-primary">Natural Wonder</span>
</div>
</div>
<h3 class="font-headline-md text-primary">Dudhsagar Falls</h3>
<p class="text-caption text-on-surface-variant mt-xs">A four-tiered waterfall majesty deep in the Mollem National Park.</p>
</div>
<!-- Site 2 -->
<div class="group cursor-pointer">
<div class="relative rounded-xl overflow-hidden aspect-[4/5] mb-md shadow-[0px_4px_20px_rgba(0,0,0,0.05)]">
<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" data-alt="The historic Basilica of Bom Jesus in Old Goa, a UNESCO World Heritage site. The brick-red facade and baroque architecture are captured in the late afternoon sun, which highlights the intricate carvings and grand entrance. The mood is solemn and prestigious, reflecting centuries of spiritual and colonial history." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCbjCyH-_oEGj2si2enGxXtp6rD0UUB62Nhf6FO3PNZkNUCOeAsZp1SBa_dGbmVG_aFsNKxlLXgxx0qEab0yx7_hs68iJojBB2Izb8e1TZFdz280ikbRkGd1-pJxUDwVebhTvPjLFyFQWiJknPpMmQW4x36eWV85i4_omAg37aewNvpQFF4JdWX3HzCk3zPMOJXmZjhYkFvLk7yK2gLFF2GnDVhTy4UH5_9D_XB2gRHieEbdaBQbmfW8UF2Fjwa3DDptO2twwoeCI_B"/>
<div class="absolute top-4 left-4 bg-white/90 backdrop-blur-md px-sm py-xs rounded-full">
<span class="text-caption font-semibold text-primary">UNESCO Heritage</span>
</div>
</div>
<h3 class="font-headline-md text-primary">Basilica of Bom Jesus</h3>
<p class="text-caption text-on-surface-variant mt-xs">Exemplary baroque architecture housing the remains of St. Francis Xavier.</p>
</div>
<!-- Site 3 -->
<div class="group cursor-pointer">
<div class="relative rounded-xl overflow-hidden aspect-[4/5] mb-md shadow-[0px_4px_20px_rgba(0,0,0,0.05)]">
<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" data-alt="A lively beach scene in North Goa during twilight. Neon lights from beach shacks illuminate the shore as people enjoy the vibrant nightlife. The Arabian sea is calm in the background under a starry purple sky. The visual style is energetic, modern, and captures the famous party atmosphere of the region." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA43v0s39tXTobOzLpv68k5kQoHyf1fZ0-nQThHNqV2-bTHjOG1X0M2GMqLkaVmJvUyPQA3mOjQXItTZCvxZ-CkFecvUNQ-kcsO1rH1EQnz9cM-kxYeXXEKiMDTxOMfQfe8ybIh1V161UwGiBHOngyjfOBXXWiIOYbwsFpqckIdhpGP_jMJNRqU0V8Bnt3B3dTdcOxiYeau49qLaeO-2qkQ4bziCe92WqWipGvCbT3jG18jSaxapMZqana24KtG1fIlEwjWRICCCphD"/>
<div class="absolute top-4 left-4 bg-white/90 backdrop-blur-md px-sm py-xs rounded-full">
<span class="text-caption font-semibold text-primary">Party Vibe</span>
</div>
</div>
<h3 class="font-headline-md text-primary">North Goa Beaches</h3>
<p class="text-caption text-on-surface-variant mt-xs">From Anjuna to Baga, experience the high-energy pulse of Goa’s shores.</p>
</div>
</div>
</section>
<!-- Activities Section (Glassmorphism & Interactive) -->
<section class="bg-surface-container-low rounded-3xl p-xl mb-xl">
<h2 class="font-headline-lg text-headline-lg text-primary text-center mb-xl">Experiences Beyond the Shore</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
<div class="glass-card p-lg rounded-xl flex flex-col items-center text-center hover:translate-y-[-8px] transition-all duration-300">
<div class="w-16 h-16 rounded-full bg-primary-fixed flex items-center justify-center mb-md">
<span class="material-symbols-outlined text-primary text-3xl">scuba_diving</span>
</div>
<h4 class="font-headline-md text-primary mb-sm">Scuba Diving</h4>
<p class="text-body-md text-on-surface-variant">Explore the hidden reefs and diverse marine life of the Arabian Sea.</p>
</div>
<div class="glass-card p-lg rounded-xl flex flex-col items-center text-center hover:translate-y-[-8px] transition-all duration-300">
<div class="w-16 h-16 rounded-full bg-secondary-fixed flex items-center justify-center mb-md">
<span class="material-symbols-outlined text-secondary text-3xl">psychology</span>
</div>
<h4 class="font-headline-md text-primary mb-sm">Cashew Plantations</h4>
<p class="text-body-md text-on-surface-variant">Discover the art of feni-making in lush, centuries-old family estates.</p>
</div>
<div class="glass-card p-lg rounded-xl flex flex-col items-center text-center hover:translate-y-[-8px] transition-all duration-300">
<div class="w-16 h-16 rounded-full bg-tertiary-fixed flex items-center justify-center mb-md">
<span class="material-symbols-outlined text-tertiary text-3xl">shopping_basket</span>
</div>
<h4 class="font-headline-md text-primary mb-sm">Night Markets</h4>
<p class="text-body-md text-on-surface-variant">Shop for artisanal crafts and global street food under the moonlight.</p>
</div>
</div>
</section>
<!-- Hotel Recommendations -->
<section class="mb-xl">
<div class="flex justify-between items-center mb-lg">
<h2 class="font-headline-lg text-headline-lg text-primary">Where to Stay</h2>
<div class="flex gap-sm">
<div class="px-md py-xs bg-surface shadow-sm rounded-full border border-outline-variant text-caption flex items-center gap-xs cursor-pointer hover:bg-surface-container-low transition-all">
                        Filters <span class="material-symbols-outlined text-[16px]">tune</span>
</div>
</div>
</div>
<div class="flex flex-col md:flex-row gap-gutter">
<!-- Hotel 1 -->
<div class="flex-1 bg-surface border border-outline-variant rounded-xl overflow-hidden group shadow-[0px_4px_20px_rgba(0,0,0,0.05)]">
<div class="relative h-64">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="A luxury beachfront villa in Goa with a private infinity pool overlooking the sea. The architecture is modern with clean lines and natural stone accents. White lounge chairs sit on a pristine deck shaded by coconut palms. The lighting is bright and airy, evoking an ultra-premium and secluded holiday experience." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBo7SDlSijjah-AugrHDmwcRfXNSptAzfmw8eO2jkZL1L9UJcgRbCDjXwLwcLcYHYRxupjYFjJTgMHSMX5a6hUhUaSYrU2_o7H1rvAriAUZ51zplYtHoS3taadFrhJG0-wmvyskz7uOoVCooX8luv4aXbyzSyUcJwJcAspmrrQwElQ-Iln6xHgpObNmo4jUDQwxwFOYyQRXzFHZLAGzW5ub-bAusR86EenvvUUXXVGNWZEbTiBYe9xXYRg96EltB62Jiy3oRKdi-yt9"/>
<div class="absolute bottom-4 left-4 bg-primary text-white text-caption px-sm py-xs rounded">Featured Luxury</div>
</div>
<div class="p-lg">
<div class="flex justify-between items-start mb-sm">
<h4 class="font-headline-md text-primary">Palolem Blue Villa</h4>
<span class="text-secondary font-bold">₹24,000/night</span>
</div>
<p class="text-caption text-on-surface-variant mb-md">Beachfront sanctuary with private infinity pools and dedicated butler service.</p>
<div class="flex items-center gap-md text-caption text-on-surface-variant">
<span class="flex items-center gap-xs"><span class="material-symbols-outlined text-[16px]">pool</span> Infinity Pool</span>
<span class="flex items-center gap-xs"><span class="material-symbols-outlined text-[16px]">restaurant</span> Private Chef</span>
</div>
</div>
</div>
<!-- Hotel 2 -->
<div class="flex-1 bg-surface border border-outline-variant rounded-xl overflow-hidden group shadow-[0px_4px_20px_rgba(0,0,0,0.05)]">
<div class="relative h-64">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="A colonial-style boutique hotel courtyard in Old Goa. The white-washed walls feature arched doorways and intricate wooden balconies. Central to the courtyard is a fountain surrounded by lush ferns and tropical flowers. The mood is serene, boutique, and historically rich, with soft dappled sunlight filtering through the trees." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBAjUKaT8G-ZzZpUea7u419UG0RvquyyYUm1jcseoXMmuc9ax5sme9XWtzcIqBHZnbtOUFa0ItJ5P5yUg5sTgXMZr2nv--rNLLYQKx60sfAOqjTDKZQ3wU48g4LaImCC_jjE_xmvZoQg01V4yTgreBVjtNFK8vriqFBMr8s1Dzqj4og5YzbUDYzOh97Zmq1Tt0y7h1oitj4hNK7-VguLRsO9JfpsvBQP5ichJcWp6MosCrnL6gfVfZCbSMdiPiQAazVBgmHr3WpoZYQ"/>
<div class="absolute bottom-4 left-4 bg-tertiary-container text-white text-caption px-sm py-xs rounded">Boutique Heritage</div>
</div>
<div class="p-lg">
<div class="flex justify-between items-start mb-sm">
<h4 class="font-headline-md text-primary">Casa de Heritage</h4>
<span class="text-secondary font-bold">₹12,500/night</span>
</div>
<p class="text-caption text-on-surface-variant mb-md">Charming Portuguese-style manor restored with modern luxury and historic elegance.</p>
<div class="flex items-center gap-md text-caption text-on-surface-variant">
<span class="flex items-center gap-xs"><span class="material-symbols-outlined text-[16px]">history</span> Heritage Site</span>
<span class="flex items-center gap-xs"><span class="material-symbols-outlined text-[16px]">spa</span> Spa Center</span>
</div>
</div>
</div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="w-full mt-xl bg-surface-container py-xl px-margin-desktop">
<div class="grid grid-cols-1 md:grid-cols-4 gap-gutter w-full">
<div class="col-span-1">
<a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><div class="font-headline-md text-headline-md font-bold text-primary mb-md">letsgo.com</div></a></a></a></a>
<p class="text-on-surface-variant text-body-md mb-md">© 2024 letsgo.com. Exploring the heart of India.</p>
</div>
<div>
<h5 class="font-label-md text-primary mb-md uppercase">Company</h5>
<ul class="space-y-sm">
<li><a class="text-on-surface-variant hover:text-primary transition-all hover:underline" href="/about-us">About Us</a></li>
<li><a class="text-on-surface-variant hover:text-primary transition-all hover:underline" href="/careers">Careers</a></li>
<li><a class="text-on-surface-variant hover:text-primary transition-all hover:underline" href="/blog">Blog</a></li>
</ul>
</div>
<div>
<h5 class="font-label-md text-primary mb-md uppercase">Legal</h5>
<ul class="space-y-sm">
<li><a class="text-on-surface-variant hover:text-primary transition-all hover:underline" href="/developer">Privacy Policy</a></li>
<li><a class="text-on-surface-variant hover:text-primary transition-all hover:underline" href="#">Terms of Service</a></li>
</ul>
</div>
<div>
<h5 class="font-label-md text-primary mb-md uppercase">Support</h5>
<ul class="space-y-sm">
<li><a class="text-on-surface-variant hover:text-primary transition-all hover:underline" href="/developer">Help Center</a></li>
<li><a class="text-on-surface-variant hover:text-primary transition-all hover:underline" href="/developer">Contact Support</a></li>
</ul>
</div>
</div>
</footer>
<!-- FAB for booking context -->
<button class="fixed bottom-margin-mobile right-margin-mobile md:bottom-margin-desktop md:right-margin-desktop bg-[#fe9832] text-white p-lg rounded-full shadow-2xl flex items-center gap-sm hover:scale-110 active:scale-95 transition-all z-40 group">
<span class="material-symbols-outlined">event_available</span>
<span class="hidden group-hover:inline-block font-label-md">Check Availability</span>
</button>
<script>
        // Simple parallax effect for hero
        window.addEventListener('scroll', function() {
            const scroll = window.pageYOffset;
            const heroImg = document.querySelector('header img');
            if(heroImg) {
                heroImg.style.transform = `translateY(${scroll * 0.4}px)`;
            }
        });

        // Intersection observer for fade-in animations
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    entry.target.classList.remove('opacity-0', 'translate-y-10');
                }
            });
        }, observerOptions);

        document.querySelectorAll('section').forEach(section => {
            section.classList.add('transition-all', 'duration-1000', 'opacity-0', 'translate-y-10');
            observer.observe(section);
        });
    </script>

<!-- Booking Modal -->
<div id="booking-modal" class="fixed inset-0 z-50 flex items-center justify-center p-md bg-black/40 backdrop-blur-md opacity-0 pointer-events-none transition-opacity duration-300">
  <div class="bg-white dark:bg-surface-container-lowest border border-outline-variant/30 rounded-2xl max-w-md w-full shadow-2xl relative p-lg transform scale-95 opacity-0 transition-all duration-300" id="booking-modal-card">
    <!-- Close Button -->
    <button id="booking-modal-close" class="absolute top-md right-md text-outline hover:text-on-surface transition-colors cursor-pointer">
      <span class="material-symbols-outlined">close</span>
    </button>
    
    <!-- Title -->
    <h3 class="font-headline-md text-headline-md text-primary mb-xs">Book Your Journey</h3>
    <p id="booking-modal-subtitle" class="text-on-surface-variant text-body-md mb-md"></p>
    
    <!-- Form -->
    <div class="space-y-md">
      <div class="grid grid-cols-2 gap-md">
        <div class="space-y-xs">
          <label class="font-label-md text-label-md text-outline">Check-in Date</label>
          <input type="date" id="booking-modal-in" class="w-full px-md py-sm rounded border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary/20 transition-colors font-body-md text-body-md">
        </div>
        <div class="space-y-xs">
          <label class="font-label-md text-label-md text-outline">Check-out Date</label>
          <input type="date" id="booking-modal-out" class="w-full px-md py-sm rounded border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary/20 transition-colors font-body-md text-body-md">
        </div>
      </div>
      
      <div class="space-y-xs">
        <label class="font-label-md text-label-md text-outline">Number of Guests</label>
        <select id="booking-modal-guests-select" class="w-full px-md py-sm rounded border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary/20 transition-colors font-body-md text-body-md bg-white">
          <option value="1">1 Guest</option>
          <option value="2" selected>2 Guests</option>
          <option value="3">3 Guests</option>
          <option value="4">4 Guests</option>
          <option value="5+">5+ Guests</option>
        </select>
      </div>
      
      <div class="pt-sm">
        <button id="booking-modal-submit" class="w-full bg-[#fe9832] text-white py-md rounded-lg font-headline-md text-headline-md hover:brightness-110 active:scale-95 transition-all shadow-lg flex items-center justify-center gap-sm cursor-pointer">
          Continue to Checkout <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
        </button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Insert close/open listeners
    const modal = document.getElementById('booking-modal');
    const modalCard = document.getElementById('booking-modal-card');
    const modalClose = document.getElementById('booking-modal-close');
    const modalSubmit = document.getElementById('booking-modal-submit');
    const modalSubtitle = document.getElementById('booking-modal-subtitle');
    const checkInInput = document.getElementById('booking-modal-in');
    const checkOutInput = document.getElementById('booking-modal-out');
    const guestsSelect = document.getElementById('booking-modal-guests-select');

    let currentDestination = '';
    let currentHotel = '';
    let currentPrice = '';

    // Setup dates
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);
    const nextWeek = new Date(tomorrow);
    nextWeek.setDate(nextWeek.getDate() + 7);

    const formatDate = (date) => {
        return date.toISOString().split('T')[0];
    };

    checkInInput.min = formatDate(tomorrow);
    checkInInput.value = formatDate(tomorrow);
    checkOutInput.min = formatDate(tomorrow);
    checkOutInput.value = formatDate(nextWeek);

    checkInInput.addEventListener('change', () => {
        const checkInDate = new Date(checkInInput.value);
        const minCheckOut = new Date(checkInDate);
        minCheckOut.setDate(minCheckOut.getDate() + 1);
        checkOutInput.min = formatDate(minCheckOut);
        if (new Date(checkOutInput.value) <= checkInDate) {
            checkOutInput.value = formatDate(minCheckOut);
        }
    });

    function openBookingModal(hotelName, priceText) {
        const path = window.location.pathname.toLowerCase();
        let city = 'Kerala';
        if (path.includes('delhi')) city = 'Delhi';
        else if (path.includes('mumbai')) city = 'Mumbai';
        else if (path.includes('jaipur')) city = 'Jaipur';
        else if (path.includes('manali')) city = 'Manali';
        else if (path.includes('varanasi')) city = 'Varanasi';
        else if (path.includes('goa')) city = 'Goa';
        
        currentDestination = city;
        currentHotel = hotelName || '';
        currentPrice = priceText || '';
        
        if (currentHotel) {
            modalSubtitle.innerHTML = `<span class="font-semibold text-primary">${currentHotel}</span> in ${currentDestination}`;
        } else {
            modalSubtitle.innerHTML = `Bespoke Journey to <span class="font-semibold text-primary">${currentDestination}</span>`;
        }
        
        modal.classList.remove('pointer-events-none', 'opacity-0');
        modal.classList.add('opacity-100');
        setTimeout(() => {
            modalCard.classList.remove('scale-95', 'opacity-0');
            modalCard.classList.add('scale-100', 'opacity-100');
        }, 50);
    }

    function closeBookingModal() {
        modalCard.classList.remove('scale-100', 'opacity-100');
        modalCard.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.remove('opacity-100');
            modal.classList.add('pointer-events-none', 'opacity-0');
        }, 300);
    }

    if (modalClose) {
        modalClose.addEventListener('click', closeBookingModal);
    }
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeBookingModal();
        });
    }

    if (modalSubmit) {
        modalSubmit.addEventListener('click', () => {
            const checkIn = checkInInput.value;
            const checkOut = checkOutInput.value;
            const guests = guestsSelect.value;
            
            if (!checkIn || !checkOut) {
                alert('Please select both Check-in and Check-out dates.');
                return;
            }
            
            let url = `/checkout?destination=${encodeURIComponent(currentDestination)}`;
            if (currentHotel) url += `&hotel=${encodeURIComponent(currentHotel)}`;
            if (currentPrice) url += `&price=${encodeURIComponent(currentPrice)}`;
            url += `&check_in=${checkIn}&check_out=${checkOut}&guests=${guests}`;
            
            window.location.href = url;
        });
    }

    // Intercept clicks on Book Now / Book / Plan Your Trip buttons
    const buttons = document.querySelectorAll('button, a');
    buttons.forEach(btn => {
        const text = btn.textContent.trim().toLowerCase();
        const onclickAttr = btn.getAttribute('onclick') || '';
        
        if (text === 'book now' || text === 'book' || text === 'plan your trip' || onclickAttr.includes('/checkout')) {
            btn.removeAttribute('onclick');
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                let hotelName = '';
                let priceText = '';
                const card = btn.closest('.flex-col, .flex-row, .bg-surface-container-lowest, .group');
                if (card) {
                    const h3 = card.querySelector('h3, h4');
                    if (h3) {
                        hotelName = h3.textContent.trim();
                    }
                    const priceSpan = card.querySelector('.text-secondary, .font-bold');
                    if (priceSpan) {
                        priceText = priceSpan.textContent.trim();
                    }
                }
                
                openBookingModal(hotelName, priceText);
            });
        }
    });
});
</script>

</body></html><?php /**PATH E:\the last laravel\travel-portal\resources\views/goa.blade.php ENDPATH**/ ?>