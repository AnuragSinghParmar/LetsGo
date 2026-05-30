<!DOCTYPE html><html class="light" lang="en"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>User Profile | letsgo.com</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-dim": "#dcd9d9",
                        "on-tertiary-container": "#d8885c",
                        "tertiary-fixed-dim": "#ffb690",
                        "surface-container-high": "#eae7e7",
                        "primary-container": "#003366",
                        "surface": "#fcf9f8",
                        "on-background": "#1c1b1b",
                        "surface-container-low": "#f6f3f2",
                        "inverse-primary": "#a7c8ff",
                        "tertiary-container": "#592300",
                        "surface-bright": "#fcf9f8",
                        "secondary-fixed": "#ffdcc2",
                        "secondary-container": "#fe9832",
                        "outline-variant": "#c3c6d1",
                        "secondary": "#8f4e00",
                        "inverse-on-surface": "#f3f0ef",
                        "on-primary-fixed-variant": "#1f477b",
                        "secondary-fixed-dim": "#ffb77a",
                        "outline": "#737780",
                        "background": "#fcf9f8",
                        "surface-container-highest": "#e5e2e1",
                        "on-surface-variant": "#43474f",
                        "inverse-surface": "#313030",
                        "on-tertiary": "#ffffff",
                        "on-secondary": "#ffffff",
                        "on-secondary-fixed-variant": "#6d3a00",
                        "on-tertiary-fixed": "#341100",
                        "on-error": "#ffffff",
                        "surface-tint": "#3a5f94",
                        "primary-fixed": "#d5e3ff",
                        "on-secondary-fixed": "#2e1500",
                        "error-container": "#ffdad6",
                        "surface-container-lowest": "#ffffff",
                        "surface-container": "#f0eded",
                        "error": "#ba1a1a",
                        "on-tertiary-fixed-variant": "#723610",
                        "on-secondary-container": "#683700",
                        "tertiary": "#381300",
                        "primary": "#001e40",
                        "on-surface": "#1c1b1b",
                        "on-primary-container": "#799dd6",
                        "surface-variant": "#e5e2e1",
                        "on-primary": "#ffffff",
                        "tertiary-fixed": "#ffdbca",
                        "on-error-container": "#93000a",
                        "primary-fixed-dim": "#a7c8ff",
                        "on-primary-fixed": "#001b3c"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "xs": "4px",
                        "margin-desktop": "64px",
                        "lg": "48px",
                        "base": "8px",
                        "xl": "80px",
                        "md": "24px",
                        "sm": "12px",
                        "gutter": "24px",
                        "margin-mobile": "16px"
                    },
                    "fontFamily": {
                        "display": ["Montserrat"],
                        "label-md": ["Inter"],
                        "headline-md": ["Montserrat"],
                        "headline-lg": ["Montserrat"],
                        "caption": ["Inter"],
                        "headline-lg-mobile": ["Montserrat"],
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"]
                    },
                    "fontSize": {
                        "display": ["48px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "label-md": ["14px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                        "headline-lg": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}],
                        "headline-lg-mobile": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}]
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
            background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, transparent 100%);
        }
        .custom-shadow {
            box-shadow: 0px 4px 20px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body class="bg-surface text-on-surface selection:bg-primary-container selection:text-on-primary-container font-body-md text-body-md overflow-x-hidden" data-mode="connect">
<!-- TopNavBar -->
<nav class="flex justify-between items-center px-margin-desktop w-full h-20 z-50 bg-surface dark:bg-surface-dim shadow-sm sticky top-0">
<a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><div class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed">letsgo.com</div></a></a></a>
<div class="hidden md:flex items-center gap-gutter">
<a class="font-label-md text-label-md text-on-surface-variant dark:text-outline-variant hover:text-primary transition-colors duration-200" href="/all-destinations">Destinations</a>
<a class="font-label-md text-label-md text-on-surface-variant dark:text-outline-variant hover:text-primary transition-colors duration-200" href="/stays">Stays</a>
<a class="font-label-md text-label-md text-on-surface-variant dark:text-outline-variant hover:text-primary transition-colors duration-200" href="/packages">Packages</a>
</div>
            <div class="flex items-center gap-sm">

                <span class="text-sm font-semibold text-primary dark:text-primary-fixed mr-2">Hello, <?php echo e(auth()->user()->name); ?></span>
                <form action="/sign-out" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2">Sign Out</button>
                </form>
            </div>
</nav>
<!-- Main Content Canvas -->
<main class="min-h-screen bg-surface-container-lowest px-margin-mobile md:px-margin-desktop py-lg">
        <?php if(session('success')): ?>
        <div class="max-w-7xl mx-auto mb-md p-md bg-primary-container text-on-primary-container rounded-xl flex items-center gap-sm shadow-sm animate-fade-in">
            <span class="material-symbols-outlined">check_circle</span>
            <span class="font-body-md"><?php echo e(session('success')); ?></span>
        </div>
        <?php endif; ?>

        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-[280px_1fr] gap-xl">
            <!-- Sidebar Navigation -->
            <aside class="flex flex-col gap-sm">
                <div class="mb-md">
                    <h2 class="font-headline-md text-headline-md text-primary px-xs">Account</h2>
                    <p class="font-caption text-caption text-on-surface-variant px-xs">Manage your travel profile</p>
                </div>
                <nav class="flex flex-col space-y-1">
                    <button class="flex items-center gap-sm px-md py-3 rounded-xl transition-all duration-200 group text-primary bg-surface-container-high font-bold" id="nav-profile" onclick="switchTab('profile')">
                        <span class="material-symbols-outlined" data-icon="person">person</span>
                        <span class="font-label-md text-label-md">Profile Info</span>
                    </button>
                    <button class="flex items-center gap-sm px-md py-3 rounded-xl transition-all duration-200 group text-on-surface-variant hover:bg-surface-container" id="nav-bookings" onclick="switchTab('bookings')">
                        <span class="material-symbols-outlined" data-icon="calendar_today">calendar_today</span>
                        <span class="font-label-md text-label-md">My Bookings</span>
                    </button>
                    <button class="flex items-center gap-sm px-md py-3 rounded-xl transition-all duration-200 group text-on-surface-variant hover:bg-surface-container" id="nav-past" onclick="switchTab('past')">
                        <span class="material-symbols-outlined" data-icon="history">history</span>
                        <span class="font-label-md text-label-md">Past Trips</span>
                    </button>

                </nav>
            </aside>
            <!-- Content Area -->
            <div class="bg-surface-container-lowest animate-fade-in" id="content-canvas">
                <!-- Profile Info Section -->
                <section class="tab-content flex flex-col gap-lg animate-in fade-in duration-500" id="tab-profile">
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-lg border-b border-outline-variant pb-lg">
                        <div class="relative group">
                            <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden custom-shadow">
                                <?php if(auth()->user()->profile_photo_path): ?>
                                    <img class="w-full h-full object-cover" src="<?php echo e(asset('storage/' . auth()->user()->profile_photo_path)); ?>">
                                <?php else: ?>
                                    <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida/ADBb0ugxptTJs9J33OuteVOPzP4m3o9bB9t9e9wkDpSEBF-cv7l9ELRG1E8H5xkQ_dRgkh4_WMAdnfjV5Oq99B-wnYG0e8U3g3LKP8_4zSyhWSBpEj11Ly_vvXvMWDqeJbiVA__p1a1riuaqa5x8hlFqRzV5koK2QL0ay0q-Fslb7BCgEutGHZkFN0cA4jbcsPi6-uypIP4tOjDgHybPj-0aRc3mkieLaSnOkJYYmoW-ngKgOJpLyqAStWbUOMwb">
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="flex-1 text-center md:text-left space-y-xs relative w-full">
                            <!-- Display Mode -->
                            <div id="profile-display">
                                <h1 class="font-headline-lg text-headline-lg text-primary"><?php echo e(auth()->user()->name); ?></h1>
                                <p class="font-body-md text-body-md text-on-surface-variant">&#64;<?php echo e(auth()->user()->username); ?> | Global Explorer</p>
                                <div class="pt-md flex flex-col gap-xs items-center md:items-start">
                                    <div class="flex items-center gap-xs text-on-surface-variant">
                                        <span class="material-symbols-outlined text-[20px]">mail</span>
                                        <span class="font-body-md text-body-md"><?php echo e(auth()->user()->email); ?></span>
                                    </div>
                                    <div class="flex items-center gap-xs text-on-surface-variant">
                                        <span class="material-symbols-outlined text-[20px]">phone</span>
                                        <span class="font-body-md text-body-md">+91 987665543</span>
                                    </div>
                                </div>
                                <button onclick="toggleProfileEdit()" class="mt-md px-lg py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:bg-primary-container transition-all custom-shadow">Edit Profile</button>
                            </div>
                            <!-- Edit Mode -->
                            <form id="profile-edit-form" class="hidden flex flex-col gap-sm w-full max-w-md mx-auto md:mx-0 text-left" action="/profile/update" method="POST" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <div>
                                    <label class="font-label-md text-label-md text-outline">Profile Photo</label>
                                    <input name="profile_photo" type="file" accept="image/*" class="w-full px-md py-sm rounded border border-outline-variant focus:border-primary transition-colors font-body-md text-body-md bg-white">
                                </div>
                                <div>
                                    <label class="font-label-md text-label-md text-outline">Full Name</label>
                                    <input name="fullname" type="text" value="<?php echo e(auth()->user()->name); ?>" required class="w-full px-md py-sm rounded border border-outline-variant focus:border-primary transition-colors font-body-md text-body-md">
                                </div>
                                <div>
                                    <label class="font-label-md text-label-md text-outline">Username</label>
                                    <input name="username" type="text" value="<?php echo e(auth()->user()->username); ?>" required class="w-full px-md py-sm rounded border border-outline-variant focus:border-primary transition-colors font-body-md text-body-md">
                                </div>
                                <div>
                                    <label class="font-label-md text-label-md text-outline">Email Address</label>
                                    <input name="email" type="email" value="<?php echo e(auth()->user()->email); ?>" required class="w-full px-md py-sm rounded border border-outline-variant focus:border-primary transition-colors font-body-md text-body-md">
                                </div>
                                <div class="flex justify-center md:justify-start gap-sm mt-md">
                                    <button type="submit" class="px-lg py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:bg-primary-container transition-all custom-shadow">Save Changes</button>
                                    <button type="button" onclick="toggleProfileEdit()" class="px-lg py-3 bg-surface-container-high text-on-surface-variant rounded-lg font-label-md text-label-md hover:bg-outline-variant transition-all">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-md">
                        <div class="bg-surface-container-low p-md rounded-xl flex flex-col gap-xs">
                            <span class="font-caption text-caption text-on-surface-variant uppercase tracking-widest">Total Trips</span>
                            <span class="font-headline-md text-headline-md text-primary"><?php echo e(count($bookings)); ?></span>
                        </div>
                        <div class="bg-surface-container-low p-md rounded-xl flex flex-col gap-xs">
                            <span class="font-caption text-caption text-on-surface-variant uppercase tracking-widest">Member Since</span>
                            <span class="font-headline-md text-headline-md text-primary"><?php echo e(auth()->user()->created_at->format('Y')); ?></span>
                        </div>
                        <div class="bg-surface-container-low p-md rounded-xl flex flex-col gap-xs">
                            <span class="font-caption text-caption text-on-surface-variant uppercase tracking-widest">Reviews</span>
                            <span class="font-headline-md text-headline-md text-primary">0</span>
                        </div>
                    </div>
                </section>
                <!-- My Bookings Section (Hidden Initially) -->
                <?php
                    $cityData = [
                        'delhi' => [
                            'name' => 'Delhi: The Soul of India',
                            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCPGom-CFfe7Zb1EgYU4HZMlTnfMTBGQeA058xRRPYJLbowNoTNykAfmoOEirioskp5JRNjA4x4Kv8qd4v6isj9P7_3o_LiDAvJL_X7Gq6zaWe4LztLK5PBEi22I2PVM0DN7y-DL87NNEo2647fM4VjtTIY19LGDAjDU3AxUBmUWbZsOxDa_Uq_UxhYbR5T9GvI9URXdyrxkZ-hX5c973YxJyAx9zmmGF-MmHaQtugq3DMhtUY6AGehFYfuTv5bKIQjmaXn4jUlYglB',
                        ],
                        'mumbai' => [
                            'name' => 'Mumbai: The City of Dreams',
                            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB7-SYWZQICLVf89h0Okbwj1fveFMsXbeGhqM68wtVyUJmp5Id2bOMhPfQWtZOuTxZHC1AQ2WHtj8IfASf4Ovvh755mJbu4maYmFDUeYU0ypnVR1JAyJ2uFvXOZJfs9Ym3ClDg7-UA7EZdNIdLTCvNlD5COT_eMveul-6pXjVRv5wKzHeQ87HRY_sFcKAys9wguEOndDpGaE0k3flqMgTwS34WpCXYnbXeQRoYCwK3HTWsUImyl0l9MedfCqcKkVhuV8qsRd6ikRILY',
                        ],
                        'jaipur' => [
                            'name' => 'Jaipur: The Pink City',
                            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAKgZi8umtUr1W2_h_eAyKT-ubko490mPJtmzyRcMqL4KcuYn9W6Tv1bd8uKM6pr9iVKnbx6NRk3XgSYeoAx3DKCjYqvPrqDYUVrnUQtkrEJxR92Unz_58sipfU9kCfcxjMB2Nm7GeaMZyFjohqZOXk3eROelbc65nPC8wHt1R6bdlKOl74YvWrI9NBOrnvtoKjThU-F87ObZAyHvynsn4wtNKRqU__9VoO09xsG9JVnxxBN6jgNovhb4_gkYAX6SshwW2FD3f63aZm',
                        ],
                        'manali' => [
                            'name' => 'Manali: Valley of the Gods',
                            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBYFHerqu1BiG2atpxHIY9c7P9Lk4e6FmV8K1icLVCWutA68pr3ogqs0v2INXeCIg_fquZYYQVV7D-PKW7DolkQyzzH-I5bB0GaHVW61RzAba4Xm4e86wHp4ff2C3IJ1VRNrwkj9RbDT5yK0YFKWYSvffE_k44MiCzmaIi-ks5Jwz1bQoHbaVvUqW7kPVowVKnVtS5I5xI8klBW7NW2QegbrD9mEq2AA8Dk0Sc0nuC2texa8HRIB4lUduWQCp-rOAVf77HRoUZhnpu7',
                        ],
                        'varanasi' => [
                            'name' => 'Varanasi: Spiritual Capital',
                            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDJGTptwrkOYL24Z8hh9nJoeRfCh9JpnQyHGwDjZug8lB9bPJGkXbWYZjvCY6WZaUXXBwEhpe3EcjktWhqDjjNrsbltJN_-GqvPzKkf3pfoLgef7ajdOyhOXfbwxw6Cr--7CwzHUKbsgMqUEA4nmHXaiNb3R4tYIo_QoyouNXrZRWGQZ81S4eUgvG_C4vsqAywB7XY8yKKFzXvkDyfDkUOXU8UK75i8NDi4YUHa-F-fwb6H6FiJDp4NEH7AgwKMBSuNTBlVHNuSAEX0',
                        ],
                        'goa' => [
                            'name' => 'Goa: The Sunshine State',
                            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDAb4AkDlCquLNyRN7ls1IEfOk-UeHKll3P9k_UccwzG018Zd0-myWhdMi6hzIJwIEP8rWy88jdqAMh9XIIcrtdXB28XVaPF6IAOyzOZSOVSTcHf41MkXUx7zU-y1M9L_duvitfJwtzabScxlqrB4NhiYhDoZA6PmUZkid0274sDdljwyOU5Z26WE5PDymNhPgI4bWcwJk6JITm3PzlZ3MPYhdXRkov3aQcaFbtURItxocPU9mB1JwRg2EVv3Zd5Woy7Bze6VhPyzwC',
                        ],
                        'kerala' => [
                            'name' => "Kerala: God's Own Country",
                            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAFv4iwtQJBBMmap9lIQjnP3OWODvnpRjPNsuLYdKllvpDzyIqjhdk-ujbCdZv1soxick27RIzKa98HALSj976u7rqa1UyBtK1Mg8G05WZqmYAENk3h_XltvtpuREneTo6qwdKB4X9Pc8H42YbzN9Eq90BUh7Zml6VFayToswtYQRyMjO5OSRBd3RQvMW6DbbM-KigMzLXrVg2AH7mYZdYtmQ9FcAOcIJ_LxbGQsMBwdM6IELZZD_8cCvDaHi5tWP0xrZnUnLuHaGyu',
                        ]
                    ];
                ?>
                <section class="tab-content flex flex-col gap-lg animate-in fade-in duration-500 hidden" id="tab-bookings">
                    <h2 class="font-headline-lg text-headline-lg text-primary">Upcoming Journeys</h2>
                    <div class="flex flex-col gap-md">
                        <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $destKey = trim(strtolower($booking->destination));
                                $destInfo = $cityData[$destKey] ?? $cityData['kerala'];
                                $checkInDate = \Carbon\Carbon::parse($booking->check_in);
                                $checkOutDate = \Carbon\Carbon::parse($booking->check_out);
                                $nights = $checkInDate->diffInDays($checkOutDate);
                            ?>
                            <div class="flex flex-col md:flex-row gap-md p-md bg-surface-container-low rounded-xl hover:bg-surface-container transition-colors duration-200 group">
                                <div class="w-full md:w-48 h-32 rounded-xl overflow-hidden custom-shadow">
                                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo e($destInfo['image']); ?>" alt="<?php echo e($booking->destination); ?>">
                                </div>
                                <div class="flex-1 flex flex-col justify-between py-xs">
                                    <div>
                                        <h3 class="font-headline-md text-headline-md text-on-surface">
                                            <?php echo e($booking->hotel ?: $destInfo['name']); ?>

                                        </h3>
                                        <p class="font-body-md text-body-md text-on-surface-variant">
                                            <?php echo e($checkInDate->format('M d')); ?> - <?php echo e($checkOutDate->format('M d, Y')); ?> | <?php echo e($nights); ?> Night<?php echo e($nights > 1 ? 's' : ''); ?> | <?php echo e($booking->guests); ?> Guest<?php echo e($booking->guests > 1 ? 's' : ''); ?>

                                        </p>
                                    </div>
                                    <div class="flex items-center gap-base mt-sm">
                                        <span class="px-3 py-1 bg-primary-container text-on-primary-container rounded-full font-label-md text-[12px] uppercase">
                                            <?php echo e($booking->status); ?>

                                        </span>
                                        <span class="text-primary font-bold text-label-md ml-auto">Total: ₹<?php echo e(number_format($booking->price)); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-center py-lg bg-surface-container-low rounded-xl p-md">
                                <p class="text-on-surface-variant font-body-lg">You have no upcoming journeys booked.</p>
                                <a href="/discover" class="mt-md inline-block bg-primary text-on-primary px-lg py-sm rounded-lg font-label-md text-label-md">Book a Trip Now</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
<!-- Past Trips Section (Empty State Example) -->
<section class="tab-content flex flex-col items-center justify-center py-xl text-center animate-in fade-in duration-500 hidden" id="tab-past">
<div class="w-24 h-24 bg-surface-container flex items-center justify-center rounded-full mb-md">
<span class="material-symbols-outlined !text-48px text-outline">flight_takeoff</span>
</div>
<h2 class="font-headline-md text-headline-md text-primary">No Past Trips Found</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md mt-sm">Your travel history will appear here once you've completed a journey with letsgo.com.</p>
<button class="mt-lg px-lg py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:bg-primary-container transition-all">Start Exploring</button>
</section>

</div>
</div>
</main>
<!-- Footer -->
<footer class="w-full px-margin-desktop py-lg grid grid-cols-1 md:grid-cols-4 gap-gutter bg-surface-container-low dark:bg-surface-container-highest border-t border-outline-variant/30">
<div class="col-span-1 md:col-span-1">
<a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><a href="/" style="text-decoration: none;"><div class="font-headline-md text-headline-md text-primary dark:text-primary-fixed mb-sm">letsgo.com</div></a></a></a>
<p class="font-body-md text-body-md text-on-surface-variant">Redefining the way the world travels, one destination at a time.</p>
</div>
<div>
<h4 class="font-label-md text-label-md text-primary mb-md uppercase tracking-wider">Explore</h4>
<ul class="flex flex-col gap-xs">
<li class=""><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors" href="/all-destinations">Destinations</a></li>
<li class=""><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors" href="#">Luxury Stays</a></li>
<li class=""><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors" href="#">Travel Guides</a></li>
</ul>
</div>
<div>
<h4 class="font-label-md text-label-md text-primary mb-md uppercase tracking-wider">Company</h4>
<ul class="flex flex-col gap-xs">
<li class=""><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors" href="/about-us">About Us</a></li>
<li class=""><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors" href="/careers">Careers</a></li>
<li class=""><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors" href="/developer">Support</a></li>
</ul>
</div>
<div>
<h4 class="font-label-md text-label-md text-primary mb-md uppercase tracking-wider">Newsletter</h4>
<p class="font-caption text-caption text-on-surface-variant mb-sm">Get travel tips and exclusive offers.</p>
<div class="flex gap-2">
<input class="bg-surface border border-outline-variant rounded-lg px-3 py-1 text-caption w-full" placeholder="Email" type="email">
<button class="bg-primary text-on-primary px-3 py-1 rounded-lg font-label-md text-label-md">Join</button>
</div>
</div>
<div class="col-span-full border-t border-outline-variant/30 mt-md pt-md flex flex-col md:flex-row justify-between items-center gap-md">
<p class="font-caption text-caption text-on-surface-variant opacity-80">© 2026 letsgo.com. All rights reserved.</p>
<div class="flex gap-md">
<a class="font-caption text-caption text-on-surface-variant hover:text-primary" href="#">Terms</a>
<a class="font-caption text-caption text-on-surface-variant hover:text-primary" href="#">Privacy</a>
</div>
</div>
</footer>
<script>
        function switchTab(tabId) {
            // Hide all sections
            document.querySelectorAll('.tab-content').forEach(el => {
                el.classList.add('hidden');
            });
            
            // Show selected section
            const activeTab = document.getElementById('tab-' + tabId);
            activeTab.classList.remove('hidden');
            activeTab.classList.add('animate-in', 'fade-in', 'duration-500');

            // Reset all nav button styles
            document.querySelectorAll('aside nav button').forEach(btn => {
                btn.classList.remove('text-primary', 'bg-surface-container-high', 'font-bold');
                btn.classList.add('text-on-surface-variant', 'hover:bg-surface-container');
            });

            // Set active button style
            const activeBtn = document.getElementById('nav-' + tabId);
            if (activeBtn) {
                activeBtn.classList.remove('text-on-surface-variant', 'hover:bg-surface-container');
                activeBtn.classList.add('text-primary', 'bg-surface-container-high', 'font-bold');
            }
        }

        function toggleProfileEdit() {
            const displayDiv = document.getElementById('profile-display');
            const editForm = document.getElementById('profile-edit-form');
            if (displayDiv.classList.contains('hidden')) {
                displayDiv.classList.remove('hidden');
                editForm.classList.add('hidden');
            } else {
                displayDiv.classList.add('hidden');
                editForm.classList.remove('hidden');
            }
        }
    </script>
<style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fade-in 0.4s ease-out forwards;
        }
    </style>


</body></html><?php /**PATH E:\the last laravel\travel-portal\resources\views/user-profile.blade.php ENDPATH**/ ?>