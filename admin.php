<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Lab Manager Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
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
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 font-display min-h-screen">
<div class="flex min-h-screen w-full flex-col lg:flex-row overflow-hidden">
<!-- Sidebar -->
<aside class="w-full lg:w-72 bg-white dark:bg-[#1a2632] border-b lg:border-b-0 lg:border-r border-slate-200 dark:border-slate-800 flex flex-col shrink-0 transition-all duration-300">
<div class="p-6 flex flex-col h-full justify-between">
<div class="flex flex-col gap-8">
<!-- User Profile -->
<div class="flex items-center gap-4">
<div class="h-12 w-12 rounded-full bg-slate-200 dark:bg-slate-700 bg-center bg-cover border-2 border-primary/20" data-alt="Profile picture of lab administrator" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBmxG2C8gGbuTiEyZOAdxShrl4HEqncYlGFzYzxW5wqTuJtxxY0Xn4ZF_Va_4Jh4skILg70fzbzAv1gQAG4e40yY91trhlhNjsRP7VdiXq3FZHTcxNq3Q9QBn4FZ9HmqyWLhlyDetuimIyCboKJpOgBOYfldP7m_lXc7U5kS7g-4BCoFlviXqQZK4V_zxC8Vdikx1iEsfpN3DQF0HDCI8Bt910MxVldGWG5GSjQ-uYMP4lVZQyDz6Ryt-jfyaLZbAZSKrltd6Kg__s");'>
</div>
<div class="flex flex-col">
<h1 class="text-base font-bold text-slate-900 dark:text-white leading-tight">Lab Manager</h1>
<p class="text-sm text-slate-500 dark:text-slate-400 font-medium">Administrator</p>
</div>
</div>
<!-- Navigation -->
<nav class="flex flex-col gap-2">
<a class="flex items-center gap-3 px-4 py-3 rounded-lg bg-primary/10 text-primary transition-colors" href="#">
<span class="material-symbols-outlined filled">dashboard</span>
<span class="text-sm font-semibold">Dashboard</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors group" href="#">
<span class="material-symbols-outlined group-hover:text-primary transition-colors">bar_chart</span>
<span class="text-sm font-medium">Reports</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors group" href="#">
<span class="material-symbols-outlined group-hover:text-primary transition-colors">desktop_windows</span>
<span class="text-sm font-medium">Lab Layout</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors group" href="#">
<span class="material-symbols-outlined group-hover:text-primary transition-colors">group</span>
<span class="text-sm font-medium">User Management</span>
</a>
</nav>
</div>
<div class="mt-auto pt-6 border-t border-slate-100 dark:border-slate-800">
<button class="flex items-center gap-3 px-4 py-3 w-full rounded-lg text-slate-600 dark:text-slate-300 hover:bg-red-50 dark:hover:bg-red-900/20 hover:text-red-600 dark:hover:text-red-400 transition-colors">
<span class="material-symbols-outlined">logout</span>
<span class="text-sm font-medium">Sign Out</span>
</button>
</div>
</div>
</aside>
<!-- Main Content -->
<main class="flex-1 flex flex-col h-screen overflow-hidden">
<!-- Header -->
<header class="bg-white dark:bg-[#1a2632] border-b border-slate-200 dark:border-slate-800 px-6 py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shrink-0">
<div class="flex items-center gap-3 text-slate-900 dark:text-white">
<div class="p-2 bg-primary/10 rounded-lg text-primary">
<span class="material-symbols-outlined">grid_view</span>
</div>
<h2 class="text-xl font-bold tracking-tight">Dashboard Overview</h2>
</div>
<div class="flex items-center gap-3 self-end sm:self-auto">
<p class="hidden md:block text-sm font-medium text-slate-500 dark:text-slate-400 mr-4">
                        Monday, Oct 24
                    </p>
