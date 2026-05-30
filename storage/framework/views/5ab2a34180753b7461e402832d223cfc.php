<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>letsgo.com - Your Journey Begins Here</title>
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
                        "secondary-container": "#fe9832",
                        "on-tertiary": "#ffffff",
                        "on-surface-variant": "#43474f",
                        "primary-fixed": "#d5e3ff",
                        "surface-container-low": "#f6f3f2",
                        "on-secondary-container": "#683700",
                        "secondary-fixed-dim": "#ffb77a",
                        "outline": "#737780",
                        "surface-dim": "#dcd9d9",
                        "primary-container": "#003366",
                        "surface-container-highest": "#e5e2e1",
                        "surface": "#fcf9f8",
                        "tertiary-fixed": "#ffdbca",
                        "surface-tint": "#3a5f94",
                        "tertiary-container": "#592300",
                        "secondary-fixed": "#ffdcc2",
                        "on-background": "#1c1b1b",
                        "secondary": "#8f4e00",
                        "on-primary-fixed": "#001b3c",
                        "surface-variant": "#e5e2e1",
                        "error": "#ba1a1a",
                        "on-secondary-fixed-variant": "#6d3a00",
                        "outline-variant": "#c3c6d1",
                        "on-secondary": "#ffffff",
                        "on-tertiary-fixed": "#341100",
                        "surface-container": "#f0eded",
                        "inverse-surface": "#313030",
                        "tertiary": "#381300",
                        "error-container": "#ffdad6",
                        "inverse-primary": "#a7c8ff",
                        "on-primary-container": "#799dd6",
                        "on-primary": "#ffffff",
                        "tertiary-fixed-dim": "#ffb690",
                        "surface-container-lowest": "#ffffff",
                        "inverse-on-surface": "#f3f0ef",
                        "on-surface": "#1c1b1b",
                        "on-primary-fixed-variant": "#1f477b",
                        "on-secondary-fixed": "#2e1500",
                        "background": "#fcf9f8",
                        "on-error-container": "#93000a",
                        "on-error": "#ffffff",
                        "primary": "#001e40",
                        "surface-bright": "#fcf9f8",
                        "on-tertiary-container": "#d8885c",
                        "on-tertiary-fixed-variant": "#723610",
                        "primary-fixed-dim": "#a7c8ff",
                        "surface-container-high": "#eae7e7"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "md": "24px",
                        "base": "8px",
                        "sm": "12px",
                        "lg": "48px",
                        "margin-mobile": "16px",
                        "margin-desktop": "64px",
                        "xl": "80px",
                        "gutter": "24px",
                        "xs": "4px"
                    },
                    "fontFamily": {
                        "label-md": ["Inter"],
                        "caption": ["Inter"],
                        "headline-md": ["Montserrat"],
                        "headline-lg-mobile": ["Montserrat"],
                        "display": ["Montserrat"],
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-lg": ["Montserrat"]
                    },
                    "fontSize": {
                        "label-md": ["14px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}],
                        "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                        "headline-lg-mobile": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "display": ["48px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "headline-lg": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}]
                    }
                }
            }
        }
    </script>
