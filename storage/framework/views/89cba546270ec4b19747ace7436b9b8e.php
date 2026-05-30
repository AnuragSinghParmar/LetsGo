<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&amp;family=Inter:wght@400;600&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-tertiary-container": "#d8885c",
                    "on-primary": "#ffffff",
                    "primary-container": "#003366",
                    "on-primary-container": "#799dd6",
                    "on-error": "#ffffff",
                    "surface-tint": "#3a5f94",
                    "surface-container-high": "#eae7e7",
                    "error": "#ba1a1a",
                    "secondary": "#8f4e00",
                    "on-tertiary-fixed-variant": "#723610",
                    "error-container": "#ffdad6",
                    "tertiary": "#381300",
                    "on-secondary-container": "#683700",
                    "inverse-on-surface": "#f3f0ef",
                    "secondary-fixed-dim": "#ffb77a",
                    "surface-dim": "#dcd9d9",
                    "tertiary-fixed": "#ffdbca",
                    "background": "#fcf9f8",
                    "tertiary-fixed-dim": "#ffb690",
                    "surface-container-lowest": "#ffffff",
                    "surface-container-low": "#f6f3f2",
                    "on-tertiary-fixed": "#341100",
                    "outline-variant": "#c3c6d1",
                    "on-tertiary": "#ffffff",
                    "on-secondary": "#ffffff",
                    "on-background": "#1c1b1b",
                    "secondary-fixed": "#ffdcc2",
                    "on-primary-fixed": "#001b3c",
                    "on-primary-fixed-variant": "#1f477b",
                    "surface-container": "#f0eded",
                    "primary": "#001e40",
                    "on-surface-variant": "#43474f",
                    "on-error-container": "#93000a",
                    "surface": "#fcf9f8",
                    "on-secondary-fixed-variant": "#6d3a00",
                    "on-secondary-fixed": "#2e1500",
                    "surface-variant": "#e5e2e1",
                    "surface-bright": "#fcf9f8",
                    "tertiary-container": "#592300",
                    "secondary-container": "#fe9832",
                    "primary-fixed": "#d5e3ff",
                    "inverse-surface": "#313030",
                    "inverse-primary": "#a7c8ff",
                    "primary-fixed-dim": "#a7c8ff",
                    "outline": "#737780",
                    "surface-container-highest": "#e5e2e1",
                    "on-surface": "#1c1b1b"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "margin-desktop": "64px",
                    "margin-mobile": "16px",
                    "md": "24px",
                    "xs": "4px",
                    "lg": "48px",
                    "base": "8px",
                    "gutter": "24px",
                    "xl": "80px",
                    "sm": "12px"
            },
            "fontFamily": {
                    "body-lg": ["Inter"],
                    "headline-lg-mobile": ["Montserrat"],
                    "headline-lg": ["Montserrat"],
                    "caption": ["Inter"],
                    "label-md": ["Inter"],
                    "headline-md": ["Montserrat"],
                    "body-md": ["Inter"],
                    "display": ["Montserrat"]
            },
            "fontSize": {
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "headline-lg-mobile": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "headline-lg": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}],
                    "label-md": ["14px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                    "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "display": ["48px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}]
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
            background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0) 100%);
        }
        .custom-shadow {
            box-shadow: 0px 4px 20px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md">
<!-- TopNavBar -->
<header class="bg-surface sticky top-0 z-50 shadow-sm">
<div class="flex justify-between items-center w-full px-margin-desktop py-4 max-w-7xl mx-auto">
<div class="flex items-center gap-md">
<span class="font-display text-headline-md font-bold text-primary cursor-pointer" onclick="window.location.href='/'">letsgo.com</span>
<nav class="hidden md:flex gap-md items-center ml-lg">
<a class="text-primary border-b-2 border-primary pb-1 font-body-md transition-colors duration-200" href="/all-destinations">Explore</a>
<a class="text-on-surface-variant hover:text-primary transition-colors duration-200" href="/stays">Deals</a>
<a class="text-on-surface-variant hover:text-primary transition-colors duration-200" href="/packages">Trips</a>
<a class="text-on-surface-variant hover:text-primary transition-colors duration-200" href="/all-destinations">Support</a>
</nav>
</div>
<div class="flex items-center gap-md">
<form action="/search" method="GET" class="hidden lg:flex items-center bg-surface-container rounded-full px-4 py-2 w-64">
<span class="material-symbols-outlined text-on-surface-variant mr-2">search</span>
<input name="query" class="bg-transparent border-none focus:ring-0 text-body-md w-full p-0" placeholder="Search destinations" type="text" value="<?php echo e(request('query')); ?>"/>
</form>
<div class="flex items-center gap-sm">
<button class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-transform active:scale-90">language</button>
<button class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-transform active:scale-90" onclick="window.location.href='/profile'">account_circle</button>
<?php if(auth()->guard()->check()): ?>
<span class="text-sm font-semibold text-primary mr-2">Hello, <?php echo e(auth()->user()->name); ?></span>
<button class="bg-primary text-on-primary px-4 py-2 rounded-lg font-label-md hover:opacity-90 transition-transform scale-95 active:scale-90" onclick="window.location.href='/profile'">Profile</button>
<form action="/sign-out" method="POST" class="inline">
    <?php echo csrf_field(); ?>
    <button type="submit" class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2">Sign Out</button>
</form>
<?php else: ?>
<button class="bg-primary text-on-primary px-4 py-2 rounded-lg font-label-md hover:opacity-90 transition-transform scale-95 active:scale-90" onclick="window.location.href='/sign-in'">Sign In</button>
<button class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2" onclick="window.location.href='/sign-up'">Sign Up</button>
<?php endif; ?>
</div>
</div>
</div>
</header>
<main class="max-w-7xl mx-auto px-margin-desktop py-md flex gap-gutter min-h-screen">
<!-- SideNavBar (Filter Sidebar) -->
<aside class="hidden md:flex flex-col gap-md p-md h-fit w-80 bg-surface-container-low rounded-xl border-r border-outline-variant sticky top-24">
<div>
<h2 class="font-display text-headline-md font-bold text-primary">Filter Results</h2>
<p class="font-body-md text-on-surface-variant">Narrow down your perfect stay</p>
</div>
<div class="flex flex-col gap-sm mt-4">
<div class="flex flex-col gap-xs">
<label class="font-label-md text-on-surface-variant">PRICE RANGE</label>
<div class="flex flex-col gap-2">
<div class="flex items-center p-3 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-all cursor-pointer">
<span class="material-symbols-outlined mr-3">payments</span>
<span class="font-label-md">Price</span>
</div>
<input class="w-full h-2 bg-surface-variant rounded-lg appearance-none cursor-pointer accent-primary" max="20000" min="1000" step="500" type="range"/>
<div class="flex justify-between text-caption text-on-surface-variant">
<span>₹1,000</span>
<span>₹20,000</span>
</div>
</div>
</div>
<div class="flex flex-col gap-xs">
<label class="font-label-md text-on-surface-variant">SORT BY</label>
<div class="flex items-center p-3 bg-primary-container text-on-primary-container rounded-lg font-bold transition-all cursor-pointer">
<span class="material-symbols-outlined mr-3">trending_up</span>
<span class="font-label-md">Popularity</span>
</div>
<div class="flex items-center p-3 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-all cursor-pointer">
<span class="material-symbols-outlined mr-3">schedule</span>
<span class="font-label-md">Duration</span>
</div>
<div class="flex items-center p-3 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-all cursor-pointer">
<span class="material-symbols-outlined mr-3">star</span>
<span class="font-label-md">Rating</span>
</div>
<div class="flex items-center p-3 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-all cursor-pointer">
<span class="material-symbols-outlined mr-3">hotel_class</span>
<span class="font-label-md">Amenities</span>
</div>
</div>
</div>
<button class="mt-lg w-full bg-primary text-on-primary py-3 rounded-xl font-label-md hover:opacity-90 focus:ring-2 focus:ring-primary transition-all">Apply Filters</button>
</aside>
<!-- Main Content Area -->
<section class="flex-1">
<!-- Header & Sort -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-md gap-4">
<div>
<h1 class="font-display text-headline-lg text-primary">
    <?php if(!empty($query)): ?>
        Search Results for "<?php echo e($query); ?>"
    <?php else: ?>
        Destinations in India
    <?php endif; ?>
</h1>
<p class="font-body-md text-on-surface-variant">Showing <?php echo e(count($destinations)); ?> results for your next journey</p>
</div>
<div class="relative group">
<label class="block text-caption text-on-surface-variant mb-1 uppercase font-bold tracking-wider">Sort by</label>
<div class="flex items-center gap-2 bg-surface-container rounded-lg px-4 py-2 cursor-pointer border border-outline-variant hover:border-primary transition-colors">
<span class="text-body-md font-semibold">Popularity</span>
<span class="material-symbols-outlined">expand_more</span>
</div>
<!-- Dropdown Content (Mock) -->
<div class="absolute right-0 top-full mt-2 w-48 bg-surface-container-lowest rounded-lg shadow-lg border border-outline-variant hidden group-hover:block z-10 overflow-hidden">
<a class="block px-4 py-3 hover:bg-primary-container hover:text-on-primary-container text-body-md" href="#">Popularity</a>
<a class="block px-4 py-3 hover:bg-primary-container hover:text-on-primary-container text-body-md" href="#">Price: Low to High</a>
<a class="block px-4 py-3 hover:bg-primary-container hover:text-on-primary-container text-body-md" href="#">Price: High to Low</a>
<a class="block px-4 py-3 hover:bg-primary-container hover:text-on-primary-container text-body-md" href="#">Rating</a>
</div>
</div>
</div>
<!-- Bento-style Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-md">
<?php $__empty_1 = true; $__currentLoopData = $destinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $destination): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<article class="bg-surface-container-lowest rounded-xl overflow-hidden custom-shadow group border border-transparent hover:border-primary transition-all duration-300 flex flex-col">
<div class="relative h-64 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo e($destination['img']); ?>" alt="<?php echo e($destination['name']); ?>"/>
<div class="absolute top-4 right-4 bg-surface-container-lowest/90 backdrop-blur-md px-3 py-1 rounded-full flex items-center gap-1 shadow-sm">
<span class="material-symbols-outlined text-secondary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="text-label-md text-primary"><?php echo e($destination['rating']); ?></span>
</div>
</div>
<div class="p-md flex-1 flex flex-col justify-between">
<div>
<h3 class="font-display text-headline-md text-primary mb-1"><?php echo e($destination['name']); ?></h3>
<p class="font-body-md text-on-surface-variant line-clamp-2"><?php echo e($destination['description']); ?></p>
</div>
<div class="mt-4 flex justify-between items-end">
<div>
<p class="text-caption text-on-surface-variant uppercase font-bold">Starting from</p>
<p class="font-display text-headline-md text-secondary">₹<?php echo e(number_format($destination['price'])); ?></p>
</div>
<button onclick="window.location.href='<?php echo e($destination['url']); ?>'" class="bg-primary-container text-on-primary-container p-2 rounded-lg material-symbols-outlined hover:bg-primary hover:text-on-primary transition-colors">arrow_forward</button>
</div>
</div>
</article>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
<div class="col-span-full py-12 text-center">
    <span class="material-symbols-outlined text-outline text-6xl mb-4">search_off</span>
    <p class="font-headline-md text-primary mb-2">No destinations found</p>
    <p class="font-body-md text-on-surface-variant">Try searching for other popular cities like Mumbai, Delhi, Kerala, Jaipur, Goa, Varanasi, or Manali.</p>