<button class="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 dark:text-slate-400 transition-colors">
<span class="material-symbols-outlined">notifications</span>
<span class="absolute top-2 right-2 h-2.5 w-2.5 rounded-full bg-red-500 border-2 border-white dark:border-[#1a2632]"></span>
</button>
<button class="p-2 rounded-lg text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 dark:text-slate-400 transition-colors">
<span class="material-symbols-outlined">refresh</span>
</button>
<div class="w-px h-8 bg-slate-200 dark:bg-slate-700 mx-1"></div>
<div class="h-9 w-9 rounded-full bg-slate-200 dark:bg-slate-700 bg-center bg-cover ring-2 ring-white dark:ring-[#1a2632]" data-alt="Small profile avatar in header" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuByd8pe1ZuxKVV9zww9VVET2dBU8acPN-HFggkLU5E5r4vkHW6i_iqUrpkyZQRxiYpD7mz1IOPm-J1HqhN01wD-4l8Y39HJ9a4VTzrAruuPH2QFarBCBiJoqJaiU8jugKNRA-1pZ8192m3Qf8cfvTTMOkf4rRIOcxl6PfFmxuZXhNFwnoNOzN2nNnz-RitQIuOap3RXqlWVwgjVIrJJ3hNN5Lsbk6L_3zq6oXBOjSWoQ3IRamC5p6d5-qGA8GbiX1-PmmwWImIaIY8");'></div>
</div>
</header>
<!-- Scrollable Content Area -->
<div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-8">
<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
<!-- Card 1 -->
<div class="bg-white dark:bg-[#1a2632] rounded-xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-md transition-shadow">
<div class="flex items-start justify-between mb-4">
<div class="p-3 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400">
<span class="material-symbols-outlined">person_check</span>
</div>
<span class="text-xs font-bold px-2 py-1 rounded bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">+12%</span>
</div>
<p class="text-slate-500 dark:text-slate-400 text-sm font-medium mb-1">Total Active Sit-ins</p>
<h3 class="text-3xl font-bold text-slate-900 dark:text-white">12</h3>
</div>
<!-- Card 2 -->
<div class="bg-white dark:bg-[#1a2632] rounded-xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-md transition-shadow">
<div class="flex items-start justify-between mb-4">
<div class="p-3 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400">
<span class="material-symbols-outlined">computer</span>
</div>
<span class="text-xs font-bold px-2 py-1 rounded bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">Total 40</span>
</div>
<p class="text-slate-500 dark:text-slate-400 text-sm font-medium mb-1">Available PCs</p>
<h3 class="text-3xl font-bold text-slate-900 dark:text-white">28</h3>
</div>
<!-- Card 3 -->
<div class="bg-white dark:bg-[#1a2632] rounded-xl p-6 border border-orange-200 dark:border-orange-900/30 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
<div class="absolute right-0 top-0 h-full w-1 bg-orange-500"></div>
<div class="flex items-start justify-between mb-4">
<div class="p-3 rounded-lg bg-orange-50 dark:bg-orange-900/20 text-orange-600 dark:text-orange-400">
<span class="material-symbols-outlined">notification_important</span>
</div>
<span class="flex h-3 w-3 relative">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
<span class="relative inline-flex rounded-full h-3 w-3 bg-orange-500"></span>
</span>
</div>
<p class="text-slate-500 dark:text-slate-400 text-sm font-medium mb-1">Pending Requests</p>
<h3 class="text-3xl font-bold text-slate-900 dark:text-white">3</h3>
</div>
<!-- Card 4 -->
<div class="bg-white dark:bg-[#1a2632] rounded-xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-md transition-shadow">
<div class="flex items-start justify-between mb-4">
<div class="p-3 rounded-lg bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400">
<span class="material-symbols-outlined">groups</span>
</div>
</div>
<p class="text-slate-500 dark:text-slate-400 text-sm font-medium mb-1">Today's Attendance</p>
<h3 class="text-3xl font-bold text-slate-900 dark:text-white">45</h3>
</div>
</div>
<!-- Main Section: Table & Controls -->
<div class="flex flex-col gap-4">
<!-- Search & Filter Controls -->
<div class="flex flex-col md:flex-row gap-4 items-center justify-between bg-white dark:bg-[#1a2632] p-4 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
<div class="relative w-full md:max-w-md">
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
<span class="material-symbols-outlined text-slate-400">search</span>
</div>
<input class="block w-full pl-10 pr-4 py-2.5 text-sm rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all" placeholder="Search student name, ID or PC number..." type="text"/>
</div>
<div class="flex gap-3 w-full md:w-auto">
<button class="flex items-center gap-2 px-4 py-2.5 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 bg-white dark:bg-[#1a2632] hover:bg-slate-50 dark:hover:bg-slate-800 text-sm font-medium transition-colors">
<span class="material-symbols-outlined text-[20px]">tune</span>
<span>Filter Status</span>
</button>
<button class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-white hover:bg-blue-600 text-sm font-medium transition-colors shadow-sm shadow-blue-200 dark:shadow-none">
<span class="material-symbols-outlined text-[20px]">add</span>
<span>New Session</span>
</button>
</div>
</div>
<!-- Data Table -->
<div class="bg-white dark:bg-[#1a2632] border border-slate-200 dark:border-slate-800 rounded-xl shadow-sm overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50">
<th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Student Name / ID</th>
<th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">PC Number</th>
<th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Purpose</th>
<th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Start Time</th>
<th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Duration</th>
<th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Status</th>
<th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 text-right">Action</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-100 dark:divide-slate-800">
<!-- Row 1 -->
<tr class="group hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
<td class="px-6 py-4 whitespace-nowrap">
<div class="flex items-center gap-3">
<div class="h-9 w-9 rounded-full bg-slate-200 dark:bg-slate-700 bg-center bg-cover" data-alt="Avatar of John Doe" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCscCISwgcGItRQ1dMtFBocEZKsQKU6i5G5sY_du9x0_jeLfiXAeW3ozaudsBkPgSCUs-lyRTQr9ddzJ0NSV5WlIgid29IE3Fd5z1ILplYYCdfeRAFxCccJr3uDkJPxPsRs5SSRs0HPfkiv9v0Qnml48-ysulv_iR0grYcPH9vPhDJ2G55wBnB-59-sl9UMgwRh7REDDCncAdfF8Cdyfy3gZKlEP62utqXBmDeTUkNHzONv_n8nBESjLoEGPYKTJMCZxEsyNdkU_Ec");'></div>
<div class="flex flex-col">
<span class="text-sm font-semibold text-slate-900 dark:text-white">John Doe</span>
<span class="text-xs text-slate-500 dark:text-slate-400">2021-0054</span>
</div>
</div>
</td>
<td class="px-6 py-4 whitespace-nowrap">
<span class="px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold border border-slate-200 dark:border-slate-700">PC-05</span>
</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">C++ Programming</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">10:05 AM</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">45m</td>
<td class="px-6 py-4 whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400">
<span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Active
                                            </span>
