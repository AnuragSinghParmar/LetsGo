<!DOCTYPE html>

<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Checkout | letsgo.com</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&amp;family=Inter:wght@400;500;600&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "primary": "#001e40",
                      "inverse-primary": "#a7c8ff",
                      "surface-container-high": "#eae7e7",
                      "tertiary-container": "#592300",
                      "background": "#fcf9f8",
                      "on-secondary-fixed-variant": "#6d3a00",
                      "primary-fixed-dim": "#a7c8ff",
                      "on-surface": "#1c1b1b",
                      "on-secondary-fixed": "#2e1500",
                      "surface": "#fcf9f8",
                      "on-tertiary": "#ffffff",
                      "primary-container": "#003366",
                      "on-primary-fixed-variant": "#1f477b",
                      "on-tertiary-fixed": "#341100",
                      "tertiary-fixed-dim": "#ffb690",
                      "outline-variant": "#c3c6d1",
                      "on-primary": "#ffffff",
                      "inverse-surface": "#313030",
                      "tertiary": "#381300",
                      "error-container": "#ffdad6",
                      "on-error-container": "#93000a",
                      "on-primary-fixed": "#001b3c",
                      "tertiary-fixed": "#ffdbca",
                      "on-tertiary-fixed-variant": "#723610",
                      "surface-bright": "#fcf9f8",
                      "secondary-container": "#fe9832",
                      "surface-container": "#f0eded",
                      "inverse-on-surface": "#f3f0ef",
                      "on-tertiary-container": "#d8885c",
                      "surface-dim": "#dcd9d9",
                      "secondary-fixed": "#ffdcc2",
                      "surface-container-low": "#f6f3f2",
                      "error": "#ba1a1a",
                      "on-background": "#1c1b1b",
                      "outline": "#737780",
                      "on-surface-variant": "#43474f",
                      "on-secondary-container": "#683700",
                      "surface-container-lowest": "#ffffff",
                      "on-error": "#ffffff",
                      "surface-tint": "#3a5f94",
                      "secondary-fixed-dim": "#ffb77a",
                      "on-primary-container": "#799dd6",
                      "surface-container-highest": "#e5e2e1",
                      "secondary": "#8f4e00",
                      "surface-variant": "#e5e2e1",
                      "primary-fixed": "#d5e3ff",
                      "on-secondary": "#ffffff"
              },
              "borderRadius": {
                      "DEFAULT": "0.25rem",
                      "lg": "0.5rem",
                      "xl": "0.75rem",
                      "full": "9999px"
              },
              "spacing": {
                      "base": "8px",
                      "xs": "4px",
                      "xl": "80px",
                      "gutter": "24px",
                      "margin-desktop": "64px",
                      "lg": "48px",
                      "margin-mobile": "16px",
                      "sm": "12px",
                      "md": "24px"
              },
              "fontFamily": {
                      "headline-lg-mobile": ["Montserrat"],
                      "headline-md": ["Montserrat"],
                      "display": ["Montserrat"],
                      "body-lg": ["Inter"],
                      "label-md": ["Inter"],
                      "headline-lg": ["Montserrat"],
                      "caption": ["Inter"],
                      "body-md": ["Inter"]
              },
              "fontSize": {
                      "headline-lg-mobile": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                      "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                      "display": ["48px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                      "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                      "label-md": ["14px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                      "headline-lg": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                      "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}],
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
            background: linear-gradient(to top, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0) 100%);
        }
        input:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(0, 30, 64, 0.1);
        }
    </style>
