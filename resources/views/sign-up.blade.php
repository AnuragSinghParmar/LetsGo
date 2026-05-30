<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Sign Up | letsgo.com</title>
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
                },
            },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .form-input-focus:focus {
            border-color: #001e40;
            box-shadow: 0 0 0 2px rgba(0, 30, 64, 0.1);
            outline: none;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="bg-surface-bright text-on-surface font-body-md overflow-x-hidden">
<main class="min-h-screen flex flex-col md:flex-row">
<!-- Left Side: Registration Form -->
<section class="w-full md:w-1/2 flex flex-col items-center justify-center p-margin-mobile md:p-margin-desktop bg-surface-container-lowest">
<div class="max-w-md w-full">
<!-- Brand Anchor -->
<header class="mb-lg">
<div class="flex items-center gap-xs">
<span class="material-symbols-outlined text-primary text-4xl" data-icon="flight_takeoff">flight_takeoff</span>
<h1 class="font-display text-headline-lg font-bold text-primary">letsgo.com</h1>
</div>
</header>
        <div class="mb-md">
            <h2 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Create your account</h2>
            <p class="font-body-md text-on-surface-variant">Join our global community of travelers and start your next adventure today.</p>
        </div>

        @if($errors->any())
        <div class="mb-md p-sm bg-error-container text-on-error-container rounded-lg">
            <ul class="list-disc pl-md space-y-xs text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Registration Form -->
        <form action="/sign-up" class="space-y-base" method="POST">
            @csrf
            <!-- Full Name -->
            <div class="group">
                <label class="block font-label-md text-label-md text-on-surface-variant mb-xs" for="fullname">Full Name</label>
                <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-surface-bright font-body-md text-on-surface transition-all duration-200 form-input-focus" id="fullname" name="fullname" value="{{ old('fullname') }}" placeholder="John Doe" required="" type="text"/>
            </div>
            <!-- Username -->
            <div class="group">
                <label class="block font-label-md text-label-md text-on-surface-variant mb-xs" for="username">Username</label>
                <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-surface-bright font-body-md text-on-surface transition-all duration-200 form-input-focus" id="username" name="username" value="{{ old('username') }}" placeholder="johndoe123" required="" type="text"/>
            </div>
            <!-- Email -->
            <div class="group">
                <label class="block font-label-md text-label-md text-on-surface-variant mb-xs" for="email">Email Address</label>
                <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-surface-bright font-body-md text-on-surface transition-all duration-200 form-input-focus" id="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required="" type="email"/>
            </div>
            <!-- Password -->
            <div class="group">
                <label class="block font-label-md text-label-md text-on-surface-variant mb-xs" for="password">Password</label>
                <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-surface-bright font-body-md text-on-surface transition-all duration-200 form-input-focus" id="password" name="password" placeholder="••••••••" required="" type="password"/>
            </div>
            <!-- Terms & Conditions -->
            <div class="flex items-start gap-sm py-xs">
                <input class="mt-1 h-5 w-5 rounded border-outline-variant text-primary focus:ring-primary transition-all cursor-pointer" id="terms" name="terms" required="" type="checkbox"/>
                <label class="font-caption text-caption text-on-surface-variant leading-relaxed" for="terms">
                    I agree to the <a class="text-primary font-semibold hover:underline" href="#">Terms of Service</a> and <a class="text-primary font-semibold hover:underline" href="/developer">Privacy Policy</a>.
                </label>
            </div>
            <!-- Primary Action -->
            <button class="w-full bg-primary text-on-primary font-label-md text-label-md py-md rounded-lg shadow-sm hover:shadow-md active:scale-[0.98] transition-all duration-200" type="submit">
                Create Account
            </button>
        </form>

<!-- Link to Sign In -->
<p class="mt-xl text-center font-body-md text-on-surface-variant">
                    Already have an account? 
                    <a class="text-primary font-bold hover:underline" href="/sign-in">Sign In</a>
</p>
</div>
</section>
<!-- Right Side: Hero Content -->
<section class="hidden md:flex md:w-1/2 relative overflow-hidden bg-primary items-center justify-center">
<!-- Background Image -->
<div class="absolute inset-0 z-0">
<img alt="Meditation at sunset" class="w-full h-full object-cover opacity-80" data-alt="A serene wide-angle photograph of a person practicing peaceful meditation on a wooden dock overlooking a crystalline turquoise lake at sunset. The lighting is warm and golden, casting long shadows and highlighting the deep blue of the distant mountains. The overall aesthetic is minimalist, clean, and aspirational, aligning with a premium travel platform's brand identity. The color palette features rich indigos, vibrant oranges, and soft creamy whites." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBMUprcCUAdoCTvMSaW_ivvTOP2W6Vdv2SRQ5oIESkzaEFWs7ATwleIG_Ov5n2f47OJplTb7ifeNJ2OWoxG-bqOA8BfOmxig4se-ne2KM_GkQvGoTNyqHrg6_hjsR_mdi686LDB0kl4HUBEg_PibEZOi072YAmQ7n_U4eIVCuJ7Rfn1_nddSiPWxOvkfc4SA3gUvc4A4giP4dp3ZSjRpONACnDLpVjk0X5wETgOQtlzCx_WflkQEXlCZ2aGqNti8RsIPkwakNx04-UJ"/>
<!-- Scrim for legibility -->
<div class="absolute inset-0 bg-gradient-to-tr from-primary/80 via-transparent to-transparent"></div>
</div>
<!-- Content Overlay -->
<div class="relative z-10 p-xl max-w-lg text-on-primary">
<div class="glass-card p-lg rounded-xl border border-white/20 shadow-xl">
<span class="material-symbols-outlined text-secondary-container text-4xl mb-md" data-icon="auto_awesome" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
<h3 class="font-headline-lg text-headline-lg mb-md text-primary">The world is waiting for you.</h3>
<p class="font-body-lg text-on-surface-variant mb-lg leading-relaxed">
                        Access exclusive member pricing, personalized travel itineraries, and 24/7 concierge support across 150+ countries.
                    </p>
<div class="flex items-center gap-sm">
<div class="flex -space-x-sm">
<img alt="Avatar" class="w-10 h-10 rounded-full border-2 border-white object-cover" data-alt="Close up portrait of a smiling traveler with warm lighting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCNF3J4r3-vxbR1tcva09MqmVoVG0bpCqCf4V9t9zbYXUx1o5EwdnSqgsa3TrvUPSxzzoq1HsQXhoR_oIu-7gAtx6Chsp_t57zeRT9h_gSWJ2Gkt3JQSg6QJTdO_Epsz8bFOt3ybAQ_Zo-LLuG-1-6IyMLNzkMgW91A1mYk86K7M9-LVRCWLSMq--mAUmDhy_AMnQaIcl34VfWCJEQkeJGvdQH6MyPQTo0zsf42lp8hhKopKp08n1sWqTR7RTYtNwWGfZMUOIjGQGhe"/>
<img alt="Avatar" class="w-10 h-10 rounded-full border-2 border-white object-cover" data-alt="Portrait of a young man wearing sunglasses in a tropical setting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAHqDbE8mk8LaS74I87uQSazpbtWN8yzz2OS8DcjFV1pXr5iZCd1AG9b_m0g-xWp2lpN663Dnw7dtgoSGJ4wuUoSVoav-chm2wKUm92ryCHqoqZXYUtdTjRouoeXRqK2Yx2fDE-rK7Y7M-oOXK61KgYz_D_7DgnCQ2liZWVXCJpzh8kwqfMNUqKR8HD92d__IUaroZzIFThiwjJlSVMRiO4vc4ZcOkCEpmEAwJgRsJm0apblKrX2Wpe8wig5igGDlzSOQ-I1Txb83gL"/>
<img alt="Avatar" class="w-10 h-10 rounded-full border-2 border-white object-cover" data-alt="Portrait of a woman smiling in a bright sunny city street." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBPUHSEZ9_6wYOT3-cILKFSdJddub9dDKryGxn27tiW6-7DA4QaYspgk3QbTdjxyTcD8uu9_LDihmMtnbJ7uINQ6ib1pVbS0fPVXftbgpqxWj7CbbuY-LFqSQt5XJIE2SfhRw2hqgPT04_zX4OtGxHCvgeFy5PYLYIjErlZqk-TX6xR3nm-TPGFPF-5335MfRZULi2zjEHMroLyTiISAsoqzyS8grPB1nS_eimRRJn6A55p-bl2VuGyyl1c-NCPpWGyYtW0AgYQzxyA"/>
</div>
<p class="font-caption text-caption text-on-surface-variant">Join 2M+ travelers worldwide</p>
</div>
</div>
<!-- Floating Atmospheric Element -->
<div class="absolute -bottom-xl -right-base opacity-20 pointer-events-none">
<span class="material-symbols-outlined text-[200px]" data-icon="language">language</span>
</div>
</div>
</section>
</main>
<!-- Footer-like task suppression: Hide standard footer as per UX requirements for task-focused screens -->
<script>
        // Micro-interactions for form inputs
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.querySelector('label')?.classList.add('text-primary');
            });
            input.addEventListener('blur', () => {
                input.parentElement.querySelector('label')?.classList.remove('text-primary');
            });
        });

        // Simple button active state visual feedback
        const submitBtn = document.querySelector('button[type="submit"]');
        submitBtn.addEventListener('click', (e) => {
            if (document.querySelector('form').checkValidity()) {
                submitBtn.innerHTML = '<span class="material-symbols-outlined animate-spin" data-icon="progress_activity">progress_activity</span>';
            }
        });
    </script>
</body></html>