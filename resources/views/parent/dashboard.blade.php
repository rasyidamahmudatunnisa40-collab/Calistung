<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Monitoring Perkembangan Anak Calistung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' }</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        .main-bg {
            background-color: #f0f4ff;
            background-image:
                radial-gradient(ellipse at 10% 0%, rgba(99,102,241,0.08) 0%, transparent 60%),
                radial-gradient(ellipse at 90% 10%, rgba(168,85,247,0.06) 0%, transparent 50%);
        }
        .dark .main-bg {
            background-color: #0f172a;
            background-image:
                radial-gradient(ellipse at 10% 0%, rgba(99,102,241,0.12) 0%, transparent 60%),
                radial-gradient(ellipse at 90% 10%, rgba(168,85,247,0.08) 0%, transparent 50%);
        }

        /* Header greeting gradient text */
        .greeting-name {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .dark .greeting-name {
            background: linear-gradient(135deg, #818cf8, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Rating badge */
        .rating-badge {
            width: 44px; height: 44px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 13px;
        }

        /* Stat card hover */
        .stat-card { transition: transform 0.2s, box-shadow 0.2s; }
        .stat-card:hover { transform: translateY(-2px); }

        /* Subtle card shine */
        .card-shine {
            position: relative;
            overflow: hidden;
        }
        .card-shine::before {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 120px; height: 120px;
            background: radial-gradient(circle, rgba(99,102,241,0.06), transparent 70%);
            pointer-events: none;
        }
    </style>
</head>
<body class="flex bg-[#f0f4ff] dark:bg-slate-900 transition-colors duration-300">

    @include('parent.sidebar')

    <main class="flex-1 ml-64 min-h-screen main-bg">

        {{-- ===== HEADER ===== --}}
        <header class="sticky top-0 z-20 backdrop-blur-md bg-white/70 dark:bg-slate-900/80 border-b border-white/60 dark:border-slate-800 px-8 py-4">
            <div class="flex justify-between items-center">
                {{-- Greeting --}}
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xl">👋</span>
                        <h2 class="text-xl font-bold text-gray-800 dark:text-slate-100 tracking-tight">
                            Selamat pagi,
                            <span class="greeting-name">Ayah {{ $parent->father_name }}</span>
                        </h2>
                    </div>
                    @if($students->isNotEmpty() && $activeStudent)
                    <div class="flex items-center gap-2 mt-1 ml-7">
                        <p class="text-xs text-gray-400 dark:text-slate-500">Memantau:</p>
                        <form action="" method="GET" id="studentSelectForm">
                            <select name="student_id" onchange="this.form.submit()"
                                class="bg-indigo-50 dark:bg-slate-800 text-xs font-bold text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-slate-700 rounded-lg px-2 py-1 cursor-pointer focus:outline-none focus:ring-2 focus:ring-indigo-300">
                                @foreach($students as $std)
                                    <option value="{{ $std->id }}" {{ $activeStudent->id == $std->id ? 'selected' : '' }}>{{ $std->name }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                    @else
                    <p class="text-xs text-gray-400 dark:text-slate-500 mt-1 ml-7">Belum ada data anak terhubung.</p>
                    @endif
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-3">
                    {{-- Notification --}}
                    <button class="relative w-9 h-9 rounded-xl bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 flex items-center justify-center text-gray-400 hover:text-indigo-500 dark:text-slate-400 transition shadow-sm">
                        <i class="fa-regular fa-bell text-base"></i>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border-2 border-white dark:border-slate-800"></span>
                    </button>

                    {{-- Theme toggle --}}
                    <button id="themeToggle" class="w-9 h-9 rounded-xl bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 shadow-sm flex items-center justify-center text-gray-400 dark:text-amber-400 hover:text-indigo-500 dark:hover:text-amber-300 transition">
                        <i class="fa-solid fa-moon dark:hidden text-base"></i>
                        <i class="fa-solid fa-sun hidden dark:block text-base"></i>
                    </button>

                    {{-- User --}}
                    <div class="flex items-center gap-2.5 bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 py-1.5 pl-1.5 pr-3 rounded-xl shadow-sm cursor-pointer hover:border-indigo-200 dark:hover:border-slate-600 transition">
                        <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-violet-600 text-white rounded-lg flex items-center justify-center font-bold text-xs">
                            {{ substr($parent->father_name, 0, 2) }}
                        </div>
                        <div>
                            <p class="font-bold text-xs text-gray-700 dark:text-slate-200 leading-tight">Orang Tua</p>
                            <p class="text-[10px] text-gray-400 dark:text-slate-500 leading-tight">{{ Str::limit($parent->father_name, 14) }} <i class="fa-solid fa-chevron-down text-[8px]"></i></p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="px-8 py-7">

            @if(!$activeStudent)
                <div class="bg-white dark:bg-slate-800 p-10 rounded-3xl text-center shadow-sm border border-gray-100 dark:border-slate-700">
                    <div class="w-16 h-16 bg-gray-100 dark:bg-slate-700 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-user-slash text-2xl text-gray-300 dark:text-slate-500"></i>
                    </div>
                    <p class="text-gray-500 dark:text-slate-400 font-semibold">Belum ada siswa yang terhubung dengan akun Anda.</p>
                </div>
            @else

            {{-- ===== BARIS 1: PROFIL + RINGKASAN ===== --}}
            <section class="grid grid-cols-12 gap-5 mb-5">

                {{-- Kartu Profil Anak --}}
                <div class="col-span-7 bg-white dark:bg-slate-800 rounded-3xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden card-shine">
                    {{-- Top accent bar --}}
                    <div class="h-1.5 w-full bg-gradient-to-r from-indigo-500 via-violet-500 to-pink-400"></div>

                    <div class="p-6">
                        <div class="flex gap-5 items-start">
                            {{-- Avatar --}}
                            <div class="relative shrink-0">
                                <img src="{{ $activeStudent->photo ? asset('storage/' . $activeStudent->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($activeStudent->name) . '&background=818cf8&color=fff&bold=true' }}"
                                    class="w-20 h-20 rounded-2xl object-cover ring-4 ring-indigo-50 dark:ring-slate-700">
                                <span class="absolute -bottom-1 -right-1 w-5 h-5 bg-emerald-400 rounded-full border-2 border-white dark:border-slate-800"></span>
                            </div>

                            {{-- Info utama --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <h3 class="text-lg font-bold text-gray-800 dark:text-slate-100 leading-tight">{{ $activeStudent->name }}</h3>
                                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-indigo-500 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/30 px-2 py-0.5 rounded-full mt-0.5">
                                            <i class="fa-solid fa-id-badge text-[9px]"></i>
                                            {{ $activeStudent->student_code }}
                                        </span>
                                    </div>
                                    <span class="shrink-0 text-[10px] font-bold bg-violet-50 dark:bg-violet-900/30 text-violet-600 dark:text-violet-400 px-2.5 py-1 rounded-full border border-violet-100 dark:border-violet-800">
                                        {{ $activeStudent->class_group }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-400 dark:text-slate-500 mt-1.5">
                                    <i class="fa-regular fa-clock mr-1"></i>Paket: <span class="font-semibold text-gray-600 dark:text-slate-300">{{ $activeStudent->schedule_package }}</span>
                                </p>

                                {{-- Rating Calistung --}}
                                <div class="flex items-center gap-3 mt-4">
                                    <div class="flex-1 bg-gradient-to-br from-blue-50 to-blue-100/50 dark:from-blue-900/20 dark:to-blue-900/10 rounded-2xl p-3 text-center border border-blue-100 dark:border-blue-900/30">
                                        <div class="rating-badge bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 mx-auto mb-1.5">
                                            {{ $latestProgress ? $latestProgress->rating_membaca : '-' }}
                                        </div>
                                        <p class="text-[10px] font-semibold text-blue-600 dark:text-blue-400">Membaca</p>
                                    </div>
                                    <div class="flex-1 bg-gradient-to-br from-emerald-50 to-emerald-100/50 dark:from-emerald-900/20 dark:to-emerald-900/10 rounded-2xl p-3 text-center border border-emerald-100 dark:border-emerald-900/30">
                                        <div class="rating-badge bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 mx-auto mb-1.5">
                                            {{ $latestProgress ? $latestProgress->rating_menulis : '-' }}
                                        </div>
                                        <p class="text-[10px] font-semibold text-emerald-600 dark:text-emerald-400">Menulis</p>
                                    </div>
                                    <div class="flex-1 bg-gradient-to-br from-amber-50 to-amber-100/50 dark:from-amber-900/20 dark:to-amber-900/10 rounded-2xl p-3 text-center border border-amber-100 dark:border-amber-900/30">
                                        <div class="rating-badge bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-300 mx-auto mb-1.5">
                                            {{ $latestProgress ? $latestProgress->rating_berhitung : '-' }}
                                        </div>
                                        <p class="text-[10px] font-semibold text-amber-600 dark:text-amber-400">Berhitung</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Divider --}}
                            <div class="w-px self-stretch bg-gray-100 dark:bg-slate-700"></div>

                            {{-- Info kontak --}}
                            <div class="flex-1 space-y-3.5 min-w-0">
                                <div class="flex items-start gap-2.5">
                                    <div class="w-7 h-7 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-500 rounded-lg flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-user text-[11px]"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] text-gray-400 dark:text-slate-500">Nama Ibu</p>
                                        <p class="text-xs font-bold text-gray-700 dark:text-slate-200 truncate">{{ $parent->mother_name }}</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-2.5">
                                    <div class="w-7 h-7 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-500 rounded-lg flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-phone text-[11px]"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] text-gray-400 dark:text-slate-500">No. Telepon</p>
                                        <p class="text-xs font-bold text-gray-700 dark:text-slate-200">{{ $parent->phone }}</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-2.5">
                                    <div class="w-7 h-7 bg-rose-50 dark:bg-rose-900/30 text-rose-500 rounded-lg flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-location-dot text-[11px]"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] text-gray-400 dark:text-slate-500">Alamat</p>
                                        <p class="text-xs font-bold text-gray-700 dark:text-slate-200 line-clamp-2">{{ $parent->address }}</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-2.5">
                                    <div class="w-7 h-7 bg-violet-50 dark:bg-violet-900/30 text-violet-500 rounded-lg flex items-center justify-center shrink-0">
                                        <i class="fa-regular fa-calendar-days text-[11px]"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] text-gray-400 dark:text-slate-500">Tanggal Masuk</p>
                                        <p class="text-xs font-bold text-gray-700 dark:text-slate-200">{{ \Carbon\Carbon::parse($activeStudent->entry_date)->translatedFormat('d F Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kartu Ringkasan Evaluasi --}}
                <div class="col-span-5 bg-white dark:bg-slate-800 rounded-3xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden card-shine">
                    <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-orange-400 to-rose-400"></div>
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-5">
                            <div>
                                <h3 class="font-bold text-sm text-gray-800 dark:text-slate-100">Ringkasan Evaluasi</h3>
                                <p class="text-[10px] text-gray-400 dark:text-slate-500 mt-0.5">Pencapaian terakhir anak</p>
                            </div>
                            <a href="{{ route('parent.reports', ['student_id' => $activeStudent->id]) }}"
                                class="text-[10px] font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 flex items-center gap-1 bg-indigo-50 dark:bg-indigo-900/30 px-2.5 py-1 rounded-lg transition">
                                Selengkapnya <i class="fa-solid fa-arrow-right text-[9px]"></i>
                            </a>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            {{-- Membaca --}}
                            <div class="stat-card bg-blue-50/60 dark:bg-blue-900/10 rounded-2xl p-4 border border-blue-100/80 dark:border-blue-900/30">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-300 rounded-xl flex items-center justify-center text-sm">
                                        <i class="fa-solid fa-book-open"></i>
                                    </div>
                                    <span class="text-[9px] font-bold text-blue-500 dark:text-blue-400 bg-blue-100 dark:bg-blue-900/40 px-1.5 py-0.5 rounded-md">Lancar</span>
                                </div>
                                <h4 class="text-3xl font-bold text-blue-700 dark:text-blue-300">{{ $readCount }}</h4>
                                <p class="text-[10px] font-semibold text-blue-500 dark:text-blue-400 mt-0.5">Membaca</p>
                            </div>

                            {{-- Menulis --}}
                            <div class="stat-card bg-emerald-50/60 dark:bg-emerald-900/10 rounded-2xl p-4 border border-emerald-100/80 dark:border-emerald-900/30">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="w-8 h-8 bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-300 rounded-xl flex items-center justify-center text-sm">
                                        <i class="fa-solid fa-pen-fancy"></i>
                                    </div>
                                    <span class="text-[9px] font-bold text-emerald-500 dark:text-emerald-400 bg-emerald-100 dark:bg-emerald-900/40 px-1.5 py-0.5 rounded-md">Lancar</span>
                                </div>
                                <h4 class="text-3xl font-bold text-emerald-700 dark:text-emerald-300">{{ $writeCount }}</h4>
                                <p class="text-[10px] font-semibold text-emerald-500 dark:text-emerald-400 mt-0.5">Menulis</p>
                            </div>

                            {{-- Berhitung --}}
                            <div class="stat-card bg-amber-50/60 dark:bg-amber-900/10 rounded-2xl p-4 border border-amber-100/80 dark:border-amber-900/30">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="w-8 h-8 bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-300 rounded-xl flex items-center justify-center text-sm">
                                        <i class="fa-solid fa-shapes"></i>
                                    </div>
                                    <span class="text-[9px] font-bold text-amber-500 dark:text-amber-400 bg-amber-100 dark:bg-amber-900/40 px-1.5 py-0.5 rounded-md">Lancar</span>
                                </div>
                                <h4 class="text-3xl font-bold text-amber-700 dark:text-amber-300">{{ $countCount }}</h4>
                                <p class="text-[10px] font-semibold text-amber-500 dark:text-amber-400 mt-0.5">Berhitung</p>
                            </div>

                            {{-- Evaluasi Terakhir --}}
                            <div class="stat-card bg-violet-50/60 dark:bg-violet-900/10 rounded-2xl p-4 border border-violet-100/80 dark:border-violet-900/30">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="w-8 h-8 bg-violet-100 dark:bg-violet-900/40 text-violet-600 dark:text-violet-300 rounded-xl flex items-center justify-center text-sm">
                                        <i class="fa-solid fa-arrow-trend-up"></i>
                                    </div>
                                    <span class="text-[9px] font-bold text-violet-500 dark:text-violet-400 bg-violet-100 dark:bg-violet-900/40 px-1.5 py-0.5 rounded-md">Rating</span>
                                </div>
                                <h4 class="text-3xl font-bold text-violet-700 dark:text-violet-300">
                                    {{ $latestProgress ? $latestProgress->rating_membaca : '-' }}
                                </h4>
                                <p class="text-[10px] font-semibold text-violet-500 dark:text-violet-400 mt-0.5">Evaluasi Terakhir</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ===== BARIS 2: PEMBAYARAN + TIPS ===== --}}
            <section class="grid grid-cols-12 gap-5 mb-5">
                {{-- Status Pembayaran --}}
                <div id="dashboardPaymentContainer" class="col-span-5 bg-white dark:bg-slate-800 rounded-3xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden card-shine flex flex-col">
                    <div class="h-1.5 w-full bg-gradient-to-r from-red-400 via-rose-400 to-pink-400"></div>
                    <div class="p-6 flex flex-col flex-1">
                        @if($currentPayment)
                        @php
                            $pDueDateDay = $currentPayment->student->entry_date ? \Carbon\Carbon::parse($currentPayment->student->entry_date)->day : 25;
                            $pBillingPeriodParts = explode(' ', $currentPayment->billing_period);
                            $pMonthName = $pBillingPeriodParts[0] ?? '';
                            $pYear = $pBillingPeriodParts[1] ?? now()->year;

                            $pMonthsMap = [
                                'Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4,
                                'Mei' => 5, 'Juni' => 6, 'Juli' => 7, 'Agustus' => 8,
                                'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12,
                            ];
                            $pMonthNumber = $pMonthsMap[$pMonthName] ?? now()->month;
                            $pDueDate = \Carbon\Carbon::createFromDate($pYear, $pMonthNumber, $pDueDateDay)->startOfDay();
                            $pIsPastDue = now()->startOfDay()->gt($pDueDate);
                        @endphp
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="font-bold text-sm text-gray-800 dark:text-slate-100">Status Pembayaran SPP</h3>
                                <p class="text-[10px] text-gray-400 dark:text-slate-500 mt-0.5">{{ $currentPayment->billing_period }}</p>
                            </div>
                            @if($currentPayment->status == 'Lunas')
                                <span class="text-[10px] font-bold bg-emerald-50 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 px-2.5 py-1 rounded-full border border-emerald-100 dark:border-emerald-900">Lunas</span>
                            @elseif($currentPayment->status == 'Menunggu Verifikasi')
                                <span class="text-[10px] font-bold bg-amber-50 dark:bg-amber-950 text-amber-600 dark:text-amber-400 px-2.5 py-1 rounded-full border border-amber-100 dark:border-amber-900">Menunggu Verifikasi</span>
                            @elseif($currentPayment->status == 'Jatuh Tempo' || ($currentPayment->status == 'Belum Bayar' && $pIsPastDue))
                                <span class="text-[10px] font-bold bg-red-50 dark:bg-red-950 text-red-600 dark:text-red-400 px-2.5 py-1 rounded-full border border-red-100 dark:border-red-900">Jatuh Tempo</span>
                            @else
                                <span class="text-[10px] font-bold bg-red-50 dark:bg-red-950 text-red-600 dark:text-red-400 px-2.5 py-1 rounded-full border border-red-100 dark:border-red-900">Belum Lunas</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-4 bg-rose-50/60 dark:bg-rose-900/10 border border-rose-100 dark:border-rose-900/30 p-4 rounded-2xl mb-4">
                            <div class="w-11 h-11 bg-red-100 dark:bg-red-900/40 text-red-500 dark:text-red-300 rounded-xl flex items-center justify-center text-lg shrink-0">
                                <i class="fa-solid fa-wallet"></i>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 dark:text-slate-500">Total Tagihan</p>
                                <p class="font-bold text-red-500 dark:text-red-400 text-xl">Rp {{ number_format($currentPayment->amount, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <p class="text-xs text-gray-500 dark:text-slate-400 leading-relaxed">
                            Status: <span class="font-bold text-gray-700 dark:text-slate-200">{{ ($currentPayment->status == 'Belum Bayar' && $pIsPastDue) ? 'Jatuh Tempo' : $currentPayment->status }}</span>
                            @if($currentPayment->payment_date)
                                <span class="mx-1.5 text-gray-300">•</span>
                                Bayar: <span class="font-bold text-gray-700 dark:text-slate-200">{{ \Carbon\Carbon::parse($currentPayment->payment_date)->translatedFormat('d F Y') }}</span>
                            @endif
                        </p>

                        <div class="mt-auto pt-4">
                            @if($currentPayment->status == 'Belum Bayar' || $currentPayment->status == 'Jatuh Tempo')
                                <a href="{{ route('parent.payments', ['student_id' => $activeStudent->id]) }}"
                                    class="w-full text-center py-2.5 bg-gradient-to-r from-red-500 to-rose-500 hover:from-red-600 hover:to-rose-600 text-white text-xs font-bold rounded-xl shadow-sm transition block">
                                    <i class="fa-solid fa-credit-card mr-1.5"></i>Bayar Sekarang
                                </a>
                            @else
                                <a href="{{ route('parent.payments', ['student_id' => $activeStudent->id]) }}"
                                    class="w-full text-center py-2.5 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white text-xs font-bold rounded-xl shadow-sm transition block">
                                    <i class="fa-solid fa-receipt mr-1.5"></i>Detail Pembayaran
                                </a>
                            @endif
                        </div>
                        @else
                        <div>
                            <h3 class="font-bold text-sm text-gray-800 dark:text-slate-100 mb-2">Status Pembayaran SPP</h3>
                            <p class="text-xs text-gray-500 dark:text-slate-400">Belum ada tagihan aktif bulan ini.</p>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Banner Tips --}}
                <div class="col-span-7 bg-gradient-to-br from-indigo-50 to-violet-50/50 dark:from-indigo-950/30 dark:to-violet-950/20 border border-indigo-100 dark:border-indigo-900/50 rounded-3xl p-6 flex items-center gap-5 relative overflow-hidden">
                    {{-- Decorative circle --}}
                    <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-indigo-100/50 dark:bg-indigo-900/20 rounded-full pointer-events-none"></div>
                    <div class="absolute right-10 -top-4 w-16 h-16 bg-violet-100/40 dark:bg-violet-900/10 rounded-full pointer-events-none"></div>

                    <button class="absolute top-4 right-4 w-6 h-6 text-gray-300 hover:text-gray-500 dark:text-slate-600 dark:hover:text-slate-400 transition flex items-center justify-center rounded-lg hover:bg-white/50 dark:hover:bg-slate-800/50">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>

                    <div class="w-14 h-14 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-300 rounded-2xl flex items-center justify-center text-2xl shrink-0 shadow-sm">
                        <i class="fa-regular fa-lightbulb"></i>
                    </div>
                    <div class="relative z-10">
                        <span class="text-[9px] font-bold uppercase tracking-widest text-indigo-400 dark:text-indigo-500">Tips Parenting</span>
                        <h3 class="font-bold text-sm text-indigo-900 dark:text-indigo-200 mt-0.5 mb-2">Tips untuk Orang Tua</h3>
                        <p class="text-xs text-indigo-700 dark:text-indigo-400 leading-relaxed">
                            Luangkan waktu <span class="font-bold">15 menit setiap hari</span> untuk membaca bersama anak di rumah.<br>
                            Dukungan Anda sangat berpengaruh pada perkembangan anak.
                        </p>
                    </div>
                </div>
            </section>

            @endif
        </div>
    </main>

    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('themeToggle');
            if (btn) {
                btn.addEventListener('click', () => {
                    document.documentElement.classList.toggle('dark');
                    localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
                });
            }
        });

        function pollDashboardPaymentStatus() {
            fetch(window.location.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.text())
                .then(html => {
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const cur = document.getElementById('dashboardPaymentContainer');
                    const nw = doc.getElementById('dashboardPaymentContainer');
                    if (cur && nw && cur.innerHTML !== nw.innerHTML) cur.innerHTML = nw.innerHTML;
                })
                .catch(e => console.warn(e));
        }
        setInterval(pollDashboardPaymentStatus, 4000);
    </script>
</body>
</html>