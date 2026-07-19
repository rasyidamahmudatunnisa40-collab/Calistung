<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Fatimah Az-Zahra</title>
    @include('partials.pwa-head')
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' }</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
                body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .bg-waves {
            background-color: #eff6ff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23dbeafe' fill-opacity='1' d='M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,213.3C672,224,768,224,864,213.3C960,203,1056,181,1152,176C1248,171,1344,181,1392,186.7L1440,192L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z'%3E%3C/path%3E%3Cpath fill='%23bfdbfe' fill-opacity='0.6' d='M0,128L48,144C96,160,192,192,288,197.3C384,203,480,181,576,154.7C672,128,768,96,864,117.3C960,139,1056,213,1152,229.3C1248,245,1344,203,1392,181.3L1440,160L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: top center;
        }
    </style>
</head>
<body class="flex bg-[#f8fafc] dark:bg-slate-900 dark:bg-slate-900 transition-colors duration-300">

    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-waves min-h-screen">
        
        <header class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-slate-100">Ringkasan Sistem Admin</h2>
                <p class="text-sm text-gray-500 dark:text-slate-400">Monitor data siswa, validasi laporan perkembangan, dan pantau administrasi pembayaran.</p>
            </div>
                        @include('admin.partials.header-profile')
        </header>

        <section class="grid grid-cols-3 gap-6 mb-8">
            <!-- Card 1 (Indigo-Blue) -->
            <div class="bg-gradient-to-br from-[#4f46e5] to-[#3b82f6] p-6 rounded-[2rem] shadow-[0_10px_40px_-10px_rgba(79,70,229,0.4)] hover:-translate-y-2 hover:shadow-[0_20px_50px_-10px_rgba(79,70,229,0.5)] transition-all duration-300 relative overflow-hidden group cursor-pointer" onclick="window.location.href='{{ route('admin.students') }}'">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/20 rounded-full blur-2xl -mr-10 -mt-10 transition-transform duration-500 group-hover:scale-150"></div>
                <i class="fa-solid fa-children absolute -right-2 -bottom-4 text-[8rem] text-white/20 group-hover:scale-110 group-hover:-rotate-6 transition-transform duration-500 drop-shadow-xl"></i>
                
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/30 shadow-inner group-hover:bg-white transition-colors duration-300 relative z-10">
                        <i class="fa-solid fa-users text-2xl text-white group-hover:text-indigo-500 transition-colors duration-300"></i>
                    </div>
                    <span class="bg-white/20 text-white text-[10px] font-bold px-3 py-1 rounded-full backdrop-blur-sm border border-white/10 shadow-sm relative z-10">Aktif: {{ $siswaAktif }}</span>
                </div>
                
                <h4 class="text-5xl font-black text-white mb-1 tracking-tight drop-shadow-md relative z-10">{{ $totalSiswa }} <span class="text-lg font-medium text-indigo-100">Siswa</span></h4>
                <p class="text-sm text-indigo-50 font-semibold tracking-wide mb-6 relative z-10">Total Anak Didik Aktif</p>
                
                <div class="flex items-center text-xs text-white/90 font-bold group-hover:text-white transition-colors relative z-10">
                    Kelola Data <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </div>

            <!-- Card 2 (Purple-Indigo) -->
            <div class="bg-gradient-to-br from-purple-500 to-indigo-600 p-6 rounded-[2rem] shadow-[0_10px_40px_-10px_rgba(147,51,234,0.4)] hover:-translate-y-2 hover:shadow-[0_20px_50px_-10px_rgba(147,51,234,0.5)] transition-all duration-300 relative overflow-hidden group cursor-pointer" onclick="window.location.href='{{ route('admin.teachers') }}'">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/20 rounded-full blur-2xl -mr-10 -mt-10 transition-transform duration-500 group-hover:scale-150"></div>
                <i class="fa-solid fa-chalkboard-user absolute -right-2 -bottom-4 text-[8rem] text-white/20 group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500 drop-shadow-xl"></i>
                
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/30 shadow-inner group-hover:bg-white transition-colors duration-300 relative z-10">
                        <i class="fa-solid fa-chalkboard-user text-2xl text-white group-hover:text-purple-500 transition-colors duration-300"></i>
                    </div>
                    <span class="bg-white/20 text-white text-[10px] font-bold px-3 py-1 rounded-full backdrop-blur-sm border border-white/10 shadow-sm relative z-10">Pengajar</span>
                </div>
                
                <h4 class="text-5xl font-black text-white mb-1 tracking-tight drop-shadow-md relative z-10">{{ $totalGuru }} <span class="text-lg font-medium text-purple-100">Guru</span></h4>
                <p class="text-sm text-purple-50 font-semibold tracking-wide mb-6 relative z-10">Total Guru Calistung</p>
                
                <div class="flex items-center text-xs text-white/90 font-bold group-hover:text-white transition-colors relative z-10">
                    Kelola Data <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </div>

            <!-- Card 3 (Blue-Cyan) -->
            <div class="bg-gradient-to-br from-[#3b82f6] to-[#06b6d4] p-6 rounded-[2rem] shadow-[0_10px_40px_-10px_rgba(59,130,246,0.4)] hover:-translate-y-2 hover:shadow-[0_20px_50px_-10px_rgba(59,130,246,0.5)] transition-all duration-300 relative overflow-hidden group cursor-pointer" onclick="window.location.href='{{ route('admin.parents') }}'">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -mr-10 -mt-10 transition-transform duration-500 group-hover:scale-150"></div>
                <i class="fa-solid fa-users absolute -right-2 -bottom-4 text-[8rem] text-white/10 group-hover:scale-110 group-hover:-rotate-3 transition-transform duration-500 drop-shadow-xl"></i>
                
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/30 shadow-inner group-hover:bg-white transition-colors duration-300 relative z-10">
                        <i class="fa-solid fa-house-chimney-user text-2xl text-white group-hover:text-blue-500 transition-colors duration-300"></i>
                    </div>
                    <span class="bg-white/20 text-white text-[10px] font-bold px-3 py-1 rounded-full backdrop-blur-sm border border-white/10 shadow-sm relative z-10">Orang Tua</span>
                </div>
                
                <h4 class="text-5xl font-black text-white mb-1 tracking-tight drop-shadow-md relative z-10">{{ $totalWali }} <span class="text-lg font-medium text-blue-100">Wali</span></h4>
                <p class="text-sm text-blue-50 font-semibold tracking-wide mb-6 relative z-10">Total Akun Orang Tua</p>
                
                <div class="flex items-center text-xs text-white/90 font-bold group-hover:text-white transition-colors relative z-10">
                    Kelola Data <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-12 gap-6 mb-8">
            <div class="col-span-7 bg-white dark:bg-slate-800 dark:border-slate-700 p-6 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm">
                <div class="flex justify-between items-center mb-4">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-file-shield text-amber-500"></i>
                        <h3 class="font-bold text-sm text-gray-800 dark:text-slate-100">Validasi Laporan Perkembangan (Butuh Persetujuan)</h3>
                    </div>
                    <span class="text-[10px] bg-amber-50 text-amber-700 px-2 py-0.5 rounded font-bold">{{ $pendingValidations->count() }} Tertunda</span>
                </div>
                <div class="overflow-x-auto text-xs">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 dark:bg-slate-900/50 text-gray-500 dark:text-slate-400 font-semibold border-b">
                                <th class="p-3">Nama Anak</th>
                                <th class="p-3">Dibuat Oleh</th>
                                <th class="p-3">Periode</th>
                                <th class="p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-gray-600 dark:text-slate-300">
                            @if($pendingValidations->isEmpty())
                                <tr>
                                    <td colspan="4" class="p-3 text-center text-gray-400 italic">Tidak ada laporan yang butuh persetujuan.</td>
                                </tr>
                            @else
                                @foreach($pendingValidations as $progress)
                                <tr>
                                    <td class="p-3 font-medium text-gray-800 dark:text-slate-100">{{ $progress->student->name }}</td>
                                    <td class="p-3">{{ $progress->teacher ? $progress->teacher->name : 'Guru' }}</td>
                                     <td class="p-3"><span class="px-2 py-0.5 bg-blue-50 text-blue-700 rounded text-[10px]">{{ $progress->period }}</span></td>
                                     <td class="p-3 text-center">
                                         <a href="{{ route('admin.validations') }}" class="bg-[#4f46e5] hover:bg-[#4338ca] text-white px-2 py-1 rounded shadow-sm text-[10px]"><i class="fa-solid fa-signature"></i> Validasi</a>
                                     </td>
                                </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-span-5 bg-white dark:bg-slate-800 dark:border-slate-700 p-6 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm">
                <div class="flex justify-between items-center mb-4">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-money-bill-wave text-indigo-600"></i>
                        <h3 class="font-bold text-sm text-gray-800 dark:text-slate-100">Monitor Status Pembayaran SPP</h3>
                    </div>
                </div>
                <div class="space-y-3 text-xs">
                    @if($pendingPayments->isEmpty())
                        <div class="p-4 text-center text-gray-400 italic bg-slate-50 dark:bg-slate-900 rounded-xl">Tidak ada konfirmasi transfer baru.</div>
                    @else
                        @foreach($pendingPayments as $payment)
                        <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-900 rounded-xl border border-gray-100 dark:border-slate-700">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-amber-100 text-amber-700 rounded-full flex items-center justify-center"><i class="fa-solid fa-clock"></i></div>
                                <div>
                                    <h4 class="font-bold text-gray-700 dark:text-slate-200">Wali: {{ $payment->student->parent ? $payment->student->parent->father_name : 'Wali' }}</h4>
                                    <p class="text-gray-400 text-[10px]">{{ $payment->billing_period }} - Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <a href="{{ route('admin.payments') }}" class="text-[10px] font-bold text-amber-700 bg-amber-100 px-2 py-0.5 rounded hover:bg-amber-200 transition">VERIFIKASI</a>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </section>

        <section class="bg-white dark:bg-slate-800 dark:border-slate-700 p-6 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-folder-open text-blue-600"></i>
                    <h3 class="font-bold text-sm text-gray-800 dark:text-slate-100">Laporan Aktivitas Belajar Anak Keseluruhan (Global)</h3>
                </div>
                
            </div>
            <div class="overflow-x-auto text-xs">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-gray-500 dark:text-slate-400 font-semibold border-b">
                            <th class="p-3">ID Siswa</th>
                            <th class="p-3">Nama Siswa</th>
                            <th class="p-3 text-center">Membaca</th>
                            <th class="p-3 text-center">Menulis</th>
                            <th class="p-3 text-center">Berhitung</th>
                            <th class="p-3">Keterangan Catatan Akhir Guru</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-gray-600 dark:text-slate-300">
                        @if($globalReports->isEmpty())
                            <tr>
                                <td colspan="6" class="p-3 text-center text-gray-400 italic">Belum ada rekap laporan perkembangan.</td>
                            </tr>
                        @else
                            @foreach($globalReports as $report)
                            <tr>
                                <td class="p-3 text-gray-400 font-mono">#{{ $report->student->student_code }}</td>
                                <td class="p-3 font-semibold text-gray-800 dark:text-slate-100">{{ $report->student->name }}</td>
                                <td class="p-3 text-center">
                                    <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 font-bold rounded">
                                        {{ $report->rating_membaca }}
                                    </span>
                                </td>
                                <td class="p-3 text-center">
                                    <span class="px-2 py-0.5 bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300 font-bold rounded">
                                        {{ $report->rating_menulis }}
                                    </span>
                                </td>
                                <td class="p-3 text-center">
                                    <span class="px-2 py-0.5 bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300 font-bold rounded">
                                        {{ $report->rating_berhitung }}
                                    </span>
                                </td>
                                <td class="p-3 text-gray-400 dark:text-slate-400">"{{ $report->general_comments }}"</td>
                            </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </section>

    </main>
    <script>
        // Check theme on load
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        // Toggle theme
        document.addEventListener('DOMContentLoaded', () => {
            const themeToggleBtn = document.getElementById('themeToggle');
            if(themeToggleBtn) {
                themeToggleBtn.addEventListener('click', () => {
                    document.documentElement.classList.toggle('dark');
                    if (document.documentElement.classList.contains('dark')) {
                        localStorage.theme = 'dark';
                    } else {
                        localStorage.theme = 'light';
                    }
                });
            }
        });
    </script>
</body>
</html>