<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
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
                    "tertiary-fixed-dim": "#ffb690",
                    "on-secondary-fixed-variant": "#6d3a00",
                    "surface-variant": "#e5e2e1",
                    "surface-dim": "#dcd9d9",
                    "on-primary-container": "#799dd6",
                    "on-tertiary-fixed": "#341100",
                    "background": "#fcf9f8",
                    "surface-container-high": "#eae7e7",
                    "on-tertiary": "#ffffff",
                    "on-secondary-container": "#683700",
                    "secondary": "#8f4e00",
                    "primary": "#001e40",
                    "on-error-container": "#93000a",
                    "inverse-surface": "#313030",
                    "on-surface-variant": "#43474f",
                    "on-secondary": "#ffffff",
                    "tertiary": "#381300",
                    "outline-variant": "#c3c6d1",
                    "primary-container": "#003366",
                    "inverse-primary": "#a7c8ff",
                    "on-primary-fixed": "#001b3c",
                    "error": "#ba1a1a",
                    "tertiary-container": "#592300",
                    "on-primary-fixed-variant": "#1f477b",
                    "tertiary-fixed": "#ffdbca",
                    "surface-container": "#f0eded",
                    "on-tertiary-container": "#d8885c",
                    "surface-container-highest": "#e5e2e1",
                    "surface": "#fcf9f8",
                    "on-background": "#1c1b1b",
                    "on-surface": "#1c1b1b",
                    "surface-container-low": "#f6f3f2",
                    "error-container": "#ffdad6",
                    "surface-bright": "#fcf9f8",
                    "secondary-fixed": "#ffdcc2",
                    "primary-fixed-dim": "#a7c8ff",
                    "on-error": "#ffffff",
                    "on-secondary-fixed": "#2e1500",
                    "secondary-fixed-dim": "#ffb77a",
                    "outline": "#737780",
                    "inverse-on-surface": "#f3f0ef",
                    "surface-container-lowest": "#ffffff",
                    "on-tertiary-fixed-variant": "#723610",
                    "secondary-container": "#fe9832",
                    "surface-tint": "#3a5f94",
                    "primary-fixed": "#d5e3ff",
                    "on-primary": "#ffffff"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "xl": "80px",
                    "xs": "4px",
                    "margin-mobile": "16px",
                    "base": "8px",
                    "sm": "12px",
                    "md": "24px",
                    "lg": "48px",
                    "margin-desktop": "64px",
                    "gutter": "24px"
            },
            "fontFamily": {
                    "label-md": ["Inter"],
                    "body-md": ["Inter"],
                    "headline-md": ["Montserrat"],
                    "headline-lg": ["Montserrat"],
                    "display": ["Montserrat"],
                    "headline-lg-mobile": ["Montserrat"],
                    "caption": ["Inter"],
                    "body-lg": ["Inter"]
            },
            "fontSize": {
                    "label-md": ["14px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                    "headline-lg": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "display": ["48px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "headline-lg-mobile": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}],
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}]
            }
          },
        },
      }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        .scrim-gradient {
            background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0) 100%);
        }
        .smooth-shadow {
            box-shadow: 0px 4px 20px rgba(0,0,0,0.05);
        }
        .luxury-card:hover {
            transform: translateY(-4px);
            box-shadow: 0px 10px 30px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md selection:bg-primary-fixed-dim">
<!-- TopNavBar -->
<nav class="bg-surface docked full-width top-0 shadow-sm sticky z-50">
<div class="flex justify-between items-center px-margin-desktop py-md w-full max-w-7xl mx-auto">
<a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><div class="font-display text-display font-bold text-primary">letsgo.com</div></a></a></a>
<div class="hidden md:flex items-center gap-lg">
<a class="text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors duration-300" href="/all-destinations">Destinations</a>
<a class="text-secondary border-b-2 border-secondary pb-1 font-label-md text-label-md transition-colors duration-300" href="/stays">Stays</a>
<a class="text-on-surface-variant font-label-md text-label-md hover:text-secondary transition-colors duration-300" href="/packages">Packages</a>
</div>
            <div class="flex items-center gap-md">
                <button class="font-label-md text-label-md text-primary hover:text-secondary transition-colors duration-300">Inquiry</button>
                <?php if(auth()->guard()->check()): ?>
                <span class="text-sm font-semibold text-primary mr-2">Hello, <?php echo e(auth()->user()->name); ?></span>
                <button class="bg-primary text-on-primary px-lg py-sm rounded-lg font-label-md text-label-md hover:scale-95 transition-all duration-200 ease-in-out shadow-sm" onclick="window.location.href='/profile'">Profile</button>
                <form action="/sign-out" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2">Sign Out</button>
                </form>
                <?php else: ?>
                <button class="bg-primary text-on-primary px-lg py-sm rounded-lg font-label-md text-label-md hover:scale-95 transition-all duration-200 ease-in-out shadow-sm" onclick="window.location.href='/sign-in'">Sign In</button>
                <button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2" onclick="window.location.href='/sign-up'">Sign Up</button>
                <?php endif; ?>
            </div>
</div>
</nav>
<main class="min-h-screen">
<!-- Hero Section -->
<header class="pt-xl pb-lg px-margin-desktop max-w-7xl mx-auto text-center">
<h1 class="font-display text-display text-primary mb-sm">Exquisite Stays in India</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
                Discover a collection of curated sanctuaries where heritage meets modern luxury. Experience the pinnacle of Indian hospitality in these handpicked architectural marvels.
            </p>
</header>
<!-- Stays Grid -->
<section class="px-margin-desktop py-lg max-w-7xl mx-auto">
<div class="grid grid-cols-1 md:grid-cols-3 gap-md">
<!-- Stay 1: The Oberoi Amarvilas -->
<article class="luxury-card bg-surface-container-lowest rounded-xl overflow-hidden smooth-shadow border border-outline-variant transition-all duration-300 group">
<div class="relative h-[400px] overflow-hidden">
<img alt="The Oberoi Amarvilas" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" data-alt="A breathtaking view of the luxury Oberoi Amarvilas hotel in Agra, showcasing its intricate Mughal architecture and arches. In the background, the iconic Taj Mahal glows under a warm golden sunset. The lighting is soft and ethereal, highlighting the sandstone textures and lush manicured gardens of the resort. The scene evokes a feeling of ultimate tranquility and historical grandeur in a high-end light-mode aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBqevC9-OpVr0R4ePG7XoHxgnECm3D_Uk8AYa3XZ-P5AgAle_5wnJBUMEe19KLHp1F7AvJOOHvKfp8Br91aWX-hoJ1vJPJov-f7vFKcJ0PdBtr1rWWskkKOfqh_fJdfueZfvTR8AHqsI2HVGLMDV3NL2cHclywFhncm-m7K_fvq23Xkt1D9P_WPrCK94JRu1lpUmevUCRpTntpeXnww4N2RfciwAY6gwwHuy1cqYnxSlMtmG0ir9UYGMS030B1tv8yhbi825eSsoDaD"/>
<div class="absolute top-md right-md bg-surface-container-lowest/90 px-sm py-xs rounded-full flex items-center gap-xs">
<span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-label-md text-on-surface">5.0</span>
</div>
</div>
<div class="p-md flex flex-col h-full">
<h2 class="font-headline-md text-headline-md text-primary mb-xs">The Oberoi Amarvilas, Agra</h2>
<p class="font-body-md text-body-md text-on-surface-variant mb-lg flex-grow">
                            Wake up to the ethereal sight of the Taj Mahal from your private balcony. A masterpiece of Mughal-inspired design offering unparalleled royal service.
                        </p>
<div class="flex items-center justify-between mt-auto">
<div class="flex flex-col">
<span class="font-caption text-caption text-outline">Per Night</span>
<span class="font-headline-md text-headline-md text-primary">₹75,000</span>
</div>
<button class="bg-secondary-container text-on-secondary-container px-md py-sm rounded-lg font-label-md text-label-md hover:scale-95 transition-all" onclick="window.location.href='/checkout'">Book Now</button>
</div>
</div>
</article>
<!-- Stay 2: The Leela Palace -->
<article class="luxury-card bg-surface-container-lowest rounded-xl overflow-hidden smooth-shadow border border-outline-variant transition-all duration-300 group">
<div class="relative h-[400px] overflow-hidden">
<img alt="The Leela Palace, Udaipur" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" data-alt="A majestic perspective of The Leela Palace in Udaipur situated directly on the shimmering waters of Lake Pichola. The white marble architecture features ornate domes and traditional Jharokha balconies. The lighting is bright morning sun reflecting off the water, creating a serene and opulent atmosphere. The color palette is dominated by crisp whites and deep lake blues, embodying a minimalist luxury travel vibe." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAh_bZUg5IFlNnS_PH1KdD_-xtCenaHWsZoLyt-2dKZefdoF-JpS2zzAYPFTCws845zP24TTtuAUwTuwGL108KZJkJhIWOTcvsnU3of8l8aVaVBCGV83C5rmDqlRZgHu3v0CFYhkUvB72l1oxUPtslizzoMAIw7s4EivRjLNT_IjJTUtFNeDz4psmKL_0XikqbWmBiJuiehHaNQuhtivu2Jlk61tpj97mY8asVpKyDFXfK6-OJD1WnvMsZxj4EpPiKW2XPOykOwhOBG"/>
<div class="absolute top-md right-md bg-surface-container-lowest/90 px-sm py-xs rounded-full flex items-center gap-xs">
<span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-label-md text-on-surface">4.9</span>
</div>
</div>
<div class="p-md flex flex-col h-full">
<h2 class="font-headline-md text-headline-md text-primary mb-xs">The Leela Palace, Udaipur</h2>
<p class="font-body-md text-body-md text-on-surface-variant mb-lg flex-grow">
                            A majestic lake palace reflecting the grandeur of Rajasthan's royal heritage. Experience tranquil boat rides and world-class lakeside dining.
                        </p>
<div class="flex items-center justify-between mt-auto">
<div class="flex flex-col">
<span class="font-caption text-caption text-outline">Per Night</span>
<span class="font-headline-md text-headline-md text-primary">₹68,000</span>
</div>
<button class="bg-secondary-container text-on-secondary-container px-md py-sm rounded-lg font-label-md text-label-md hover:scale-95 transition-all" onclick="window.location.href='/checkout'">Book Now</button>
</div>
</div>
</article>
<!-- Stay 3: Wildflower Hall -->
<article class="luxury-card bg-surface-container-lowest rounded-xl overflow-hidden smooth-shadow border border-outline-variant transition-all duration-300 group">
<div class="relative h-[400px] overflow-hidden">
<img alt="Wildflower Hall, Shimla" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" data-alt="An expansive view of the historic Wildflower Hall resort in Shimla, nestled among dense cedar forests and snow-capped Himalayan peaks. The architecture is a classic colonial-style manor with steep roofs. The atmosphere is crisp and clean with high-altitude sunlight filtering through pine trees. The mood is peaceful and refreshing, using a palette of forest greens, slate greys, and pure whites to emphasize high-end mountain seclusion." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAOXy1Kvl0_CHvAOCf9tHZ-kekt-VXLDL5SFNz5_Up6FeilSZIxBzmDSUAm3inLHcVWYZplR7Gmml2UDwuzMP3JLYQeNTfqsY24TJJR2MuMnOG_8BWgUEUM4XJK6E4RX_Dtv1oij4B_HEGEHZhwvnhdfzq8DA0F-_aQmSmLs5nqpSQxoe6xTXC8MNR3bTub3DcejsiZCL7OZbb0FUrO2l9FNDuwcOqFmDTYc7oQmaqpC8RBy3jxkDvMKsoOWMAlV9lh0tGjWnU3aRYh"/>
<div class="absolute top-md right-md bg-surface-container-lowest/90 px-sm py-xs rounded-full flex items-center gap-xs">
<span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-label-md text-on-surface">5.0</span>
</div>
</div>
<div class="p-md flex flex-col h-full">
<h2 class="font-headline-md text-headline-md text-primary mb-xs">Wildflower Hall, Shimla</h2>
<p class="font-body-md text-body-md text-on-surface-variant mb-lg flex-grow">
                            Perched 8,000 feet above sea level, this serene mountain retreat offers panoramic views of the Himalayas and walks through fragrant cedar forests.
                        </p>
<div class="flex items-center justify-between mt-auto">
<div class="flex flex-col">
<span class="font-caption text-caption text-outline">Per Night</span>
<span class="font-headline-md text-headline-md text-primary">₹52,000</span>
</div>
<button class="bg-secondary-container text-on-secondary-container px-md py-sm rounded-lg font-label-md text-label-md hover:scale-95 transition-all" onclick="window.location.href='/checkout'">Book Now</button>
</div>
</div>
</article>
</div>
</section>
<!-- Newsletter / Contact Prompt -->
<section class="py-xl px-margin-desktop max-w-7xl mx-auto">
<div class="bg-primary-container text-on-primary-container p-lg rounded-xl flex flex-col md:flex-row items-center justify-between gap-md smooth-shadow">
<div class="text-center md:text-left">
<h3 class="font-headline-md text-headline-md mb-xs">Need personalized assistance?</h3>
<p class="font-body-md text-body-md opacity-90">Our luxury travel consultants are available 24/7 to plan your perfect stay.</p>
</div>
<button class="bg-surface text-primary px-lg py-md rounded-lg font-label-md text-label-md hover:scale-105 transition-transform whitespace-nowrap">Contact Concierge</button>
</div>
</section>
</main>
<!-- Footer -->
<footer class="w-full px-margin-desktop py-xl flex flex-col md:flex-row justify-between items-center gap-md bg-surface-container-low border-t border-outline-variant">
<div class="flex flex-col items-center md:items-start gap-sm">
<a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><div class="font-display text-headline-md font-bold text-primary">letsgo.com</div></a></a></a>
<p class="font-label-md text-label-md text-on-surface-variant">© 2024 letsgo.com Luxury Indian Travel.</p>
</div>
<div class="flex gap-md flex-wrap justify-center">
<a class="text-on-surface-variant font-label-md text-label-md hover:text-secondary underline transition-all" href="/about-us">About Us</a>
<a class="text-on-surface-variant font-label-md text-label-md hover:text-secondary underline transition-all" href="#">Sustainability</a>
<a class="text-on-surface-variant font-label-md text-label-md hover:text-secondary underline transition-all" href="/developer">Privacy Policy</a>
<a class="text-on-surface-variant font-label-md text-label-md hover:text-secondary underline transition-all" href="#">Terms of Service</a>
<a class="text-on-surface-variant font-label-md text-label-md hover:text-secondary underline transition-all" href="#">Contact</a>
</div>
<div class="flex gap-sm">
<button class="w-10 h-10 flex items-center justify-center rounded-full border border-outline-variant hover:bg-primary-container hover:text-on-primary-container transition-colors opacity-80 hover:opacity-100">
<span class="material-symbols-outlined">public</span>
</button>
<button class="w-10 h-10 flex items-center justify-center rounded-full border border-outline-variant hover:bg-primary-container hover:text-on-primary-container transition-colors opacity-80 hover:opacity-100">
<span class="material-symbols-outlined">share</span>
</button>
</div>
</footer>
<script>
        // Subtle micro-interaction for scroll effects
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.classList.add('shadow-md');
                nav.classList.remove('shadow-sm');
            } else {
                nav.classList.add('shadow-sm');
                nav.classList.remove('shadow-md');
            }
        });

        // Button hover animation
        document.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('mousedown', () => {
                btn.style.transform = 'scale(0.95)';
            });
            btn.addEventListener('mouseup', () => {
                btn.style.transform = 'scale(1)';
            });
        });
    </script>
</body></html><?php /**PATH E:\the last laravel\travel-portal\resources\views/stays.blade.php ENDPATH**/ ?>