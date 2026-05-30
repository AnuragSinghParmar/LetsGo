<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&amp;family=Inter:wght@400;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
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
</head>
<body class="bg-surface text-on-surface selection:bg-secondary-container">
<!-- TopNavBar -->
<nav class="w-full top-0 sticky z-50 bg-surface dark:bg-surface-dim shadow-[0px_4px_20px_rgba(0,0,0,0.05)]">
<div class="flex justify-between items-center h-20 px-margin-desktop max-w-full mx-auto">
<div class="flex items-center gap-md">
<span class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed-dim cursor-pointer">letsgo.com</span>
<div class="hidden md:flex gap-md ml-lg">
<a class="font-label-md text-primary dark:text-primary-fixed-dim border-b-2 border-primary dark:border-primary-fixed-dim pb-1" href="/all-destinations" href="/all-destinations">Destinations</a>
<a class="font-label-md text-on-surface-variant dark:text-surface-variant hover:text-primary transition-colors" href="/stays">Stays</a>
<a class="font-label-md text-on-surface-variant dark:text-surface-variant hover:text-primary transition-colors" href="/packages">Packages</a>
</div>
</div>
            <div class="flex items-center gap-md">
                <button class="hidden md:block font-label-md px-md py-sm rounded-lg hover:bg-surface-container-low transition-all text-on-surface-variant">Support</button>
                <?php if(auth()->guard()->check()): ?>
                <span class="text-sm font-semibold text-primary mr-2">Hello, <?php echo e(auth()->user()->name); ?></span>
                <button class="hidden md:block font-label-md text-label-md text-primary hover:opacity-80 transition-opacity" onclick="window.location.href='/profile'">Profile</button>
                <form action="/sign-out" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2">Sign Out</button>
                </form>
                <?php else: ?>
                <button class="bg-primary text-on-primary font-label-md px-md py-sm rounded-lg cursor-pointer transition-transform duration-200 active:scale-95 shadow-sm" onclick="window.location.href='/sign-in'">Sign In</button>
                <button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2" onclick="window.location.href='/sign-up'">Sign Up</button>
                <?php endif; ?>
                <button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2" onclick="window.location.href='/checkout'">Book Now</button>
            </div>
</div>
</nav>
<!-- Hero Section -->
<header class="relative w-full h-[870px] overflow-hidden">
<img class="w-full h-full object-cover" data-alt="A cinematic, high-saturation photograph of the Ganga Aarti ceremony at Dashashwamedh Ghat in Varanasi during dusk. Dozens of flickering brass lamps are held by priests, casting a warm golden glow over the sacred Ganges River. The atmosphere is mystical and spiritual, with soft purple and orange sky hues reflecting in the water. The image is captured with professional clarity, emphasizing the rich cultural heritage and vibrant Indian Saffron colors." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDJGTptwrkOYL24Z8hh9nJoeRfCh9JpnQyHGwDjZug8lB9bPJGkXbWYZjvCY6WZaUXXBwEhpe3EcjktWhqDjjNrsbltJN_-GqvPzKkf3pfoLgef7ajdOyhOXfbwxw6Cr--7CwzHUKbsgMqUEA4nmHXaiNb3R4tYIo_QoyouNXrZRWGQZ81S4eUgvG_C4vsqAywB7XY8yKKFzXvkDyfDkUOXU8UK75i8NDi4YUHa-F-fwb6H6FiJDp4NEH7AgwKMBSuNTBlVHNuSAEX0"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
<div class="absolute bottom-xl left-margin-desktop right-margin-desktop text-white">
<span class="inline-block px-md py-xs bg-secondary-container text-on-secondary-fixed rounded-full font-label-md mb-md">DESTINATION SPOTLIGHT</span>
<h1 class="font-display text-display mb-sm">Varanasi: The Spiritual Capital</h1>
<p class="font-body-lg text-body-lg max-w-2xl opacity-90 italic">"Where time stands still on the banks of the sacred Ganges."</p>
<div class="mt-lg">
  <button class="bg-[#fe9832] text-white px-lg py-md rounded-lg font-label-md shadow-lg hover:brightness-110 active:scale-95 transition-all" onclick="window.location.href='/checkout'">Book Now</button>