</td>
<td class="px-6 py-4 whitespace-nowrap text-right">
<button class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 dark:text-red-400 dark:bg-red-900/20 dark:hover:bg-red-900/40 rounded-lg transition-colors border border-transparent hover:border-red-200 dark:hover:border-red-800">
                                                End Session
                                            </button>
</td>
</tr>
<!-- Row 2 -->
<tr class="group hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
<td class="px-6 py-4 whitespace-nowrap">
<div class="flex items-center gap-3">
<div class="h-9 w-9 rounded-full bg-slate-200 dark:bg-slate-700 bg-center bg-cover" data-alt="Avatar of Jane Smith" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAg6CfXAdrV3h2RSu-kf_-s8fAEgROAsakLpFrRWkFvb9oSJiS8u3AoiS_vJ_rFGSeALvSnE6A2gtQPMx8T0huB2mpJwZ-Xl-W7TSnGSXH56HbxjxNcSlEz0Li9wKovLRFYI0LJWEXRg-asAU54LQJsroSGvqVByoMl2yW0s3cg_qLydsrjOrcvK-Lz05gnbbMtorr0OyBC9iNDKK1CkTyz_BM6JFQYU5QQHNJLU-e1F7CA1eUe8HNtr7Bf52xBR-vLRfc0LmGPx4Y");'></div>
<div class="flex flex-col">
<span class="text-sm font-semibold text-slate-900 dark:text-white">Jane Smith</span>
<span class="text-xs text-slate-500 dark:text-slate-400">2021-0102</span>
</div>
</div>
</td>
<td class="px-6 py-4 whitespace-nowrap">
<span class="px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold border border-slate-200 dark:border-slate-700">PC-12</span>
</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">Research</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">10:15 AM</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">35m</td>
<td class="px-6 py-4 whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400">
<span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Active
                                            </span>