</head>
<body class="bg-background text-on-surface font-body-md text-body-md antialiased">
<!-- TopNavBar (Shared Component Logic) -->
<header class="bg-surface shadow-[0px_4px_20px_rgba(0,0,0,0.05)] sticky top-0 z-50">
<nav class="flex justify-between items-center w-full px-margin-desktop py-md max-w-screen-2xl mx-auto">
<a class="text-headline-lg font-headline-lg tracking-tighter text-primary" href="#">letsgo.com</a>
<div class="hidden md:flex items-center gap-md">
<a class="text-on-surface-variant hover:text-primary transition-colors font-body-md text-body-md" href="/all-destinations">Destinations</a>
<a class="text-on-surface-variant hover:text-primary transition-colors font-body-md text-body-md" href="/packages">Packages</a>
</div>
<div class="flex items-center gap-sm">
<button class="p-xs text-primary hover:bg-surface-container-low transition-all duration-300 rounded-full flex items-center">
<span class="material-symbols-outlined" data-icon="shopping_bag">shopping_bag</span>
</button>
<a href="/profile" class="font-label-md text-label-md text-on-surface hover:text-primary transition-colors">Account</a>
</div>
</nav>
</header>
<main class="max-w-screen-2xl mx-auto px-margin-mobile md:px-margin-desktop py-lg">
<!-- Checkout Flow Indicator -->
<div class="flex items-center gap-xs mb-lg overflow-x-auto whitespace-nowrap scrollbar-hide">
<span class="text-primary font-semibold flex items-center gap-xs">1. Details <span class="material-symbols-outlined text-[16px]">chevron_right</span></span>
<span class="text-primary font-bold flex items-center gap-xs">2. Payment <span class="material-symbols-outlined text-[16px]">chevron_right</span></span>
<span class="text-outline flex items-center gap-xs">3. Confirmation</span>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-xl">
<!-- Left Column: Booking & Payment -->
<div class="lg:col-span-8 space-y-xl">
<!-- Booking Summary Section -->
<section class="bg-surface-container-lowest rounded-xl p-md border border-[#EEEEEE] shadow-[0px_4px_20px_rgba(0,0,0,0.05)]">
<div class="flex flex-col md:flex-row gap-md">
<div class="w-full md:w-1/3 aspect-[4/3] rounded-lg overflow-hidden relative">
<img id="checkout-image" alt="Luxury houseboat" class="w-full h-full object-cover" data-alt="A luxurious traditional Kerala houseboat floating on the calm emerald green backwaters of Alleppey. The boat features intricate dark wood carvings and a thatched roof, surrounded by lush palm trees under a soft, golden afternoon sun. The atmosphere is tranquil, minimalist, and high-end, perfectly reflecting the premium travel brand's aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCOdZTpP3AoZkbRia7sAgZbLRtjPIOKCgTLIBcj9Nds5fBLOWQL--n3V8ZjEgB5xJOL_nQlVeBlnAOHhr1UEDiJBM2V7YO-oqIGVtQ_Xodud9sI25w9H7T_uS1qt2tieGSna_mHVY-xwo95df8Lbi1ex3m7aTrms6GPuKfc9njIU-gRg-1mkyUFyKPDJQoGqc6_cO520VEXIKj0J9tx5uHpx4XEIPr1bi6lXL_kTFW2GBpMbOxU5M8p8bCb7mD6pS96nUnK7TUjWukL"/>
<div class="absolute inset-0 scrim-gradient"></div>
</div>
<div class="flex-1 space-y-sm">
<div class="flex justify-between items-start">
<div>
<h1 id="checkout-package-name" class="font-headline-md text-headline-md text-primary">Kerala Backwaters &amp; Bliss</h1>
<p id="checkout-location" class="text-on-surface-variant flex items-center gap-xs">
<span class="material-symbols-outlined text-base">location_on</span>
                                        Alleppey, Kerala
                                    </p>
</div>
<span id="checkout-duration" class="bg-secondary-container/10 text-secondary px-sm py-xs rounded-full font-label-md text-label-md">6 Nights / 7 Days</span>
</div>
<div class="grid grid-cols-2 gap-sm pt-sm border-t border-outline-variant">
<div>
<p class="text-outline font-label-md text-[10px] uppercase tracking-wider">Travelers</p>
<p id="checkout-guests" class="font-semibold text-primary">2 Adults</p>
</div>
<div>
<p class="text-outline font-label-md text-[10px] uppercase tracking-wider">Dates</p>
<p id="checkout-dates" class="font-semibold text-primary">Oct 12 - Oct 18, 2024</p>
</div>
</div>
<div class="pt-sm">
<p class="text-outline font-label-md text-[10px] uppercase tracking-wider mb-xs">Inclusions</p>
<div class="flex flex-wrap gap-xs">
<span class="flex items-center gap-xs bg-surface-container-low px-sm py-xs rounded text-on-surface-variant font-label-md text-[12px]">
<span class="material-symbols-outlined text-[16px]">hotel</span> 5-Star Resort
                                    </span>