</div>
</div>
</header>
<main class="max-w-[1440px] mx-auto px-margin-desktop py-xl space-y-xl">
<!-- Overview Section: Bento Layout -->
<section class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
<div class="md:col-span-7 flex flex-col justify-center space-y-md">
<h2 class="font-headline-lg text-headline-lg text-primary">An Ancient Soul</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
                    Varanasi is one of the world's oldest continually inhabited cities and is regarded as the spiritual heart of India. Located on the banks of the holy River Ganges in Uttar Pradesh, it is a city where life and death dance in a perpetual cycle of faith. From the rhythmic chanting of Vedic hymns to the silent smoke rising from funeral pyres, Varanasi offers a sensory experience unlike anywhere else on Earth.
                </p>
<div class="flex gap-md pt-md">
<div class="flex flex-col">
<span class="font-headline-md text-headline-md text-secondary">3000+</span>
<span class="font-caption text-caption uppercase tracking-wider">Years of History</span>
</div>
<div class="w-px h-full bg-outline-variant"></div>
<div class="flex flex-col">
<span class="font-headline-md text-headline-md text-secondary">88</span>
<span class="font-caption text-caption uppercase tracking-wider">Sacred Ghats</span>
</div>
</div>
</div>
<div class="md:col-span-5 relative h-80 md:h-auto rounded-xl overflow-hidden shadow-[0px_4px_20px_rgba(0,0,0,0.05)]">
<img class="w-full h-full object-cover" data-alt="A high-quality editorial shot of the narrow, labyrinthine alleys of Varanasi. The scene features ancient stone walls, vibrant murals of Hindu deities, and soft morning sunlight filtering through the narrow gaps between buildings. A few locals in traditional attire are seen walking in the distance, creating a sense of depth and mystery. The color palette is warm and earthy with bright pops of marigold and turquoise." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxcpM7S-Mr8EjhWsUVyhxKfq3fBrPaEMTlaDqUvf3TwjM4Z0pk9rkBVzNbpVklR5s5yteYgOED6Ka1Z4-QzsBqH4GfRw64oAeAs5fnbGgwFNWc3UZnUQiVfZ22ydzcGlJecaR5bt70zDp7qK3mDbxQ9I-vKHHzH2WDaaxOowjiSweTTqv9YjGuYFYsCuBPL4w4W2QaE7c7e2kJ0KiyJbSVr02iOGUk1K0UBeooBLZvNhIdQfEAecglbF5VzkS2kxgp2ycIDRPH7Eug"/>
</div>
</section>
<!-- Must-See Sites -->
<section class="space-y-md">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-base">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary">Must-See Sites</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Sacred shrines and ancient traditions that define the city.</p>
</div>

