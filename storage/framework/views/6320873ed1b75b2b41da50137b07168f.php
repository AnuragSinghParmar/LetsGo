<!DOCTYPE html>

<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>About Us | letsgo.com</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&amp;family=Inter:wght@400;600&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "secondary-fixed-dim": "#ffb77a",
                    "primary-fixed": "#d5e3ff",
                    "on-primary-fixed": "#001b3c",
                    "surface-variant": "#e5e2e1",
                    "on-secondary-fixed-variant": "#6d3a00",
                    "on-primary-container": "#799dd6",
                    "surface-dim": "#dcd9d9",
                    "primary-fixed-dim": "#a7c8ff",
                    "on-primary-fixed-variant": "#1f477b",
                    "surface-container-lowest": "#ffffff",
                    "on-tertiary-fixed": "#341100",
                    "tertiary-container": "#592300",
                    "surface-container": "#f0eded",
                    "on-error-container": "#93000a",
                    "surface-container-highest": "#e5e2e1",
                    "on-secondary": "#ffffff",
                    "on-background": "#1c1b1b",
                    "tertiary-fixed": "#ffdbca",
                    "on-tertiary-fixed-variant": "#723610",
                    "secondary-fixed": "#ffdcc2",
                    "tertiary-fixed-dim": "#ffb690",
                    "primary": "#001e40",
                    "on-tertiary-container": "#d8885c",
                    "background": "#fcf9f8",
                    "secondary": "#8f4e00",
                    "primary-container": "#003366",
                    "outline": "#737780",
                    "on-error": "#ffffff",
                    "inverse-on-surface": "#f3f0ef",
                    "outline-variant": "#c3c6d1",
                    "on-surface": "#1c1b1b",
                    "surface-container-high": "#eae7e7",
                    "on-tertiary": "#ffffff",
                    "inverse-surface": "#313030",
                    "error-container": "#ffdad6",
                    "on-secondary-fixed": "#2e1500",
                    "inverse-primary": "#a7c8ff",
                    "surface-bright": "#fcf9f8",
                    "on-primary": "#ffffff",
                    "surface-tint": "#3a5f94",
                    "on-secondary-container": "#683700",
                    "surface": "#fcf9f8",
                    "secondary-container": "#fe9832",
                    "on-surface-variant": "#43474f",
                    "error": "#ba1a1a",
                    "surface-container-low": "#f6f3f2",
                    "tertiary": "#381300"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "sm": "12px",
                    "lg": "48px",
                    "base": "8px",
                    "xs": "4px",
                    "margin-desktop": "64px",
                    "gutter": "24px",
                    "md": "24px",
                    "xl": "80px",
                    "margin-mobile": "16px"
            },
            "fontFamily": {
                    "body-md": ["Inter"],
                    "headline-md": ["Montserrat"],
                    "headline-lg-mobile": ["Montserrat"],
                    "display": ["Montserrat"],
                    "body-lg": ["Inter"],
                    "headline-lg": ["Montserrat"],
                    "label-md": ["Inter"],
                    "caption": ["Inter"]
            },
            "fontSize": {
                    "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                    "headline-lg-mobile": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "display": ["48px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "headline-lg": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "label-md": ["14px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}]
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
            background: linear-gradient(0deg, rgba(0,30,64,0.8) 0%, rgba(0,30,64,0) 100%);
        }
    </style>
</head>
<body class="bg-background text-on-surface font-body-md selection:bg-primary selection:text-white">
<!-- TopNavBar -->
<header class="sticky top-0 z-50 bg-surface shadow-sm">
<nav class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-4 max-w-7xl mx-auto">
<a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><div class="font-display text-headline-md font-bold text-primary">letsgo.com</div></a></a></a>
<div class="hidden md:flex items-center space-x-lg">
<a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="/all-destinations">Destinations</a>
<a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="/stays">Stays</a>
<a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="/packages">Packages</a>
</div>
            <div class="flex items-center space-x-md">
                <?php if(auth()->guard()->check()): ?>
                <span class="text-sm font-semibold text-primary mr-2">Hello, <?php echo e(auth()->user()->name); ?></span>
                <button class="hidden md:block font-label-md text-label-md text-primary px-lg py-2 rounded-lg border border-primary hover:bg-primary-fixed transition-all" onclick="window.location.href='/profile'">Profile</button>
                <form action="/sign-out" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2">Sign Out</button>
                </form>
                <?php else: ?>
                <button class="hidden md:block font-label-md text-label-md text-primary px-lg py-2 rounded-lg border border-primary hover:bg-primary-fixed transition-all" onclick="window.location.href='/sign-in'">Sign In</button>
                <button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2" onclick="window.location.href='/sign-up'">Sign Up</button>
                <?php endif; ?>
                <span class="material-symbols-outlined text-primary cursor-pointer md:hidden">menu</span>
            </div>
</nav>
</header>
<main>
<!-- Hero Section -->
<section class="relative h-[716px] flex items-center overflow-hidden">
<div class="absolute inset-0 z-0">
<img alt="The Taj Mahal at sunrise" class="w-full h-full object-cover" data-alt="A majestic cinematic shot of the Taj Mahal at dawn, captured with high-saturation and warm golden lighting. The sky is a vibrant gradient of orange and soft pink. The architectural masterpiece reflects perfectly in the calm water foreground, framed by lush green gardens. The overall mood is serene, premium, and celebratory of Indian heritage, aligning with a luxury travel aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAFh7x5nk6JXHYqBL8IimsyA69tsM0eWmoNXMervcnsbvXEiLbWpD-JF8FFUOpYnniE4W4xkHht21R7f6e9oRLKZw1U9a9WKwa_dtI94YzJ_rAzSZFqUj099ab1DlhZbsY0F9eA5wl-b65NRaggmTFnnm3y3R5QySZSrLqsHeBt-WNNe_ybLDp-rOQjxVhPq1DtuT8DVhk9wq6Je2BGaY-MdYJikUJ-4r6s64dtVJU3GfKoODXhuhSPEp6go32hawX_4621HaqRXyXR"/>
<div class="absolute inset-0 bg-primary/30 mix-blend-multiply"></div>
<div class="absolute inset-0 scrim-gradient"></div>
</div>
<div class="relative z-10 w-full px-margin-mobile md:px-margin-desktop max-w-7xl mx-auto text-white">
<div class="max-w-3xl">
<h1 class="font-display text-display mb-md md:text-[64px] leading-tight">Our Story: Celebrating India</h1>
<p class="font-body-lg text-body-lg opacity-90 max-w-xl">From the snow-capped peaks of the Himalayas to the golden shores of Kanyakumari, we are on a mission to redefine how the world experiences the soul of India.</p>
</div>
</div>
</section>
<!-- Exclusively India Section -->
<section class="py-xl px-margin-mobile md:px-margin-desktop max-w-7xl mx-auto">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-xl items-center">
<div class="lg:col-span-5">
<h2 class="font-headline-lg text-headline-lg text-primary mb-md">Exclusively India</h2>
<div class="space-y-md text-on-surface-variant">
<p class="font-body-md text-body-md">At letsgo.com, we believe that India is not just a destination, but a kaleidoscope of a thousand different worlds. Our platform is dedicated solely to the diverse landscapes and heritage of the Indian subcontinent.</p>
<p class="font-body-md text-body-md">We focus on the hidden gems and the iconic landmarks alike—connecting travelers with spiritual hubs in Varanasi, luxury retreats in Rajasthan, tropical beaches in Goa, and the majestic Himalayan peaks.</p>
</div>
<div class="mt-lg grid grid-cols-2 gap-md">
<div class="flex items-center gap-xs">
<span class="material-symbols-outlined text-secondary">explore</span>
<span class="font-label-md text-label-md text-primary">Curated Routes</span>
</div>
<div class="flex items-center gap-xs">
<span class="material-symbols-outlined text-secondary">verified</span>
<span class="font-label-md text-label-md text-primary">Local Experts</span>
</div>
</div>
</div>
<div class="lg:col-span-7 grid grid-cols-2 gap-md">
<div class="space-y-md">
<img class="w-full h-64 object-cover rounded-xl shadow-sm" data-alt="A tranquil spiritual scene in Rishikesh with the Ganges river flowing peacefully past ancient stone temples. The lighting is soft and ethereal, capturing the morning mist and a sense of profound serenity. The color palette is composed of soft blues, earthy stone tones, and warm sunrise highlights, reflecting a minimalist and calm travel atmosphere." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAYgiju5PmNnSYrEGOUa_eh_ZotzkiHiL8QLKsIJerXN8VMCVWuua5vyyNe5uw5BeQ2ovv8MMA56MYSX50djd7LwaVkx8f3smfBNM4GKecBhk70VtzKJ_MSzpf99A0LsWZbbRvRH1wd0MZGaO50mA5Yw1pkQyWTnEH0Mak-AFlFH-fEK-0gen__eBev-d0sv38xcGx_5wotZDoG_foQq0hK7v4YGBwzKlkj_kwZa0QCjR20UsMZRkQX4EGMGnfBJ0WN_cbMXWUwJ2Vf"/>
<img class="w-full h-80 object-cover rounded-xl shadow-sm" data-alt="A breathtaking view of snow-capped Himalayan peaks against a crisp, clear deep blue sky. The foreground shows a traditional prayer flag fluttering in the wind, adding a touch of cultural vibrancy. The image is high-brightness and high-contrast, emphasizing the majestic scale and the pure, clean air of the mountains in a modern minimalist style." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBByFNZLRPviEreiqUHEPt8RAltieZBjVHpNRdY_LnNx46cDFwjrk2on71so1Ag5-vMBavxgw4yvrvZ47uuhohSgAGFN03hdvOtZKAy2zPXoeDQqoX-VDDhTV5MIX8UbfqODcX_7lx5-oHVV0TLD0RQNEpaBTWywh-LGNwzmPhwuL1O8sA-u_An-mxNhpCXgML-reiCtKcEkQjg0Ho7oUDNLpnAlDIJG90z14EbBJs7DpnXpFRfpg1C5JLVeXKEMyP76sEnoRRgdV43"/>
</div>
<div class="space-y-md pt-lg">
<img class="w-full h-80 object-cover rounded-xl shadow-sm" data-alt="A luxury retreat in Rajasthan featuring an ornate palace balcony overlooking a desert oasis. The architecture is detailed with intricate stone carvings, illuminated by the warm, orange glow of the setting sun. The mood is opulent, warm, and inviting, showcasing a premium travel experience with deep shadows and vibrant saturated highlights." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBbO7qM8fVgqiqUSadk-g8YVEU5gUKQ2Af0RJiKqiL4xFTYL1LelTVvc9ABZ12AGi0O8UKBDHetmdu4CBeEFQV_WFoVAC7ESHmwxOE44EY44LDLVR593U0iEtYaOMYBFIvAuzlzVhSlDNmjYIRi8mq8fMlf_A5hDxuYwHCSUzMkR51BQJYUx5EyJqazT8b_kvsFRsFSkHygpNvznxaBvd39FYQvI6UQ8ECMm47gjmvhvIy7eyVVGiYgds9x6ewJdrNBF5ORiaFTUrAy"/>
<img class="w-full h-64 object-cover rounded-xl shadow-sm" data-alt="A pristine tropical beach in the Andaman Islands with crystal clear turquoise water and white powdery sand. Lush green palm trees lean over the shore. The lighting is high-key and bright, evoking a sense of tropical paradise and openness. The color palette features vibrant teals and lush greens, consistent with a high-end minimalist travel UI." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCmOHiIJCl9hYyUEOdYs1QiwODR8xW-XFovy3WXZd2vySBYMGjgk7_uo4De3teaQpS0CFd5uhoHMJ7_hwNh1Vnt4Iyw4rbk-jrdMhHUPcC321XzjoTzcWq60epYTzRQDAxTJjP9DM5qr_vk9JVbG-dgf4hUIa1ut8FXiMaZGh9KfeLrWSKK-qV_0QF2WYkqQyJXWyr44RKvYD5_eFJ9OxpIhAUkfIx2QeQxGfc2NQh5MoIG_IfAyvUHs0eZghPKG3jP1CNp8s9ZXc14"/>
</div>
</div>
</div>
</section>
<!-- Team Section -->
<section class="bg-surface-container-low py-xl">
<div class="px-margin-mobile md:px-margin-desktop max-w-7xl mx-auto">
<div class="text-center mb-xl">
<h2 class="font-headline-lg text-headline-lg text-primary mb-sm">Meet Our Developers</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mx-auto">The architects and visionaries behind the letsgo.com experience, dedicated to bringing India's beauty to your fingertips.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
<!-- Anurag Singh Parmar -->
<div class="bg-surface p-md rounded-xl shadow-sm group hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">

<h3 class="font-headline-md text-headline-md text-primary mb-xs">Anurag Singh Parmar</h3>
<p class="font-label-md text-label-md text-secondary mb-md">Lead Architect</p>
<p class="font-caption text-caption text-on-surface-variant">Anurag spearheads our platform's technical foundation, ensuring seamless performance and scalable infrastructure for millions of travelers.</p>
</div>
<!-- Simona Singh -->
<div class="bg-surface p-md rounded-xl shadow-sm group hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">

<h3 class="font-headline-md text-headline-md text-primary mb-xs">Simona Singh</h3>
<p class="font-label-md text-label-md text-secondary mb-md">Design Strategist</p>
<p class="font-caption text-caption text-on-surface-variant">Simona curates the visual language of letsgo.com, balancing editorial aesthetics with intuitive user journeys that celebrate Indian culture.</p>
</div>
<!-- Kiran Kadyan -->
<div class="bg-surface p-md rounded-xl shadow-sm group hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">

<h3 class="font-headline-md text-headline-md text-primary mb-xs">Kiran Kadyan</h3>
<p class="font-label-md text-label-md text-secondary mb-md">Product Engineer</p>
<p class="font-caption text-caption text-on-surface-variant">Kiran bridges the gap between design and code, implementing the intricate features that make travel planning effortless and inspiring.</p>
</div>
</div>
</div>
</section>
<!-- Values Section (Bento Style) -->
<section class="py-xl px-margin-mobile md:px-margin-desktop max-w-7xl mx-auto">
<div class="grid grid-cols-1 md:grid-cols-4 grid-rows-2 gap-md h-[600px]">
<div class="md:col-span-2 md:row-span-2 bg-primary-container text-white p-lg rounded-xl flex flex-col justify-end relative overflow-hidden">
<div class="absolute top-0 right-0 p-lg opacity-10">
<span class="material-symbols-outlined !text-[120px]">heart_check</span>
</div>
<h3 class="font-headline-lg text-headline-lg mb-md relative z-10">Our Philosophy</h3>
<p class="font-body-md text-body-md opacity-80 relative z-10">We believe in travel as a force for good. By focusing exclusively on India, we support local communities, preserve heritage, and promote sustainable tourism in our beautiful homeland.</p>
</div>
<div class="md:col-span-2 bg-secondary-container text-on-secondary-container p-lg rounded-xl flex items-center justify-between">
<div>
<h4 class="font-headline-md text-headline-md mb-xs">Authentic Stories</h4>
<p class="font-caption text-caption">Direct connections to local storytellers.</p>
</div>
<span class="material-symbols-outlined !text-[48px]">auto_awesome</span>
</div>
<div class="bg-surface-container-highest p-lg rounded-xl flex flex-col items-center justify-center text-center">
<span class="material-symbols-outlined text-primary mb-sm">security</span>
<h4 class="font-label-md text-label-md text-primary">Trust &amp; Safety</h4>
</div>
<div class="bg-surface-container-highest p-lg rounded-xl flex flex-col items-center justify-center text-center">
<span class="material-symbols-outlined text-primary mb-sm">eco</span>
<h4 class="font-label-md text-label-md text-primary">Sustainability</h4>
</div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="bg-surface-container-lowest border-t border-outline-variant py-xl mt-xl">
<div class="grid grid-cols-1 md:grid-cols-4 gap-md px-margin-mobile md:px-margin-desktop py-xl max-w-7xl mx-auto">
<div class="flex flex-col gap-md">
<a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><div class="font-display text-headline-md font-bold text-primary">letsgo.com</div></a></a></a>
<p class="font-caption text-caption text-on-surface-variant max-w-[200px]">Celebrating the spirit of India, one destination at a time.</p>
</div>
<div class="flex flex-col gap-sm">
<h5 class="font-label-md text-label-md text-primary uppercase tracking-wider mb-xs">Company</h5>
<a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary underline transition-all" href="/about-us">About Us</a>
<a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary underline transition-all" href="/careers">Careers</a>
<a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary underline transition-all" href="#">Newsletter</a>
</div>
<div class="flex flex-col gap-sm">
<h5 class="font-label-md text-label-md text-primary uppercase tracking-wider mb-xs">Support</h5>
<a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary underline transition-all" href="/developer">Support</a>
<a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary underline transition-all" href="/developer">Privacy Policy</a>
<a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary underline transition-all" href="#">Terms of Service</a>
</div>

</div>
<div class="px-margin-mobile md:px-margin-desktop max-w-7xl mx-auto py-md border-t border-outline-variant text-center">
<p class="font-caption text-caption text-on-surface-variant">© 2026 letsgo.com. All rights reserved.</p>
</div>
</footer>
<script>
        // Simple parallax effect for hero
        window.addEventListener('scroll', () => {
            const scroll = window.pageYOffset;
            const heroImage = document.querySelector('section img');
            if(heroImage) {
                heroImage.style.transform = `translateY(${scroll * 0.3}px)`;
            }
        });

        // Intersection observer for fade-in animations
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
            section.classList.add('transition-all', 'duration-1000', 'opacity-0', 'translate-y-10');
            observer.observe(section);
        });
    </script>
</body></html><?php /**PATH E:\the last laravel\travel-portal\resources\views/about-us.blade.php ENDPATH**/ ?>