</div>
<?php endif; ?>
</div>
<!-- Pagination (Extra Component) -->
<div class="mt-xl flex justify-center gap-2">
<button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined">chevron_left</span>
</button>
<button class="w-10 h-10 flex items-center justify-center rounded-lg bg-primary text-on-primary font-bold">1</button>
<button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant hover:bg-surface-container transition-colors">2</button>
<button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant hover:bg-surface-container transition-colors">3</button>
<button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined">chevron_right</span>
</button>
</div>
</section>
</main>
<!-- Footer -->
<footer class="bg-primary text-on-primary mt-xl">
<div class="flex flex-col md:flex-row justify-between items-center w-full px-margin-desktop py-lg max-w-7xl mx-auto gap-lg">
<div class="flex flex-col items-center md:items-start gap-2">
<span class="font-display text-headline-md font-bold text-on-primary">letsgo.com</span>
<p class="font-caption text-on-primary/80">© 2026 letsgo.com. All rights reserved.</p>
</div>
<div class="flex flex-wrap justify-center gap-md">
<a class="font-body-md text-on-primary/80 hover:text-secondary-fixed transition-colors" href="/developer">Privacy Policy</a>
<a class="font-body-md text-on-primary/80 hover:text-secondary-fixed transition-colors" href="#">Terms of Service</a>
<a class="font-body-md text-on-primary/80 hover:text-secondary-fixed transition-colors" href="/developer">Help Center</a>
<a class="font-body-md text-on-primary/80 hover:text-secondary-fixed transition-colors" href="/careers">Careers</a>
</div>
<div class="flex gap-md">
<span class="material-symbols-outlined opacity-80 hover:opacity-100 transition-opacity cursor-pointer">public</span>
<span class="material-symbols-outlined opacity-80 hover:opacity-100 transition-opacity cursor-pointer">share</span>
</div>
</div>
</footer>
<script>
        // Micro-interactions
        document.querySelectorAll('article').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-4px)';
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
            });
        });

        // Filter toggle effect
        const filterItems = document.querySelectorAll('aside .cursor-pointer');
        filterItems.forEach(item => {
            item.addEventListener('click', () => {
                filterItems.forEach(i => {
                    i.classList.remove('bg-primary-container', 'text-on-primary-container', 'font-bold');
                    i.classList.add('text-on-surface-variant');
                });
                item.classList.add('bg-primary-container', 'text-on-primary-container', 'font-bold');
                item.classList.remove('text-on-surface-variant');
            });
        });
    </script>
</body></html><?php /**PATH E:\the last laravel\travel-portal\resources\views/search-results.blade.php ENDPATH**/ ?>