</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- Kashi Vishwanath -->
<div class="group cursor-pointer">
<div class="aspect-[4/5] rounded-xl overflow-hidden mb-sm shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE]">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" data-alt="Detailed view of the golden spires of the Kashi Vishwanath Temple in Varanasi. The intricate carvings of the temple are highlighted by the bright midday sun against a clear blue sky. The image emphasizes the architectural grandeur and the sacredness of the shrine, maintaining a clean, premium light-mode aesthetic with golden and beige tones." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBkpvTU2fuxV5tSoTnRBi8waJzCjqL4YJW0aQKTcf9DeAtYRk8jDOPHctkfhhOaX2fG6nqTh2mPTaz6LupBcftL-8wUy_oXFzvxdIu8gzCScwERRI3p8F9Oc--41M9PK54xUv-YLufdWuXDVM6-_-Aw6c0zodnU02oaG06148JFD2vbrd3-AQrvFnQC_0NVlTErjyCd44KCbsVSocdabpnVeEmSvNUPhjgmDLNqRRlchIXmws9qxZAJMUQ_U-9iZXoHF7oEGaO6BtgI"/>
</div>
<h3 class="font-headline-md text-headline-md text-primary group-hover:text-secondary transition-colors">Kashi Vishwanath</h3>
<p class="font-body-md text-body-md text-on-surface-variant">The 'Golden Temple' dedicated to Lord Shiva, one of the holiest shrines in Hinduism.</p>
</div>
<!-- Manikarnika Ghat -->
<div class="group cursor-pointer">
<div class="aspect-[4/5] rounded-xl overflow-hidden mb-sm shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE]">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" data-alt="A respectful, wide-angle shot of the Manikarnika Ghat in Varanasi during the early morning. Ancient stone structures and stacks of wood are visible against the backdrop of the Ganges river. The lighting is soft and ethereal, capturing the profound sense of tradition and the passage of time. The style is minimalist and editorial, focusing on texture and historical atmosphere." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBPdIbeaSripNtwimAsAcN6crl8OlO6kQW7ale_LvLiLOgXF9Hm3rJV0_0EBEsOIc35PE-I6-crj0ol2dLG45jtsufCFmdvYLTaoQyxY6aNstv9lGzsabaGtzWNMHyy1XQWa0v9w947DwkHgv-JLeSZNb-Q1PB6TOSzxXyIstBxjMpK83OF5mftVhluovl-2uNAYfn0X7QxCgGVrSR461Q-CKlcK16fULhvja9-D5-2Fuz6BzJvZHt7Zw2d4fwSjKBNvIf1hWJnLQ5s"/>
</div>
<h3 class="font-headline-md text-headline-md text-primary group-hover:text-secondary transition-colors">Manikarnika Ghat</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Varanasi's primary cremation ghat, where ancient rites have been observed for centuries.</p>
</div>
<!-- Sarnath -->
<div class="group cursor-pointer">
<div class="aspect-[4/5] rounded-xl overflow-hidden mb-sm shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-[#EEEEEE]">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" data-alt="A serene photograph of the Dhamekh Stupa in Sarnath, near Varanasi. The ancient Buddhist structure is surrounded by manicured green gardens and ruins of monasteries. The lighting is bright and clear, emphasizing the intricate stone brickwork. The overall mood is peaceful and historical, reflecting the site where Buddha gave his first sermon." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC1UrP_cMWv8jIXFzrCFwSlQ4NHiQ2m9BHciTPi140u6_72WFgnkJeenAsHsqMn3htEEY-lsphc7fKZaITkQprma64LxErVds-iUwl1kXA-j9zqr5khJ-7H_fxJUpz58vkYnWlUQiOjtwwjglpGc9_fxjbT8GB_ajArb9EQTymRIn8iAJ7qw7gkTawFo1YB_4h_J52QV60LZhxuDY5cnBbTgyR8MiAmZSAaT0qs_zZoNU1eTJkIVH3VMNmXBKJkoa3ZLj970Aidv7kF"/>
</div>
<h3 class="font-headline-md text-headline-md text-primary group-hover:text-secondary transition-colors">Sarnath</h3>
<p class="font-body-md text-body-md text-on-surface-variant">A nearby pilgrimage site where Buddha delivered his first sermon after enlightenment.</p>
</div>
</div>
</section>
<!-- Activities Section -->
<section class="bg-surface-container rounded-3xl p-lg md:p-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)]">
<h2 class="font-headline-lg text-headline-lg text-primary mb-lg text-center">Authentic Experiences</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-xl">
<div class="space-y-md">
<div class="flex items-start gap-md">
<div class="w-12 h-12 flex-shrink-0 bg-primary text-on-primary rounded-full flex items-center justify-center">
<span class="material-symbols-outlined">sailing</span>
</div>
<div>
<h4 class="font-headline-md text-headline-md text-primary">Sunrise Boat Ride</h4>
<p class="font-body-md text-body-md text-on-surface-variant">Witness the ghats wake up from a traditional wooden boat as the first rays of light hit the sacred Ganges.</p>
</div>
</div>
<div class="flex items-start gap-md">
<div class="w-12 h-12 flex-shrink-0 bg-primary text-on-primary rounded-full flex items-center justify-center">
<span class="material-symbols-outlined">restaurant</span>
</div>
<div>
<h4 class="font-headline-md text-headline-md text-primary">Banarasi Paan Sampling</h4>
<p class="font-body-md text-body-md text-on-surface-variant">Taste the world-famous betel leaf preparation, a staple of local culinary heritage and cultural social life.</p>
</div>
</div>
<div class="flex items-start gap-md">
<div class="w-12 h-12 flex-shrink-0 bg-primary text-on-primary rounded-full flex items-center justify-center">
<span class="material-symbols-outlined">explore</span>
</div>
<div>
<h4 class="font-headline-md text-headline-md text-primary">Alleyway Exploration</h4>
<p class="font-body-md text-body-md text-on-surface-variant">Lose yourself in the 'Galis' (narrow lanes) filled with hidden temples, silk shops, and vibrant street life.</p>
</div>
</div>
</div>
<div class="relative rounded-2xl overflow-hidden h-full min-h-[300px]">
<img class="w-full h-full object-cover" data-alt="A wide-angle, high-contrast shot of the Varanasi riverfront at dawn. Several wooden rowing boats are floating on the calm Ganges river, with the historic city skyline and temple spires silhouetted against a soft pastel morning sky. The water is smooth and reflective. The image uses a minimalist composition with generous negative space to evoke peace and openness." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBplCEhgZtgvsp2y3l_j-_5q5efpZA9TN-YIKg2QtQUqDdD9IATQ8eXchm9YES-XiwVhGWPUm2XclglqsiFS2_ArQjtLDH3qcU8NyRxxKVEv4I3T0dd7fBwJTb5WsgHuWdTaA6ROpQHVBc5G0o-dXowguYHcm9j6Eaw3JMrQTlBjJe8XqZyFS4LEzuBWVhCV-3oDPyjbRZ2H5XleKPLId2nE5IW3gtnDO0v8yAxJSB-A06_0_VA-NRWijndbUF3t-umP8Y8V8JE9kbe"/>
</div>
</div>
</section>
<!-- Accommodations -->
<section class="space-y-md">
<h2 class="font-headline-lg text-headline-lg text-primary">Riverside Stays</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
<!-- Hotel 1 -->
<div class="group flex flex-col md:flex-row bg-surface rounded-xl overflow-hidden border border-[#EEEEEE] shadow-sm hover:shadow-md transition-shadow">
<div class="md:w-2/5 h-64 md:h-auto">
<img class="w-full h-full object-cover" data-alt="A luxurious heritage hotel interior in Varanasi. The room features high ceilings, traditional Indian archways, premium silk fabrics in Royal Blue and Saffron, and large windows overlooking the Ganges. The lighting is warm and inviting, highlighting the blend of ancient heritage and modern luxury. The aesthetic is clean, sophisticated, and upscale." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCwACmoT4uEPduV0drU1YwxZSttgj4PX3A1oa1W_i1FKykqwKtx2F-2yeUfE4DaQq3Ynnw-OOM9kN6SurT9J0sdYlud3y_xH5YLsZr4hXAcGwzvxdCe2C3N1iziJiOM40XUge43pU6Mt-yrlDUdP7f7ubgvTiiBEr2b7dj_1WPOcFU6wVa5e6G963zoZSioF9J89CKcj_07wjy7db599YbIfP0tW_ZyrMJIZyhAsBTFK9eqCUmAYESVLRq2CEoNe_SC26Mk7acpUs15"/>
</div>
<div class="md:w-3/5 p-md flex flex-col justify-between">
<div>
<div class="flex justify-between items-start">
<h3 class="font-headline-md text-headline-md text-primary">Brijrama Palace</h3>
<span class="bg-secondary-fixed text-on-secondary-fixed px-sm py-xs rounded-full font-label-md">Heritage</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-sm">A 19th-century palace right on Darbhanga Ghat, offering unmatched views and royal hospitality.</p>
</div>
<div class="mt-md flex justify-between items-center">
<span class="font-headline-md text-headline-md text-primary">₹18,000<span class="font-body-md text-on-surface-variant">/night</span></span>
<button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md" onclick="window.location.href='/checkout'">Book Now</button>
</div>
</div>
</div>
<!-- Hotel 2 -->
<div class="group flex flex-col md:flex-row bg-surface rounded-xl overflow-hidden border border-[#EEEEEE] shadow-sm hover:shadow-md transition-shadow">
<div class="md:w-2/5 h-64 md:h-auto">
<img class="w-full h-full object-cover" data-alt="A modern boutique hotel room in Varanasi with a minimalist design. The room features neutral tones, clean lines, and large glass doors leading to a private balcony with a view of the riverfront. High-quality photography highlights the airy, light-filled space. The style is dependable and warm, focusing on comfort and openness." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAhF0fsx2kg_Mn8OKtl87_-OKRCgoYlcQ8S2qccdva3Nl8nTLgAHSs4eEYUOPDcH-rNvT6HlU1A_DzQDbG-UTWTZHtpbqxjsLRbhuls-Rl0hgSPXck4sUZJoiFa7BvKnQJZXCQXLK9NOiNhpzqtSCCr_9oNUJE9I65JyB9pRwCwYL3T_VzhyoojfJhjnYXhWpzyjtBTbQ6FK-8oonQwrSy11Nn5xOIGMxepES_m-zCe61PKvqlb3Fcq7GFbs6isHLuUz8J0onk-qvet"/>
</div>
<div class="md:w-3/5 p-md flex flex-col justify-between">
<div>
<div class="flex justify-between items-start">
<h3 class="font-headline-md text-headline-md text-primary">Tree of Life Resort</h3>
<span class="bg-primary-fixed text-on-primary-fixed px-sm py-xs rounded-full font-label-md">Boutique</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-sm">Tucked away from the main bustle, providing a serene escape with beautiful gardens and traditional architecture.</p>
</div>
<div class="mt-md flex justify-between items-center">
<span class="font-headline-md text-headline-md text-primary">₹12,500<span class="font-body-md text-on-surface-variant">/night</span></span>
<button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md" onclick="window.location.href='/checkout'">Book Now</button>
</div>
</div>
</div>
</div>
</section>
</main>

