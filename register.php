<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Student Registration - Computer Laboratory System</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#137fec",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                    },
                    fontFamily: {
                        "display": ["Lexend", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
<style>
        /* Custom scrollbar for better aesthetics */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 20px;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 antialiased min-h-screen flex flex-col">
<!-- Top Navigation -->
<header class="flex items-center justify-between whitespace-nowrap border-b border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-6 py-4 lg:px-10 sticky top-0 z-50">
<div class="flex items-center gap-4">
<div class="size-8 text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-3xl">domain</span>
</div>
<h2 class="text-slate-900 dark:text-white text-lg font-bold leading-tight tracking-[-0.015em]">Computer Laboratory System</h2>
</div>
<a class="hidden sm:flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-6 bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-white hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors text-sm font-bold leading-normal tracking-[0.015em]" href="#">
<span class="truncate">Login</span>
</a>
</header>
<!-- Main Content -->
<main class="flex-grow flex items-center justify-center p-4 sm:p-8">
<div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
<!-- Left Side: Hero/Context -->
<div class="hidden lg:flex flex-col gap-6 pr-8">
<div class="space-y-4">
<h1 class="text-4xl xl:text-5xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                        Join the <span class="text-primary">Laboratory</span> Network
                    </h1>
<p class="text-lg text-slate-600 dark:text-slate-400 max-w-md leading-relaxed">
                        Create your student account to book sit-in sessions, track your laboratory hours, and access computer resources seamlessly.
                    </p>
</div>
<div class="relative w-full aspect-[4/3] rounded-2xl overflow-hidden shadow-2xl mt-4 group">
<div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent z-10"></div>
<img alt="Students working on computers in a modern laboratory environment" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="Students working on computers in a modern laboratory environment" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC_pYT2e520SEJVePjiG4UTbSigPv78xCyVY-xYooA-dwGFChTq1tRO5zl_YHyUm-tKl__4qVgGFUZRV-9MYrJBGDktwW3wM2mArajyEn3SmpNBfIukHUFUR3dvKtqTMLVbhURjpA7nH83gcb0uEh-UJPefzXmXtdjmTyOPHLH4nhkIU-mBUMQM_xzcEo57E7e1U6sEWzRFDtrMtdMad-PVV6DFGK0molOGOTm6I-retxdv1T1gMl5wAz7PRpSXdgQQR9VEr7FusWs"/>
<div class="absolute bottom-6 left-6 z-20 text-white">
<div class="flex items-center gap-2 mb-2">
<span class="material-symbols-outlined text-primary">verified_user</span>
<span class="font-bold text-sm uppercase tracking-wider">Secure Access</span>
</div>
<p class="text-sm opacity-90">Manage your academic digital footprint efficiently.</p>
</div>
</div>
<div class="flex gap-8 pt-4">
<div class="flex flex-col gap-1">
<span class="text-2xl font-bold text-slate-900 dark:text-white">2k+</span>
<span class="text-sm text-slate-500 dark:text-slate-400">Active Students</span>
</div>
<div class="flex flex-col gap-1">
<span class="text-2xl font-bold text-slate-900 dark:text-white">50+</span>
<span class="text-sm text-slate-500 dark:text-slate-400">Lab Stations</span>
</div>
<div class="flex flex-col gap-1">
<span class="text-2xl font-bold text-slate-900 dark:text-white">24/7</span>
<span class="text-sm text-slate-500 dark:text-slate-400">System Uptime</span>
</div>
</div>
</div>
<!-- Right Side: Registration Form -->
<div class="w-full max-w-md mx-auto lg:ml-auto bg-white dark:bg-slate-900 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] dark:shadow-black/20 border border-slate-100 dark:border-slate-800 p-6 sm:p-8">
<div class="mb-8 text-center lg:text-left">
<h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">Student Registration</h2>
<p class="text-slate-500 dark:text-slate-400 text-sm">Fill in your details to create your account.</p>
</div>
<form class="space-y-5">
<!-- Name & ID Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
<div class="space-y-1.5">
<label class="block text-sm font-medium text-slate-700 dark:text-slate-300" for="fullname">Full Name</label>
<div class="relative">
<input class="block w-full rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:border-primary focus:ring-primary sm:text-sm pl-10 py-2.5 shadow-sm" id="fullname" placeholder="Juan dela Cruz" type="text"/>
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
<span class="material-symbols-outlined text-[20px]">person</span>
</div>
</div>
</div>
<div class="space-y-1.5">
<label class="block text-sm font-medium text-slate-700 dark:text-slate-300" for="student-id">Student ID</label>
<div class="relative">
<input class="block w-full rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:border-primary focus:ring-primary sm:text-sm pl-10 py-2.5 shadow-sm" id="student-id" placeholder="2023-XXXXX" type="text"/>
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
<span class="material-symbols-outlined text-[20px]">badge</span>
</div>
</div>
</div>
</div>
<!-- Course & Year Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
<div class="space-y-1.5">
<label class="block text-sm font-medium text-slate-700 dark:text-slate-300" for="course">Course</label>
<div class="relative">
<select class="block w-full rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:border-primary focus:ring-primary sm:text-sm pl-10 py-2.5 shadow-sm appearance-none" id="course">
<option disabled="" selected="" value="">Select Course</option>
<option value="BSCS">BS Computer Science</option>
<option value="BSIT">BS Information Tech</option>
<option value="BSIS">BS Info Systems</option>
<option value="ACT">Assoc. Comp Tech</option>
</select>
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
<span class="material-symbols-outlined text-[20px]">school</span>
</div>
<div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
<span class="material-symbols-outlined text-[20px]">arrow_drop_down</span>
</div>
</div>
</div>
<div class="space-y-1.5">
<label class="block text-sm font-medium text-slate-700 dark:text-slate-300" for="year-level">Year Level</label>
<div class="relative">
<select class="block w-full rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:border-primary focus:ring-primary sm:text-sm pl-10 py-2.5 shadow-sm appearance-none" id="year-level">
<option disabled="" selected="" value="">Select Year</option>
<option value="1">1st Year</option>
<option value="2">2nd Year</option>
<option value="3">3rd Year</option>
<option value="4">4th Year</option>
</select>
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
<span class="material-symbols-outlined text-[20px]">leaderboard</span>
</div>
<div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
<span class="material-symbols-outlined text-[20px]">arrow_drop_down</span>
</div>
</div>
</div>
</div>
<!-- Email -->
<div class="space-y-1.5">
<label class="block text-sm font-medium text-slate-700 dark:text-slate-300" for="email">Institutional Email</label>
<div class="relative">
<input class="block w-full rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:border-primary focus:ring-primary sm:text-sm pl-10 py-2.5 shadow-sm" id="email" placeholder="student@university.edu.ph" type="email"/>
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
<span class="material-symbols-outlined text-[20px]">mail</span>
</div>
</div>
</div>
<!-- Password -->
<div class="space-y-1.5">
<label class="block text-sm font-medium text-slate-700 dark:text-slate-300" for="password">Password</label>
<div class="relative">
<input class="block w-full rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:border-primary focus:ring-primary sm:text-sm pl-10 pr-10 py-2.5 shadow-sm" id="password" placeholder="••••••••" type="password"/>
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
<span class="material-symbols-outlined text-[20px]">lock</span>
</div>
<button class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200" type="button">
<span class="material-symbols-outlined text-[20px]">visibility_off</span>
</button>
</div>
<p class="text-xs text-slate-500 mt-1 pl-1">Must be at least 8 characters with numbers.</p>
</div>
<!-- Terms -->
<div class="flex items-start">
<div class="flex h-5 items-center">
<input class="h-4 w-4 rounded border-slate-300 text-primary focus:ring-primary dark:border-slate-600 dark:bg-slate-700" id="terms" name="terms" type="checkbox"/>
</div>
<div class="ml-3 text-sm">
<label class="font-medium text-slate-700 dark:text-slate-300" for="terms">I agree to the <a class="text-primary hover:underline" href="#">Lab Rules &amp; Regulations</a></label>
</div>
</div>
<!-- Submit Button -->
<button class="flex w-full justify-center items-center gap-2 rounded-lg bg-primary px-3 py-3 text-sm font-bold leading-6 text-white shadow-sm hover:bg-blue-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-all active:scale-[0.98]" type="button">
                        Create Account
                        <span class="material-symbols-outlined text-lg">arrow_forward</span>
</button>
<div class="mt-6 text-center">
<p class="text-sm text-slate-500 dark:text-slate-400">
                            Already have an account?
                            <a class="font-semibold text-primary hover:text-blue-600 transition-colors" href="#">Log in</a>
</p>
</div>
</form>
</div>
</div>
</main>
<!-- Footer simplified -->
<footer class="mt-auto py-6 border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500 dark:text-slate-400">
<p>© 2024 Computer Laboratory System. All rights reserved.</p>
<div class="flex gap-6">
<a class="hover:text-primary transition-colors" href="#">Privacy Policy</a>
<a class="hover:text-primary transition-colors" href="#">Terms of Service</a>
<a class="hover:text-primary transition-colors" href="#">Help Center</a>
</div>
</div>
</footer>
</body></html>