<span class="flex items-center gap-xs bg-surface-container-low px-sm py-xs rounded text-on-surface-variant font-label-md text-[12px]">
<span class="material-symbols-outlined text-[16px]">restaurant</span> Full Board
                                    </span>
<span class="flex items-center gap-xs bg-surface-container-low px-sm py-xs rounded text-on-surface-variant font-label-md text-[12px]">
<span class="material-symbols-outlined text-[16px]">directions_car</span> Private Chauffeur
                                    </span>
</div>
</div>
</div>
</div>
</section>
<!-- Payment Section -->
<section class="space-y-md">
<div class="flex items-center gap-sm">
<span class="material-symbols-outlined text-primary" data-icon="lock" style="font-variation-settings: 'FILL' 1;">lock</span>
<h2 class="font-headline-md text-headline-md text-primary">Secure Payment</h2>
</div>
<div class="bg-surface-container-lowest rounded-xl border border-[#EEEEEE] overflow-hidden shadow-[0px_4px_20px_rgba(0,0,0,0.05)]">
<!-- Payment Method Tabs -->
<div class="flex border-b border-outline-variant">
<button class="flex-1 py-md border-b-2 border-primary text-primary font-bold bg-white transition-all">Credit/Debit Card</button>
</div>
            <div class="p-md md:p-lg">
                <!-- Card Form -->
                <form action="/checkout" method="POST" class="space-y-md" id="checkout-form">
                    @csrf
                    <input type="hidden" name="destination" id="hidden-destination"/>
                    <input type="hidden" name="hotel" id="hidden-hotel"/>
                    <input type="hidden" name="check_in" id="hidden-check-in"/>
                    <input type="hidden" name="check_out" id="hidden-check-out"/>
                    <input type="hidden" name="guests" id="hidden-guests"/>
                    <input type="hidden" name="price" id="hidden-price"/>
                    <input type="hidden" name="customer_email" value="{{ auth()->user()->email }}"/>

                    <div class="space-y-xs">
                        <label class="font-label-md text-label-md text-outline">Name on Card</label>
                        <input class="w-full px-md py-sm rounded border border-outline-variant focus:border-primary transition-colors font-body-md text-body-md" name="customer_name" value="{{ auth()->user()->name }}" placeholder="John Doe" required="" type="text"/>
                    </div>
                    <div class="space-y-xs">
                        <label class="font-label-md text-label-md text-outline">Card Number</label>
                        <div class="relative">
                            <input class="w-full px-md py-sm rounded border border-outline-variant focus:border-primary transition-colors font-body-md text-body-md" placeholder="0000 0000 0000 0000" required="" type="text"/>
                            <div class="absolute right-md top-1/2 -translate-y-1/2 flex gap-xs">
                                <span class="w-8 h-5 bg-surface-container-high rounded-sm"></span>
                                <span class="w-8 h-5 bg-surface-container-high rounded-sm"></span>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-md">
                        <div class="space-y-xs">
                            <label class="font-label-md text-label-md text-outline">Expiry Date</label>
                            <input class="w-full px-md py-sm rounded border border-outline-variant focus:border-primary transition-colors font-body-md text-body-md" placeholder="MM / YY" required="" type="text"/>
                        </div>
                        <div class="space-y-xs">
                            <label class="font-label-md text-label-md text-outline">CVV</label>
                            <div class="relative">
                                <input class="w-full px-md py-sm rounded border border-outline-variant focus:border-primary transition-colors font-body-md text-body-md" placeholder="***" required="" type="password"/>
                                <span class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 text-outline cursor-pointer" data-icon="help">help</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-sm pt-sm">
                        <input class="rounded border-outline-variant text-primary focus:ring-primary h-5 w-5" id="save-card" type="checkbox"/>
                        <label class="text-on-surface-variant font-body-md text-body-md" for="save-card">Save card details for future bookings</label>
                    </div>

                    <div class="mt-lg pt-lg border-t border-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-md">
                        <div class="flex items-center gap-md grayscale opacity-50">
                            <div class="flex flex-col items-center">
                                <span class="material-symbols-outlined text-[32px]">verified_user</span>
                                <span class="text-[10px] font-bold uppercase tracking-widest mt-xs">PCI DSS</span>
                            </div>
                            <div class="flex flex-col items-center">
                                <span class="material-symbols-outlined text-[32px]">encrypted</span>
                                <span class="text-[10px] font-bold uppercase tracking-widest mt-xs">SSL Secured</span>
                            </div>
                        </div>
                        <button type="submit" class="w-full md:w-auto bg-primary text-on-primary px-xl py-md rounded-lg font-headline-md text-headline-md hover:opacity-90 active:scale-95 transition-all shadow-lg">
                            Proceed to Pay
                        </button>
                    </div>
                </form>
            </div>
