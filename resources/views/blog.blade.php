<!DOCTYPE html>
<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Travel Blog | letsgo.com</title>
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
                @auth
                <span class="text-sm font-semibold text-primary mr-2">Hello, {{ auth()->user()->name }}</span>
                <button class="hidden md:block font-label-md text-label-md text-primary hover:opacity-80 transition-opacity" onclick="window.location.href='/profile'">Profile</button>
                <form action="/sign-out" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2">Sign Out</button>
                </form>
                @else
                <button class="bg-primary text-on-primary px-lg py-sm rounded-lg font-label-md cursor-pointer transition-transform duration-200 active:scale-95" onclick="window.location.href='/sign-in'">Sign In</button>
                <button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2" onclick="window.location.href='/sign-up'">Sign Up</button>
                @endauth
                <button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2" onclick="window.location.href='/checkout'">Book Now</button>
            </div>
</nav>
</header>
<main>
<!-- Hero Section -->
<section class="relative h-[400px] flex items-center justify-center overflow-hidden">
<img class="absolute inset-0 w-full h-full object-cover transform scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBByFNZLRPviEreiqUHEPt8RAltieZBjVHpNRdY_LnNx46cDFwjrk2on71so1Ag5-vMBavxgw4yvrvZ47uuhohSgAGFN03hdvOtZKAy2zPXoeDQqoX-VDDhTV5MIX8UbfqODcX_7lx5-oHVV0TLD0RQNEpaBTWywh-LGNwzmPhwuL1O8sA-u_An-mxNhpCXgML-reiCtKcEkQjg0Ho7oUDNLpnAlDIJG90z14EbBJs7DpnXpFRfpg1C5JLVeXKEMyP76sEnoRRgdV43" alt="Travel Blog Header" />
<div class="absolute inset-0 bg-primary/40"></div>
<div class="relative z-10 text-center text-white px-margin-mobile">
<h1 class="font-display text-display mb-sm">The Travel Journal</h1>
<p class="font-body-lg text-headline-md max-w-2xl mx-auto opacity-90">Inspiration, itineraries, and stories from the heart of India.</p>
</div>
</section>

<!-- Blog Content -->
<section class="py-xl px-margin-desktop max-w-[1400px] mx-auto">
<div class="grid grid-cols-1 md:grid-cols-3 gap-xl">
    
    <!-- Blog Card 1 -->
    <div class="bg-white rounded-xl overflow-hidden shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] group cursor-pointer transition-transform hover:-translate-y-2">
        <div class="h-64 overflow-hidden relative">
            <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAYgiju5PmNnSYrEGOUa_eh_ZotzkiHiL8QLKsIJerXN8VMCVWuua5vyyNe5uw5BeQ2ovv8MMA56MYSX50djd7LwaVkx8f3smfBNM4GKecBhk70VtzKJ_MSzpf99A0LsWZbbRvRH1wd0MZGaO50mA5Yw1pkQyWTnEH0Mak-AFlFH-fEK-0gen__eBev-d0sv38xcGx_5wotZDoG_foQq0hK7v4YGBwzKlkj_kwZa0QCjR20UsMZRkQX4EGMGnfBJ0WN_cbMXWUwJ2Vf" alt="Varanasi Blog">
        </div>
        <div class="p-lg">
            <span class="inline-block bg-primary-container text-on-primary-container text-caption px-sm py-xs rounded-full uppercase tracking-widest mb-md">Culture & History</span>
            <h3 class="font-headline-md text-primary mb-sm">A Weekend in the Spiritual Heart: Varanasi</h3>
            <p class="font-body-md text-on-surface-variant mb-md line-clamp-3">Discover the ancient rituals along the ghats and experience the profound serenity of India's holiest city as the sun rises over the Ganges.</p>
            <div class="flex items-center gap-sm">
                <span class="material-symbols-outlined text-secondary">calendar_today</span>
                <span class="text-caption text-on-surface-variant">May 12, 2024</span>
            </div>
        </div>
    </div>

    <!-- Blog Card 2 -->
    <div class="bg-white rounded-xl overflow-hidden shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] group cursor-pointer transition-transform hover:-translate-y-2">
        <div class="h-64 overflow-hidden relative">
            <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD1OR2eBV7bfOqYKdibq_atdpyqQfpI_zcxkpB-t02BEpWBpIOeUt7zJ2qaLNUOtx-bNkSy0C845dhDACCZ6npwS4BPMbwsNE1IOibDqbZ6lz7xkF8XlelqvNXZJDVHFbP6-ho02jMzLI8lTMRamZZs-lNr16r2lwpBVnQU6s_RCq7469_rjn4SEd53OeSHeWvIhipDuXtQgZPvEPzLALPX-9WXnisMTxq3O0H2GG9H_8UGbFqVTCIMsABZXn8cvTgfG-bPszTCv6Vs" alt="Kerala Retreats">
        </div>
        <div class="p-lg">
            <span class="inline-block bg-secondary-container text-on-secondary-container text-caption px-sm py-xs rounded-full uppercase tracking-widest mb-md">Luxury Stays</span>
            <h3 class="font-headline-md text-primary mb-sm">Top 5 Eco-Resorts in Kerala's Backwaters</h3>
            <p class="font-body-md text-on-surface-variant mb-md line-clamp-3">From floating villas to jungle treehouses, explore our curated list of sustainable yet luxurious accommodations in God's Own Country.</p>
            <div class="flex items-center gap-sm">
                <span class="material-symbols-outlined text-secondary">calendar_today</span>
                <span class="text-caption text-on-surface-variant">April 28, 2024</span>
            </div>
        </div>
    </div>

    <!-- Blog Card 3 -->
    <div class="bg-white rounded-xl overflow-hidden shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE] group cursor-pointer transition-transform hover:-translate-y-2">
        <div class="h-64 overflow-hidden relative">
            <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBbO7qM8fVgqiqUSadk-g8YVEU5gUKQ2Af0RJiKqiL4xFTYL1LelTVvc9ABZ12AGi0O8UKBDHetmdu4CBeEFQV_WFoVAC7ESHmwxOE44EY44LDLVR593U0iEtYaOMYBFIvAuzlzVhSlDNmjYIRi8mq8fMlf_A5hDxuYwHCSUzMkR51BQJYUx5EyJqazT8b_kvsFRsFSkHygpNvznxaBvd39FYQvI6UQ8ECMm47gjmvhvIy7eyVVGiYgds9x6ewJdrNBF5ORiaFTUrAy" alt="Rajasthan Architecture">
        </div>
        <div class="p-lg">
            <span class="inline-block bg-surface-container-highest text-on-surface text-caption px-sm py-xs rounded-full uppercase tracking-widest mb-md">Heritage</span>
            <h3 class="font-headline-md text-primary mb-sm">The Royal Architecture of Rajasthan</h3>
            <p class="font-body-md text-on-surface-variant mb-md line-clamp-3">Take a visual tour through the ornate sandstone palaces and majestic desert forts that tell the rich history of India's royalty.</p>
            <div class="flex items-center gap-sm">
                <span class="material-symbols-outlined text-secondary">calendar_today</span>
                <span class="text-caption text-on-surface-variant">March 15, 2024</span>
            </div>
        </div>
    </div>

</div>
</section>
</main>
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
</body>
</html>
