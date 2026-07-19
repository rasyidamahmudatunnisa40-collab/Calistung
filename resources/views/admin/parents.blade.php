<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Data Orang Tua - Panel Admin</title>
    @include('partials.pwa-head')
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' }</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .bg-waves {
            background-color: #eff6ff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23dbeafe' fill-opacity='1' d='M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,213.3C672,224,768,224,864,213.3C960,203,1056,181,1152,176C1248,171,1344,181,1392,186.7L1440,192L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z'%3E%3C/path%3E%3Cpath fill='%23bfdbfe' fill-opacity='0.6' d='M0,128L48,144C96,160,192,192,288,197.3C384,203,480,181,576,154.7C672,128,768,96,864,117.3C960,139,1056,213,1152,229.3C1248,245,1344,203,1392,181.3L1440,160L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: top center;
        }

        /* ── Scrollbar halus untuk tabel ── */
        .table-scroll::-webkit-scrollbar { height: 6px; }
        .table-scroll::-webkit-scrollbar-track { background: transparent; }
        .table-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
        .dark .table-scroll::-webkit-scrollbar-thumb { background: #475569; }

        /* ── Password toggle ── */
        .pw-wrap { position: relative; }
        .pw-wrap input { padding-right: 2.25rem; }
        .pw-toggle {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            cursor: pointer;
            font-size: 13px;
            transition: color 0.2s;
        }
        .pw-toggle:hover { color: #4f46e5; }

        /* ── Modal fade/scale animation ── */
        @keyframes modalIn {
            from { opacity: 0; transform: translateY(8px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .modal-panel { animation: modalIn 0.18s ease-out; }

        /* ── Action button base ── */
        .action-btn {
            width: 1.85rem; height: 1.85rem;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 0.55rem;
            font-size: 11px;
            transition: all 0.15s ease;
        }
        .action-btn:hover { transform: translateY(-1px); }

        /* Stat card accent bar */
        .stat-card { position: relative; overflow: hidden; }
        .stat-card::before {
            content: '';
            position: absolute; left: 0; top: 0; bottom: 0;
            width: 4px; border-radius: 0 4px 4px 0;
            background: var(--accent, #a855f7);
            opacity: 0; transition: opacity 0.2s ease;
        }
        .stat-card.is-active::before,
        .stat-card:hover::before { opacity: 1; }
    </style>
</head>
<body class="flex bg-[#f8fafc] dark:bg-slate-900 transition-colors duration-300">

    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-waves min-h-screen">

        <header class="flex justify-between items-center mb-7">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 tracking-tight">Data Orang Tua</h2>
                <p class="text-sm text-gray-500 dark:text-slate-400 flex items-center gap-1.5 mt-0.5">
                    Beranda <i class="fa-solid fa-chevron-right text-[10px]"></i> Data Orang Tua
                </p>
            </div>
            @include('admin.partials.header-profile')
        </header>

        {{-- Flash Success --}}
        @if(session('success'))
            <div id="flashMsg" class="mb-5 flex items-center gap-2.5 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400 text-xs font-semibold px-4 py-3 rounded-xl shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-500"></i>
                <span>
                    @if(str_contains(strtolower(session('success')), 'hapus'))
                        Berhasil! Data berhasil dihapus.
                    @else
                        Berhasil! {{ session('success') }}
                    @endif
                </span>
                <button onclick="document.getElementById('flashMsg').remove()" class="ml-auto text-emerald-400 hover:text-emerald-600 transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        {{-- Stats --}}
        <section class="grid grid-cols-3 gap-6 mb-6">
            <div id="cardTotalWali" style="--accent:#a855f7" class="stat-card bg-white dark:bg-slate-800 dark:border-slate-700 p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between cursor-pointer transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 bg-purple-50 dark:bg-purple-950/30 text-purple-600 dark:text-purple-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-users"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Total Orang Tua</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100">{{ $totalWali }} <span class="text-[10px] font-medium text-slate-400">Akun</span></h4>
                    </div>
                </div>
            </div>
            <div id="cardWaliAktif" style="--accent:#10b981" class="stat-card bg-white dark:bg-slate-800 dark:border-slate-700 p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between cursor-pointer transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-user-check"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Akun Aktif</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100">{{ $waliAktif }} <span class="text-[10px] font-medium text-slate-400">Akun</span></h4>
                    </div>
                </div>
            </div>
            <div id="cardWaliTidakAktif" style="--accent:#ef4444" class="stat-card bg-white dark:bg-slate-800 dark:border-slate-700 p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between cursor-pointer transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-user-xmark"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Tidak Aktif</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100">{{ $waliTidakAktif }} <span class="text-[10px] font-medium text-slate-400">Akun</span></h4>
                    </div>
                </div>
            </div>
        </section>

        {{-- Main Table --}}
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-100 dark:border-slate-700 flex flex-wrap gap-3 justify-between items-center">
                <form id="searchParentForm" action="{{ route('admin.parents') }}" method="GET" class="flex gap-3 items-center w-full max-w-md">
                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        <input type="text" id="searchParentInput" name="search" value="{{ request('search') }}" placeholder="Cari nama orang tua / anak..."
                               class="w-full pl-9 pr-4 py-2.5 text-xs border border-gray-200 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 transition">
                    </div>
                    <button type="submit" class="hidden"></button>
                </form>
                <button id="btnAddParent" class="bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 hover:from-indigo-600 hover:to-indigo-700 hover:shadow-lg hover:shadow-indigo-900/25 text-white px-4 py-2.5 rounded-xl text-xs font-semibold transition flex gap-2 items-center shrink-0">
                    <i class="fa-solid fa-plus"></i> Tambah Orang Tua
                </button>
            </div>

            <div class="overflow-x-auto table-scroll">
                <table class="w-full text-left border-collapse text-xs min-w-[1200px]">
                    <thead>
                        <tr class="bg-gray-50/80 dark:bg-slate-900/50 text-gray-500 dark:text-slate-400 border-b border-gray-100 dark:border-slate-700">
                            <th class="p-4 font-semibold text-center w-12">No</th>
                            <th class="p-4 font-semibold">ID Orang Tua</th>
                            <th class="p-4 font-semibold">Nama Ayah</th>
                            <th class="p-4 font-semibold">Nama Ibu</th>
                            <th class="p-4 font-semibold">Nama Anak</th>
                            <th class="p-4 font-semibold">Pekerjaan Ayah</th>
                            <th class="p-4 font-semibold">Pekerjaan Ibu</th>
                            <th class="p-4 font-semibold">No. HP</th>
                            <th class="p-4 font-semibold">Email</th>
                            <th class="p-4 font-semibold">Alamat</th>
                            <th class="p-4 font-semibold">Status Akun</th>
                            <th class="p-4 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="parentsTableBody" class="text-gray-700 dark:text-slate-200 divide-y divide-gray-50 dark:divide-slate-700/60">
                        @forelse($parentsList as $parent)
                            <tr class="parent-row hover:bg-gray-50/70 dark:hover:bg-slate-700/40 transition-colors" data-status="{{ $parent->status ?? 'Aktif' }}" data-search="{{ strtolower($parent->father_name . ' ' . $parent->mother_name . ' ' . ($parent->parent_code ?? '') . ' ' . implode(' ', $parent->students->pluck('name')->toArray())) }}">
                                <td class="p-4 text-center text-gray-400 font-medium">{{ $loop->iteration }}</td>
                                <td class="p-4 font-semibold text-indigo-600 dark:text-indigo-400">{{ $parent->parent_code }}</td>
                                <td class="p-4 font-bold text-gray-800 dark:text-slate-100">{{ $parent->father_name }}</td>
                                <td class="p-4 font-bold text-gray-800 dark:text-slate-100">{{ $parent->mother_name }}</td>
                                <td class="p-4 font-medium">{{ implode(', ', $parent->students->pluck('name')->toArray()) ?: '—' }}</td>
                                <td class="p-4 text-gray-500 dark:text-slate-400">{{ $parent->father_job ?: '—' }}</td>
                                <td class="p-4 text-gray-500 dark:text-slate-400">{{ $parent->mother_job ?: '—' }}</td>
                                <td class="p-4 text-gray-500 dark:text-slate-400 whitespace-nowrap">{{ $parent->phone }}</td>
                                <td class="p-4 text-gray-500 dark:text-slate-400">{{ $parent->user->email ?? '—' }}</td>
                                <td class="p-4 text-gray-500 dark:text-slate-400 max-w-[180px] truncate" title="{{ $parent->address }}">{{ $parent->address }}</td>
                                <td class="p-4">
                                    @if($parent->status === 'Aktif')
                                        <span class="inline-flex items-center gap-1.5 bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 px-2.5 py-1 rounded-md text-[10px] font-bold border border-emerald-100 dark:border-emerald-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 px-2.5 py-1 rounded-md text-[10px] font-bold border border-amber-100 dark:border-amber-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Tidak Aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <div class="flex gap-1.5 justify-center items-center">
                                        <form action="{{ route('admin.parents.toggle-status', $parent->id) }}" method="POST" class="inline m-0">
                                            @csrf
                                            <button type="submit"
                                                    class="action-btn {{ ($parent->status ?? 'Aktif') === 'Aktif' ? 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200' }}"
                                                    title="{{ ($parent->status ?? 'Aktif') === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                <i class="fa-solid {{ ($parent->status ?? 'Aktif') === 'Aktif' ? 'fa-user-check' : 'fa-user-slash' }}"></i>
                                            </button>
                                        </form>
                                        <button onclick='openEditModal({{ json_encode($parent) }})'
                                                 class="action-btn bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 hover:bg-amber-100" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                        @if(($parent->status ?? 'Aktif') !== 'Aktif')
                                            <button type="button" onclick="confirmDeleteParent({{ $parent->id }})"
                                                    class="action-btn bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-400 hover:bg-red-100" title="Hapus">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="p-12 text-center bg-gray-50/50 dark:bg-slate-900/50">
                                    <div class="flex flex-col items-center gap-2 text-gray-400 dark:text-slate-500">
                                        <i class="fa-solid fa-users-slash text-2xl"></i>
                                        <p class="italic text-xs">Tidak ada data orang tua.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        <tr id="emptyRow" class="hidden">
                            <td colspan="12" class="p-12 text-center bg-gray-50/50 dark:bg-slate-900/50">
                                <div class="flex flex-col items-center gap-2 text-gray-400 dark:text-slate-500">
                                    <i class="fa-solid fa-magnifying-glass text-2xl"></i>
                                    <p class="italic text-xs">Tidak ada data orang tua yang cocok.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100 dark:border-slate-700 flex justify-between items-center text-xs text-gray-500 dark:text-slate-400">
                <p id="paginationText">Menampilkan <span id="visibleCount" class="font-semibold text-gray-700 dark:text-slate-200">{{ $parentsList->count() }}</span> dari <span id="totalCount" class="font-semibold text-gray-700 dark:text-slate-200">{{ $parentsList->count() }}</span> data</p>
                <div class="flex items-center gap-1">
                    <button class="w-6 h-6 flex items-center justify-center rounded-lg bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 text-white font-medium">1</button>
                </div>
            </div>
        </div>

    </main>

    {{-- Form Hapus Global --}}
    <form id="globalDeleteParentForm" method="POST" class="hidden">
        @csrf
    </form>

    {{-- Modal Konfirmasi Hapus --}}
    <div id="deleteParentConfirmModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="modal-panel bg-white dark:bg-slate-800 dark:border-slate-700 rounded-3xl p-6 w-full max-w-sm shadow-xl border border-gray-100 mx-4">
            <div class="flex items-center gap-3 mb-4 text-red-600 dark:text-red-500">
                <div class="w-10 h-10 bg-red-50 dark:bg-red-950/30 rounded-xl flex items-center justify-center text-lg">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 class="font-bold text-base text-gray-800 dark:text-slate-100">Konfirmasi Hapus Data</h3>
            </div>
            <div class="space-y-2 mb-6">
                <p class="text-xs text-gray-600 dark:text-slate-300">Apakah Anda yakin ingin menghapus data ini?</p>
                <p class="text-xs text-red-500 font-semibold">Data yang sudah dihapus tidak dapat dikembalikan.</p>
            </div>
            <div class="flex gap-3 justify-end text-xs">
                <button type="button" onclick="closeDeleteParentModal()" class="px-4 py-2 bg-gray-100 dark:bg-slate-700 text-gray-600 dark:text-slate-300 rounded-xl hover:bg-gray-200 dark:hover:bg-slate-600 transition font-medium">Batal</button>
                <button type="button" onclick="submitDeleteParent()" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl transition font-medium shadow-sm shadow-red-900/20">Ya, Hapus Data</button>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════════ --}}
    {{-- MODAL TAMBAH ORANG TUA                      --}}
    {{-- ════════════════════════════════════════════ --}}
    <div id="addParentModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="modal-panel bg-white dark:bg-slate-800 rounded-3xl p-6 w-full max-w-md shadow-xl border border-gray-100 dark:border-slate-700 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-5 sticky top-0 bg-white dark:bg-slate-800 -mt-1 pt-1">
                <div>
                    <h3 class="font-bold text-lg text-gray-800 dark:text-slate-100">Tambah Data Orang Tua</h3>
                    <p class="text-[11px] text-gray-400 dark:text-slate-500">Lengkapi data akun orang tua baru</p>
                </div>
                <button id="btnCloseModal" class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 transition">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="{{ route('admin.parents.store') }}" method="POST" class="space-y-4">
                @csrf

                {{-- ID Orang Tua --}}
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">ID Orang Tua</label>
                    <input type="text" name="parent_code" value="{{ $nextParentCode }}" readonly required
                           class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs bg-gray-100 dark:bg-slate-700 font-bold text-indigo-600 dark:text-indigo-400 outline-none cursor-not-allowed">
                </div>

                {{-- Nama Ayah & Ibu --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Nama Ayah</label>
                        <input type="text" name="father_name"
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition"
                               placeholder="Masukkan nama ayah">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Nama Ibu</label>
                        <input type="text" name="mother_name"
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition"
                               placeholder="Masukkan nama ibu">
                    </div>
                </div>

                {{-- Pekerjaan Ayah & Ibu --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Pekerjaan Ayah</label>
                        <input type="text" name="father_job"
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition"
                               placeholder="Pekerjaan ayah">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Pekerjaan Ibu</label>
                        <input type="text" name="mother_job"
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition"
                               placeholder="Pekerjaan ibu">
                    </div>
                </div>

                {{-- No. HP & Status --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">No. HP</label>
                        <input type="text" name="phone" required
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition"
                               placeholder="Contoh: 0812-xxxx">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Status Akun</label>
                        <select name="status" required
                                class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 transition">
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                    </div>
                </div>

                {{-- Email & Password --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Email</label>
                        <input type="email" name="email" required
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition"
                               placeholder="parent@example.com">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Password</label>
                        {{-- ═══ PASSWORD + EYE TOGGLE ═══ --}}
                        <div class="pw-wrap">
                            <input type="password" id="addParentPassword" name="password" required
                                   class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition"
                                   placeholder="Password akun">
                            <span class="pw-toggle" onclick="togglePassword('addParentPassword', 'addPwIcon')">
                                <i id="addPwIcon" class="fa-regular fa-eye"></i>
                            </span>
                        </div>
                        {{-- ═══════════════════════════ --}}
                    </div>
                </div>

                {{-- Alamat --}}
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Alamat</label>
                    <textarea name="address" rows="2" required
                              class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition resize-none"
                              placeholder="Masukkan alamat lengkap"></textarea>
                </div>

                <button type="submit"
                        class="w-full mt-4 bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 hover:from-indigo-600 hover:to-indigo-700 hover:shadow-lg text-white py-2.5 rounded-xl text-xs font-bold transition">
                    Simpan Data Orang Tua
                </button>
            </form>
        </div>
    </div>

    {{-- ════════════════════════════════════════════ --}}
    {{-- MODAL EDIT ORANG TUA                        --}}
    {{-- ════════════════════════════════════════════ --}}
    <div id="editParentModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="modal-panel bg-white dark:bg-slate-800 rounded-3xl p-6 w-full max-w-md shadow-xl border border-gray-100 dark:border-slate-700 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-5 sticky top-0 bg-white dark:bg-slate-800 -mt-1 pt-1">
                <div>
                    <h3 class="font-bold text-lg text-gray-800 dark:text-slate-100">Edit Data Orang Tua</h3>
                    <p class="text-[11px] text-gray-400 dark:text-slate-500">Perbarui data akun orang tua</p>
                </div>
                <button id="btnEditCloseModal" class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 transition" onclick="closeEditModal()">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form id="editParentForm" method="POST" class="space-y-4">
                @csrf

                {{-- ID Orang Tua --}}
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">ID Orang Tua</label>
                    <input type="text" id="editParentCode" name="parent_code" readonly required
                           class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs bg-gray-100 dark:bg-slate-700 font-bold text-indigo-600 dark:text-indigo-400 outline-none cursor-not-allowed">
                </div>

                {{-- Nama Ayah & Ibu --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Nama Ayah</label>
                        <input type="text" id="editFatherName" name="father_name"
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition"
                               placeholder="Masukkan nama ayah">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Nama Ibu</label>
                        <input type="text" id="editMotherName" name="mother_name"
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition"
                               placeholder="Masukkan nama ibu">
                    </div>
                </div>

                {{-- Pekerjaan Ayah & Ibu --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Pekerjaan Ayah</label>
                        <input type="text" id="editFatherJob" name="father_job"
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition"
                               placeholder="Pekerjaan ayah">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Pekerjaan Ibu</label>
                        <input type="text" id="editMotherJob" name="mother_job"
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition"
                               placeholder="Pekerjaan ibu">
                    </div>
                </div>

                {{-- No. HP & Status --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">No. HP</label>
                        <input type="text" id="editParentPhone" name="phone" required
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition"
                               placeholder="Contoh: 0812-xxxx">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Status Akun</label>
                        <select id="editParentStatus" name="status" required
                                class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 transition">
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                    </div>
                </div>

                {{-- Email & Password --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Email</label>
                        <input type="email" id="editParentEmail" name="email" required
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition"
                               placeholder="parent@example.com">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                            Password
                            <span class="font-normal text-gray-400 text-[9px]">(kosongkan jika tidak diubah)</span>
                        </label>
                        {{-- ═══ PASSWORD + EYE TOGGLE ═══ --}}
                        <div class="pw-wrap">
                            <input type="password" id="editParentPassword" name="password"
                                   class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition"
                                   placeholder="Kosongkan jika tidak ingin mengubah">
                            <span class="pw-toggle" onclick="togglePassword('editParentPassword', 'editPwIcon')">
                                <i id="editPwIcon" class="fa-regular fa-eye"></i>
                            </span>
                        </div>
                        {{-- ═══════════════════════════ --}}
                    </div>
                </div>

                {{-- Alamat --}}
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Alamat</label>
                    <textarea id="editParentAddress" name="address" rows="2" required
                              class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 placeholder-gray-400 transition resize-none"
                              placeholder="Masukkan alamat lengkap"></textarea>
                </div>

                <button type="submit"
                        class="w-full mt-4 bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 hover:from-indigo-600 hover:to-indigo-700 hover:shadow-lg text-white py-2.5 rounded-xl text-xs font-bold transition">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    {{-- ════════════════════════════════════════════ --}}
    {{-- SCRIPTS                                     --}}
    {{-- ════════════════════════════════════════════ --}}
    <script>
        // ─────────────────────────────────────────
        // TOGGLE TAMPIL / SEMBUNYIKAN PASSWORD
        // ─────────────────────────────────────────
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon  = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Reset icon eye ke default (tertutup)
        function resetPasswordToggle(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon  = document.getElementById(iconId);
            if (input) input.type = 'password';
            if (icon) {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // ─────────────────────────────────────────
        // MODAL TAMBAH
        // ─────────────────────────────────────────
        const btnAddParent   = document.getElementById('btnAddParent');
        const btnCloseModal  = document.getElementById('btnCloseModal');
        const addParentModal = document.getElementById('addParentModal');

        btnAddParent.addEventListener('click', () => {
            addParentModal.classList.remove('hidden');
            addParentModal.classList.add('flex');
        });

        btnCloseModal.addEventListener('click', () => {
            addParentModal.classList.add('hidden');
            addParentModal.classList.remove('flex');
            resetPasswordToggle('addParentPassword', 'addPwIcon');
        });

        // Klik luar modal untuk tutup
        addParentModal.addEventListener('click', (e) => {
            if (e.target === addParentModal) {
                addParentModal.classList.add('hidden');
                addParentModal.classList.remove('flex');
                resetPasswordToggle('addParentPassword', 'addPwIcon');
            }
        });

        // ─────────────────────────────────────────
        // MODAL EDIT
        // ─────────────────────────────────────────
        window.openEditModal = function(parent) {
            const modal = document.getElementById('editParentModal');
            const form  = document.getElementById('editParentForm');

            form.action = `/dashboard/admin/orang-tua/update/${parent.id}`;

            document.getElementById('editParentCode').value    = parent.parent_code    || '';
            document.getElementById('editFatherName').value    = parent.father_name    || '';
            document.getElementById('editMotherName').value    = parent.mother_name    || '';
            document.getElementById('editFatherJob').value     = parent.father_job     || '';
            document.getElementById('editMotherJob').value     = parent.mother_job     || '';
            document.getElementById('editParentPhone').value   = parent.phone          || '';
            document.getElementById('editParentStatus').value  = parent.status         || 'Aktif';
            document.getElementById('editParentEmail').value   = parent.user ? parent.user.email : '';
            document.getElementById('editParentAddress').value = parent.address        || '';

            // Kosongkan password & reset icon
            document.getElementById('editParentPassword').value = '';
            resetPasswordToggle('editParentPassword', 'editPwIcon');

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        window.closeEditModal = function() {
            const modal    = document.getElementById('editParentModal');
            const editForm = document.getElementById('editParentForm');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            editForm.reset();
            resetPasswordToggle('editParentPassword', 'editPwIcon');
        };

        // Klik luar modal edit untuk tutup
        document.getElementById('editParentModal').addEventListener('click', function(e) {
            if (e.target === this) closeEditModal();
        });

        let parentIdToDelete = null;

        window.confirmDeleteParent = function(id) {
            parentIdToDelete = id;
            const modal = document.getElementById('deleteParentConfirmModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        };

        window.closeDeleteParentModal = function() {
            parentIdToDelete = null;
            const modal = document.getElementById('deleteParentConfirmModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        };

        window.submitDeleteParent = function() {
            if (parentIdToDelete) {
                const form = document.getElementById('globalDeleteParentForm');
                if (form) {
                    form.action = `/dashboard/admin/orang-tua/delete/${parentIdToDelete}`;
                    form.submit();
                }
            }
        };

        // ─────────────────────────────────────────
        // DARK MODE
        // ─────────────────────────────────────────
        if (localStorage.theme === 'dark' ||
            (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const themeToggleBtn = document.getElementById('themeToggle');
            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', () => {
                    document.documentElement.classList.toggle('dark');
                    localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
                });
            }

            // ─────────────────────────────────────
            // INTERACTIVE FILTER CARDS & CLIENT-SIDE SEARCH FOR PARENTS
            // ─────────────────────────────────────
            const cardTotal = document.getElementById('cardTotalWali');
            const cardAktif = document.getElementById('cardWaliAktif');
            const cardNonaktif = document.getElementById('cardWaliTidakAktif');
            const searchInput = document.getElementById('searchParentInput');
            const searchForm = document.getElementById('searchParentForm');
            const parentRows = document.querySelectorAll('.parent-row');
            const emptyRow = document.getElementById('emptyRow');
            const visibleCountSpan = document.getElementById('visibleCount');
            const totalCountSpan = document.getElementById('totalCount');

            let activeFilter = localStorage.getItem('parents_active_filter') || 'all';

            // Intercept search form submit (prevent page reload)
            if (searchForm) {
                searchForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                });
            }

            function applyFilter() {
                const searchQuery = searchInput ? searchInput.value.toLowerCase().trim() : '';

                // 1. Manage Active Card Styling
                [cardTotal, cardAktif, cardNonaktif].forEach(card => {
                    if (card) {
                        card.classList.remove(
                            'border-purple-500', 'dark:border-purple-500',
                            'border-emerald-500', 'dark:border-emerald-500',
                            'border-red-500', 'dark:border-red-500',
                            'ring-2', 'ring-purple-500/20', 'ring-emerald-500/20', 'ring-red-500/20',
                            'shadow-md', 'is-active'
                        );
                        card.classList.add('border-gray-100', 'dark:border-slate-700');
                    }
                });

                // Set active classes based on current activeFilter
                if (activeFilter === 'all' && cardTotal) {
                    cardTotal.classList.remove('border-gray-100', 'dark:border-slate-700');
                    cardTotal.classList.add('border-purple-500', 'dark:border-purple-500', 'ring-2', 'ring-purple-500/20', 'shadow-md', 'is-active');
                } else if (activeFilter === 'Aktif' && cardAktif) {
                    cardAktif.classList.remove('border-gray-100', 'dark:border-slate-700');
                    cardAktif.classList.add('border-emerald-500', 'dark:border-emerald-500', 'ring-2', 'ring-emerald-500/20', 'shadow-md', 'is-active');
                } else if (activeFilter === 'Tidak Aktif' && cardNonaktif) {
                    cardNonaktif.classList.remove('border-gray-100', 'dark:border-slate-700');
                    cardNonaktif.classList.add('border-red-500', 'dark:border-red-500', 'ring-2', 'ring-red-500/20', 'shadow-md', 'is-active');
                }

                // 2. Filter Table Rows
                let visibleCount = 0;
                parentRows.forEach(row => {
                    const status = row.getAttribute('data-status');
                    const searchText = row.getAttribute('data-search') || '';

                    const matchesStatus = (activeFilter === 'all' || 
                                           (activeFilter === 'Aktif' && status === 'Aktif') ||
                                           (activeFilter === 'Tidak Aktif' && status !== 'Aktif'));
                    const matchesSearch = (searchQuery === '' || searchText.includes(searchQuery));

                    if (matchesStatus && matchesSearch) {
                        row.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        row.classList.add('hidden');
                    }
                });

                // 3. Manage empty row display
                if (visibleCount === 0 && parentRows.length > 0) {
                    if (emptyRow) emptyRow.classList.remove('hidden');
                } else {
                    if (emptyRow) emptyRow.classList.add('hidden');
                }

                // 4. Update count display
                if (visibleCountSpan) visibleCountSpan.textContent = visibleCount;
                if (totalCountSpan) totalCountSpan.textContent = parentRows.length;
            }

            // Card Click Listeners
            if (cardTotal) {
                cardTotal.addEventListener('click', () => {
                    activeFilter = 'all';
                    localStorage.setItem('parents_active_filter', 'all');
                    applyFilter();
                });
            }
            if (cardAktif) {
                cardAktif.addEventListener('click', () => {
                    activeFilter = 'Aktif';
                    localStorage.setItem('parents_active_filter', 'Aktif');
                    applyFilter();
                });
            }
            if (cardNonaktif) {
                cardNonaktif.addEventListener('click', () => {
                    activeFilter = 'Tidak Aktif';
                    localStorage.setItem('parents_active_filter', 'Tidak Aktif');
                    applyFilter();
                });
            }

            // Real-time search listener
            if (searchInput) {
                searchInput.addEventListener('input', applyFilter);
            }

            // Run filter on initial page load
            applyFilter();
        });
    </script>
</body>
</html>