</div>
</section>
</div>
<!-- Right Column: Order Summary -->
<aside class="lg:col-span-4">
<div class="sticky top-28 space-y-md">
<div class="bg-white rounded-xl p-lg border border-[#EEEEEE] shadow-[0px_10px_30px_rgba(0,0,0,0.1)]">
<h3 class="font-headline-md text-headline-md text-primary mb-md">Order Summary</h3>
<div class="space-y-md border-b border-outline-variant pb-md mb-md">
<div class="flex justify-between items-center text-on-surface-variant">
<span>Package Price</span>
<span id="checkout-package-price" class="font-semibold text-primary">₹45,999</span>
</div>
<div class="flex justify-between items-center text-on-surface-variant">
<span>Taxes &amp; Fees</span>
<span id="checkout-tax-price" class="font-semibold text-primary">₹4,140</span>
</div>
</div>
<div class="space-y-sm mb-lg">
<p class="text-outline font-label-md text-label-md uppercase tracking-wider">Promo Code</p>
<div class="flex gap-xs">
<input id="promo-input" class="flex-1 bg-surface-container-low border-none rounded-lg px-md py-sm font-body-md text-body-md focus:bg-white focus:ring-1 focus:ring-primary" placeholder="Enter code (Try LETSGO20)" type="text"/>
<button id="promo-apply" class="bg-primary-container text-on-primary-container px-md py-sm rounded-lg font-label-md text-label-md hover:bg-primary transition-colors">Apply</button>
</div>
<p id="promo-message" class="text-caption mt-xs font-label-md"></p>
</div>
<div class="flex justify-between items-center pt-md border-t-2 border-primary-container">
<span class="font-headline-md text-headline-md text-primary">Total Amount</span>
<span id="checkout-total-price" class="font-headline-lg text-headline-lg text-primary">₹50,139</span>
</div>
</div>
<!-- Trust Factor Card -->
<div class="bg-surface-container-low rounded-xl p-md flex items-start gap-sm">
<span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">verified</span>
<div>
<p class="font-bold text-primary">letsgo.com Guarantee</p>
<p class="text-caption text-on-surface-variant">Best price guaranteed. No hidden fees or unexpected charges during your trip.</p>
</div>
</div>
</div>
</aside>
</div>
</main>
<!-- Footer (Shared Component Logic) -->
<footer class="bg-surface-container-highest border-t border-outline-variant mt-xl">
<div class="flex flex-col md:flex-row justify-between items-center w-full px-margin-desktop py-lg max-w-screen-2xl mx-auto gap-md">
<div class="flex flex-col items-center md:items-start gap-xs">
<span class="font-headline-md text-headline-md font-bold text-primary">letsgo.com</span>
<p class="font-caption text-caption text-on-surface-variant">© 2026 letsgo.com Luxury Travel. All rights reserved.</p>
</div>
<div class="flex gap-md flex-wrap justify-center">
<a class="text-on-surface-variant hover:text-primary transition-colors font-body-md text-body-md" href="/developer">Privacy Policy</a>
<a class="text-on-surface-variant hover:text-primary transition-colors font-body-md text-body-md" href="#">Terms of Service</a>
<a class="text-on-surface-variant hover:text-primary transition-colors font-body-md text-body-md" href="#">Travel Insurance</a>
<a class="text-on-surface-variant hover:text-primary transition-colors font-body-md text-body-md" href="#">Contact Us</a>
</div>
</div>
</footer>

