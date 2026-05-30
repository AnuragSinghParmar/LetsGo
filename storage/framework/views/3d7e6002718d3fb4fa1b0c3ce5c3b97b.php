<!DOCTYPE html>
<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Developer Details | letsgo.com</title>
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
<!-- Support / Developer Hero -->
<section class="relative py-xl px-margin-desktop bg-primary text-white overflow-hidden flex items-center justify-center">
    <div class="absolute inset-0 opacity-20 pointer-events-none">
        <!-- Tech/Design abstract background elements -->
        <div class="absolute top-[-100px] right-[-50px] w-96 h-96 border-[40px] border-white rounded-full opacity-30"></div>
        <div class="absolute bottom-[-100px] left-[-50px] w-64 h-64 border-[20px] border-white rounded-full opacity-10"></div>
    </div>
    <div class="relative z-10 text-center max-w-3xl">
        <h1 class="font-display text-[48px] md:text-[64px] mb-md leading-tight">Help Center &<br/>Developer Details</h1>
        <p class="font-body-lg opacity-90 max-w-xl mx-auto">Learn more about the team that built letsgo.com and how we prioritize your privacy, support, and technical excellence.</p>
    </div>
</section>

<!-- Team Section -->
<section class="bg-surface py-xl">
<div class="px-margin-desktop max-w-[1400px] mx-auto">
<div class="text-center mb-xl">
<h2 class="font-headline-lg text-primary mb-sm">Meet the Creators</h2>
<p class="font-body-md text-on-surface-variant max-w-2xl mx-auto">The architects, visionaries, and engineers behind the letsgo.com experience, dedicated to bringing India's beauty to your fingertips.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
<!-- Anurag Singh Parmar -->
<div class="bg-surface-container-low p-lg rounded-2xl shadow-sm border border-outline-variant/20 group hover:shadow-[0px_4px_20px_rgba(0,0,0,0.1)] transition-all duration-300 transform hover:-translate-y-2">

<h3 class="font-headline-md text-primary mb-xs">Anurag Singh Parmar</h3>
<p class="font-label-md text-secondary mb-md">Lead Architect</p>
<p class="font-body-md text-on-surface-variant">Anurag spearheads our platform's technical foundation, ensuring seamless performance, secure data practices, and scalable infrastructure for millions of travelers.</p>
</div>
<!-- Simona Singh -->
<div class="bg-surface-container-low p-lg rounded-2xl shadow-sm border border-outline-variant/20 group hover:shadow-[0px_4px_20px_rgba(0,0,0,0.1)] transition-all duration-300 transform hover:-translate-y-2">

<h3 class="font-headline-md text-primary mb-xs">Simona Singh</h3>
<p class="font-label-md text-secondary mb-md">Design Strategist</p>
<p class="font-body-md text-on-surface-variant">Simona curates the visual language of letsgo.com, balancing editorial aesthetics with intuitive user journeys that celebrate Indian culture and ease of use.</p>
</div>
<!-- Kiran Kadyan -->
<div class="bg-surface-container-low p-lg rounded-2xl shadow-sm border border-outline-variant/20 group hover:shadow-[0px_4px_20px_rgba(0,0,0,0.1)] transition-all duration-300 transform hover:-translate-y-2">

<h3 class="font-headline-md text-primary mb-xs">Kiran Kadyan</h3>
<p class="font-label-md text-secondary mb-md">Product Engineer</p>
<p class="font-body-md text-on-surface-variant">Kiran bridges the gap between design and code, implementing the intricate features that make travel planning effortless, secure, and inspiring.</p>
</div>
</div>
</div>
</section>

<!-- Additional Information Section -->
<section class="py-xl px-margin-desktop bg-surface-container-lowest border-t border-outline-variant/30">
    <div class="max-w-[1000px] mx-auto text-center">
        <h2 class="font-headline-lg text-primary mb-md">Support & Privacy Commitments</h2>
        <p class="font-body-md text-on-surface-variant mb-xl max-w-2xl mx-auto">We are committed to providing exceptional support and securing your data. All transactions and personal information are handled with state-of-the-art encryption protocols.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-md text-left">
            <div class="bg-surface p-lg rounded-xl border border-outline-variant/30">
                <span class="material-symbols-outlined text-secondary mb-sm text-[32px]">shield_person</span>
                <h4 class="font-headline-md text-primary mb-xs">Privacy Policy</h4>
                <p class="font-body-md text-on-surface-variant">Your privacy is our priority. We never sell your data and ensure that any stored information complies with all global and Indian data protection regulations.</p>
            </div>
            <div class="bg-surface p-lg rounded-xl border border-outline-variant/30">
                <span class="material-symbols-outlined text-secondary mb-sm text-[32px]">support_agent</span>
                <h4 class="font-headline-md text-primary mb-xs">Help Center</h4>
                <p class="font-body-md text-on-surface-variant">Our support team is available 24/7 to assist with your travel bookings, cancellations, or bespoke itinerary requests. Contact us anytime.</p>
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
<?php /**PATH E:\the last laravel\travel-portal\resources\views/developer.blade.php ENDPATH**/ ?>