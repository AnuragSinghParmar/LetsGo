<!DOCTYPE html>
<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Careers | letsgo.com</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&amp;family=Inter:wght@400;600&amp;display=swap" rel="stylesheet"/>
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
    </style>
</head>
<body class="bg-background text-on-surface font-body-md antialiased">
<header class="w-full top-0 sticky z-50 bg-surface dark:bg-surface-dim shadow-[0px_4px_20px_rgba(0,0,0,0.05)]">
<nav class="flex justify-between items-center h-20 px-margin-desktop max-w-full mx-auto">
<div class="flex items-center gap-md">
<a class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed-dim" href="/">letsgo.com</a>
<div class="hidden md:flex items-center gap-gutter ml-xl">
<a class="text-on-surface-variant hover:text-primary dark:text-surface-variant dark:hover:text-primary-fixed-dim transition-colors font-label-md" href="/all-destinations">Destinations</a>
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
<section class="relative h-[400px] flex items-center justify-center overflow-hidden">
<img class="absolute inset-0 w-full h-full object-cover transform scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBuhLeHcUXwoefuxrnUPgSBL9ME-wNLyMmi9o8Dn-M9kjJp26MLKwG_O6ZxrtX9pHwCiBNMK_Cx0MMmxNBCxt18ut4i-hd5c9MyOEAm6MGB_ItH5BBjX3m5TdGFoKBDYlgj7w5gosJQMzf4zOh38CPn7j3TpuIeqXTkowAo0f0tRQq3-zGJRUs0VfsYYq_82V5VV4Z2uLhEQptWuB-BY2Kr4vJ6cYf8WvqafTVgv8FrmcTvmoW6HbiFco0vhBz1tMMYTkKayPyPVsKH" alt="Careers Header" />
<div class="absolute inset-0 bg-primary/60"></div>
<div class="relative z-10 text-center text-white px-margin-mobile">
<h1 class="font-display text-display mb-sm">Join Our Team</h1>
<p class="font-body-lg text-headline-md max-w-2xl mx-auto opacity-90">Help us redefine luxury travel across India. Bring your passion, and let's go.</p>
</div>
</section>

<!-- Values Section -->
<section class="py-xl px-margin-desktop max-w-[1400px] mx-auto text-center">
    <h2 class="font-headline-lg text-primary mb-xl">Why Work With Us?</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-xl">
        <div class="p-lg bg-surface-container-low rounded-xl shadow-sm border border-outline-variant/30">
            <span class="material-symbols-outlined text-[48px] text-secondary mb-md">rocket_launch</span>
            <h3 class="font-headline-md text-primary mb-sm">Impactful Work</h3>
            <p class="font-body-md text-on-surface-variant">We are building the future of travel. Every line of code, every design, impacts millions of journeys.</p>
        </div>
        <div class="p-lg bg-surface-container-low rounded-xl shadow-sm border border-outline-variant/30">
            <span class="material-symbols-outlined text-[48px] text-secondary mb-md">diversity_3</span>
            <h3 class="font-headline-md text-primary mb-sm">Vibrant Culture</h3>
            <p class="font-body-md text-on-surface-variant">Our team represents the diversity of India itself. We collaborate, innovate, and celebrate together.</p>
        </div>
        <div class="p-lg bg-surface-container-low rounded-xl shadow-sm border border-outline-variant/30">
            <span class="material-symbols-outlined text-[48px] text-secondary mb-md">flight_takeoff</span>
            <h3 class="font-headline-md text-primary mb-sm">Travel Perks</h3>
            <p class="font-body-md text-on-surface-variant">Experience what you build. Our team gets exclusive access to bespoke travel packages across the country.</p>
        </div>
    </div>
</section>

<!-- Open Positions -->
<section class="py-xl px-margin-desktop bg-surface-container-lowest border-t border-outline-variant/30">
    <div class="max-w-[1000px] mx-auto">
        <h2 class="font-headline-lg text-primary mb-xl text-center">Open Positions</h2>
        
        <div class="space-y-md">
            <div class="flex flex-col md:flex-row justify-between items-center bg-white p-lg rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] group hover:border-primary/30 transition-colors">
                <div>
                    <h3 class="font-headline-md text-primary mb-xs">Senior Frontend Engineer</h3>
                    <p class="font-body-md text-on-surface-variant">Engineering • Remote (India)</p>
                </div>
                <button class="mt-md md:mt-0 bg-primary text-white px-lg py-sm rounded-lg font-label-md group-hover:bg-primary-container transition-colors">Apply Now</button>
            </div>
            
            <div class="flex flex-col md:flex-row justify-between items-center bg-white p-lg rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] group hover:border-primary/30 transition-colors">
                <div>
                    <h3 class="font-headline-md text-primary mb-xs">Product Designer (UI/UX)</h3>
                    <p class="font-body-md text-on-surface-variant">Design • Bangalore, Karnataka</p>
                </div>
                <button class="mt-md md:mt-0 bg-primary text-white px-lg py-sm rounded-lg font-label-md group-hover:bg-primary-container transition-colors">Apply Now</button>
            </div>
            
            <div class="flex flex-col md:flex-row justify-between items-center bg-white p-lg rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] group hover:border-primary/30 transition-colors">
                <div>
                    <h3 class="font-headline-md text-primary mb-xs">Travel Experience Specialist</h3>
                    <p class="font-body-md text-on-surface-variant">Operations • Mumbai, Maharashtra</p>
                </div>
                <button class="mt-md md:mt-0 bg-primary text-white px-lg py-sm rounded-lg font-label-md group-hover:bg-primary-container transition-colors">Apply Now</button>
            </div>
        </div>
    </div>
</section>

</main>
<footer class="w-full mt-xl bg-surface-container dark:bg-surface-container-highest">
<div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-desktop py-xl w-full max-w-full mx-auto">
<div class="col-span-1">
<h3 class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed-dim mb-md">letsgo.com</h3>
<p class="text-on-surface-variant font-body-md">© 2024 letsgo.com. Exploring the heart of India.</p>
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
<div>
<h5 class="font-label-md text-primary mb-md uppercase">Follow Us</h5>
<div class="flex gap-md">
<a class="bg-surface p-sm rounded-full shadow-sm hover:scale-110 transition-transform" href="#"><span class="material-symbols-outlined">public</span></a>
<a class="bg-surface p-sm rounded-full shadow-sm hover:scale-110 transition-transform" href="#"><span class="material-symbols-outlined">share</span></a>
<a class="bg-surface p-sm rounded-full shadow-sm hover:scale-110 transition-transform" href="#"><span class="material-symbols-outlined">camera_enhance</span></a>
</div>
</div>
</div>
</footer>
</body>
</html>
<?php /**PATH E:\the last laravel\travel-portal\resources\views/careers.blade.php ENDPATH**/ ?>