<script>
        // Micro-interaction for inputs
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.classList.add('scale-[1.01]');
            });
            input.addEventListener('blur', () => {
                input.parentElement.classList.remove('scale-[1.01]');
            });
        });

        const cityData = {
            'delhi': {
                name: 'Delhi: The Soul of India',
                location: 'New Delhi, India',
                price: 38999,
                image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCPGom-CFfe7Zb1EgYU4HZMlTnfMTBGQeA058xRRPYJLbowNoTNykAfmoOEirioskp5JRNjA4x4Kv8qd4v6isj9P7_3o_LiDAvJL_X7Gq6zaWe4LztLK5PBEi22I2PVM0DN7y-DL87NNEo2647fM4VjtTIY19LGDAjDU3AxUBmUWbZsOxDa_Uq_UxhYbR5T9GvI9URXdyrxkZ-hX5c973YxJyAx9zmmGF-MmHaQtugq3DMhtUY6AGehFYfuTv5bKIQjmaXn4jUlYglB',
                duration: '5 Nights / 6 Days'
            },
            'mumbai': {
                name: 'Mumbai: The City of Dreams',
                location: 'Mumbai, Maharashtra',
                price: 42500,
                image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuB7-SYWZQICLVf89h0Okbwj1fveFMsXbeGhqM68wtVyUJmp5Id2bOMhPfQWtZOuTxZHC1AQ2WHtj8IfASf4Ovvh755mJbu4maYmFDUeYU0ypnVR1JAyJ2uFvXOZJfs9Ym3ClDg7-UA7EZdNIdLTCvNlD5COT_eMveul-6pXjVRv5wKzHeQ87HRY_sFcKAys9wguEOndDpGaE0k3flqMgTwS34WpCXYnbXeQRoYCwK3HTWsUImyl0l9MedfCqcKkVhuV8qsRd6ikRILY',
                duration: '5 Nights / 6 Days'
            },
            'jaipur': {
                name: 'Jaipur: The Pink City',
                location: 'Jaipur, Rajasthan',
                price: 34999,
                image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAKgZi8umtUr1W2_h_eAyKT-ubko490mPJtmzyRcMqL4KcuYn9W6Tv1bd8uKM6pr9iVKnbx6NRk3XgSYeoAx3DKCjYqvPrqDYUVrnUQtkrEJxR92Unz_58sipfU9kCfcxjMB2Nm7GeaMZyFjohqZOXk3eROelbc65nPC8wHt1R6bdlKOl74YvWrI9NBOrnvtoKjThU-F87ObZAyHvynsn4wtNKRqU__9VoO09xsG9JVnxxBN6jgNovhb4_gkYAX6SshwW2FD3f63aZm',
                duration: '4 Nights / 5 Days'
            },
            'manali': {
                name: 'Manali: Valley of the Gods',
                location: 'Manali, Himachal Pradesh',
                price: 28500,
                image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBYFHerqu1BiG2atpxHIY9c7P9Lk4e6FmV8K1icLVCWutA68pr3ogqs0v2INXeCIg_fquZYYQVV7D-PKW7DolkQyzzH-I5bB0GaHVW61RzAba4Xm4e86wHp4ff2C3IJ1VRNrwkj9RbDT5yK0YFKWYSvffE_k44MiCzmaIi-ks5Jwz1bQoHbaVvUqW7kPVowVKnVtS5I5xI8klBW7NW2QegbrD9mEq2AA8Dk0Sc0nuC2texa8HRIB4lUduWQCp-rOAVf77HRoUZhnpu7',
                duration: '4 Nights / 5 Days'
            },
            'varanasi': {
                name: 'Varanasi: Spiritual Capital',
                location: 'Varanasi, Uttar Pradesh',
                price: 24999,
                image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDJGTptwrkOYL24Z8hh9nJoeRfCh9JpnQyHGwDjZug8lB9bPJGkXbWYZjvCY6WZaUXXBwEhpe3EcjktWhqDjjNrsbltJN_-GqvPzKkf3pfoLgef7ajdOyhOXfbwxw6Cr--7CwzHUKbsgMqUEA4nmHXaiNb3R4tYIo_QoyouNXrZRWGQZ81S4eUgvG_C4vsqAywB7XY8yKKFzXvkDyfDkUOXU8UK75i8NDi4YUHa-F-fwb6H6FiJDp4NEH7AgwKMBSuNTBlVHNuSAEX0',
                duration: '3 Nights / 4 Days'
            },
            'goa': {
                name: 'Goa: The Sunshine State',
                location: 'Palolem, Goa',
                price: 29999,
                image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDAb4AkDlCquLNyRN7ls1IEfOk-UeHKll3P9k_UccwzG018Zd0-myWhdMi6hzIJwIEP8rWy88jdqAMh9XIIcrtdXB28XVaPF6IAOyzOZSOVSTcHf41MkXUx7zU-y1M9L_duvitfJwtzabScxlqrB4NhiYhDoZA6PmUZkid0274sDdljwyOU5Z26WE5PDymNhPgI4bWcwJk6JITm3PzlZ3MPYhdXRkov3aQcaFbtURItxocPU9mB1JwRg2EVv3Zd5Woy7Bze6VhPyzwC',
                duration: '4 Nights / 5 Days'
            },
            'kerala': {
                name: "Kerala: God's Own Country",
                location: 'Alleppey, Kerala',
                price: 45999,
                image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAFv4iwtQJBBMmap9lIQjnP3OWODvnpRjPNsuLYdKllvpDzyIqjhdk-ujbCdZv1soxick27RIzKa98HALSj976u7rqa1UyBtK1Mg8G05WZqmYAENk3h_XltvtpuREneTo6qwdKB4X9Pc8H42YbzN9Eq90BUh7Zml6VFayToswtYQRyMjO5OSRBd3RQvMW6DbbM-KigMzLXrVg2AH7mYZdYtmQ9FcAOcIJ_LxbGQsMBwdM6IELZZD_8cCvDaHi5tWP0xrZnUnLuHaGyu',
                duration: '6 Nights / 7 Days'
            },
            'udaipur': {
                name: 'Royal Rajasthan Escape',
                location: 'Udaipur, Jodhpur & Jaisalmer',
                price: 45999,
                image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDrCpGq17x_zsO8KHDbgF4SPXqcIwb-HKjg69i4GYsBzeJnrQd7OOYWRZUE6-ZmNdLSmGCc0xt9m0faDDuj46T5zH2mljVhhTFPCy51qERsZwi_CHp1s-EH9gRH45QhZ_W_VSlvAs1eYt_JjnPDM0X4yChm3DC0GSPcyb-zi7z1HGtFdqDLZ-X5lkq4RefdXtPN991y886hOhS5IOXgD_2TbuCHG94B2FndmsOKEnjjrzINkICuvwbAQa0N75gnct7AfGul6xQofbIH',
                duration: '7 Nights / 8 Days'
            },
            'leh-ladakh': {
                name: 'Ladakh: Roof of the World',
                location: 'Leh, Nubra Valley & Pangong',
                price: 39800,
                image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBelWz9NINF_skcyN0NeN65Ctj1RCMDgoff6ErCuAUbK8X4FW8OfXUFT3CvR695WfmWDnrfVIJeZRvWEPzAPC_tN8ovwWBIJH_AdrLrV5CCMLbmzPa9WSmgc93g00T3VUx9fGbB29yMhaBmAi5mzp6JiYsAZMInlts1wahmp-Qu47XVbB-7waPOcKdGudFdw0tbOPqSj36-LD6F3mjSKtzb6RZ87JS8_5t1baZFzVMvXOexpRDvp6PaUMlBVirF44SkapckDpowF76a',
                duration: '6 Nights / 7 Days'
            }
        };

        document.addEventListener('DOMContentLoaded', () => {
            const params = new URLSearchParams(window.location.search);
            const destination = params.get('destination') || 'kerala';
            const hotel = params.get('hotel');
            const priceParam = params.get('price');
            const checkIn = params.get('check_in');
            const checkOut = params.get('check_out');
            const guests = params.get('guests');

            const keyLower = destination.trim().toLowerCase();
            let data = cityData[keyLower];
            if (!data) {
                // Try partial match: check if destination contains any key or vice versa
                const matchedKey = Object.keys(cityData).find(k =>
                    keyLower.includes(k) || k.includes(keyLower)
                );
                data = matchedKey ? cityData[matchedKey] : cityData['kerala'];
            }

            // Update Image
            const imgEl = document.getElementById('checkout-image');
            if (imgEl) {
                imgEl.src = data.image;
            }

            // Update Package/Hotel Title
            const titleEl = document.getElementById('checkout-package-name');
            if (titleEl) {
                if (hotel) {
                    titleEl.textContent = hotel;
                } else {
                    titleEl.textContent = data.name;
                }
            }

            // Update Location
            const locEl = document.getElementById('checkout-location');
            if (locEl) {
                locEl.innerHTML = `<span class="material-symbols-outlined text-base">location_on</span> ${hotel ? data.name : data.location}`;
            }

            // Update Guests
            const guestsEl = document.getElementById('checkout-guests');
            if (guestsEl) {
                if (guests) {
                    guestsEl.textContent = `${guests} Adult${guests !== '1' ? 's' : ''}`;
                }
            }

            // Update Dates & Duration
            let nights = 0;
            if (checkIn && checkOut) {
                const d1 = new Date(checkIn);
                const d2 = new Date(checkOut);
                const diffTime = Math.abs(d2 - d1);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                nights = diffDays;
                
                const options = { month: 'short', day: 'numeric', year: 'numeric' };
                const datesText = `${d1.toLocaleDateString('en-US', options)} - ${d2.toLocaleDateString('en-US', options)}`;
                
                const datesEl = document.getElementById('checkout-dates');
                if (datesEl) {
                    datesEl.textContent = datesText;
                }
                
                const durationEl = document.getElementById('checkout-duration');
                if (durationEl) {
                    durationEl.textContent = `${nights} Night${nights > 1 ? 's' : ''} / ${nights + 1} Day${nights + 1 > 1 ? 's' : ''}`;
                }
            }

            // Update Price calculations
            let basePrice = data.price;
            if (priceParam) {
                const cleanedPrice = parseInt(priceParam.replace(/[^0-9]/g, ''), 10);
                if (!isNaN(cleanedPrice)) {
                    basePrice = cleanedPrice;
                }
            }
            
            if (hotel && nights > 0) {
                basePrice = basePrice * nights;
            }
            
            const tax = Math.round(basePrice * 0.09); // 9% taxes
            const total = basePrice + tax;
            let currentDiscount = 0;

            const priceEl = document.getElementById('checkout-package-price');
            const taxEl = document.getElementById('checkout-tax-price');
            const totalEl = document.getElementById('checkout-total-price');

            function updatePriceDisplay() {
                if (priceEl) priceEl.textContent = `₹${basePrice.toLocaleString('en-IN')}`;
                if (taxEl) taxEl.textContent = `₹${tax.toLocaleString('en-IN')}`;
                
                let displayTotal = total - currentDiscount;
                if (totalEl) totalEl.innerHTML = `₹${displayTotal.toLocaleString('en-IN')} <span class="text-body-md text-secondary font-normal ml-xs">${currentDiscount > 0 ? '(-20%)' : ''}</span>`;
                
                document.getElementById('hidden-price').value = displayTotal;
            }

            updatePriceDisplay();

            // Promo Code Logic
            const promoInput = document.getElementById('promo-input');
            const promoApply = document.getElementById('promo-apply');
            const promoMessage = document.getElementById('promo-message');

            if (promoApply && promoInput) {
                promoApply.addEventListener('click', (e) => {
                    e.preventDefault();
                    const code = promoInput.value.trim().toUpperCase();
                    if (code === 'LETSGO20') {
                        currentDiscount = Math.round(total * 0.20);
                        promoMessage.textContent = '20% Discount applied successfully!';
                        promoMessage.className = 'text-caption mt-xs font-label-md text-[#16a34a]'; // green color
                        updatePriceDisplay();
                    } else {
                        currentDiscount = 0;
                        promoMessage.textContent = 'Invalid promo code.';
                        promoMessage.className = 'text-caption mt-xs font-label-md text-error';
                        updatePriceDisplay();
                    }
                });
            }

            // Populate hidden inputs for backend submission
            document.getElementById('hidden-destination').value = destination;
            document.getElementById('hidden-hotel').value = hotel || '';
            document.getElementById('hidden-check-in').value = checkIn || '';
            document.getElementById('hidden-check-out').value = checkOut || '';
            document.getElementById('hidden-guests').value = guests || '1';

        });
</script>
</body></html>