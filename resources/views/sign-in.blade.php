<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Sign In | letsgo.com</title>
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
                        "surface-bright": "#fcf9f8",
                        "primary": "#001e40",
                        "on-primary": "#ffffff",
                        "on-primary-fixed": "#001b3c",
                        "inverse-on-surface": "#f3f0ef",
                        "secondary-fixed": "#ffdcc2",
                        "on-tertiary": "#ffffff",
                        "tertiary-fixed-dim": "#ffb690",
                        "surface": "#fcf9f8",
                        "surface-container-high": "#eae7e7",
                        "inverse-primary": "#a7c8ff",
                        "surface-variant": "#e5e2e1",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-container": "#799dd6",
                        "surface-tint": "#3a5f94",
                        "primary-fixed": "#d5e3ff",
                        "secondary-container": "#fe9832",
                        "on-secondary-container": "#683700",
                        "on-tertiary-fixed-variant": "#723610",
                        "surface-dim": "#dcd9d9",
                        "on-secondary-fixed": "#2e1500",
                        "tertiary-container": "#592300",
                        "background": "#fcf9f8",
                        "secondary-fixed-dim": "#ffb77a",
                        "secondary": "#8f4e00",
                        "on-secondary-fixed-variant": "#6d3a00",
                        "error": "#ba1a1a",
                        "on-surface": "#1c1b1b",
                        "outline": "#737780",
                        "on-primary-fixed-variant": "#1f477b",
                        "primary-fixed-dim": "#a7c8ff",
                        "on-surface-variant": "#43474f",
                        "surface-container-highest": "#e5e2e1",
                        "tertiary-fixed": "#ffdbca",
                        "on-error-container": "#93000a",
                        "on-tertiary-fixed": "#341100",
                        "on-background": "#1c1b1b",
                        "inverse-surface": "#313030",
                        "on-secondary": "#ffffff",
                        "outline-variant": "#c3c6d1",
                        "tertiary": "#381300",
                        "primary-container": "#003366",
                        "on-error": "#ffffff",
                        "error-container": "#ffdad6",
                        "surface-container-low": "#f6f3f2",
                        "surface-container": "#f0eded"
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
                        "margin-desktop": "64px",
                        "gutter": "24px",
                        "xl": "80px",
                        "margin-mobile": "16px",
                        "sm": "12px",
                        "lg": "48px",
                        "xs": "4px"
                    },
                    "fontFamily": {
                        "label-md": ["Inter"],
                        "headline-md": ["Montserrat"],
                        "headline-lg-mobile": ["Montserrat"],
                        "display": ["Montserrat"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-lg": ["Montserrat"],
                        "caption": ["Inter"]
                    },
                    "fontSize": {
                        "label-md": ["14px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                        "headline-lg-mobile": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "display": ["48px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "headline-lg": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}]
                    }
                }
            }
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .scrim-gradient {
            background: linear-gradient(to bottom, rgba(0,30,64,0) 0%, rgba(0,30,64,0.4) 100%);
        }
        .custom-shadow {
            box-shadow: 0px 4px 20px rgba(0,0,0,0.05);
        }
        .focus-ring:focus {
            outline: none;
            border-color: #001e40;
            box-shadow: 0 0 0 2px rgba(0,30,64,0.1);
        }
    </style>
