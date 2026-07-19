<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Anak - {{ $activeStudent ? $activeStudent->name : 'Detail' }}</title>
    @include('partials.pwa-head')
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Subtle animated gradient background */
        .page-bg {
            background-color: #f0f4ff;
            background-image:
                radial-gradient(ellipse at 20% 0%, rgba(99, 102, 241, 0.08) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 100%, rgba(139, 92, 246, 0.06) 0%, transparent 60%);
            min-height: 100vh;
        }
        .dark .page-bg {
            background-color: #0f1117;
            background-image:
                radial-gradient(ellipse at 20% 0%, rgba(99, 102, 241, 0.12) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 100%, rgba(139, 92, 246, 0.08) 0%, transparent 60%);
        }

        /* Glass card effect */
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.9);
        }
        .dark .glass-card {
            background: rgba(30, 35, 50, 0.80);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        /* Photo upload area */
        .upload-zone {
            border: 1.5px dashed #a5b4fc;
            transition: background 0.2s, border-color 0.2s;
        }
        .upload-zone:hover {
            background: #eef2ff;
            border-color: #6366f1;
        }
        .dark .upload-zone {
            border-color: #4338ca;
        }
        .dark .upload-zone:hover {
            background: rgba(99, 102, 241, 0.1);
            border-color: #6366f1;
        }

        /* Field tiles */
        .field-tile {
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .field-tile:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(99, 102, 241, 0.08);
        }

        /* Avatar ring */
        .avatar-ring {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            padding: 3px;
            border-radius: 28px;
        }
        .avatar-inner {
            background: linear-gradient(135deg, #818cf8, #6366f1);
            border-radius: 24px;
        }

        /* Stat tiles */
        .stat-tile {
            transition: background 0.15s;
        }
        .stat-tile:hover {
            background: #eef2ff;
        }
        .dark .stat-tile:hover {
            background: rgba(99, 102, 241, 0.1);
        }

        /* Entry date banner */
        .date-banner {
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
        }
        .dark .date-banner {
            background: linear-gradient(135deg, rgba(67, 56, 202, 0.2) 0%, rgba(99, 102, 241, 0.12) 100%);
        }

        /* Save button pulse */
        @keyframes pulse-indigo {
            0%, 100% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.4); }
            50% { box-shadow: 0 0 0 6px rgba(99, 102, 241, 0); }
        }
        .btn-save-pulse {
            animation: pulse-indigo 1.5s infinite;
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #c7d2fe; border-radius: 10px; }
        .dark ::-webkit-scrollbar-thumb { background: #3730a3; }
    </style>
</head>
<body class="flex page-bg dark:text-slate-100 transition-colors duration-300">

    @include('parent.sidebar')

    <main class="flex-1 ml-64 p-8 min-h-screen">

        {{-- ===== PAGE HEADER ===== --}}
        <header class="flex justify-between items-center mb-8">
            <div>
                <div class="flex items-center gap-2 text-xs text-indigo-500 dark:text-indigo-400 font-semibold mb-1 uppercase tracking-wider">
                    <i class="fa-solid fa-house text-[10px]"></i>
                    <span>Dashboard</span>
                    <i class="fa-solid fa-chevron-right text-[8px] text-gray-400"></i>
                    <span>Profil Anak</span>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">Profil Anak</h1>
                <p class="text-sm text-gray-400 dark:text-slate-500 mt-0.5">Lihat dan kelola data anak Anda</p>
            </div>

            <div class="flex items-center gap-3">
                {{-- Student selector --}}
                @if($students->isNotEmpty() && $activeStudent)
                <form action="" method="GET" id="studentSelectForm">
                    <div class="relative flex items-center">
                        <div class="absolute left-3 w-2 h-2 rounded-full bg-emerald-400 ring-2 ring-emerald-100 dark:ring-emerald-900"></div>
                        <select
                            name="student_id"
                            onchange="this.form.submit()"
                            class="pl-7 pr-8 py-2 text-sm font-semibold text-indigo-700 dark:text-indigo-300 bg-white dark:bg-slate-800 border border-indigo-100 dark:border-slate-700 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 cursor-pointer appearance-none"
                        >
                            @foreach($students as $std)
                                <option value="{{ $std->id }}" {{ $activeStudent->id == $std->id ? 'selected' : '' }}>
                                    {{ $std->name }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-3 text-indigo-400 text-xs pointer-events-none"></i>
                    </div>
                </form>
                @endif

                {{-- Theme toggle --}}
                <button id="themeToggle" class="w-9 h-9 rounded-xl bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 shadow-sm flex items-center justify-center text-gray-400 dark:text-slate-400 hover:text-indigo-500 transition">
                    <i class="fa-solid fa-moon dark:hidden text-sm"></i>
                    <i class="fa-solid fa-sun hidden dark:block text-amber-400 text-sm"></i>
                </button>

                {{-- User info --}}
                <div class="flex items-center gap-2.5 pl-3 border-l border-gray-100 dark:border-slate-700">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-gray-800 dark:text-slate-100 leading-tight">Orang Tua</p>
                        <p class="text-xs text-gray-400 dark:text-slate-500">Selamat datang 👋</p>
                    </div>
                    <img src="https://ui-avatars.com/api/?name=Orang+Tua&background=6366f1&color=fff&bold=true"
                         class="w-9 h-9 rounded-xl border-2 border-indigo-100 dark:border-slate-700 shadow-sm">
                </div>
            </div>
        </header>

        {{-- ===== FLASH ALERTS ===== --}}
        @if(session('success'))
            <div class="mb-6 flex items-center gap-3 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-900/40 text-emerald-700 dark:text-emerald-400 px-4 py-3 rounded-2xl text-sm font-medium">
                <div class="w-7 h-7 rounded-full bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-check text-emerald-500 text-xs"></i>
                </div>
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="ml-auto text-emerald-400 hover:text-emerald-600 transition">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 flex items-center gap-3 bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900/40 text-rose-700 dark:text-rose-400 px-4 py-3 rounded-2xl text-sm font-medium">
                <div class="w-7 h-7 rounded-full bg-rose-100 dark:bg-rose-900/50 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-xmark text-rose-500 text-xs"></i>
                </div>
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="ml-auto text-rose-400 hover:text-rose-600 transition">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
        @endif

        {{-- ===== EMPTY STATE ===== --}}
        @if(!$activeStudent)
            <div class="glass-card rounded-3xl p-16 text-center shadow-sm">
                <div class="w-20 h-20 rounded-3xl bg-indigo-50 dark:bg-indigo-950/40 flex items-center justify-center mx-auto mb-5">
                    <i class="fa-solid fa-user-slash text-3xl text-indigo-300 dark:text-indigo-600"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-700 dark:text-slate-300 mb-2">Belum ada siswa terhubung</h3>
                <p class="text-sm text-gray-400 dark:text-slate-500 max-w-xs mx-auto">Hubungi admin untuk menautkan akun anak Anda ke akun orang tua ini.</p>
            </div>

        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                {{-- ===== LEFT: PHOTO CARD ===== --}}
                <div class="lg:col-span-4 space-y-5">

                    {{-- Photo & identity --}}
                    <div class="glass-card rounded-3xl p-7 shadow-sm text-center flex flex-col items-center">

                        {{-- Avatar --}}
                        <div class="avatar-ring mb-4">
                            <div class="avatar-inner w-28 h-28 flex items-center justify-center overflow-hidden">
                                @if($activeStudent->photo)
                                    <img id="profilePreview"
                                         src="{{ asset('storage/' . $activeStudent->photo) }}"
                                         class="w-full h-full object-cover"
                                         alt="Foto {{ $activeStudent->name }}">
                                @else
                                    <img id="profilePreview"
                                         src="https://ui-avatars.com/api/?name={{ urlencode($activeStudent->name) }}&background=6366f1&color=fff&bold=true&size=128"
                                         class="w-full h-full object-cover"
                                         alt="Foto {{ $activeStudent->name }}">
                                @endif
                            </div>
                        </div>

                        {{-- Name & ID --}}
                        <h2 class="text-lg font-extrabold text-gray-900 dark:text-white leading-tight">{{ $activeStudent->name }}</h2>
                        <p class="text-xs text-gray-400 dark:text-slate-500 font-mono mt-1 mb-3">{{ $activeStudent->student_code }}</p>

                        {{-- Status badge --}}
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold
                            @if(strtolower($activeStudent->status) === 'aktif')
                                bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800/50
                            @else
                                bg-gray-100 dark:bg-slate-700 text-gray-500 dark:text-slate-400 border border-gray-200 dark:border-slate-600
                            @endif
                        ">
                            <span class="w-1.5 h-1.5 rounded-full
                                @if(strtolower($activeStudent->status) === 'aktif') bg-emerald-400 @else bg-gray-400 @endif
                            "></span>
                            {{ $activeStudent->status }}
                        </span>

                        <div class="w-full border-t border-gray-100 dark:border-slate-700 my-5"></div>

                        {{-- Upload form --}}
                        <form action="{{ route('parent.student_profile.update_photo', $activeStudent->id) }}" method="POST" enctype="multipart/form-data" class="w-full">
                            @csrf
                            <label for="photoInput"
                                class="upload-zone w-full rounded-2xl py-4 px-4 flex flex-col items-center gap-1.5 cursor-pointer">
                                <div class="w-8 h-8 rounded-xl bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center mb-1">
                                    <i class="fa-solid fa-camera text-indigo-500 text-sm"></i>
                                </div>
                                <span class="text-sm font-semibold text-indigo-600 dark:text-indigo-400">Ganti foto profil</span>
                                <span class="text-xs text-gray-400 dark:text-slate-500">JPG / PNG, maks. 2 MB</span>
                            </label>
                            <input type="file" id="photoInput" name="photo" accept="image/*" class="hidden">

                            <button type="submit" id="btnSavePhoto"
                                class="hidden btn-save-pulse w-full mt-3 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-sm font-bold shadow-md shadow-indigo-500/20 transition-all duration-200 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-floppy-disk"></i>
                                Simpan Perubahan
                            </button>
                        </form>
                    </div>

                    {{-- Quick stats grid --}}
                    <div class="glass-card rounded-3xl p-5 shadow-sm">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 dark:text-slate-500 mb-3 px-1">Ringkasan</p>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div class="stat-tile bg-gray-50 dark:bg-slate-800/60 rounded-2xl p-3.5 border border-gray-100/50 dark:border-slate-700/50">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500 mb-1">Kelas</p>
                                <p class="text-sm font-extrabold text-gray-800 dark:text-slate-100">{{ $activeStudent->class_group ?? '—' }}</p>
                            </div>
                            <div class="stat-tile bg-gray-50 dark:bg-slate-800/60 rounded-2xl p-3.5 border border-gray-100/50 dark:border-slate-700/50">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500 mb-1">Paket</p>
                                <p class="text-sm font-extrabold text-gray-800 dark:text-slate-100 truncate">{{ $activeStudent->schedule_package ?? '—' }}</p>
                            </div>
                            <div class="stat-tile bg-gray-50 dark:bg-slate-800/60 rounded-2xl p-3.5 border border-gray-100/50 dark:border-slate-700/50">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500 mb-1">Kelamin</p>
                                <p class="text-sm font-extrabold text-gray-800 dark:text-slate-100">{{ $activeStudent->gender ?? '—' }}</p>
                            </div>
                            <div class="stat-tile bg-gray-50 dark:bg-slate-800/60 rounded-2xl p-3.5 border border-gray-100/50 dark:border-slate-700/50">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500 mb-1">Agama</p>
                                <p class="text-sm font-extrabold text-gray-800 dark:text-slate-100">{{ $activeStudent->religion ?? '—' }}</p>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- ===== RIGHT: BIODATA CARD ===== --}}
                <div class="lg:col-span-8 glass-card rounded-3xl p-7 shadow-sm">

                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center">
                                <i class="fa-solid fa-address-card text-indigo-500 text-sm"></i>
                            </div>
                            <h3 class="text-base font-bold text-gray-800 dark:text-slate-100">Biodata Lengkap Anak</h3>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-indigo-400 dark:text-indigo-500 border border-indigo-100 dark:border-indigo-900/50 px-3 py-1.5 rounded-full">
                            Data Tersimpan
                        </span>
                    </div>

                    {{-- Entry date banner --}}
                    <div class="date-banner rounded-2xl p-4 mb-5 flex items-center gap-4 border border-indigo-100 dark:border-indigo-900/30">
                        <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center flex-shrink-0 shadow-md shadow-indigo-500/20">
                            <i class="fa-solid fa-calendar-check text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-indigo-400 dark:text-indigo-500 mb-0.5">Tanggal Masuk</p>
                            <p class="text-sm font-extrabold text-indigo-700 dark:text-indigo-300">
                                {{ \Carbon\Carbon::parse($activeStudent->entry_date)->translatedFormat('d F Y') }}
                            </p>
                        </div>
                        <div class="ml-auto text-right hidden sm:block">
                            <p class="text-[10px] text-indigo-400 dark:text-indigo-500">Bergabung</p>
                            <p class="text-xs font-bold text-indigo-600 dark:text-indigo-300">
                                {{ \Carbon\Carbon::parse($activeStudent->entry_date)->diffForHumans() }}
                            </p>
                        </div>
                    </div>

                    {{-- Fields grid --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                        {{-- ID Anak --}}
                        <div class="field-tile bg-gray-50/80 dark:bg-slate-800/60 rounded-2xl p-4 border border-gray-100/50 dark:border-slate-700/50">
                            <div class="flex items-center gap-1.5 mb-2">
                                <i class="fa-solid fa-hashtag text-indigo-300 dark:text-indigo-600 text-[10px]"></i>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 dark:text-slate-500">ID Anak</p>
                            </div>
                            <p class="text-sm font-extrabold text-gray-800 dark:text-slate-100 font-mono">{{ $activeStudent->student_code }}</p>
                        </div>

                        {{-- Nama --}}
                        <div class="field-tile bg-gray-50/80 dark:bg-slate-800/60 rounded-2xl p-4 border border-gray-100/50 dark:border-slate-700/50">
                            <div class="flex items-center gap-1.5 mb-2">
                                <i class="fa-solid fa-user text-indigo-300 dark:text-indigo-600 text-[10px]"></i>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 dark:text-slate-500">Nama Lengkap</p>
                            </div>
                            <p class="text-sm font-extrabold text-gray-800 dark:text-slate-100">{{ $activeStudent->name }}</p>
                        </div>

                        {{-- Jenis Kelamin --}}
                        <div class="field-tile bg-gray-50/80 dark:bg-slate-800/60 rounded-2xl p-4 border border-gray-100/50 dark:border-slate-700/50">
                            <div class="flex items-center gap-1.5 mb-2">
                                <i class="fa-solid fa-venus-mars text-indigo-300 dark:text-indigo-600 text-[10px]"></i>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 dark:text-slate-500">Jenis Kelamin</p>
                            </div>
                            <p class="text-sm font-extrabold text-gray-800 dark:text-slate-100">{{ $activeStudent->gender }}</p>
                        </div>

                        {{-- Agama --}}
                        <div class="field-tile bg-gray-50/80 dark:bg-slate-800/60 rounded-2xl p-4 border border-gray-100/50 dark:border-slate-700/50">
                            <div class="flex items-center gap-1.5 mb-2">
                                <i class="fa-solid fa-star-and-crescent text-indigo-300 dark:text-indigo-600 text-[10px]"></i>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 dark:text-slate-500">Agama</p>
                            </div>
                            <p class="text-sm font-extrabold text-gray-800 dark:text-slate-100">{{ $activeStudent->religion }}</p>
                        </div>

                        {{-- Asal Sekolah (full width) --}}
                        <div class="field-tile md:col-span-2 bg-gray-50/80 dark:bg-slate-800/60 rounded-2xl p-4 border border-gray-100/50 dark:border-slate-700/50">
                            <div class="flex items-center gap-1.5 mb-2">
                                <i class="fa-solid fa-school text-indigo-300 dark:text-indigo-600 text-[10px]"></i>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 dark:text-slate-500">Asal Sekolah</p>
                            </div>
                            <p class="text-sm font-extrabold text-gray-800 dark:text-slate-100">{{ $activeStudent->school_origin }}</p>
                        </div>

                        {{-- Kelas Bimbingan --}}
                        <div class="field-tile bg-gray-50/80 dark:bg-slate-800/60 rounded-2xl p-4 border border-gray-100/50 dark:border-slate-700/50">
                            <div class="flex items-center gap-1.5 mb-2">
                                <i class="fa-solid fa-users text-indigo-300 dark:text-indigo-600 text-[10px]"></i>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 dark:text-slate-500">Kelas Bimbingan</p>
                            </div>
                            <p class="text-sm font-extrabold text-gray-800 dark:text-slate-100">{{ $activeStudent->class_group }}</p>
                        </div>

                        {{-- Paket Bimbingan --}}
                        <div class="field-tile bg-gray-50/80 dark:bg-slate-800/60 rounded-2xl p-4 border border-gray-100/50 dark:border-slate-700/50">
                            <div class="flex items-center gap-1.5 mb-2">
                                <i class="fa-solid fa-box-open text-indigo-300 dark:text-indigo-600 text-[10px]"></i>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 dark:text-slate-500">Paket Bimbingan</p>
                            </div>
                            <span class="inline-block text-xs font-bold px-3 py-1 rounded-full bg-violet-100 dark:bg-violet-950/50 text-violet-700 dark:text-violet-300 border border-violet-200 dark:border-violet-800/50">
                                {{ $activeStudent->schedule_package }}
                            </span>
                        </div>

                    </div>
                </div>

            </div>
        @endif

    </main>

    <script>
        // Live photo preview
        const photoInput = document.getElementById('photoInput');
        const profilePreview = document.getElementById('profilePreview');
        const btnSavePhoto = document.getElementById('btnSavePhoto');

        if (photoInput) {
            photoInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function (event) {
                    if (profilePreview) profilePreview.src = event.target.result;
                    if (btnSavePhoto) btnSavePhoto.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            });
        }

        // Theme toggle
        const themeToggleBtn = document.getElementById('themeToggle');
        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', function () {
                const isDark = document.documentElement.classList.toggle('dark');
                localStorage.theme = isDark ? 'dark' : 'light';
            });
        }
    </script>
</body>
</html>