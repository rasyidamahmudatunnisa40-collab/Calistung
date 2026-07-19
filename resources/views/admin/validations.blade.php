<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Validasi Laporan Perkembangan - Panel Admin</title>
    @include('partials.pwa-head')
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' }</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }

        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .dark ::-webkit-scrollbar-thumb { background: #475569; }

        .bg-waves {
            background-color: #eff6ff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23dbeafe' fill-opacity='1' d='M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,213.3C672,224,768,224,864,213.3C960,203,1056,181,1152,176C1248,171,1344,181,1392,186.7L1440,192L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z'%3E%3C/path%3E%3Cpath fill='%23bfdbfe' fill-opacity='0.6' d='M0,128L48,144C96,160,192,192,288,197.3C384,203,480,181,576,154.7C672,128,768,96,864,117.3C960,139,1056,213,1152,229.3C1248,245,1344,203,1392,181.3L1440,160L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: top center;
        }

        /* === Refined stat cards === */
        .stat-card { position: relative; }
        .stat-card::before {
            content: '';
            position: absolute;
            left: 0; top: 14px; bottom: 14px;
            width: 4px;
            border-radius: 0 4px 4px 0;
            background: var(--accent-color, #cbd5e1);
            opacity: 0.85;
        }
        .stat-icon { box-shadow: 0 4px 10px -2px rgba(0,0,0,0.08); }

        /* === Pill badges === */
        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.2px;
            white-space: nowrap;
        }
        .badge-pill .dot { width: 5px; height: 5px; border-radius: 50%; flex-shrink: 0; }

        /* === Table polish === */
        .report-row { transition: background-color .15s ease; }
        .table-sticky-head { position: sticky; top: 0; z-index: 5; backdrop-filter: blur(2px); }
    </style>
</head>
<body class="flex bg-[#f8fafc] dark:bg-slate-900 transition-colors duration-300">

    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-waves min-h-screen">
        
        <header class="flex justify-between items-center mb-7">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 tracking-tight">Validasi Laporan Perkembangan</h2>
                <p class="text-sm text-gray-500 dark:text-slate-400 flex items-center gap-1.5 mt-0.5">
                    <i class="fa-solid fa-house text-[11px]"></i> Beranda <i class="fa-solid fa-chevron-right text-[9px] mx-0.5 text-gray-300"></i> <span class="text-indigo-600 dark:text-indigo-400 font-semibold">Validasi Laporan</span>
                </p>
            </div>
            @include('admin.partials.header-profile')
        </header>

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-2xl border border-emerald-100 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-900/50 text-xs font-semibold flex items-center gap-3">
                <i class="fa-solid fa-circle-check text-base"></i> {{ session('success') }}
            </div>
        @endif

        <section class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div id="cardUnvalidated" data-status-value="Belum Validasi" style="--accent-color:#64748b" class="stat-card bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 pl-6 pr-5 py-5 rounded-2xl shadow-sm flex items-center justify-between transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer hover:shadow-md">
                <div class="flex items-center gap-4">
                    <div class="stat-icon w-11 h-11 bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-700 dark:to-slate-700 text-slate-600 dark:text-slate-300 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-file-invoice"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Belum Validasi</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 mt-0.5"><span id="statUnvalidated">{{ $unvalidatedCount }}</span> <span class="text-[10px] font-medium text-slate-400">Laporan</span></h4>
                    </div>
                </div>
            </div>
            <div id="cardWaiting" data-status-value="Tervalidasi" style="--accent-color:#f59e0b" class="stat-card bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 pl-6 pr-5 py-5 rounded-2xl shadow-sm flex items-center justify-between transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer hover:shadow-md">
                <div class="flex items-center gap-4">
                    <div class="stat-icon w-11 h-11 bg-gradient-to-br from-amber-50 to-yellow-100 dark:from-amber-500/10 dark:to-yellow-500/10 text-amber-600 dark:text-amber-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-file-circle-exclamation"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Menunggu Review</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 mt-0.5"><span id="statWaiting">{{ $waitingCount }}</span> <span class="text-[10px] font-medium text-slate-400">Laporan</span></h4>
                    </div>
                </div>
            </div>
            <div id="cardApproved" data-status-value="Disetujui" style="--accent-color:#10b981" class="stat-card bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 pl-6 pr-5 py-5 rounded-2xl shadow-sm flex items-center justify-between transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer hover:shadow-md">
                <div class="flex items-center gap-4">
                    <div class="stat-icon w-11 h-11 bg-gradient-to-br from-emerald-50 to-green-100 dark:from-emerald-500/10 dark:to-green-500/10 text-emerald-600 dark:text-emerald-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-file-circle-check"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Disetujui</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 mt-0.5"><span id="statApproved">{{ $approvedCount }}</span> <span class="text-[10px] font-medium text-slate-400">Laporan</span></h4>
                    </div>
                </div>
            </div>
            <div id="cardRejected" data-status-value="Ditolak" style="--accent-color:#ef4444" class="stat-card bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 pl-6 pr-5 py-5 rounded-2xl shadow-sm flex items-center justify-between transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer hover:shadow-md">
                <div class="flex items-center gap-4">
                    <div class="stat-icon w-11 h-11 bg-gradient-to-br from-red-50 to-rose-100 dark:from-red-500/10 dark:to-rose-500/10 text-red-600 dark:text-red-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-file-circle-xmark"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Ditolak</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 mt-0.5"><span id="statRejected">{{ $rejectedCount }}</span> <span class="text-[10px] font-medium text-slate-400">Laporan</span></h4>
                    </div>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12">
                <div class="bg-white dark:bg-slate-800 dark:border-slate-700 rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-gray-100 dark:border-slate-700 flex flex-wrap gap-3 items-center">
                        <select id="filterType" class="text-xs border border-gray-200 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-gray-600 dark:text-slate-300 bg-gray-50 dark:bg-slate-900/50 outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-500/20 focus:border-indigo-400 transition cursor-pointer w-full sm:w-1/4">
                            <option value="Semua">Semua Jenis Laporan</option>
                            <option value="Harian">Harian</option>
                            <option value="Bulanan">Bulanan</option>
                        </select>
                        <div class="relative flex-1 min-w-[200px]">
                            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" id="searchQuery" placeholder="Cari ID, nama anak, guru, atau orang tua..." class="w-full pl-10 pr-4 py-2.5 text-xs border border-gray-200 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 placeholder-gray-400 transition">
                        </div>
                        <button id="btnFilter" class="bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 hover:from-indigo-600 hover:to-indigo-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2">
                            <i class="fa-solid fa-filter"></i> Filter
                        </button>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="table-sticky-head bg-gray-50/95 dark:bg-slate-900/80 text-gray-500 dark:text-slate-400 border-b border-gray-100 dark:border-slate-700">
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide text-center">No</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide">ID Laporan</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide">Nama Anak</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide">Nama Orang Tua</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide">Guru</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide">Tanggal Laporan</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide">Jenis Laporan</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide">Catatan Orang Tua</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide">Status</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="validationsTableBody" class="text-gray-700 dark:text-slate-200 divide-y divide-gray-50 dark:divide-slate-700/60">
                                @forelse($reports as $r)
                                    @php
                                        $statusMapped = $r->parent_status;
                                        $statusClass = "";
                                        $statusDot = "bg-slate-400";
                                        if ($statusMapped === 'Belum Validasi') {
                                            $statusClass = "bg-slate-50 text-slate-600 border border-slate-200 dark:bg-slate-500/10 dark:text-slate-400 dark:border-slate-500/20";
                                            $statusDot = "bg-slate-400";
                                        } elseif ($statusMapped === 'Tervalidasi') {
                                            $statusClass = "bg-amber-50 text-amber-600 border border-amber-100 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20";
                                            $statusDot = "bg-amber-500";
                                        } elseif ($statusMapped === 'Disetujui') {
                                            $statusClass = "bg-emerald-50 text-emerald-600 border border-emerald-100 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20";
                                            $statusDot = "bg-emerald-500";
                                        } else {
                                            $statusClass = "bg-red-50 text-red-600 border border-red-100 dark:bg-red-500/10 dark:text-red-400 dark:border-red-500/20";
                                            $statusDot = "bg-red-500";
                                        }
                                        $actionBtnText = in_array($statusMapped, ['Belum Validasi', 'Tervalidasi']) ? 'Review' : 'Lihat';
                                        $actionBtnIcon = in_array($statusMapped, ['Belum Validasi', 'Tervalidasi']) ? 'fa-solid fa-magnifying-glass' : 'fa-solid fa-eye';
                                    @endphp
                                    <tr class="report-row hover:bg-indigo-50/40 dark:hover:bg-slate-700/50 transition cursor-pointer"
                                        data-id="{{ $r->id }}"
                                        data-report-id="LPR-{{ sprintf('%03d', $r->id) }}"
                                        data-child-name="{{ strtolower($r->student->name) }}"
                                        data-parent-name="{{ strtolower($r->student->parent ? 'Ayah ' . $r->student->parent->father_name : 'Wali') }}"
                                        data-teacher-name="{{ strtolower($r->teacher->name ?? 'Guru') }}"
                                        data-type="{{ $r->period }}"
                                        data-parent-notes="{{ strtolower($r->parent_notes ?? '') }}"
                                        data-status="{{ $statusMapped }}"
                                        onclick="openReview({{ $r->id }})">
                                        <td class="p-4 text-center text-gray-400 dark:text-slate-500 font-medium">{{ $loop->iteration }}</td>
                                        <td class="p-4">
                                            <span class="badge-pill bg-indigo-50 text-indigo-600 border border-indigo-200 dark:bg-indigo-500/10 dark:text-indigo-400 dark:border-indigo-500/20">LPR-{{ sprintf('%03d', $r->id) }}</span>
                                        </td>
                                        <td class="p-4 font-bold text-gray-800 dark:text-slate-100">{{ $r->student->name }}</td>
                                        <td class="p-4 text-gray-600 dark:text-slate-300 font-medium">{{ $r->student->parent ? 'Ayah ' . $r->student->parent->father_name : 'Wali' }}</td>
                                        <td class="p-4 text-gray-600 dark:text-slate-300 font-medium">{{ $r->teacher->name ?? 'Guru' }}</td>
                                        <td class="p-4 text-gray-600 dark:text-slate-300 font-medium">{{ \Carbon\Carbon::parse($r->assessment_date)->translatedFormat('d M Y') }}</td>
                                        <td class="p-4 text-gray-600 dark:text-slate-300">{{ $r->period }}</td>
                                        <td class="p-4 text-gray-500 dark:text-slate-400 max-w-xs truncate" title="{{ $r->parent_notes ?? 'Belum ada catatan' }}">{{ $r->parent_notes ?? '-' }}</td>
                                        <td class="p-4"><span class="badge-pill {{ $statusClass }}"><span class="dot {{ $statusDot }}"></span>{{ $statusMapped }}</span></td>
                                        <td class="p-4 text-center">
                                            <div class="flex gap-2 justify-center items-center" onclick="event.stopPropagation();">
                                                <button onclick="openReview({{ $r->id }})" class="text-xs border border-indigo-200 dark:border-indigo-900/50 bg-indigo-50 dark:bg-indigo-950/20 hover:bg-indigo-100 dark:hover:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 font-bold px-3 py-1.5 rounded-lg shadow-sm transition flex items-center gap-1.5">
                                                    <i class="{{ $actionBtnIcon }} text-[10px]"></i> {{ $actionBtnText }}
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="p-12 text-center">
                                            <div class="flex flex-col items-center gap-3 text-gray-400 dark:text-slate-500">
                                                <div class="w-14 h-14 rounded-full bg-gray-50 dark:bg-slate-900/50 flex items-center justify-center text-2xl">
                                                    <i class="fa-solid fa-folder-open"></i>
                                                </div>
                                                <p class="font-semibold text-sm text-gray-500 dark:text-slate-400">Tidak ada laporan</p>
                                                <p class="text-[11px]">Laporan baru akan muncul di sini setelah dikirim oleh guru</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 border-t border-gray-100 dark:border-slate-700 flex justify-between items-center text-xs text-gray-500 dark:text-slate-400">
                        <p id="paginationInfo">Menampilkan 1 - 5 dari 5 data</p>
                        <div class="flex items-center gap-1">
                            <button class="w-7 h-7 flex items-center justify-center rounded-lg bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 text-white font-bold">1</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <div id="reviewModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-all duration-300">
        <div class="bg-white dark:bg-slate-800 dark:border-slate-700 rounded-[2rem] p-6 w-full max-w-lg shadow-2xl border border-gray-100 transform transition-all mx-4">
            <div class="flex justify-between items-center mb-6 border-b pb-4 border-gray-100 dark:border-slate-700">
                <div>
                    <h3 class="font-extrabold text-lg text-gray-800 dark:text-slate-100 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center"><i class="fa-solid fa-file-signature text-sm"></i></span> Detail Validasi Laporan
                    </h3>
                    <p class="text-xs text-gray-400 dark:text-slate-500 mt-1.5">Status: <span id="modalReportStatusBadge" class="font-bold"></span></p>
                </div>
                <button id="btnCloseReviewModal" class="text-gray-400 hover:text-red-500 transition-colors p-1.5 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-full"><i class="fa-solid fa-xmark text-xl"></i></button>
            </div>
            
            <div class="space-y-6 max-h-[60vh] overflow-y-auto pr-2">
                <div class="bg-gradient-to-br from-indigo-50/60 to-blue-50/30 dark:bg-slate-900/50 p-5 rounded-[1.5rem] border border-indigo-100/40 dark:border-slate-700/50 grid grid-cols-2 gap-y-4 gap-x-6 text-xs">
                    <div>
                        <span class="text-gray-400 dark:text-slate-500 block mb-1 font-medium">ID Laporan</span>
                        <span id="modalReportId" class="font-bold text-indigo-600 dark:text-indigo-400 text-sm"></span>
                    </div>
                    <div>
                        <span class="text-gray-400 dark:text-slate-500 block mb-1 font-medium">Tanggal & Jenis</span>
                        <span id="modalReportDateType" class="font-semibold text-gray-800 dark:text-slate-200"></span>
                    </div>
                    <div>
                        <span class="text-gray-400 dark:text-slate-500 block mb-1 font-medium">Nama Anak</span>
                        <span id="modalReportChild" class="font-bold text-gray-800 dark:text-slate-200"></span>
                    </div>
                    <div>
                        <span class="text-gray-400 dark:text-slate-500 block mb-1 font-medium">Orang Tua / Wali</span>
                        <span id="modalReportParent" class="font-semibold text-gray-700 dark:text-slate-300"></span>
                    </div>
                    <div class="col-span-2">
                        <span class="text-gray-400 dark:text-slate-500 block mb-1 font-medium">Guru Pengajar</span>
                        <span id="modalReportTeacher" class="font-semibold text-gray-700 dark:text-slate-300"></span>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-xs text-gray-700 dark:text-slate-300 uppercase tracking-wider mb-3 flex items-center gap-1.5"><i class="fa-solid fa-graduation-cap text-indigo-600 dark:text-indigo-400"></i>Hasil Evaluasi Calistung</h4>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-blue-50/60 dark:bg-blue-950/20 p-3 rounded-xl border border-blue-100/60 dark:border-blue-900/30 text-center">
                            <span class="text-[10px] text-blue-500 dark:text-blue-400 font-bold block mb-1 uppercase tracking-wide">Membaca</span>
                            <span id="scoreRead" class="text-lg font-black text-blue-600 dark:text-blue-400"></span>
                        </div>
                        <div class="bg-emerald-50/60 dark:bg-emerald-950/20 p-3 rounded-xl border border-emerald-100/60 dark:border-emerald-900/30 text-center">
                            <span class="text-[10px] text-emerald-500 dark:text-emerald-400 font-bold block mb-1 uppercase tracking-wide">Menulis</span>
                            <span id="scoreWrite" class="text-lg font-black text-emerald-600 dark:text-emerald-400"></span>
                        </div>
                        <div class="bg-amber-50/60 dark:bg-amber-950/20 p-3 rounded-xl border border-amber-100/60 dark:border-amber-900/30 text-center">
                            <span class="text-[10px] text-amber-500 dark:text-amber-400 font-bold block mb-1 uppercase tracking-wide">Berhitung</span>
                            <span id="scoreMath" class="text-lg font-black text-amber-600 dark:text-amber-400"></span>
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-xs text-gray-700 dark:text-slate-300 uppercase tracking-wider mb-2 flex items-center gap-1.5"><i class="fa-solid fa-chalkboard-user text-indigo-600 dark:text-indigo-400"></i>Catatan Guru</h4>
                    <div class="bg-gray-50 dark:bg-slate-900/30 p-4 rounded-2xl border border-gray-100 dark:border-slate-700 italic text-gray-600 dark:text-slate-300 text-xs leading-relaxed">
                        "<span id="modalReportTeacherNotes"></span>"
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-xs text-gray-700 dark:text-slate-300 uppercase tracking-wider mb-2 flex items-center gap-1.5"><i class="fa-solid fa-comments text-indigo-600 dark:text-indigo-400"></i>Catatan / Masukan Orang Tua</h4>
                    <div class="bg-amber-50/40 dark:bg-slate-900/30 p-4 rounded-2xl border border-amber-100/50 dark:border-slate-700 font-medium text-gray-700 dark:text-slate-300 text-xs leading-relaxed">
                        <span id="modalReportParentNotes"></span>
                    </div>
                </div>
            </div>

            <div id="modalActionFooter" class="flex gap-3 pt-5 border-t border-gray-100 dark:border-slate-700 mt-6">
                </div>
        </div>
    </div>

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

        @php
            $mappedReports = $reports->map(function($r) {
                return [
                    'id' => $r->id,
                    'reportId' => 'LPR-' . sprintf('%03d', $r->id),
                    'childName' => $r->student->name,
                    'parentName' => $r->student->parent ? 'Ayah ' . $r->student->parent->father_name : 'Wali',
                    'teacherName' => $r->teacher->name ?? 'Guru',
                    'date' => \Carbon\Carbon::parse($r->assessment_date)->translatedFormat('d M Y'),
                    'type' => $r->period,
                    'parentNotes' => $r->parent_notes ?? 'Belum ada catatan.',
                    'teacherNotes' => $r->general_comments ?? 'Tidak ada catatan.',
                    'scoreRead' => $r->rating_membaca,
                    'scoreWrite' => $r->rating_menulis,
                    'scoreMath' => $r->rating_berhitung,
                    'status' => $r->parent_status
                ];
            });
        @endphp

        const reports = @json($mappedReports);

        let activeStatusFilter = 'Semua';

        function updateCardStyles() {
            const cardStyles = {
                'Belum Validasi': {
                    active: ['border-slate-400', 'dark:border-slate-500', 'ring-2', 'ring-slate-200', 'dark:ring-slate-800', 'bg-slate-50/50', 'dark:bg-slate-700/30'],
                    inactive: ['bg-white', 'dark:bg-slate-800', 'border-gray-100', 'dark:border-slate-700']
                },
                'Tervalidasi': {
                    active: ['border-amber-400', 'dark:border-amber-500', 'ring-2', 'ring-amber-100', 'dark:ring-amber-900/30', 'bg-amber-50/50', 'dark:bg-slate-700/30'],
                    inactive: ['bg-white', 'dark:bg-slate-800', 'border-gray-100', 'dark:border-slate-700']
                },
                'Disetujui': {
                    active: ['border-emerald-400', 'dark:border-emerald-500', 'ring-2', 'ring-emerald-100', 'dark:ring-emerald-900/30', 'bg-emerald-50/50', 'dark:bg-slate-700/30'],
                    inactive: ['bg-white', 'dark:bg-slate-800', 'border-gray-100', 'dark:border-slate-700']
                },
                'Ditolak': {
                    active: ['border-red-400', 'dark:border-red-500', 'ring-2', 'ring-red-100', 'dark:ring-red-900/30', 'bg-red-50/50', 'dark:bg-slate-700/30'],
                    inactive: ['bg-white', 'dark:bg-slate-800', 'border-gray-100', 'dark:border-slate-700']
                }
            };

            document.querySelectorAll('.stat-card').forEach(card => {
                const cardStatus = card.getAttribute('data-status-value');
                
                // Clear all active/inactive classes first
                Object.values(cardStyles).forEach(style => {
                    card.classList.remove(...style.active);
                    card.classList.remove(...style.inactive);
                });

                if (cardStatus === activeStatusFilter) {
                    card.classList.add(...cardStyles[cardStatus].active);
                } else {
                    card.classList.add(...cardStyles[cardStatus].inactive);
                }
            });
        }

        function renderTable() {
            const typeFilter = document.getElementById('filterType').value;
            const search = document.getElementById('searchQuery').value.toLowerCase().trim();

            let visibleCount = 0;
            document.querySelectorAll('.report-row').forEach(row => {
                const status = row.getAttribute('data-status');
                const child = row.getAttribute('data-child-name');
                const parent = row.getAttribute('data-parent-name');
                const teacher = row.getAttribute('data-teacher-name');
                const reportId = row.getAttribute('data-report-id').toLowerCase();
                const notes = row.getAttribute('data-parent-notes');
                const type = row.getAttribute('data-type');
                
                const matchStatus = (activeStatusFilter === 'Semua' || status === activeStatusFilter);
                const matchType = (typeFilter === 'Semua' || type === typeFilter);
                const matchSearch = (!search || 
                    child.includes(search) || 
                    parent.includes(search) || 
                    teacher.includes(search) ||
                    reportId.includes(search) ||
                    notes.includes(search)
                );

                if (matchStatus && matchType && matchSearch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            document.getElementById('paginationInfo').textContent = `Menampilkan 1 - ${visibleCount} dari ${visibleCount} data`;
        }

        let activeReviewId = null;

        window.openReview = function(id) {
            const r = reports.find(item => item.id === id);
            if (!r) return;

            activeReviewId = id;

            document.getElementById('modalReportId').textContent = r.reportId;
            document.getElementById('modalReportDateType').textContent = `${r.date} (${r.type})`;
            document.getElementById('modalReportChild').textContent = r.childName;
            document.getElementById('modalReportParent').textContent = r.parentName;
            document.getElementById('modalReportTeacher').textContent = r.teacherName;
            
            document.getElementById('scoreRead').textContent = r.scoreRead;
            document.getElementById('scoreWrite').textContent = r.scoreWrite;
            document.getElementById('scoreMath').textContent = r.scoreMath;
            document.getElementById('modalReportTeacherNotes').textContent = r.teacherNotes;
            document.getElementById('modalReportParentNotes').textContent = r.parentNotes;

            const badge = document.getElementById('modalReportStatusBadge');
            badge.textContent = r.status;
            
            if (r.status === 'Belum Validasi') {
                badge.className = "text-slate-500 font-bold uppercase tracking-wider";
            } else if (r.status === 'Tervalidasi') {
                badge.className = "text-amber-500 font-bold uppercase tracking-wider";
            } else if (r.status === 'Disetujui') {
                badge.className = "text-emerald-500 font-bold uppercase tracking-wider";
            } else {
                badge.className = "text-red-500 font-bold uppercase tracking-wider";
            }

            const footer = document.getElementById('modalActionFooter');
            footer.innerHTML = '';

            if (r.status === 'Belum Validasi' || r.status === 'Tervalidasi') {
                footer.innerHTML = `
                    <button id="btnDeleteReport" class="px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5 shadow-md shadow-red-900/20">
                        <i class="fa-regular fa-trash-can"></i> Hapus
                    </button>
                    <button onclick="updateStatus('Ditolak')" class="flex-1 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 dark:bg-red-950/20 dark:hover:bg-red-950/40 dark:text-red-400 dark:border-red-900/50 text-xs font-bold rounded-xl transition">Tolak</button>
                    <button onclick="updateStatus('Disetujui')" class="flex-1 py-2.5 bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 hover:from-indigo-600 hover:to-indigo-700 text-white text-xs font-bold rounded-xl transition">Setujui</button>
                `;
            } else {
                footer.innerHTML = `
                    <button id="btnDeleteReport" class="px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5 shadow-md shadow-red-900/20">
                        <i class="fa-regular fa-trash-can"></i> Hapus
                    </button>
                    <button onclick="closeReviewModal()" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-slate-700 dark:hover:bg-slate-600 dark:text-slate-200 text-xs font-bold rounded-xl transition text-center">Tutup</button>
                `;
            }

            document.getElementById('btnDeleteReport').addEventListener('click', deleteReport);

            const modal = document.getElementById('reviewModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        window.closeReviewModal = function() {
            const modal = document.getElementById('reviewModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // PERBAIKAN: Fungsi Fetch Menggunakan Meta CSRF dinamis ter-update
        function deleteReport() {
            if (!activeReviewId) return;
            if (!confirm('Apakah Anda yakin ingin menghapus laporan perkembangan ini?')) return;
            
            fetch(`/dashboard/admin/validasi/delete/${activeReviewId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.reload();
                } else {
                    alert('Gagal menghapus laporan: ' + (data.message || 'Respons tidak valid'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan koneksi.');
            });
        }
        window.deleteReport = deleteReport;

        // PERBAIKAN: Fungsi Fetch Menggunakan Meta CSRF dinamis ter-update
        window.updateStatus = function(newStatus) {
            if (!activeReviewId) return;
            
            fetch(`/dashboard/admin/validasi/update/${activeReviewId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    status: newStatus
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.text().then(text => {
                        throw new Error(`Server returned ${response.status}: ${text.substring(0, 300)}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.reload();
                } else {
                    alert('Gagal memperbarui status: ' + (data.message || 'Respons tidak valid'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            });
        }

        // Setup Event Listeners
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('btnCloseReviewModal').addEventListener('click', closeReviewModal);
            document.getElementById('btnFilter').addEventListener('click', renderTable);
            document.getElementById('filterType').addEventListener('change', renderTable);
            document.getElementById('searchQuery').addEventListener('input', renderTable);

            // Add click listeners to statistic cards
            document.querySelectorAll('.stat-card').forEach(card => {
                card.addEventListener('click', () => {
                    const selectedStatus = card.getAttribute('data-status-value');
                    if (activeStatusFilter === selectedStatus) {
                        activeStatusFilter = 'Semua';
                    } else {
                        activeStatusFilter = selectedStatus;
                    }
                    updateCardStyles();
                    renderTable();
                });
            });

            // Initial render
            updateCardStyles();
            renderTable();
        });
    </script>
</body>
</html>