</td>
<td class="px-6 py-4 whitespace-nowrap text-right">
<button class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 dark:text-red-400 dark:bg-red-900/20 dark:hover:bg-red-900/40 rounded-lg transition-colors border border-transparent hover:border-red-200 dark:hover:border-red-800">
                                                End Session
                                            </button>
</td>
</tr>
<!-- Row 3 -->
<tr class="group hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
<td class="px-6 py-4 whitespace-nowrap">
<div class="flex items-center gap-3">
<div class="h-9 w-9 rounded-full bg-slate-200 dark:bg-slate-700 bg-center bg-cover" data-alt="Avatar of Mark Lee" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDhsTlhIXwnkMq773mVXPv-rw0fiDngCK76QZ-O8f4P98bu5FxSktAah6rFSfypDrrem1-QTFZxQeA3wBOPJAbSUKqjOQfoMJKVSWmoTHhqyzyVk38-xkjSU_M4QSia38Ee_DVlg9z3QK87N3udgTyJoyviEtgeaaFtVZOTECttq0BDRY2-oqhNf5CzFlzGo98lDHyCulAvB7sdbX4kGU-MuW1gxRKejZQIps5HL44uo-192B3UJ6xurNzLZnutRKAyh-a0LTCi-K0");'></div>
<div class="flex flex-col">
<span class="text-sm font-semibold text-slate-900 dark:text-white">Mark Lee</span>
<span class="text-xs text-slate-500 dark:text-slate-400">2022-0033</span>
</div>
</div>
</td>
<td class="px-6 py-4 whitespace-nowrap">
<span class="px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold border border-slate-200 dark:border-slate-700">PC-08</span>
</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">Java Project</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">10:20 AM</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">30m</td>
<td class="px-6 py-4 whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400">
<span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Active
                                            </span>
</td>
<td class="px-6 py-4 whitespace-nowrap text-right">
<button class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 dark:text-red-400 dark:bg-red-900/20 dark:hover:bg-red-900/40 rounded-lg transition-colors border border-transparent hover:border-red-200 dark:hover:border-red-800">
                                                End Session
                                            </button>
