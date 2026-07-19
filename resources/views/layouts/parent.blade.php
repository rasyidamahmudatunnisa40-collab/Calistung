<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Monitoring Calistung @yield('title')</title>
    @include('partials.pwa-head')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-waves {
            background-color: #ecfdf5;
            background-image: radial-gradient(at 0% 0%, hsla(152,100%,94%,1) 0, transparent 50%), radial-gradient(at 100% 100%, hsla(147,100%,94%,1) 0, transparent 50%);
        }
        .dark .bg-waves {
            background-color: #0f172a;
            background-image: radial-gradient(at 0% 0%, hsla(215,50%,20%,1) 0, transparent 50%), radial-gradient(at 100% 100%, hsla(215,50%,15%,1) 0, transparent 50%);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased dark:bg-slate-900 dark:text-slate-200 transition-colors duration-300">

    <!-- Sidebar -->
    <aside class="fixed w-64 h-screen bg-[#04432c] text-white flex flex-col shadow-2xl z-50 overflow-hidden">
        <div class="p-6 relative">
            <i class="fa-solid fa-star absolute top-8 right-4 text-emerald-300/30 text-lg"></i>
            <i class="fa-regular fa-star absolute top-2 right-16 text-emerald-300/20 text-xs"></i>
            
            <!-- Wavy Bottom Border -->
            <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none translate-y-[1px]">
                <svg class="relative block w-[calc(100%+1.3px)] h-[20px]" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                    <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="fill-[#04432c]"></path>
                </svg>
            </div>

            <div class="flex items-center gap-3 relative z-10">
                <div class="bg-white/10 p-2.5 rounded-xl backdrop-blur-sm border border-white/20">
                    <i class="fa-solid fa-user-shield text-2xl text-[#22c55e]"></i>
                </div>
                <div class="leading-tight">
                    <h1 class="text-xs font-bold tracking-wider text-emerald-100 uppercase">Panel Menu</h1>
                    <p class="text-[11px] text-emerald-100/70">Fatimah Az-Zahra</p>
                </div>
            </div>
        </div>
        
        <nav class="flex-1 px-4 space-y-1 mt-6">
            <a href="{{ route('parent.dashboard') }}" class="flex items-center gap-3 p-3 rounded-xl text-sm transition {{ request()->routeIs('parent.dashboard') ? 'bg-gradient-to-r from-emerald-500 to-emerald-600 shadow-md shadow-emerald-900/20 text-white font-medium' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-house text-sm"></i> Beranda
            </a>
            <a href="{{ route('parent.reports') }}" class="flex items-center gap-3 p-3 rounded-xl text-sm transition {{ request()->routeIs('parent.reports') ? 'bg-gradient-to-r from-emerald-500 to-emerald-600 shadow-md shadow-emerald-900/20 text-white font-medium' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-clock-rotate-left text-sm"></i> Laporan Perkembangan
            </a>
            <a href="{{ route('parent.gallery') }}" class="flex items-center gap-3 p-3 rounded-xl text-sm transition {{ request()->routeIs('parent.gallery') ? 'bg-gradient-to-r from-emerald-500 to-emerald-600 shadow-md shadow-emerald-900/20 text-white font-medium' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-images text-sm"></i> Foto Kegiatan
            </a>
            <a href="{{ route('parent.payments') }}" class="flex items-center gap-3 p-3 rounded-xl text-sm transition {{ request()->routeIs('parent.payments') ? 'bg-gradient-to-r from-emerald-500 to-emerald-600 shadow-md shadow-emerald-900/20 text-white font-medium' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-money-bill-wave text-sm"></i> Pembayaran
            </a>
            <a href="{{ route('logout') }}" class="flex items-center gap-3 p-3 text-red-300 hover:bg-red-950/30 rounded-xl text-sm transition pt-4">
                <i class="fa-solid fa-right-from-bracket text-sm"></i> Logout
            </a>
        </nav>
    </aside>

    <main class="flex-1 ml-64 p-8 bg-waves min-h-screen">
        <header class="flex justify-between items-center mb-6 border-b pb-4 border-gray-100 dark:border-slate-700">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-slate-100 mb-2">@yield('page_title')</h2>
                <p class="text-sm text-emerald-700 font-medium">Beranda @yield('breadcrumb')</p>
            </div>
            <div class="flex items-center gap-3">
                <button id="themeToggle" class="w-10 h-10 rounded-full bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 shadow-sm flex items-center justify-center text-gray-500 hover:bg-gray-50 transition">
                    <i class="fa-solid fa-moon dark:hidden"></i>
                    <i class="fa-solid fa-sun hidden dark:block text-amber-400"></i>
                </button>
                <div class="text-right ml-2">
                    <p class="font-bold text-gray-800 dark:text-slate-100 text-sm">Orang Tua</p>
                    <p class="text-gray-500 dark:text-slate-400 text-xs">Ayah Budi 👋</p>
                </div>
                <div class="w-10 h-10 rounded-full border-2 border-emerald-100 bg-pink-400 flex items-center justify-center text-white font-bold">AP</div>
            </div>
        </header>

        @yield('content')
        
    </main>

    <script>
        // Theme toggle
        const themeToggleBtn = document.getElementById('themeToggle');
        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', function() {
                document.documentElement.classList.toggle('dark');
                if (document.documentElement.classList.contains('dark')) {
                    localStorage.theme = 'dark';
                } else {
                    localStorage.theme = 'light';
                }
            });
        }
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    
    @stack('scripts')
</body>
</html>
