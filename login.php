<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Lab System Login Page</title>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@100..900&amp;display=swap" rel="stylesheet"/>
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Theme Configuration -->
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#137fec",
                        "primary-hover": "#0f65bd",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                    },
                    fontFamily: {
                        "display": ["Lexend", "sans-serif"],
                        "body": ["Noto Sans", "sans-serif"],
                    },
                    borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                },
            },
        }
    </script>
</head>
<body class="font-display antialiased text-slate-900 dark:text-slate-100 bg-background-light dark:bg-background-dark">
<div class="flex min-h-screen w-full flex-row">
<!-- Left Side: Hero Image -->
<div class="hidden lg:flex lg:w-1/2 relative bg-primary/5 overflow-hidden">
<div class="absolute inset-0 bg-cover bg-center" data-alt="Modern computer laboratory with rows of monitors and students studying" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBEw1LGlbTxO78yyl41dHrcoSz_zno-kPsOlqxMX2p3qrFOV1Ye15lThgj6UsE4ua6x943pew6j377hMyW6nOAB9aPzK-xEQnlw_3Zkq4B3k2xl-3LSoTpr4MfH1uKWevsciTqWO23WH71flnNGiAv9Vg1EoDh_yF_MqygVApDVRZE9z_pADJUWSDX3iRZyub_VtQZwcF-z9NKS0xWLK0YwNwe-2hMaOhuzYZabB0rzt62GzkcVPH6c4FUSKwE-eOkSIZpHOr-x9ls');"></div>
<!-- Overlay Gradient -->
<div class="absolute inset-0 bg-gradient-to-t from-primary/90 to-primary/40 mix-blend-multiply"></div>
<div class="relative z-10 flex flex-col justify-between p-12 w-full h-full text-white">
<div class="flex items-center gap-3">
<div class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/20 backdrop-blur-sm">
<span class="material-symbols-outlined text-2xl">science</span>
</div>
<h2 class="text-xl font-bold tracking-wide">LabManager</h2>
</div>
<div class="max-w-md space-y-4">
<h1 class="text-4xl font-bold leading-tight md:text-5xl">
                        Manage your lab activities efficiently.
                    </h1>
<p class="text-lg text-white/90 font-light">
                        Seamlessly track sit-in sessions, manage inventory, and monitor student activity with our secure platform.
                    </p>
</div>
<div class="flex gap-4 text-sm text-white/60">
<span>© 2024 University Lab Systems</span>
<span>•</span>
<a class="hover:text-white transition-colors" href="#">Privacy Policy</a>
<span>•</span>
<a class="hover:text-white transition-colors" href="#">Terms of Service</a>
</div>
</div>
</div>
<!-- Right Side: Login Form -->
<div class="flex w-full lg:w-1/2 items-center justify-center bg-white dark:bg-background-dark p-8 md:p-12 xl:p-24 relative">
<!-- Mobile Header Logo (visible only on small screens) -->
<div class="absolute top-8 left-8 flex items-center gap-3 lg:hidden">
<div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary/10 text-primary">
<span class="material-symbols-outlined text-2xl">science</span>
</div>
<h2 class="text-xl font-bold text-slate-900 dark:text-white">LabManager</h2>
</div>
<div class="w-full max-w-md space-y-8">
<!-- Header Section -->
<div class="space-y-2 text-center lg:text-left">
<p class="text-sm font-medium text-primary uppercase tracking-wider">Computer Lab Management System</p>
<h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">
                        Welcome Back
                    </h2>
<p class="text-slate-500 dark:text-slate-400">
                        Please enter your details to sign in to your dashboard.
                    </p>
</div>
<!-- Form Section -->
<form action="#" class="space-y-6" method="POST" onsubmit="event.preventDefault();">
<!-- ID Input -->
<div class="space-y-2">
<label class="block text-sm font-medium leading-6 text-slate-900 dark:text-slate-100" for="student-id">
                            Student / Staff ID
                        </label>
<div class="relative rounded-lg shadow-sm">
<div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
<span class="material-symbols-outlined text-slate-400 text-[20px]">badge</span>
</div>
<input class="block w-full rounded-lg border-0 py-3.5 pl-10 pr-4 text-slate-900 ring-1 ring-inset ring-slate-200 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-primary dark:bg-slate-800 dark:ring-slate-700 dark:text-white sm:text-sm sm:leading-6 transition-all" id="student-id" name="student-id" placeholder="e.g. 2023-10492" type="text"/>
</div>
</div>
<!-- Password Input -->
<div class="space-y-2">
<div class="flex items-center justify-between">
<label class="block text-sm font-medium leading-6 text-slate-900 dark:text-slate-100" for="password">
                                Password
                            </label>
<div class="text-sm">
<a class="font-medium text-primary hover:text-primary-hover transition-colors" href="#">
                                    Forgot password?
                                </a>
</div>
</div>
<div class="relative rounded-lg shadow-sm group">
<div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
<span class="material-symbols-outlined text-slate-400 text-[20px]">lock</span>
</div>
<input class="block w-full rounded-lg border-0 py-3.5 pl-10 pr-10 text-slate-900 ring-1 ring-inset ring-slate-200 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-primary dark:bg-slate-800 dark:ring-slate-700 dark:text-white sm:text-sm sm:leading-6 transition-all" id="password" name="password" placeholder="Enter your password" type="password"/>
<div class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</div>
</div>
</div>
<!-- Remember Me -->
<div class="flex items-center">
<input class="h-4 w-4 rounded border-slate-300 text-primary focus:ring-primary dark:border-slate-600 dark:bg-slate-700 dark:ring-offset-slate-800" id="remember-me" name="remember-me" type="checkbox"/>
<label class="ml-2 block text-sm text-slate-700 dark:text-slate-300" for="remember-me">
                            Remember me for 30 days
                        </label>
</div>
<!-- Submit Button -->
<div>
<button class="flex w-full justify-center rounded-lg bg-primary px-3 py-3.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-all duration-200 items-center gap-2" type="submit">
<span>Sign in</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
</form>
<!-- Footer Link -->
<p class="mt-10 text-center text-sm text-slate-500 dark:text-slate-400">
                    Don't have an account?
                    <a class="font-semibold leading-6 text-primary hover:text-primary-hover transition-colors ml-1" href="#">
                        Register now
                    </a>
</p>
<!-- Help Alert -->
<div class="mt-8 rounded-lg bg-slate-50 dark:bg-slate-800/50 p-4 border border-slate-100 dark:border-slate-700/50">
<div class="flex">
<div class="flex-shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-sm">info</span>
</div>
<div class="ml-3 flex-1 md:flex md:justify-between">
<p class="text-sm text-primary">Need technical assistance?</p>
<p class="mt-2 text-sm md:ml-6 md:mt-0">
<a class="whitespace-nowrap font-medium text-primary hover:text-primary-hover" href="#">
                                    Contact IT Support <span aria-hidden="true">→</span>
</a>
</p>
</div>
</div>
</div>
</div>
</div>
</div>
</body></html>