</td>
</tr>
<!-- Row 4 -->
<tr class="group hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
<td class="px-6 py-4 whitespace-nowrap">
<div class="flex items-center gap-3">
<div class="h-9 w-9 rounded-full bg-slate-200 dark:bg-slate-700 bg-center bg-cover" data-alt="Avatar of Sarah Connor" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCY-ksvlf88eOuo1l2QJ3i3icOr0BKBBFBhgaho8lkJ9HhzrhxHUy2gudMvbEYsdkiF4qfvYrZSjywd9467TsLR58ecCkXVpsqfz1tTpi8PPoN-QLk0mps3Bl9r9szzzZLLPFsK8ofz9eQtqDE6jNmF0Pn4DWBnub1Qg9_c4t41ATuuCpMrkre5zSdfIZi1cXbAfvG6uMmN85xYt08PinN0OxAeXq4Z23uHMFMVJsggOeyzlm3hVSs_TMPshwCAYkfSeKavrDxaDmg");'></div>
<div class="flex flex-col">
<span class="text-sm font-semibold text-slate-900 dark:text-white">Sarah Connor</span>
<span class="text-xs text-slate-500 dark:text-slate-400">2020-0555</span>
</div>
</div>
</td>
<td class="px-6 py-4 whitespace-nowrap">
<span class="px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold border border-slate-200 dark:border-slate-700">PC-01</span>
</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">Thesis</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">09:00 AM</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 dark:text-red-400 font-bold">1h 50m</td>
<td class="px-6 py-4 whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">
<span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                Overtime
                                            </span>
</td>
<td class="px-6 py-4 whitespace-nowrap text-right">
<button class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 dark:text-red-400 dark:bg-red-900/20 dark:hover:bg-red-900/40 rounded-lg transition-colors border border-transparent hover:border-red-200 dark:hover:border-red-800">
                                                End Session
                                            </button>
</td>
</tr>
<!-- Row 5 -->
<tr class="group hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
<td class="px-6 py-4 whitespace-nowrap">
<div class="flex items-center gap-3">
<div class="h-9 w-9 rounded-full bg-slate-200 dark:bg-slate-700 bg-center bg-cover" data-alt="Avatar of Mike Ross" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBjz-oksrCEAuZCUccAwvz_uk65zYk1XeFfAKnlgajVr8zYpR4Y-9iZdJ2awCmkNC66Krb2UogTVgNDhp8IEJBMyFGrXuu0U5pzlhawu_q8JY1Xk3Q8zK4ro775EWGzR6_O3cLMwXnC5InEBiFPdDg24P2PQlccHXo3YKwvxZIzfxrx4gBDK8TQLdhu5DtGLMkAB3-IxbaXtsSYP6zzI-sEIRWuMWtygRXjbrHPIH5r4qmq4mMKg2YAVsfXtdJlpxcuF7ouY9s9xeA");'></div>
<div class="flex flex-col">
<span class="text-sm font-semibold text-slate-900 dark:text-white">Mike Ross</span>
<span class="text-xs text-slate-500 dark:text-slate-400">2023-1122</span>
</div>
</div>
</td>
<td class="px-6 py-4 whitespace-nowrap">
<span class="px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold border border-slate-200 dark:border-slate-700">PC-22</span>
</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">General Browsing</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">10:45 AM</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">5m</td>
<td class="px-6 py-4 whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400">
<span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Active
                                            </span>
</td>
<td class="px-6 py-4 whitespace-nowrap text-right">
<button class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 dark:text-red-400 dark:bg-red-900/20 dark:hover:bg-red-900/40 rounded-lg transition-colors border border-transparent hover:border-red-200 dark:hover:border-red-800">
                                                End Session
                                            </button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination -->
<div class="flex items-center justify-between px-6 py-4 border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-[#1a2632]">
<div class="text-sm text-slate-500 dark:text-slate-400">
                                Showing <span class="font-medium text-slate-900 dark:text-white">1</span> to <span class="font-medium text-slate-900 dark:text-white">5</span> of <span class="font-medium text-slate-900 dark:text-white">12</span> results
                            </div>
<div class="flex gap-2">
<button class="px-3 py-1 text-sm border border-slate-200 dark:border-slate-700 rounded-md text-slate-600 dark:text-slate-300 disabled:opacity-50 hover:bg-slate-50 dark:hover:bg-slate-800" disabled="">
                                    Previous
                                </button>
<button class="px-3 py-1 text-sm border border-slate-200 dark:border-slate-700 rounded-md text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800">
                                    Next
                                </button>
</div>
</div>
</div>
</div>
</div>
</main>
</div>
</body></html>