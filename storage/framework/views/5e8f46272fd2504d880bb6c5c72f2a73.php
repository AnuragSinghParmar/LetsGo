<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>letsgo.com | Curated Indian Packages</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-error": "#ffffff",
                    "tertiary-container": "#592300",
                    "on-surface": "#1c1b1b",
                    "on-background": "#1c1b1b",
                    "inverse-surface": "#313030",
                    "on-tertiary-fixed": "#341100",
                    "surface-container": "#f0eded",
                    "surface": "#fcf9f8",
                    "on-primary": "#ffffff",
                    "on-tertiary": "#ffffff",
                    "surface-container-highest": "#e5e2e1",
                    "surface-container-lowest": "#ffffff",
                    "secondary-fixed": "#ffdcc2",
                    "tertiary": "#381300",
                    "secondary": "#8f4e00",
                    "primary-container": "#003366",
                    "secondary-fixed-dim": "#ffb77a",
                    "on-tertiary-fixed-variant": "#723610",
                    "on-secondary": "#ffffff",
                    "surface-dim": "#dcd9d9",
                    "on-secondary-container": "#683700",
                    "error-container": "#ffdad6",
                    "surface-container-high": "#eae7e7",
                    "surface-bright": "#fcf9f8",
                    "inverse-on-surface": "#f3f0ef",
                    "background": "#fcf9f8",
                    "on-error-container": "#93000a",
                    "primary-fixed-dim": "#a7c8ff",
                    "primary": "#001e40",
                    "on-secondary-fixed-variant": "#6d3a00",
                    "inverse-primary": "#a7c8ff",
                    "tertiary-fixed-dim": "#ffb690",
                    "surface-container-low": "#f6f3f2",
                    "tertiary-fixed": "#ffdbca",
                    "on-primary-fixed": "#001b3c",
                    "on-primary-container": "#799dd6",
                    "on-tertiary-container": "#d8885c",
                    "surface-tint": "#3a5f94",
                    "primary-fixed": "#d5e3ff",
                    "on-primary-fixed-variant": "#1f477b",
                    "outline-variant": "#c3c6d1",
                    "on-surface-variant": "#43474f",
                    "on-secondary-fixed": "#2e1500",
                    "secondary-container": "#fe9832",
                    "outline": "#737780",
                    "surface-variant": "#e5e2e1",
                    "error": "#ba1a1a"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "sm": "12px",
                    "margin-desktop": "64px",
                    "md": "24px",
                    "xs": "4px",
                    "xl": "80px",
                    "lg": "48px",
                    "gutter": "24px",
                    "margin-mobile": "16px",
                    "base": "8px"
            },
            "fontFamily": {
                    "headline-lg-mobile": ["Montserrat"],
                    "caption": ["Inter"],
                    "label-md": ["Inter"],
                    "display": ["Montserrat"],
                    "body-lg": ["Inter"],
                    "headline-md": ["Montserrat"],
                    "headline-lg": ["Montserrat"],
                    "body-md": ["Inter"]
            },
            "fontSize": {
                    "headline-lg-mobile": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}],
                    "label-md": ["14px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "display": ["48px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                    "headline-lg": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}]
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
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 60%);
        }
        .card-shadow {
            box-shadow: 0px 4px 20px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body class="bg-background text-on-surface font-body-md selection:bg-secondary-container selection:text-on-secondary-container">
<!-- TopNavBar Shell -->
<nav class="bg-surface dark:bg-surface shadow-sm docked full-width top-0 sticky z-50">
<div class="flex items-center justify-between w-full h-20 px-margin-desktop max-w-7xl mx-auto">
<div class="flex items-center gap-lg">
<span class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed-dim">letsgo.com</span>
<div class="hidden md:flex gap-md">
<a class="text-on-surface-variant dark:text-outline-variant font-medium hover:text-secondary dark:hover:text-secondary-fixed-dim transition-colors duration-300" href="/all-destinations">Destinations</a>
<a class="text-on-surface-variant dark:text-outline-variant font-medium hover:text-secondary dark:hover:text-secondary-fixed-dim transition-colors duration-300" href="/stays">Stays</a>
<a class="text-secondary dark:text-secondary-fixed-dim border-b-2 border-secondary dark:border-secondary-fixed-dim pb-1 font-bold" href="/packages">Packages</a>
</div>
</div>
            <div class="flex items-center gap-md">
                <div class="hidden lg:flex items-center bg-surface-container rounded-full px-sm py-xs">
                    <span class="material-symbols-outlined text-outline">search</span>
                    <input class="bg-transparent border-none focus:ring-0 text-label-md" placeholder="Search destinations..." type="text"/>
                </div>
                <?php if(auth()->guard()->check()): ?>
                <span class="text-sm font-semibold text-primary mr-2">Hello, <?php echo e(auth()->user()->name); ?></span>
                <button class="hidden sm:block text-on-surface-variant font-medium hover:text-secondary transition-colors duration-200" onclick="window.location.href='/profile'">Profile</button>
                <form action="/sign-out" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="bg-primary text-white px-md py-xs rounded-lg font-bold scale-95 active:scale-100 transition-transform">Sign Out</button>
                </form>
                <?php else: ?>
                <button class="hidden sm:block text-on-surface-variant font-medium hover:text-secondary transition-colors duration-200" onclick="window.location.href='/sign-in'">Login</button>
                <button class="bg-primary text-white px-md py-xs rounded-lg font-bold scale-95 active:scale-100 transition-transform" onclick="window.location.href='/sign-up'">Sign Up</button>
                <?php endif; ?>
            </div>
</div>
</nav>
<main>
<!-- Hero Section -->
<section class="relative h-[614px] min-h-[500px] flex items-center justify-center overflow-hidden">
<img alt="Himalayan peaks at dawn" class="absolute inset-0 w-full h-full object-cover" data-alt="A panoramic, high-resolution landscape of the majestic Himalayan mountain range at sunrise. The peaks are dusted with pristine white snow, glowing with soft golden morning light. The foreground shows a deep, misty valley with dark silhouettes of pine trees. The overall mood is peaceful, awe-inspiring, and premium, perfectly matching a high-end light-mode travel UI aesthetic with vibrant blue and warm orange tones." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAL40Db_LUDZ03Id9Mdr1YBIlOH3RVZHAhlrFuVCVNCqToDt_M6Ypt6bOhKBFAI9TGndk64zy1OQd1fma65NBm1Rp9lLGHmDQrJMrOkb74CJqrSV8EQ-MQxUS8-5spWiCSIHSfePKU28E_zKRASeWfVAYv7awRfhDAr0g1q8r5BN7uC6AqW5hi9pGeJkOFYZQMDKRHoqI4g_rLEz3TG01aZxyY5V-lujPMLaxMENw8mcKeJMwHgnJnN0fCAYfYIvdSo6tD2VkC3ztbf"/>
<div class="absolute inset-0 bg-black/30"></div>
<div class="relative z-10 text-center text-white px-margin-mobile max-w-4xl">
<h1 class="font-display text-display mb-md drop-shadow-lg">Unforgettable Indian Journeys</h1>
<p class="font-body-lg text-body-lg text-white/90 max-w-2xl mx-auto drop-shadow-md">
                    Immerse yourself in the soul of Bharat with our all-inclusive curated experiences. From royal palaces to tranquil backwaters, we handle every detail.
                </p>
</div>
</section>

<!-- Deal of the Month -->
<section class="px-margin-desktop max-w-7xl mx-auto mb-xl package-card" data-themes="honeymoon,family" data-duration="6" data-price="44249" data-destination="Kerala">
<h2 class="font-headline-lg text-headline-lg mb-lg flex items-center gap-sm">
<span class="material-symbols-outlined text-secondary-container" style="font-variation-settings: 'FILL' 1;">stars</span>
                Deal of the Month
            </h2>
<div class="relative rounded-xl overflow-hidden card-shadow group h-[450px] flex flex-col md:flex-row bg-surface">
<div class="md:w-3/5 relative overflow-hidden">
<img alt="Kerala Houseboat" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" data-alt="A luxurious houseboat floating on the calm, reflective backwaters of Kerala at dusk. The sky is painted in soft purples and oranges. Coconut palms lean over the water's edge. The houseboat is made of rich, polished wood with warm interior lighting glowing from the windows. The image evokes a sense of supreme peace, exclusivity, and luxury within a high-brightness light-mode travel interface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBaxUmgyUaii18S47ZSjBZEmHaBK75uDrYYRiiBS-MWZeGhzTufdXly9d47iBpSCP6r9HzN7Vd56jJDYmFzaFpYt3THkmmbOpXoxoQKVQ35_3Ve_9plVNdvQUjgVKRikBbga-bnADnJkGR5QecS63rrM2kDx1JbbRMzgHnxgbUl0cGcfrABjGfLyHsc-e7WHeTe_ny1jOPq2IScBiZWwg9IceUh3r9idMg_uf7DkssVFM1zmR3EA2rg-bb1LEzVPmfjw59-TG7FjZvA"/>
<div class="absolute top-md left-md flex flex-col gap-xs">
<span class="bg-secondary-container text-on-secondary-container px-sm py-xs rounded-lg font-bold text-label-md uppercase tracking-widest shadow-lg">Save 25%</span>
<span class="bg-primary text-white px-sm py-xs rounded-lg font-bold text-label-md uppercase tracking-widest shadow-lg">Bestseller</span>
</div>
</div>
<div class="md:w-2/5 p-lg flex flex-col justify-between">
<div>
<div class="flex items-center gap-xs text-secondary font-bold mb-xs">
<span class="material-symbols-outlined text-sm">schedule</span>
<span class="text-label-md">6 Nights / 7 Days</span>
</div>
<h3 class="font-headline-lg text-headline-lg text-primary mb-md">Kerala Backwaters &amp; Bliss</h3>
<p class="text-on-surface-variant mb-lg leading-relaxed">
                            Experience the serene lagoons of Alleppey on a private houseboat, followed by the emerald hills of Munnar. Includes authentic Ayurveda sessions and local cuisine tours.
                        </p>
<div class="space-y-sm mb-lg">
<div class="flex items-center gap-md">
<div class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-[20px]">hotel</span>
</div>
<span class="text-body-md font-medium">5-Star Luxury Resorts</span>
</div>
<div class="flex items-center gap-md">
<div class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-[20px]">restaurant</span>
</div>
<span class="text-body-md font-medium">Full Board (All Meals)</span>
</div>
<div class="flex items-center gap-md">
<div class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-[20px]">directions_car</span>
</div>
<span class="text-body-md font-medium">Private AC Chauffeur</span>
</div>
</div>
</div>
<div class="flex items-end justify-between pt-md border-t border-outline-variant">
<div>
<span class="text-caption text-outline line-through block">₹58,999</span>
<span class="text-headline-md font-bold text-primary">₹44,249</span>
<span class="text-caption text-outline">/ person</span>
</div>
<button class="bg-primary text-white px-lg py-sm rounded-lg font-bold hover:bg-primary-container transition-colors book-package-btn" data-destination="Kerala" data-hotel="Kerala Backwaters & Bliss" data-price="44249">Book Now</button>
</div>
</div>
</div>
</section>
<!-- Package Grid -->
<section class="px-margin-desktop max-w-7xl mx-auto mb-xl">
<h2 class="font-headline-lg text-headline-lg mb-lg">Trending Packages</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter" id="packages-grid">
<!-- No Packages Found Message -->
<div id="no-packages-message" class="hidden col-span-full py-xl text-center bg-surface-container-low rounded-xl border border-outline-variant/30">
    <span class="material-symbols-outlined text-primary text-5xl mb-md">travel_explore</span>
    <h3 class="font-headline-md text-primary mb-xs">No matching packages found</h3>
    <p class="text-on-surface-variant text-body-md">Try adjusting your filters to find your next adventure.</p>
</div>

<!-- Card 1 -->
<div class="bg-surface rounded-xl overflow-hidden card-shadow group border border-outline-variant/20 hover:-translate-y-2 transition-all duration-300 package-card" data-themes="spiritual,family" data-duration="5" data-price="32500" data-destination="Delhi">
<div class="h-64 relative overflow-hidden">
<img alt="Golden Triangle" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="A breathtaking view of the Taj Mahal in Agra, India, during the golden hour of sunset. The marble monument glows with a warm, pearlescent light against a clear orange and yellow sky. The foreground includes the reflecting pool and symmetrical gardens. The image captures a timeless, majestic atmosphere with high contrast and vibrant saturation, suitable for a premier travel website." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAJRQZMREy0_QVDqOeDzdYzf0EpM1ptC1opCaETdJc_UhWVaLlEdjRAdrTJqVVNHijLv41BFB7Vucg_S0fTLh1B6SNoiwEdewS9rUl_ynu4FYlDx86NC5HNlnMH_zZYib_mBgp0WPwMuaCcmfQRpAIIzew_C5znYVseB3RI78fERoGsPB6dFgIY1VNDS5aXRryPubzOnBvVOHRxhd61SRBVa2AjMGoRXq8q7-OtbDYmdSgEbcIlLmG2jbtQnJyMf-LMJSKQG-4vVst2"/>
<div class="absolute bottom-0 left-0 right-0 p-md scrim-gradient text-white">
<span class="text-caption font-bold">HERITAGE</span>
</div>
</div>
<div class="p-md">
<div class="flex justify-between items-start mb-sm">
<h3 class="font-headline-md text-primary">Golden Triangle Heritage</h3>
<div class="flex items-center gap-xs bg-surface-container px-xs py-[2px] rounded">
<span class="material-symbols-outlined text-secondary text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="text-caption font-bold">4.9</span>
</div>
</div>
<p class="text-caption text-outline mb-md flex items-center gap-xs">
<span class="material-symbols-outlined text-[18px]">location_on</span>
                            Delhi • Agra • Jaipur
                        </p>
<ul class="space-y-xs mb-lg">
<li class="flex items-center gap-sm text-label-md text-on-surface-variant">
<span class="material-symbols-outlined text-secondary text-[18px]">done</span> Private Guided Tours
                            </li>
<li class="flex items-center gap-sm text-label-md text-on-surface-variant">
<span class="material-symbols-outlined text-secondary text-[18px]">done</span> Taj Mahal Sunrise Entry
                            </li>
</ul>
<div class="flex items-center justify-between mt-lg">
<div>
<span class="text-caption text-outline block">Starting at</span>
<span class="font-bold text-headline-md">₹32,500</span>
</div>
<div class="flex flex-col items-end">
<span class="text-caption font-bold text-secondary">5 Nights</span>
<button class="bg-primary text-white px-md py-xs rounded-lg font-bold text-label-md hover:bg-primary-container transition-colors book-package-btn" data-destination="Delhi" data-hotel="Golden Triangle Heritage" data-price="32500">Book Now</button>
</div>
</div>
</div>
</div>
<!-- Card 2 -->
<div class="bg-surface rounded-xl overflow-hidden card-shadow group border border-outline-variant/20 hover:-translate-y-2 transition-all duration-300 package-card" data-themes="family,honeymoon" data-duration="7" data-price="45999" data-destination="Udaipur">
<div class="h-64 relative overflow-hidden">
<img alt="Rajasthan Escape" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="A vibrant landscape of the Thar Desert in Rajasthan, India, featuring rolling sand dunes under a vast, cloudless deep blue sky. A caravan of camels led by locals in traditional colorful turbans is visible in the distance. The lighting is harsh but beautiful, highlighting the textures of the sand ripples. The overall aesthetic is warm, adventurous, and culturally rich, fitting a premium travel design system." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDrCpGq17x_zsO8KHDbgF4SPXqcIwb-HKjg69i4GYsBzeJnrQd7OOYWRZUE6-ZmNdLSmGCc0xt9m0faDDuj46T5zH2mljVhhTFPCy51qERsZwi_CHp1s-EH9gRH45QhZ_W_VSlvAs1eYt_JjnPDM0X4yChm3DC0GSPcyb-zi7z1HGtFdqDLZ-X5lkq4RefdXtPN991y886hOhS5IOXgD_2TbuCHG94B2FndmsOKEnjjrzINkICuvwbAQa0N75gnct7AfGul6xQofbIH"/>
<div class="absolute bottom-0 left-0 right-0 p-md scrim-gradient text-white">
<span class="text-caption font-bold">CULTURAL</span>
</div>
</div>
<div class="p-md">
<div class="flex justify-between items-start mb-sm">
<h3 class="font-headline-md text-primary">Royal Rajasthan Escape</h3>
<div class="flex items-center gap-xs bg-surface-container px-xs py-[2px] rounded">
<span class="material-symbols-outlined text-secondary text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="text-caption font-bold">4.8</span>
</div>
</div>
<p class="text-caption text-outline mb-md flex items-center gap-xs">
<span class="material-symbols-outlined text-[18px]">location_on</span>
                            Udaipur • Jodhpur • Jaisalmer
                        </p>
<ul class="space-y-xs mb-lg">
<li class="flex items-center gap-sm text-label-md text-on-surface-variant">
<span class="material-symbols-outlined text-secondary text-[18px]">done</span> Heritage Palace Stays
                            </li>
<li class="flex items-center gap-sm text-label-md text-on-surface-variant">
<span class="material-symbols-outlined text-secondary text-[18px]">done</span> Desert Safari &amp; Camp
                            </li>
</ul>
<div class="flex items-center justify-between mt-lg">
<div>
<span class="text-caption text-outline block">Starting at</span>
<span class="font-bold text-headline-md">₹45,999</span>
</div>
<div class="flex flex-col items-end">
<span class="text-caption font-bold text-secondary">7 Nights</span>
<button class="bg-primary text-white px-md py-xs rounded-lg font-bold text-label-md hover:bg-primary-container transition-colors book-package-btn" data-destination="Udaipur" data-hotel="Royal Rajasthan Escape" data-price="45999">Book Now</button>
</div>
</div>
</div>
</div>
<!-- Card 3 -->
<div class="bg-surface rounded-xl overflow-hidden card-shadow group border border-outline-variant/20 hover:-translate-y-2 transition-all duration-300 package-card" data-themes="adventure" data-duration="6" data-price="39800" data-destination="Leh-Ladakh">
<div class="h-64 relative overflow-hidden">
<img alt="Ladakh Adventure" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="A breathtaking view of the snow-capped Himalayan peaks of Ladakh, India, under a brilliant turquoise sky. In the foreground, a crystal-clear high-altitude lake reflects the surrounding mountains. The landscape is desolate yet strikingly beautiful with shades of ochre and white. The mood is spiritual, serene, and adventurous, captured in a clean, minimalist photographic style for a luxury travel interface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBelWz9NINF_skcyN0NeN65Ctj1RCMDgoff6ErCuAUbK8X4FW8OfXUFT3CvR695WfmWDnrfVIJeZRvWEPzAPC_tN8ovwWBIJH_AdrLrV5CCMLbmzPa9WSmgc93g00T3VUx9fGbB29yMhaBmAi5mzp6JiYsAZMInlts1wahmp-Qu47XVbB-7waPOcKdGudFdw0tbOPqSj36-LD6F3mjSKtzb6RZ87JS8_5t1baZFzVMvXOexpRDvp6PaUMlBVirF44SkapckDpowF76a"/>
<div class="absolute bottom-0 left-0 right-0 p-md scrim-gradient text-white">
<span class="text-caption font-bold">ADVENTURE</span>
</div>
</div>
<div class="p-md">
<div class="flex justify-between items-start mb-sm">
<h3 class="font-headline-md text-primary">Ladakh: Roof of the World</h3>
<div class="flex items-center gap-xs bg-surface-container px-xs py-[2px] rounded">
<span class="material-symbols-outlined text-secondary text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="text-caption font-bold">5.0</span>
</div>
</div>
<p class="text-caption text-outline mb-md flex items-center gap-xs">
<span class="material-symbols-outlined text-[18px]">location_on</span>
                            Leh • Nubra Valley • Pangong
                        </p>
<ul class="space-y-xs mb-lg">
<li class="flex items-center gap-sm text-label-md text-on-surface-variant">
<span class="material-symbols-outlined text-secondary text-[18px]">done</span> 4x4 Luxury Transport
                            </li>
<li class="flex items-center gap-sm text-label-md text-on-surface-variant">
<span class="material-symbols-outlined text-secondary text-[18px]">done</span> Oxygen Support &amp; Permits
                            </li>
</ul>
<div class="flex items-center justify-between mt-lg">
<div>
<span class="text-caption text-outline block">Starting at</span>
<span class="font-bold text-headline-md">₹39,800</span>
</div>
<div class="flex flex-col items-end">
<span class="text-caption font-bold text-secondary">6 Nights</span>
<button class="bg-primary text-white px-md py-xs rounded-lg font-bold text-label-md hover:bg-primary-container transition-colors book-package-btn" data-destination="Leh-Ladakh" data-hotel="Ladakh: Roof of the World" data-price="39800">Book Now</button>
</div>
</div>
</div>
</div>
</div>
</section>

</main>
<!-- Footer -->
<footer class="bg-surface-container dark:bg-surface-container-highest w-full py-lg border-t border-outline-variant dark:border-outline">
<div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-desktop max-w-7xl mx-auto">
<div class="space-y-md">
<span class="font-headline-sm text-headline-sm font-bold text-primary dark:text-primary-fixed-dim">letsgo.com</span>
<p class="text-on-surface-variant dark:text-outline-variant font-body-md">Your gateway to extraordinary journeys across the Indian subcontinent. Experience luxury, culture, and adventure.</p>
</div>
<div>
<h4 class="font-label-md text-label-md mb-md uppercase tracking-widest text-primary">Company</h4>
<div class="flex flex-col gap-sm">
<a class="text-on-surface-variant dark:text-outline-variant hover:text-secondary transition-colors duration-200" href="/about-us">About Us</a>
<a class="text-on-surface-variant dark:text-outline-variant hover:text-secondary transition-colors duration-200" href="/careers">Careers</a>
<a class="text-on-surface-variant dark:text-outline-variant hover:text-secondary transition-colors duration-200" href="#">Sustainability</a>
</div>
</div>
<div>
<h4 class="font-label-md text-label-md mb-md uppercase tracking-widest text-primary">Partnerships</h4>
<div class="flex flex-col gap-sm">
<a class="text-on-surface-variant dark:text-outline-variant hover:text-secondary transition-colors duration-200" href="#">Partner with Us</a>
<a class="text-on-surface-variant dark:text-outline-variant hover:text-secondary transition-colors duration-200" href="#">Affiliate Program</a>
<a class="text-on-surface-variant dark:text-outline-variant hover:text-secondary transition-colors duration-200" href="/developer">Support</a>
</div>
</div>
<div>
<h4 class="font-label-md text-label-md mb-md uppercase tracking-widest text-primary">Legal</h4>
<div class="flex flex-col gap-sm">
<a class="text-on-surface-variant dark:text-outline-variant hover:text-secondary transition-colors duration-200" href="/developer">Privacy Policy</a>
<a class="text-on-surface-variant dark:text-outline-variant hover:text-secondary transition-colors duration-200" href="#">Terms</a>
<div class="flex gap-md mt-md">
<span class="material-symbols-outlined text-primary cursor-pointer hover:text-secondary">public</span>
<span class="material-symbols-outlined text-primary cursor-pointer hover:text-secondary">share</span>
<span class="material-symbols-outlined text-primary cursor-pointer hover:text-secondary">person</span>
</div>
</div>
</div>
</div>
<div class="mt-lg pt-md border-t border-outline-variant/30 px-margin-desktop max-w-7xl mx-auto text-center">
<p class="text-caption text-on-surface-variant">© 2026 letsgo.com. Exploring India, one journey at a time.</p>
</div>
</footer>

<!-- Booking Modal -->
<div id="booking-modal" class="fixed inset-0 z-50 flex items-center justify-center p-md bg-black/40 backdrop-blur-md opacity-0 pointer-events-none transition-opacity duration-300">
  <div class="bg-white dark:bg-surface-container-lowest border border-outline-variant/30 rounded-2xl max-w-md w-full shadow-2xl relative p-lg transform scale-95 opacity-0 transition-all duration-300" id="booking-modal-card">
    <!-- Close Button -->
    <button id="booking-modal-close" class="absolute top-md right-md text-outline hover:text-on-surface transition-colors cursor-pointer">
      <span class="material-symbols-outlined">close</span>
    </button>
    
    <!-- Title -->
    <h3 class="font-headline-md text-headline-md text-primary mb-xs">Book Package</h3>
    <p id="booking-modal-subtitle" class="text-on-surface-variant text-body-md mb-md"></p>
    
    <!-- Form -->
    <div class="space-y-md">
      <div class="grid grid-cols-2 gap-md">
        <div class="space-y-xs">
          <label class="font-label-md text-label-md text-outline">Check-in Date</label>
          <input type="date" id="booking-modal-in" class="w-full px-md py-sm rounded border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary/20 transition-colors font-body-md text-body-md bg-white">
        </div>
        <div class="space-y-xs">
          <label class="font-label-md text-label-md text-outline">Check-out Date</label>
          <input type="date" id="booking-modal-out" class="w-full px-md py-sm rounded border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary/20 transition-colors font-body-md text-body-md bg-white">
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


        // --- 2. BOOKING MODAL INTEGRATION ---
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

        // Setup dates setup
        const today = new Date();
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);
        const nextWeek = new Date(tomorrow);
        nextWeek.setDate(nextWeek.getDate() + 7);

        const formatDate = (date) => {
            return date.toISOString().split('T')[0];
        };

        if (checkInInput) {
            checkInInput.min = formatDate(tomorrow);
            checkInInput.value = formatDate(tomorrow);
        }
        if (checkOutInput) {
            checkOutInput.min = formatDate(tomorrow);
            checkOutInput.value = formatDate(nextWeek);
        }

        if (checkInInput && checkOutInput) {
            checkInInput.addEventListener('change', () => {
                const checkInDate = new Date(checkInInput.value);
                const minCheckOut = new Date(checkInDate);
                minCheckOut.setDate(minCheckOut.getDate() + 1);
                checkOutInput.min = formatDate(minCheckOut);
                if (new Date(checkOutInput.value) <= checkInDate) {
                    checkOutInput.value = formatDate(minCheckOut);
                }
            });
        }

        function openBookingModal(destination, hotel, price) {
            currentDestination = destination || 'Kerala';
            currentHotel = hotel || '';
            currentPrice = price || '';

            if (modalSubtitle) {
                modalSubtitle.innerHTML = `<span class="font-semibold text-primary">${currentHotel}</span> for ${currentDestination}`;
            }

            if (modal) {
                modal.classList.remove('pointer-events-none', 'opacity-0');
                modal.classList.add('opacity-100');
            }
            if (modalCard) {
                setTimeout(() => {
                    modalCard.classList.remove('scale-95', 'opacity-0');
                    modalCard.classList.add('scale-100', 'opacity-100');
                }, 50);
            }
        }

        function closeBookingModal() {
            if (modalCard) {
                modalCard.classList.remove('scale-100', 'opacity-100');
                modalCard.classList.add('scale-95', 'opacity-0');
            }
            setTimeout(() => {
                if (modal) {
                    modal.classList.remove('opacity-100');
                    modal.classList.add('pointer-events-none', 'opacity-0');
                }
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
                const checkIn = checkInInput ? checkInInput.value : '';
                const checkOut = checkOutInput ? checkOutInput.value : '';
                const guests = guestsSelect ? guestsSelect.value : '1';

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

        // Attach listeners to all "Book Now" buttons on package cards
        document.querySelectorAll('.book-package-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();

                const destination = btn.getAttribute('data-destination');
                const hotel = btn.getAttribute('data-hotel');
                const price = btn.getAttribute('data-price');

                openBookingModal(destination, hotel, price);
            });
        });
    });
</script>
</body></html><?php /**PATH E:\the last laravel\travel-portal\resources\views/travel-packages.blade.php ENDPATH**/ ?>