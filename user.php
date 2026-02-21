<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Student User Dashboard - LabManager</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet"/>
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
              borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
            },
          },
        }
      </script>
<style>
        body {
            font-family: 'Lexend', sans-serif;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen flex flex-col font-display">
<!-- Top Navigation -->
<div class="w-full bg-white dark:bg-[#1a2632] border-b border-slate-200 dark:border-slate-800">
<div class="max-w-[1200px] mx-auto px-6 h-16 flex items-center justify-between">
<div class="flex items-center gap-4">
<div class="size-8 text-primary flex items-center justify-center bg-primary/10 rounded-lg">
<span class="material-symbols-outlined text-2xl">computer</span>
</div>
<h2 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">LabManager</h2>
</div>
<div class="hidden md:flex items-center gap-8">
<a class="text-primary font-medium text-sm leading-normal flex items-center gap-2" href="#">
<span class="material-symbols-outlined text-[20px]">dashboard</span>
                    Dashboard
                </a>
<a class="text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary transition-colors text-sm font-medium leading-normal" href="#">History</a>
<a class="text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary transition-colors text-sm font-medium leading-normal" href="#">Reservations</a>
</div>
<div class="flex items-center gap-4">
<div class="hidden sm:flex items-center gap-3 pr-4 border-r border-slate-200 dark:border-slate-700">
<div class="bg-center bg-no-repeat bg-cover rounded-full size-9 border-2 border-white dark:border-[#1a2632] shadow-sm" data-alt="Student profile photo" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBJUWjnP_JUNx2d-EXQJiZ2cAS7JBIxhuqYJ_TkWB5PsS2ohz-OJ5wjYCTDbZIRJMoEc6Nkv5sL9noVqHh5jNwJeDjesBsb1srgIdD3ZKoImTu9Bfv7HJNzmlaACwSuUvNPWIBvCrGarNyvM4Fvllsa0zCcwvX3FYhkgLKitnvJ_2-JSJiWJJ3KYcMcl8JCpz0bvWMt6leeiiY1fsLTlfrtZVkjX4DhXuSZBgcJnMjLumwQwc2nahDbD1Uv6l-dMzIugZ8xYb_vaMI");'></div>
<div class="flex flex-col">
<span class="text-sm font-bold text-slate-900 dark:text-white leading-none">John Doe</span>
<span class="text-xs text-slate-500 dark:text-slate-400 mt-1">2023-10293</span>
</div>
</div>
<button class="flex items-center justify-center p-2 text-slate-500 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors" title="Logout">
<span class="material-symbols-outlined">logout</span>
</button>
</div>
</div>
</div>
<!-- Main Content -->
<main class="flex-1 w-full max-w-[1200px] mx-auto px-6 py-8">
<!-- Welcome & Action Header -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
<div>
<h1 class="text-3xl font-black tracking-tight text-slate-900 dark:text-white mb-2">Student Dashboard</h1>
<p class="text-slate-500 dark:text-slate-400">Welcome back! Manage your sessions and check your balance.</p>
</div>
<button class="bg-primary hover:bg-blue-600 text-white font-bold py-2.5 px-5 rounded-lg shadow-lg shadow-primary/30 flex items-center gap-2 transition-all transform active:scale-95">
<span class="material-symbols-outlined">add_circle</span>
                Request Sit-in
            </button>
</div>
<!-- Active Session Banner (Conditional) -->
<div class="w-full bg-white dark:bg-[#1a2632] border-l-4 border-primary rounded-r-xl shadow-sm mb-8 overflow-hidden relative group">
<div class="absolute right-0 top-0 h-full w-1/3 bg-gradient-to-l from-primary/5 to-transparent pointer-events-none"></div>
<div class="p-6 flex flex-col md:flex-row items-center justify-between gap-6 relative z-10">
<div class="flex items-center gap-6 flex-1">
<div class="bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 p-3 rounded-full animate-pulse">
<span class="material-symbols-outlined text-3xl">timer</span>
</div>
<div class="flex flex-col">
<span class="uppercase tracking-wider text-xs font-bold text-primary mb-1">Active Session</span>
<h3 class="text-2xl font-bold text-slate-900 dark:text-white">Computer Lab 3 <span class="text-slate-400 mx-2 font-light">|</span> PC-12</h3>
<p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Programming Logic and Design</p>
</div>
</div>
<div class="flex items-center gap-8">
<div class="text-center">
<p class="text-xs uppercase font-semibold text-slate-400 mb-1">Time Elapsed</p>
<p class="text-3xl font-mono font-bold text-slate-900 dark:text-white">01:45:12</p>
</div>
<button class="bg-slate-100 dark:bg-slate-800 hover:bg-red-50 dark:hover:bg-red-900/20 text-slate-700 dark:text-slate-200 hover:text-red-600 dark:hover:text-red-400 font-semibold py-2 px-4 rounded-lg border border-slate-200 dark:border-slate-700 transition-colors flex items-center gap-2">
<span class="material-symbols-outlined text-[20px]">stop_circle</span>
                        End Session
                    </button>
</div>
</div>
</div>
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-8">
<!-- Profile Summary Card -->
<div class="bg-white dark:bg-[#1a2632] p-6 rounded-xl border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col items-center text-center">
<div class="size-20 rounded-full bg-cover bg-center mb-4 shadow-inner" data-alt="User avatar large" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCNh_BWWpAfRUApbl5I2w9cT912_iPlf_UW-3ZTwXJic28BcHfg2iCG9fzM62MPCx_X0dALGKwMDr1_tXGc6RY8XOUPvYTAa8VITVDbo-aVaZGdRsf8s1vYy9dX2m-KTXUD4SAGxsX52pDZKru1p4JaylXGlRM9uEhs5pPuprlksZXAmXe0AqAtGQC9FgaG9vFl5PEdvcxNsBLYEawwXePzcaLeT5jtpuztC-cSKUR2aOYHvNp0IXCJITH7uPkb_Y0fffaq7vu8U9o");'></div>
<h3 class="text-lg font-bold text-slate-900 dark:text-white">John Doe</h3>
<p class="text-sm text-slate-500 dark:text-slate-400 mb-4">BSIT - 3rd Year</p>
<div class="w-full h-px bg-slate-100 dark:bg-slate-700 my-2"></div>
<div class="flex justify-between w-full mt-2">
<span class="text-xs font-semibold text-slate-400 uppercase">ID Number</span>
<span class="text-xs font-bold text-slate-700 dark:text-slate-200">2023-10293</span>
</div>
</div>
<!-- Balance Card -->
<div class="bg-white dark:bg-[#1a2632] p-6 rounded-xl border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col justify-between group hover:border-primary/30 transition-colors">
<div class="flex items-start justify-between">
<div class="bg-primary/10 p-2.5 rounded-lg text-primary">
<span class="material-symbols-outlined">hourglass_top</span>
</div>
<span class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase dark:bg-green-900/30 dark:text-green-400">Active</span>
</div>
<div>
<h4 class="text-4xl font-bold text-primary mt-4 tracking-tighter">30 <span class="text-xl font-medium text-slate-400">hrs</span></h4>
<p class="text-sm font-medium text-slate-500 dark:text-slate-400 mt-1">Remaining Balance</p>
</div>
</div>
<!-- Sessions Count Card -->
<div class="bg-white dark:bg-[#1a2632] p-6 rounded-xl border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col justify-between hover:border-primary/30 transition-colors">
<div class="flex items-start justify-between">
<div class="bg-orange-50 dark:bg-orange-900/20 p-2.5 rounded-lg text-orange-500">
<span class="material-symbols-outlined">history</span>
</div>
</div>
<div>
<h4 class="text-4xl font-bold text-slate-900 dark:text-white mt-4 tracking-tighter">12</h4>
<p class="text-sm font-medium text-slate-500 dark:text-slate-400 mt-1">Total Sessions Completed</p>
</div>
</div>
<!-- Next Reservation Card -->
<div class="bg-white dark:bg-[#1a2632] p-6 rounded-xl border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col justify-between hover:border-primary/30 transition-colors relative overflow-hidden">
<div class="absolute -right-4 -top-4 text-slate-50 dark:text-slate-800 opacity-50">
<span class="material-symbols-outlined text-9xl">event</span>
</div>
<div class="flex items-start justify-between relative z-10">
<div class="bg-purple-50 dark:bg-purple-900/20 p-2.5 rounded-lg text-purple-500">
<span class="material-symbols-outlined">calendar_month</span>
</div>
</div>
<div class="relative z-10">
<h4 class="text-xl font-bold text-slate-900 dark:text-white mt-4">Oct 24</h4>
<p class="text-lg font-semibold text-primary">2:00 PM</p>
<p class="text-sm font-medium text-slate-500 dark:text-slate-400 mt-1">Next Reservation</p>
</div>
</div>
</div>
<!-- Recent Activity Section -->
<div class="bg-white dark:bg-[#1a2632] rounded-xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
<div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center bg-slate-50/50 dark:bg-slate-800/20">
<h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
<span class="material-symbols-outlined text-slate-400">list_alt</span>
                    Recent Session History
                </h3>
<a class="text-sm font-medium text-primary hover:text-blue-700 hover:underline" href="#">View All History</a>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-slate-50 dark:bg-[#151f28] text-slate-500 dark:text-slate-400 text-xs uppercase tracking-wider font-semibold border-b border-slate-100 dark:border-slate-800">
<th class="px-6 py-4">Date</th>
<th class="px-6 py-4">Lab / PC</th>
<th class="px-6 py-4">Purpose</th>
<th class="px-6 py-4">Time In</th>
<th class="px-6 py-4">Time Out</th>
<th class="px-6 py-4 text-center">Status</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-sm">
<!-- Row 1 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors group">
<td class="px-6 py-4 font-medium text-slate-900 dark:text-white">Oct 20, 2023</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">Lab 2 - PC 05</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">C# Programming</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">09:30 AM</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">11:30 AM</td>
<td class="px-6 py-4 text-center">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-300">
                                    Completed
                                </span>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors group">
<td class="px-6 py-4 font-medium text-slate-900 dark:text-white">Oct 18, 2023</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">Lab 1 - PC 22</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">Research</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">01:00 PM</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">02:00 PM</td>
<td class="px-6 py-4 text-center">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-300">
                                    Completed
                                </span>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors group">
<td class="px-6 py-4 font-medium text-slate-900 dark:text-white">Oct 15, 2023</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">Lab 3 - PC 10</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">Java Assessment</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">10:00 AM</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">-- : --</td>
<td class="px-6 py-4 text-center">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                    Cancelled
                                </span>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors group">
<td class="px-6 py-4 font-medium text-slate-900 dark:text-white">Oct 12, 2023</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">Lab 2 - PC 08</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">Final Project</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">03:15 PM</td>
<td class="px-6 py-4 text-slate-600 dark:text-slate-300">05:15 PM</td>
<td class="px-6 py-4 text-center">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-300">
                                    Completed
                                </span>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination/Footer of Table -->
<div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/20 flex items-center justify-between">
<span class="text-xs text-slate-500 dark:text-slate-400">Showing <span class="font-medium text-slate-900 dark:text-white">4</span> of <span class="font-medium text-slate-900 dark:text-white">12</span> results</span>
<div class="flex gap-2">
<button class="p-1 rounded hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-500 disabled:opacity-50 transition-colors">
<span class="material-symbols-outlined text-lg">chevron_left</span>
</button>
<button class="p-1 rounded hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-500 disabled:opacity-50 transition-colors">
<span class="material-symbols-outlined text-lg">chevron_right</span>
</button>
</div>
</div>
</div>
</main>
<!-- Footer -->
<footer class="w-full bg-white dark:bg-[#1a2632] border-t border-slate-200 dark:border-slate-800 mt-8 py-8">
<div class="max-w-[1200px] mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-4">
<p class="text-sm text-slate-500 dark:text-slate-400">© 2023 University Lab Manager. All rights reserved.</p>
<div class="flex gap-6">
<a class="text-sm text-slate-500 dark:text-slate-400 hover:text-primary transition-colors" href="#">Lab Rules</a>
<a class="text-sm text-slate-500 dark:text-slate-400 hover:text-primary transition-colors" href="#">Support</a>
<a class="text-sm text-slate-500 dark:text-slate-400 hover:text-primary transition-colors" href="#">Privacy Policy</a>
</div>
</div>
</footer>
</body></html>