<style>
        .scrim-gradient {
            background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0) 60%);
        }
        .hero-shadow {
            box-shadow: 0px 10px 30px rgba(0,0,0,0.1);
        }
        .card-shadow {
            box-shadow: 0px 4px 20px rgba(0,0,0,0.05);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-surface text-on-surface font-body-md overflow-x-hidden">
<!-- Top Navigation -->
<nav class="bg-surface dark:bg-surface-dim flex justify-between items-center px-margin-desktop w-full h-20 z-50 fixed top-0 shadow-sm transition-all duration-300" id="topNav">
<a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><div class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed">letsgo.com</div></a></a></a></a>
<div class="hidden md:flex items-center space-x-lg">
<a class="font-label-md text-label-md text-primary dark:text-primary-fixed border-b-2 border-primary dark:border-primary-fixed pb-1 hover:text-primary dark:hover:text-primary-fixed transition-colors duration-200" href="/all-destinations" href="/all-destinations">Destinations</a>
<a class="font-label-md text-label-md text-on-surface-variant dark:text-outline-variant hover:text-primary dark:hover:text-primary-fixed transition-colors duration-200" href="/stays">Stays</a>
<a class="font-label-md text-label-md text-on-surface-variant dark:text-outline-variant hover:text-primary dark:hover:text-primary-fixed transition-colors duration-200" href="/packages">Packages</a>
</div>
        <div class="flex items-center gap-md">
            <?php if(auth()->guard()->check()): ?>
            <span class="text-sm font-semibold text-primary dark:text-primary-fixed mr-2">Hello, <?php echo e(auth()->user()->name); ?></span>
            <button class="hidden md:block font-label-md text-label-md text-primary hover:opacity-80 transition-opacity" onclick="window.location.href='/profile'">Profile</button>
            <form action="/sign-out" method="POST" class="inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2">Sign Out</button>
            </form>
            <?php else: ?>
            <button class="hidden md:block font-label-md text-label-md text-primary hover:opacity-80 transition-opacity" onclick="window.location.href='/sign-in'">Sign In</button>
            <button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2" onclick="window.location.href='/sign-up'">Sign Up</button>
            <?php endif; ?>
            <button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform" onclick="window.location.href='/checkout'">Book Now</button>
        </div>
</nav>
<!-- Hero Section -->
<section class="relative h-[921px] min-h-[600px] flex items-center justify-center overflow-hidden">
<img class="absolute inset-0 w-full h-full object-cover" data-alt="A majestic wide-angle shot of the Taj Mahal at dawn, with soft golden sunlight illuminating the white marble dome and reflecting perfectly in the serene foreground water channel. The atmosphere is peaceful and ethereal, capturing the minimalist grandeur of the iconic structure against a clear, soft blue sky. The lighting is high-key and elegant, emphasizing the pristine beauty and historical weight of the location in a premium travel editorial style." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDyzRcvik70BZNaGbY7iPj5vyiAXLDQh8wYEhZcHxIjbQptyWzf7H0b7p3Ri2oorXLB4c3_QOVsyH0FZu4luWGycxFzbgN33MvwuDTkpRwHQ_NYWNU8NrONqfrJ8cwXcx-D_HXGx9FPnDGtmxVnFnznMY5iTEUmS23X-A1CmJgqHgjgI7zlGE56TAsocj2btj9HZFufx65XFCirTf3QnkSnxaiW26FRHMtCYqHWTf3LOEVXDmqzcJ4Cfdlt1thK3-q-kd2FG4wtz1ct"/>
<div class="absolute inset-0 bg-black/20"></div>
<!-- Search Pill -->
<div class="relative z-10 w-full max-w-5xl px-margin-mobile">
<div class="text-center mb-lg">
<h1 class="font-display text-display text-white drop-shadow-lg mb-base">Discover India's Soul</h1>
<p class="font-body-lg text-body-lg text-white/90 drop-shadow-md">Curated journeys through the heart of the subcontinent.</p>
</div>
<form action="/search" method="GET" class="bg-surface p-base rounded-full hero-shadow flex flex-col md:flex-row items-center gap-xs md:gap-0 max-w-4xl mx-auto border border-[#EEEEEE] w-full">
<div class="flex-1 w-full flex items-center px-md py-sm border-r border-[#EEEEEE] last:border-0">
<span class="material-symbols-outlined text-primary mr-sm" data-icon="location_on">location_on</span>
<div class="flex flex-col flex-grow">
<span class="font-label-md text-[10px] text-on-surface-variant uppercase tracking-wider">Where to?</span>
<select name="query" class="bg-transparent border-none p-0 focus:ring-0 font-body-md text-on-surface w-full outline-none">
<option value="" disabled selected>Search destinations</option>
<option value="Delhi">Delhi</option>
<option value="Mumbai">Mumbai</option>
<option value="Varanasi">Varanasi</option>
<option value="Goa">Goa</option>
<option value="Jaipur">Jaipur</option>
<option value="Manali">Manali</option>
<option value="Kerala">Kerala</option>
</select>
</div>
</div>
<div class="flex-1 w-full flex items-center px-md py-sm border-r border-[#EEEEEE] last:border-0">
<span class="material-symbols-outlined text-primary mr-sm" data-icon="calendar_month">calendar_month</span>
<div class="flex flex-col flex-grow">
<span class="font-label-md text-[10px] text-on-surface-variant uppercase tracking-wider">Dates</span>
<input name="dates" class="bg-transparent border-none p-0 focus:ring-0 font-body-md text-on-surface placeholder:text-outline w-full outline-none" type="date"/>
</div>
</div>
<div class="flex-1 w-full flex items-center px-md py-sm border-r border-[#EEEEEE] last:border-0">
<span class="material-symbols-outlined text-primary mr-sm" data-icon="person">person</span>
<div class="flex flex-col flex-grow">
<span class="font-label-md text-[10px] text-on-surface-variant uppercase tracking-wider">Guests</span>
<select name="guests" class="bg-transparent border-none p-0 focus:ring-0 font-body-md text-on-surface w-full outline-none">
<option value="" disabled selected>Add guests</option>
<option value="1">1 Guest</option>
<option value="2">2 Guests</option>
<option value="3">3 Guests</option>
<option value="4">4 Guests</option>
<option value="5+">5+ Guests</option>
</select>
</div>
</div>
<button type="submit" class="bg-secondary-container text-on-secondary-container h-full px-lg py-md rounded-full font-label-md text-label-md hover:brightness-110 transition-all flex items-center justify-center gap-sm cursor-pointer">
<span class="material-symbols-outlined" data-icon="search">search</span>
<span>Search</span>
</button>
</form>
</div>
</section>
<!-- Section 1: Explore India -->
<section class="py-xl px-margin-desktop bg-surface-bright">
<div class="flex justify-between items-end mb-lg">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary mb-xs">Explore India</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Uncover the vibrant colors and timeless traditions of our most loved cities.</p>
</div>
<a class="font-label-md text-label-md text-primary flex items-center gap-xs hover:underline decoration-2 underline-offset-4" href="/all-destinations">
                View all cities <span class="material-symbols-outlined text-[18px]" data-icon="arrow_forward">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
<!-- Mumbai -->
<div onclick="window.location.href='/mumbai'" class="md:col-span-8 group cursor-pointer overflow-hidden rounded-xl card-shadow border border-[#EEEEEE]">
<div class="relative h-[400px]">
<img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A cinematic wide shot of the Gateway of India in Mumbai during the blue hour. The Victorian Gothic architecture is beautifully lit, casting a warm yellow glow that reflects on the calm Arabian Sea. The atmosphere is vibrant and historic, with a minimal, clean light-mode aesthetic emphasizing the structural details and the vast, peaceful harbor background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAbNsk6eCgcpv4GrqMaOCFUt18_LlqtY2nGFg8V4FNTrJz12r1FzcpBnTop3eAK3IgD4WMuHBe2lsT4bUQ_CBI1nWRoUUh0oZ56SEDfbsVF2OhcFgtXysbJqu4vvpHO-4eWJA3pKTPkEgMCdqTZF9sUCrW7pMk1rUTwBGxtfBdZDZVcbIZtONMmUlMBFCLPKemjdOqve9hZGywchQhrQ99_MzeiTMABFf4WXWUu9OcW-C71FjkxMjVxMjlNvS8CPgmd_m1vDTMsQSy9"/>
<div class="absolute inset-0 scrim-gradient"></div>
<div class="absolute bottom-0 left-0 p-lg text-white">
<h3 class="font-headline-md text-headline-md mb-xs">Mumbai</h3>
<p class="font-body-md opacity-90 mb-md">The Gateway to India and the city of dreams.</p>
<span class="font-label-md bg-white/20 backdrop-blur-md px-md py-xs rounded-full">From ₹6,500</span>
</div>
</div>
</div>
<!-- Delhi -->
<div onclick="window.location.href='/delhi'" class="md:col-span-4 group cursor-pointer overflow-hidden rounded-xl card-shadow border border-[#EEEEEE]">
<div class="relative h-[400px]">
<img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A focused shot of the India Gate in New Delhi, framed by lush green trees under a bright, high-noon sun. The sandstone texture is crisp and detailed, evoking a sense of pride and historical significance. The design is airy and minimalist, using high-saturation natural greens and warm stone tones to create a premium travel photography look." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC18pir31rmd1x56cIWfvpZIIqN7JVUdMhrhyAL6EvpxMRfNQgJWAaOqvgev8y-2RZBqGkrWfewXtD9042dMdUK35XTJUS9G5fbMeG4GjOYpyjhO04yhAOsVMXPnO14VqhP9QVlhTGrPaAcRijICY0-vdQ8O6jPAA_mu2e4RIcyextb51oy52PIgW5Hux8jZdYQ7VjLjqxdw7Vk0kHgMsvHJ5iHJbWfQHxCsHE--rbVJGH-elROfdPWb361GtJZJ93BZglGcsDHlX7T"/>
<div class="absolute inset-0 scrim-gradient"></div>
<div class="absolute bottom-0 left-0 p-lg text-white">
<h3 class="font-headline-md text-headline-md mb-xs">Delhi</h3>
<p class="font-body-md opacity-90 mb-md">Centuries of history in every corner.</p>
<span class="font-label-md bg-white/20 backdrop-blur-md px-md py-xs rounded-full">From ₹5,200</span>
</div>
</div>
</div>
<!-- Jaipur -->
<div onclick="window.location.href='/jaipur'" class="md:col-span-4 group cursor-pointer overflow-hidden rounded-xl card-shadow border border-[#EEEEEE]">
<div class="relative h-[300px]">
<img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A detailed architectural capture of the Hawa Mahal's pink sandstone facade in Jaipur. The intricate honeycomb windows are highlighted by soft, side-lit afternoon sun, creating beautiful shadows and depth. The palette is dominated by warm pinks and terracotta, presented in a clean, modern, minimalist travel style that celebrates craftsmanship." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDuCINW6wbuFgYd9ZIQ7yaQJpuk6N_0InCPrrntktr24SSxKvRxq1AOQNU7A1Nzlso_dEU7THRiE-_8a5V9QsRfW_elNQh1QbR1xGR4JKXbY9Zgpys4DDFoMvAkztfsU0tHTpRqNz2F1P8tyVjFzvrLE9TRcxZXsFdjTQ50yVTt2BeuNr9GjuhIes8PdDsqACzDSp_N4YhEX0pD5w8bXEbzqrELjdK5X0dAXqMJMtRuzgATTLcuqYTSVl7d9kDRym3Kz14xoG0JEKLz"/>
<div class="absolute inset-0 scrim-gradient"></div>
<div class="absolute bottom-0 left-0 p-lg text-white">
<h4 class="font-headline-md text-headline-md mb-xs">Jaipur</h4>
<span class="font-label-md bg-white/20 backdrop-blur-md px-md py-xs rounded-full">From ₹4,800</span>
</div>
</div>
</div>
<!-- Goa -->
<div onclick="window.location.href='/goa'" class="md:col-span-4 group cursor-pointer overflow-hidden rounded-xl card-shadow border border-[#EEEEEE]">
<div class="relative h-[300px]">
<img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A serene beach scene in Goa at sunset, with swaying palm trees and soft, rolling turquoise waves hitting the golden shore. The lighting is warm and golden, creating a relaxed, tropical mood. The visual style is minimal and breathable, focusing on the natural beauty and the inviting warmth of the coastal landscape." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBG6SpiC-V9yFnxFn4GuDW5yarJmhkbDZL5bSOe8y38j9k8vkgvbTrlJ0RzWwbaEVQnEduq7cBcvTmzRrvl6m43I6wfIAVBw5c1mGXfkMeuM7kBvoUNnPUO7diDW4OS0mX-EuGYN81lzDQ22gQu_bZvmEhFJkbyESuGQLHJqRDjlX2owtlQtadvtdmUqwUsuM25dK_X4X7pu1urJkPNXCjb3BFmIteHyfUnI2TRSLdpa2zibtVyLoWw8JGkC6C8Yb9ANuZBaIoXoT3G"/>
<div class="absolute inset-0 scrim-gradient"></div>
<div class="absolute bottom-0 left-0 p-lg text-white">
<h4 class="font-headline-md text-headline-md mb-xs">Goa</h4>
<span class="font-label-md bg-white/20 backdrop-blur-md px-md py-xs rounded-full">From ₹7,200</span>
</div>
</div>
</div>
<!-- Varanasi -->
<div onclick="window.location.href='/varanasi'" class="md:col-span-4 group cursor-pointer overflow-hidden rounded-xl card-shadow border border-[#EEEEEE]">
<div class="relative h-[300px]">
<img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A spiritual and atmospheric shot of the Varanasi Ghats along the Ganges river at dawn. Small flickering lamps float on the water, reflecting the soft orange light of the early morning. The background shows ancient temple steps and silhouettes of boats. The aesthetic is soulful and peaceful, rendered with a minimalist, high-quality editorial finish." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDHyHoIxNGbWWuzJ4WOSncG1Gy3fcnBt868JNfGI1UytAgPocNl4iBBFg42udUIcLldIsvR4xFPnDVm2kT2QvlgOq5VVo7xTN_A85elfpECs_NPNF9_jpDneWs-QpEFBqDorwX-I4Xjzqpp_ae7_Q4wiAqPG7Qw5nsTN9kseirGAOTVes1bz_9QjU4N3vqPT5xBfFVmu-Qohb7QZdmwICg2zuoNuHnf2paL6qLuewFNynNh32SvrplBR528vGfBllZUI3R9j30JimaS"/>
<div class="absolute inset-0 scrim-gradient"></div>
<div class="absolute bottom-0 left-0 p-lg text-white">
<h4 class="font-headline-md text-headline-md mb-xs">Varanasi</h4>
<span class="font-label-md bg-white/20 backdrop-blur-md px-md py-xs rounded-full">From ₹3,900</span>
</div>
</div>
</div>
</div>
</section>
<!-- Section 2: Trending Stays -->
<section class="py-xl px-margin-desktop bg-surface-container-low">
<div class="text-center mb-lg">
<h2 class="font-headline-lg text-headline-lg text-primary mb-xs">Trending Stays</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mx-auto">Discover Rajasthan's heritage through our handpicked collection of boutique hotels and royal havelis.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- Stay 1 -->
<div class="bg-surface rounded-xl overflow-hidden card-shadow group">
<div class="relative h-64 overflow-hidden">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="An exquisite heritage haveli courtyard in Rajasthan, featuring intricate marble carvings and a turquoise central swimming pool. The sunlight filters through arched corridors, creating a pattern of light and shadow on the polished floors. The mood is opulent yet quiet, representing luxury heritage living in a clean, high-contrast light-mode photography style." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC663I7u_N_cl-NUxAr0e_Fzr0KZnacwQtbHmrufhbPyzQE9XX_bM1hgxHyX3VZpYDMXB4Mv0NJQb-jo0huKQEN5rHaFo29RbrJbyY_yh-VhUGVB_d0QJoF1FA2MMwDAkDPYz7RvnPCDhGzKEa-UGrRbDTB8oR0y5ODGADRu_-mGg9tT5i0ONci1VaFFiw14Wa8h94HqRQoiP8iDQbjdBC8NfGNUCCvNI6N2qhc9a0ebqqQvAeJn6roy_yAi8YrkEevJHet-3AS8k9o"/>
<div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-sm py-xs rounded font-label-md text-primary">Rare Find</div>
</div>
<div class="p-md">
<div class="flex justify-between items-start mb-sm">
<div>
<h5 class="font-headline-md text-headline-md text-on-surface mb-xs">The Raj Mandir Haveli</h5>
<p class="font-caption text-caption text-on-surface-variant flex items-center gap-xs">
<span class="material-symbols-outlined text-[14px]" data-icon="location_on">location_on</span> Udaipur, Rajasthan
                            </p>
</div>
<div class="flex items-center text-secondary">
<span class="material-symbols-outlined text-[18px]" data-icon="star" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md ml-xs">4.9</span>
</div>
</div>
<div class="flex justify-between items-center mt-md pt-md border-t border-[#EEEEEE]">
<span class="font-body-md text-on-surface-variant">Heritage Wing</span>
<span class="font-headline-md text-primary">₹12,400<span class="text-caption font-normal">/night</span></span>
</div>
</div>
</div>
<!-- Stay 2 -->
<div class="bg-surface rounded-xl overflow-hidden card-shadow group">
<div class="relative h-64 overflow-hidden">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="A modern boutique hotel suite in the desert, featuring floor-to-ceiling windows overlooking the golden dunes of Jaisalmer. The interior is minimalist with neutral tones and local handcrafted textiles. The lighting is soft and airy, creating a high-end, contemporary desert retreat aesthetic that is both warm and dependable." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBpUPh4znVmW5rOVuwnxb0LJrrtyg4LaMOzI0K1psfz6pukBO4tNxfp2vmo949d5eZxIva-QKNr5txQEr1w0sEK0oWCaxSZ9nDtUDF6l7h4HmjsuSbYn2EqkgrwQwIR82Lo9xqxITp3_qT5vofvU5MkAU377bIGFTpQAEF63iN2o5IgtpXQYlRwSWStrD9NxB01-Js8vHIhC6I-xRRGCVEr7jkXoGWHCwMBch_RMwzY4PT4_Gkpnh8NY9TBBc3cnAG6xZvMU5E0fjSc"/>
</div>
<div class="p-md">
<div class="flex justify-between items-start mb-sm">
<div>
<h5 class="font-headline-md text-headline-md text-on-surface mb-xs">Desert Rose Boutique</h5>
<p class="font-caption text-caption text-on-surface-variant flex items-center gap-xs">
<span class="material-symbols-outlined text-[14px]" data-icon="location_on">location_on</span> Jaisalmer, Rajasthan
                            </p>
</div>
<div class="flex items-center text-secondary">
<span class="material-symbols-outlined text-[18px]" data-icon="star" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md ml-xs">4.8</span>
</div>
</div>
<div class="flex justify-between items-center mt-md pt-md border-t border-[#EEEEEE]">
<span class="font-body-md text-on-surface-variant">Sand Dune View</span>
<span class="font-headline-md text-primary">₹8,900<span class="text-caption font-normal">/night</span></span>
</div>
</div>
</div>
<!-- Stay 3 -->
<div class="bg-surface rounded-xl overflow-hidden card-shadow group">
<div class="relative h-64 overflow-hidden">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="A luxury pool villa at sunset in Jaipur, with traditional arched architecture and contemporary sun loungers. The sky is a blend of soft lavender and orange, reflecting in the pristine pool water. The design is elegant and breathable, emphasizing a serene, high-quality vacation experience in a premium Indian destination." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBMImRLzUbe736FN5ByxXj7csh1v_fVpzjYyUc4K8g-6dlA6rzM6oszmi-dSkOTdECvJkWh6L3LCvPrX9AKcuU5KKYbX96Jm3ewDDTtGLjVTeH9jeKXPfZ9FyQHVJz2UxrYYmiSg4eggaXc4t4b0bpfVNgONYSzCXvhUYraNz6IGflT_AlTnsh-m1t7d0MDbW0lxZ2gJneilsG_B1HQK9deCCzjWhXwXg48SeAB6Kk8FdbW4_aU4lbAKXuXeWrF98-9AGZnZqvEJ4bV"/>
</div>
<div class="p-md">
<div class="flex justify-between items-start mb-sm">
<div>
<h5 class="font-headline-md text-headline-md text-on-surface mb-xs">Amber Palace Suites</h5>
<p class="font-caption text-caption text-on-surface-variant flex items-center gap-xs">
<span class="material-symbols-outlined text-[14px]" data-icon="location_on">location_on</span> Jaipur, Rajasthan
                            </p>
</div>
<div class="flex items-center text-secondary">
<span class="material-symbols-outlined text-[18px]" data-icon="star" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md ml-xs">4.7</span>
</div>
</div>
<div class="flex justify-between items-center mt-md pt-md border-t border-[#EEEEEE]">
<span class="font-body-md text-on-surface-variant">Royal Courtyard</span>
<span class="font-headline-md text-primary">₹15,000<span class="text-caption font-normal">/night</span></span>
</div>
</div>
</div>
</div>
</section>
<!-- Section 3: Plan Your Perfect Trip -->
<section class="py-xl px-margin-desktop bg-surface">
<div class="grid grid-cols-1 md:grid-cols-2 gap-xl items-center">
<div class="order-2 md:order-1">
<h2 class="font-headline-lg text-headline-lg text-primary mb-md">Plan Your Perfect Trip</h2>
<div class="space-y-md">
<div class="flex gap-md items-start p-md hover:bg-surface-container-lowest transition-colors rounded-xl cursor-pointer">
<div class="bg-primary-fixed p-sm rounded-lg text-primary">
<span class="material-symbols-outlined" data-icon="menu_book">menu_book</span>
</div>
<div>
<h6 class="font-headline-md text-headline-md text-primary mb-xs">Expert Travel Guides</h6>
<p class="font-body-md text-on-surface-variant">Comprehensive guides for every state, covering everything from local cuisines to hidden gems only locals know.</p>
</div>
</div>
<div class="flex gap-md items-start p-md hover:bg-surface-container-lowest transition-colors rounded-xl cursor-pointer">
<div class="bg-primary-fixed p-sm rounded-lg text-primary">
<span class="material-symbols-outlined" data-icon="verified_user">verified_user</span>
</div>
<div>
<h6 class="font-headline-md text-headline-md text-primary mb-xs">Safety &amp; Verification</h6>
<p class="font-body-md text-on-surface-variant">Your safety is our priority. We verify every host and hotel, and offer 24/7 on-ground assistance across India.</p>
</div>
</div>
<div class="flex gap-md items-start p-md hover:bg-surface-container-lowest transition-colors rounded-xl cursor-pointer">
<div class="bg-primary-fixed p-sm rounded-lg text-primary">
<span class="material-symbols-outlined" data-icon="currency_exchange">currency_exchange</span>
</div>
<div>
<h6 class="font-headline-md text-headline-md text-primary mb-xs">Transparent Pricing</h6>
<p class="font-body-md text-on-surface-variant">No hidden fees. What you see is what you pay, with easy cancellation and refund policies for a stress-free journey.</p>
</div>
</div>
</div>
</div>
<div class="order-1 md:order-2">
<div class="grid grid-cols-2 gap-md">
<img class="rounded-xl w-full aspect-square object-cover card-shadow mt-lg" data-alt="A minimalist, top-down shot of a traveler's table featuring a high-quality leather journal, a modern camera, and a map of India. The background is a clean white marble surface. The lighting is bright and airy, reflecting a well-organized and inspiring start to a travel planning process in a sophisticated minimalist style." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBHJkuoOV4OJn4LmfbW6Fntyjp8dGGWVFB4Sw8DZEo9C3pzI7aWYVB-ufFyneM4ODAt3_mgrS3SX7ZV9AzLIFwV1HXJC_5QuKlNbPwKlrVyQSWYVvzh16jK0aDhxTyRT5ueW-YDNs0DBctkEgUAkX0jfwnOnBq7IK20FnbOo02UjTOvHkeyCAJRB_XOOd9yI8ilAC7kJgHxnnDBoOxAthza91TOyEdsBU3w8yAywe30DfjKfC0aCPq0lnVfTBIivgK2ueWa4E8UyKK4"/>
<img class="rounded-xl w-full aspect-square object-cover card-shadow" data-alt="A serene portrait of a traveler standing by a calm lake in Kerala, with a house-boat in the background. The mood is reflective and peaceful, with soft natural light and a clean, high-brightness aesthetic that emphasizes the tranquility and safety of the destination." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB2bGHkHp83QqUOjVD_4HH-WARBzdWKxUwNWMJ-wYC97XivsxRWN9na9otcNBZx70FTOJLWCnporeZ3MaDrfuIxYwC7eMKnI52NZYDjntBxuYhIYIx5RM8ZisjuZmoBMZkTpO9KbMnt26EdFH8q1ZC4lqZBLjps8Tm8coHfNzBMYUbRyOjbDOR4tJ6zHsdMSm0smOk93PItBQO15a1NoF1ASbCy3TBd1eaJQOIGkn5OIeMPhoLe4CJH65h5Vf-2-bz8apg77rgRTerX"/>
</div>
</div>
</div>
</section>
<!-- Footer -->
<footer class="bg-surface-container-low dark:bg-surface-container-highest w-full px-margin-desktop py-lg grid grid-cols-1 md:grid-cols-4 gap-gutter border-t border-[#EEEEEE]">
<div class="col-span-1 md:col-span-1">
<a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><div class="font-headline-md text-headline-md text-primary dark:text-primary-fixed mb-md">letsgo.com</div></a></a></a></a>
<p class="font-body-md text-on-surface-variant opacity-80">Discovering India's magic, one journey at a time.</p>
</div>
<div>
<h6 class="font-label-md text-label-md text-primary mb-md">Company</h6>
<ul class="space-y-sm">
<li><a class="font-body-md text-on-surface-variant hover:text-secondary transition-colors duration-200" href="/about-us">About Us</a></li>
<li><a class="font-body-md text-on-surface-variant hover:text-secondary transition-colors duration-200" href="/careers">Careers</a></li>
<li><a class="font-body-md text-on-surface-variant hover:text-secondary transition-colors duration-200" href="/blog">Blog</a></li>
</ul>
</div>
<div>
<h6 class="font-label-md text-label-md text-primary mb-md">Support</h6>
<ul class="space-y-sm">
<li><a class="font-body-md text-on-surface-variant hover:text-secondary transition-colors duration-200" href="/developer">Support</a></li>
<li><a class="font-body-md text-on-surface-variant hover:text-secondary transition-colors duration-200" href="#">Terms</a></li>
<li><a class="font-body-md text-on-surface-variant hover:text-secondary transition-colors duration-200" href="#">Privacy</a></li>
</ul>
</div>

<div class="col-span-1 md:col-span-4 pt-lg mt-md border-t border-[#EEEEEE] flex justify-between items-center">
<p class="font-caption text-caption text-on-surface-variant">© 2026 letsgo.com. All rights reserved.</p>
</div>
</footer>
<script>
        // Scroll interaction for Navbar
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('topNav');
            if (window.scrollY > 50) {
                nav.classList.add('bg-white/90', 'backdrop-blur-md', 'shadow-md');
                nav.classList.remove('shadow-sm');
            } else {
                nav.classList.remove('bg-white/90', 'backdrop-blur-md', 'shadow-md');
                nav.classList.add('shadow-sm');
            }
        });

        // Simple smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body></html><?php /**PATH E:\the last laravel\travel-portal\resources\views/discover.blade.php ENDPATH**/ ?>