<!-- Footer -->
<footer class="w-full mt-xl bg-surface-container dark:bg-surface-container-highest">
<div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-desktop py-xl w-full">
<div class="space-y-sm">
<span class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed-dim">letsgo.com</span>
<p class="font-body-md text-on-surface-variant">Exploring the heart of India. Your dependable partner in discovering timeless destinations.</p>
</div>
<div class="flex flex-col gap-sm">
<h4 class="font-label-md text-primary dark:text-primary-fixed-dim uppercase tracking-widest">Company</h4>
<a class="font-body-md text-on-surface-variant hover:text-primary transition-all hover:underline" href="/about-us">About Us</a>
<a class="font-body-md text-on-surface-variant hover:text-primary transition-all hover:underline" href="/careers">Careers</a>
<a class="font-body-md text-on-surface-variant hover:text-primary transition-all hover:underline" href="/blog">Blog</a>
</div>
<div class="flex flex-col gap-sm">
<h4 class="font-label-md text-primary dark:text-primary-fixed-dim uppercase tracking-widest">Legal</h4>
<a class="font-body-md text-on-surface-variant hover:text-primary transition-all hover:underline" href="/developer">Privacy Policy</a>
<a class="font-body-md text-on-surface-variant hover:text-primary transition-all hover:underline" href="#">Terms of Service</a>
</div>
<div class="flex flex-col gap-sm">
<h4 class="font-label-md text-primary dark:text-primary-fixed-dim uppercase tracking-widest">Support</h4>
<a class="font-body-md text-on-surface-variant hover:text-primary transition-all hover:underline" href="/developer">Help Center</a>
<a class="font-body-md text-on-surface-variant hover:text-primary transition-all hover:underline" href="/developer">Contact Support</a>
</div>
</div>
<div class="px-margin-desktop py-md border-t border-outline-variant/30 text-center">
<p class="font-caption text-on-surface-variant opacity-70">© 2024 letsgo.com. Exploring the heart of India.</p>
</div>
</footer>
<script>
        // Simple micro-interaction for scrolling navbar effect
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

</body></html><?php /**PATH E:\the last laravel\travel-portal\resources\views/varanasi.blade.php ENDPATH**/ ?>