</head>
<body class="bg-surface text-on-surface selection:bg-primary-fixed selection:text-on-primary-fixed overflow-hidden h-screen">
<main class="flex h-full w-full">
<!-- Brand Logo Positioned Absolutely -->
<div class="absolute top-8 left-8 z-50 md:left-margin-desktop">
<a class="font-display text-headline-md font-bold text-primary" href="#">letsgo.com</a>
</div>
<!-- Left Side: Visual/Hero -->
<section class="hidden md:flex md:w-1/2 h-full relative overflow-hidden">
<img alt="Taj Mahal at sunrise" class="absolute inset-0 w-full h-full object-cover" data-alt="A breathtaking view of the Taj Mahal in Agra during the soft morning sunrise. The sky is a gradient of warm Indian saffron and soft pink hues, casting a serene glow over the marble structure. High-saturation photography highlights the architectural details and the reflecting pools. The mood is minimalist, premium, and deeply atmospheric, evoking a sense of luxury travel and peaceful discovery." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDwLf1X1EhrxH5G3HJJNcNEwIP7gtAIg-2ZmvQFetv8lj0HWDyTeWDIsCpu6CMS2ooDTmHtVnoL0zh0g1WTgTLRlqTQpHKy5cw_fTxXtino8nVcFN3BK2PEGtkr5JsnT0KIW6SfgsJLP97mVX8XtS2LpIGJUK5VL-f1ckjrKpDmgDMzyKfCGBHEJJotSU2QBDLSr2NpEL73qCFBRhCpFLhAPbbDY6PMwJAxGXCqZktG0Iqqpcwo7lr7BGseAnzD6xlgBsaHXVwWRoNR"/>
<div class="absolute inset-0 scrim-gradient"></div>
<div class="absolute bottom-12 left-12 right-12 z-10 text-white">
<h1 class="font-display text-display mb-xs">Explore the soul of India.</h1>
<p class="font-body-lg text-body-lg opacity-90 max-w-md">Your gateway to the world's most breathtaking stays and unforgettable experiences starts here.</p>
</div>
</section>
<!-- Right Side: Authentication Form -->
<section class="w-full md:w-1/2 flex items-center justify-center bg-surface px-6 py-12">
<div class="w-full max-w-md space-y-xl">
<!-- Header -->
        <header class="text-center md:text-left">
            <h2 class="font-headline-lg text-headline-lg text-primary mb-2">Welcome Back</h2>
            <p class="font-body-md text-body-md text-on-surface-variant">Please enter your details to sign in.</p>
        </header>

        @if($errors->any())
        <div class="p-sm bg-error-container text-on-error-container rounded-lg">
            <ul class="list-disc pl-md space-y-xs text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Sign In Form -->
        <form action="/sign-in" method="POST" class="space-y-md">
            @csrf
            <div class="space-y-sm">
                <label class="font-label-md text-label-md text-on-surface-variant block" for="email">Email Address</label>
                <input class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface-container-lowest font-body-md text-body-md transition-all focus-ring" id="email" name="email" value="{{ old('email') }}" placeholder="name@company.com" required="" type="email"/>
            </div>
            <div class="space-y-sm">
                <div class="flex justify-between items-center">
                    <label class="font-label-md text-label-md text-on-surface-variant block" for="password">Password</label>
                    <a class="font-label-md text-label-md text-primary hover:underline" href="#">Forgot Password?</a>
                </div>
                <input class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface-container-lowest font-body-md text-body-md transition-all focus-ring" id="password" name="password" placeholder="••••••••" required="" type="password"/>
            </div>
            <div class="flex items-center space-x-2">
                <input class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary" id="remember" name="remember" type="checkbox"/>
                <label class="font-body-md text-body-md text-on-surface-variant" for="remember">Remember Me</label>
            </div>
            <div class="flex items-center">
                <button class="flex-1 py-4 bg-primary text-on-primary font-headline-md text-headline-md rounded-lg shadow-sm hover:bg-primary-container hover:scale-[0.98] transition-all duration-200 active:scale-[0.95]" type="submit">
                    Sign In
                </button>
                <button type="button" class="bg-primary text-on-primary px-md py-sm rounded-lg font-label-md text-label-md scale-95 active:scale-90 transition-transform ml-2 h-14" onclick="window.location.href='/sign-up'">Sign Up</button>
            </div>
        </form>

<!-- Footer Link -->
<footer class="text-center">
<p class="font-body-md text-body-md text-on-surface-variant">
                        Don't have an account? 
                        <a class="text-primary font-bold hover:underline" href="/sign-up">Join for free</a>
</p>
</footer>
</div>
</section>
</main>
<!-- Micro-interaction Script -->
<script>
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('mousedown', () => {
                button.classList.add('scale-95');
            });
            button.addEventListener('mouseup', () => {
                button.classList.remove('scale-95');
            });
            button.addEventListener('mouseleave', () => {
                button.classList.remove('scale-95');
            });
        });

        // Floating label effect simulation or focus highlight logic could go here
    </script>
</body></html>