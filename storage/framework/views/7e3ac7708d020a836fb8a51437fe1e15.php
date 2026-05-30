<!DOCTYPE html>

<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Explore Mumbai | letsgo.com</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&amp;family=Inter:wght@400;600&amp;display=swap" rel="stylesheet"/>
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
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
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
                    "headline-lg-mobile": ["Montserrat"],
                    "headline-lg": ["Montserrat"],
                    "body-md": ["Inter"],
                    "display": ["Montserrat"],
                    "caption": ["Inter"],
                    "label-md": ["Inter"],
                    "headline-md": ["Montserrat"],
                    "body-lg": ["Inter"]
            },
            "fontSize": {
                    "headline-lg-mobile": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "headline-lg": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "display": ["48px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}],
                    "label-md": ["14px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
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
            background: linear-gradient(0deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0) 60%);
        }
        .hero-zoom:hover img {
            transform: scale(1.05);
        }
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>
<body class="bg-background text-on-surface font-body-md antialiased">
<!-- TopNavBar -->
<header class="w-full top-0 sticky z-50 bg-surface dark:bg-surface-dim shadow-[0px_4px_20px_rgba(0,0,0,0.05)]">
<nav class="flex justify-between items-center h-20 px-margin-desktop max-w-full mx-auto">
<div class="flex items-center gap-md">
<a class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed-dim" href="#">letsgo.com</a>
<div class="hidden md:flex items-center gap-gutter ml-xl">
<a class="text-primary dark:text-primary-fixed-dim border-b-2 border-primary dark:border-primary-fixed-dim pb-1 font-label-md" href="/all-destinations" href="/all-destinations">Destinations</a>
<a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed-dim transition-colors font-label-md" href="/stays">Stays</a>
<a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed-dim transition-colors font-label-md" href="/packages">Packages</a>
</div>
</div>
            <div class="flex items-center gap-md">
                <button class="hidden sm:block text-on-surface-variant font-label-md hover:text-primary transition-colors">Support</button>
                <?php if(auth()->guard()->check()): ?>
                <span class="text-sm font-semibold text-primary mr-2">Hello, <?php echo e(auth()->user()->name); ?></span>
                <button class="hidden md:block font-label-md text-label-md text-primary hover:opacity-80 transition-opacity" onclick="window.location.href='/profile'">Profile</button>
                <form action="/sign-out" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2">Sign Out</button>
                </form>
                <?php else: ?>
                <button class="bg-primary text-on-primary px-lg py-sm rounded-lg font-label-md cursor-pointer transition-transform duration-200 active:scale-95" onclick="window.location.href='/sign-in'">Sign In</button>
                <button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2" onclick="window.location.href='/sign-up'">Sign Up</button>
                <?php endif; ?>
                <button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2" onclick="window.location.href='/checkout'">Book Now</button>
            </div>
</nav>
</header>
<main>
<!-- Hero Section -->
<section class="relative h-[870px] w-full overflow-hidden">
<img class="absolute inset-0 w-full h-full object-cover transform scale-100 transition-transform duration-1000" data-alt="A grand cinematic shot of the Gateway of India at sunrise, its golden stone archway glowing under the warm morning light. In the background, the vast Arabian Sea is dotted with small ferries and luxury yachts under a soft pink and hazy sky. The visual style is premium and high-contrast, echoing a light-mode editorial travel magazine with vibrant saturation and deep shadows." id="hero-img" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB7-SYWZQICLVf89h0Okbwj1fveFMsXbeGhqM68wtVyUJmp5Id2bOMhPfQWtZOuTxZHC1AQ2WHtj8IfASf4Ovvh755mJbu4maYmFDUeYU0ypnVR1JAyJ2uFvXOZJfs9Ym3ClDg7-UA7EZdNIdLTCvNlD5COT_eMveul-6pXjVRv5wKzHeQ87HRY_sFcKAys9wguEOndDpGaE0k3flqMgTwS34WpCXYnbXeQRoYCwK3HTWsUImyl0l9MedfCqcKkVhuV8qsRd6ikRILY"/>
<div class="absolute inset-0 bg-black/30 flex flex-col justify-end p-margin-desktop pb-xl">
<div class="max-w-4xl animate-fade-in">
<span class="inline-block bg-secondary-container text-on-secondary-container px-base py-xs rounded mb-base font-label-md uppercase tracking-wider">Maharashtra, India</span>
<h1 class="text-white font-display text-[64px] leading-none mb-md">Mumbai</h1>
<p class="text-white/90 font-body-lg max-w-2xl text-headline-md font-medium">"The City of Dreams," a vibrant blend of colonial history, Bollywood glamour, and bustling energy.</p>
<div class="mt-lg">
  <button class="bg-[#fe9832] text-white px-lg py-md rounded-lg font-label-md shadow-lg hover:brightness-110 active:scale-95 transition-all" onclick="window.location.href='/checkout'">Book Now</button>
</div>
</div>
</div>
</section>
<!-- Overview Content -->
<section class="py-xl px-margin-desktop max-w-[1400px] mx-auto grid grid-cols-1 md:grid-cols-12 gap-xl items-start">
<div class="md:col-span-7">
<h2 class="font-headline-lg text-headline-lg mb-md text-primary">A Metropolis of Contrasts</h2>
<div class="space-y-base text-on-surface-variant font-body-md leading-relaxed">
<p>Mumbai is India's most populous city and the financial powerhouse of the nation. It is a place where skyscrapers overlook sprawling slums, and ancient rock-cut temples sit miles away from high-speed sea links. Formerly known as Bombay, the city is built on seven islands and serves as the epicenter of the Indian film industry—Bollywood.</p>
<p>Walking through its streets, you'll encounter Victorian Gothic architecture juxtaposed with modern glass structures. Whether you're exploring the historic Fort area or the trendy bars of Bandra, Mumbai pulses with an unstoppable "Spirit of Mumbai" that defines its character.</p>
</div>
<!-- Bento Grid for Must-See Sites -->
<div class="mt-xl">
<h3 class="font-headline-md text-headline-md mb-lg text-primary">Must-See Sites</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
<!-- Marine Drive -->
<div class="group relative overflow-hidden rounded-xl h-80 shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE]">
<img class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="Wide aerial perspective of Marine Drive in Mumbai at dusk, showing the curving coastline lined with golden streetlights known as the Queen's Necklace. The dark blue Arabian Sea creates a stark contrast against the illuminated city skyline under a deep twilight sky. The overall aesthetic is clean, sophisticated, and high-energy." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDeIjOQrfInIXPp5nGp057KxGIzKWc5IzPQuohe8xGM23Fz2Y394Mp3ib1DVCtz8X9yMJHpMmjK0r6cl8aoNOEzhvkYE-6KeFxCXiZnYIbXBw9K0fcKuJsWZThyFKdySLLALwOqwRopdglizY4_8CWLxEmETdHdiq3_titDC8DQtmsrbsNPeyt4VwSmRnT253gWBedynOZWGKe_SLJ8GnYqbAm4-PL3Q3lzb3rF95AguX8ND7jKgpuBl-qh4NS0OwCraah0_QpObS-F"/>
<div class="absolute inset-0 scrim-gradient flex flex-col justify-end p-md text-white">
<h4 class="font-headline-md">Marine Drive</h4>
<p class="text-caption opacity-90">The Queen's Necklace</p>
</div>
</div>
<!-- Elephanta Caves -->
<div class="group relative overflow-hidden rounded-xl h-80 shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE]">
<img class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="Detailed interior of the Elephanta Caves with ancient rock-cut Hindu temple carvings of Lord Shiva. Soft ambient light filters into the cavernous stone space, highlighting the intricate sculptural details and weathered textures. The mood is spiritual, quiet, and deeply historical with a warm earth-toned palette." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCeFZHvsgLgJ3QfiILVh0zFUSnLQVFeQjGRYDGWpaDxwS0iazYhvvGhrA4LTPHEyVNrt9nOYBYUOCU8i5fa4i56Js6rVv59NV4RCZu6oxweZIGbqukHk7RdngJRiagUchjTiyZYx_SOc6MK50wYb8bMqhH_SylyoYdSQZNg5m3u1UncI1dLT7u-CmGPPCzVmlxrYX2KMBzp_iQGXcKR2JiivR4KBvhHrDsTit_zUvM1VLHxJvwqOuwWch2AZ3W_-OluaxFfguc9VnYz"/>
<div class="absolute inset-0 scrim-gradient flex flex-col justify-end p-md text-white">
<h4 class="font-headline-md">Elephanta Caves</h4>
<p class="text-caption opacity-90">Ancient Rock-Cut Temples</p>
</div>
</div>
<!-- Bandra-Worli -->
<div class="md:col-span-2 group relative overflow-hidden rounded-xl h-64 shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE]">
<img class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="The modern architectural marvel of the Bandra-Worli Sea Link bridge spanning across the Arabian Sea in Mumbai. The cable-stayed bridge is captured during the day with bright sunlight reflecting off the turquoise water. The image is clean and minimalist, focusing on the engineering symmetry and the bright coastal horizon." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBD_GGWUiZvpA8ztvEwAJLbi3KRCX50RotDj-MPWbULDcoDpF_qP4bPpSP9JccObotoxfrzoTZlH9oCs6Ms6cY9SkJIVenoC-B0xyoZDgDMUQRYBP7Rp5d2kaV9SNh0A37_3M5m0KqcYaZTd79l-STDMPyob1o-RyD27oKNYx4EWRsEYfwj8xCWIawGG75VDMc9KsiQ2dyMbWNVtCTwcghInh0EULDcHKhIcdRqHQhzY9C-MvXJCm1NbgjyjNv_fmiUFVAxPPnVPW-0"/>
<div class="absolute inset-0 scrim-gradient flex flex-col justify-end p-md text-white">
<h4 class="font-headline-md">Bandra-Worli Sea Link</h4>
<p class="text-caption opacity-90">A Modern Engineering Marvel</p>
</div>
</div>
</div>
</div>
</div>
<!-- Sidebar / Quick Info -->
<aside class="md:col-span-5 space-y-xl sticky top-24">
<!-- Activities Card -->
<div class="bg-surface-container-low p-lg rounded-xl border border-[#EEEEEE]">
<h3 class="font-headline-md text-headline-md mb-lg text-primary border-b border-[#DDDDDD] pb-md">Top Activities</h3>
<ul class="space-y-md">
<li class="flex items-start gap-md group cursor-pointer">
<span class="material-symbols-outlined text-secondary bg-secondary-fixed p-sm rounded-lg group-hover:scale-110 transition-transform">restaurant</span>
<div>
<h5 class="font-label-md text-on-surface">Street Food at Chowpatty</h5>
<p class="text-caption text-on-surface-variant">Taste Pav Bhaji and Bhel Puri by the sea.</p>
</div>
</li>
<li class="flex items-start gap-md group cursor-pointer">
<span class="material-symbols-outlined text-secondary bg-secondary-fixed p-sm rounded-lg group-hover:scale-110 transition-transform">movie</span>
<div>
<h5 class="font-label-md text-on-surface">Bollywood Studio Tours</h5>
<p class="text-caption text-on-surface-variant">Go behind the scenes of the world's biggest cinema.</p>
</div>
</li>
<li class="flex items-start gap-md group cursor-pointer">
<span class="material-symbols-outlined text-secondary bg-secondary-fixed p-sm rounded-lg group-hover:scale-110 transition-transform">wb_sunny</span>
<div>
<h5 class="font-label-md text-on-surface">Sunsets at Juhu Beach</h5>
<p class="text-caption text-on-surface-variant">The local's favorite spot for evening walks.</p>
</div>
</li>
</ul>
</div>
<!-- Weather/Quick Facts -->
<div class="grid grid-cols-2 gap-gutter">
<div class="bg-primary-container text-on-primary-container p-md rounded-xl text-center">
<span class="material-symbols-outlined text-[32px] mb-xs">thermostat</span>
<p class="text-caption uppercase">Current Temp</p>
<p class="font-headline-md">31°C</p>
</div>
<div class="bg-secondary-container text-on-secondary-container p-md rounded-xl text-center">
<span class="material-symbols-outlined text-[32px] mb-xs">currency_rupee</span>
<p class="text-caption uppercase">Currency</p>
<p class="font-headline-md">INR</p>
</div>
</div>
</aside>
</section>
<!-- Hotels Section -->
<section class="bg-surface-variant/30 py-xl">
<div class="px-margin-desktop max-w-[1400px] mx-auto">
<div class="flex justify-between items-end mb-xl">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary">Seaside Sanctuaries</h2>
<p class="text-on-surface-variant">Iconic 5-star hotels for an unforgettable stay.</p>
</div>

</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- Hotel 1 -->
<div class="bg-white rounded-xl overflow-hidden shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] group">
<div class="h-64 overflow-hidden relative">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" data-alt="Luxury suite interior at a five-star Mumbai hotel overlooking the Arabian Sea. The room is designed with contemporary Indian elegance, featuring soft cream upholstery, dark wood accents, and floor-to-ceiling windows filled with the bright blue horizon. The lighting is soft and golden, creating an atmosphere of ultimate premium comfort and serenity." src="https://lh3.googleusercontent.com/aida-public/AB6AXuADFLjqrAj416QGUmXje37Q8PV2b83bLZq2PzPCwZF6owc0kF5ssp7cOLH8Jrd30GcBy3-3v4LxRmGEcK6pmka3IUE4UwyzfY4XbVPfGe5H-tqN7ln3E9cl7hfD3r_IkmeJOlkXUcTXlb9-ZrdfXymf8x8Ray0o43AA1OL8-aIdoRfj_QSp1CsPfiPX8OKqNWRq6rdI2Ru2XvKj3wkG1HMj3r1E6vzeZ07rBqRVrqrS_CsQ4TOECecTc-qQNPcVTrW6_f2yL23I4jwX"/>
<div class="absolute top-md right-md bg-white/90 px-sm py-xs rounded-full font-label-md text-primary flex items-center gap-xs">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span> 5.0
                            </div>
</div>
<div class="p-lg">
<h4 class="font-headline-md text-on-surface mb-xs">The Taj Mahal Palace</h4>
<p class="text-caption text-on-surface-variant mb-md">Colaba • Historic Landmark</p>
<div class="flex justify-between items-center">
<p class="font-headline-md text-primary">₹25,000<span class="text-caption text-on-surface-variant font-normal">/night</span></p>
<button class="bg-primary text-white px-md py-sm rounded-lg font-label-md hover:bg-primary-container transition-colors" onclick="window.location.href='/checkout'">Book Now</button>
</div>
</div>
</div>
<!-- Hotel 2 -->
<div class="bg-white rounded-xl overflow-hidden shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] group">
<div class="h-64 overflow-hidden relative">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" data-alt="A modern luxury infinity pool at a high-end Mumbai hotel, reflecting the bright afternoon sky and modern city towers. Elegant loungers and white parasols are arranged neatly on the marble terrace. The style is bright, minimalist, and opulent, evoking a sense of calm within the energetic city." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCdOtmtYaPmUNK0vSFNb-MWlQL82LoqHt_vf9rFMcMz9TtfYFZAHCWE61BDrivtHQllQlwcZkQU7qj_sZt0XWJafYFIaVR7yCD0U5V8TDUK1j2qXtPuFzGpJL715H8ydtF6EKxjRj5vn4n4otiYLpaf4hrjFSdJxkp1xVZw6WQMl_9qnAw86wpwLMRSFAk7X1oZw-7e5mfI1x0NbYHYY5mY2mSrraON09AfadBZH6CVZfBEKPsERRL5a6i27c1BDk33GRQXHJsgdajg"/>
<div class="absolute top-md right-md bg-white/90 px-sm py-xs rounded-full font-label-md text-primary flex items-center gap-xs">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span> 4.9
                            </div>
</div>
<div class="p-lg">
<h4 class="font-headline-md text-on-surface mb-xs">The Oberoi Mumbai</h4>
<p class="text-caption text-on-surface-variant mb-md">Nariman Point • Modern Luxury</p>
<div class="flex justify-between items-center">
<p class="font-headline-md text-primary">₹22,500<span class="text-caption text-on-surface-variant font-normal">/night</span></p>
<button class="bg-primary text-white px-md py-sm rounded-lg font-label-md hover:bg-primary-container transition-colors" onclick="window.location.href='/checkout'">Book Now</button>
</div>
</div>
</div>
<!-- Hotel 3 -->
<div class="bg-white rounded-xl overflow-hidden shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] group">
<div class="h-64 overflow-hidden relative">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" data-alt="A grand hotel lobby in Mumbai featuring towering columns, intricate marble floors, and lush indoor tropical plants. Natural light pours in from large windows, creating a bright and welcoming high-key environment. The aesthetic is sophisticated and timeless, combining classic colonial architectural motifs with modern minimalist furnishings." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBmY31_6wCOloPfPFnhEwt64vQfXaPBeIdDEjw9fMopo4Puj8gu8VZfGiXXe0zLCvsKz4I2M5gcsQbkgjQRun94BLItkrxDKYAtFz8DjcWqZdeAadoXGgklYyWFPYfP1R0NkJQcvFIln5rskHDGlSDgvI_KzpcC7-8yNC-Y1YDp1A55EtY5My7r6Dn_jaRXoeVa53Z04jzN_fNcB_cz2GhTK0CrSI3f1Q_0BogdOuBULorWcV2B3T8s_4UH1Sg5SsgugpWE6kmjKXY4"/>
<div class="absolute top-md right-md bg-white/90 px-sm py-xs rounded-full font-label-md text-primary flex items-center gap-xs">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span> 4.8
                            </div>
</div>
<div class="p-lg">
<h4 class="font-headline-md text-on-surface mb-xs">St. Regis Mumbai</h4>
<p class="text-caption text-on-surface-variant mb-md">Lower Parel • Contemporary Chic</p>
<div class="flex justify-between items-center">
<p class="font-headline-md text-primary">₹18,000<span class="text-caption text-on-surface-variant font-normal">/night</span></p>
<button class="bg-primary text-white px-md py-sm rounded-lg font-label-md hover:bg-primary-container transition-colors" onclick="window.location.href='/checkout'">Book Now</button>
</div>
</div>
</div>
</div>
</div>
</section>

</main>
<!-- Footer -->
<footer class="w-full mt-xl bg-surface-container dark:bg-surface-container-highest">
<div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-desktop py-xl w-full max-w-full mx-auto">
<div class="col-span-1">
<h3 class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed-dim mb-md">letsgo.com</h3>
<p class="text-on-surface-variant font-body-md">© 2026 letsgo.com. Exploring the heart of India.</p>
</div>
<div>
<h5 class="font-label-md text-primary mb-md uppercase">Explore</h5>
<ul class="space-y-sm">
<li><a class="text-on-surface-variant hover:text-primary transition-all font-body-md" href="/about-us">About Us</a></li>
<li><a class="text-on-surface-variant hover:text-primary transition-all font-body-md" href="/careers">Careers</a></li>
<li><a class="text-on-surface-variant hover:text-primary transition-all font-body-md" href="/blog">Blog</a></li>
</ul>
</div>
<div>
<h5 class="font-label-md text-primary mb-md uppercase">Support</h5>
<ul class="space-y-sm">
<li><a class="text-on-surface-variant hover:text-primary transition-all font-body-md" href="/developer">Help Center</a></li>
<li><a class="text-on-surface-variant hover:text-primary transition-all font-body-md" href="/developer">Contact Support</a></li>
<li><a class="text-on-surface-variant hover:text-primary transition-all font-body-md" href="/developer">Privacy Policy</a></li>
</ul>
</div>
</div>`r`n</footer>
<script>
        // Simple scroll effect for hero image
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const heroImg = document.getElementById('hero-img');
            heroImg.style.transform = `scale(${1 + scrolled * 0.0005})`;
        });

        // Entrance animation handler
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('opacity-100');
                    entry.target.classList.remove('opacity-0', 'translate-y-10');
                }
            });
        }, observerOptions);

        document.querySelectorAll('section').forEach(section => {
            section.classList.add('transition-all', 'duration-700', 'opacity-0', 'translate-y-10');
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

</body></html><?php /**PATH E:\the last laravel\travel-portal\resources\views/mumbai.blade.php ENDPATH**/ ?>