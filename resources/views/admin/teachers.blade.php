<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru Pengajar - Panel Admin</title>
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
        .modal-body { max-height: 70vh; overflow-y: auto; padding-right: 4px; }
        .modal-body::-webkit-scrollbar { width: 4px; }
        .modal-body::-webkit-scrollbar-track { background: transparent; }
        .modal-body::-webkit-scrollbar-thumb { background: #c7d2fe; border-radius: 4px; }

        .table-scroll::-webkit-scrollbar { height: 6px; }
        .table-scroll::-webkit-scrollbar-track { background: transparent; }
        .table-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
        .dark .table-scroll::-webkit-scrollbar-thumb { background: #475569; }

        .foto-upload-area {
            border: 2px dashed #c7d2fe;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s, background-color 0.2s;
            background-color: #f8faff;
        }
        .dark .foto-upload-area { border-color: #4338ca; background-color: #1e1b4b20; }
        .foto-upload-area:hover { border-color: #6366f1; background-color: #eef2ff; }
        .dark .foto-upload-area:hover { background-color: #1e1b4b40; }

        .foto-preview-wrap { position: relative; display: inline-block; }
        .foto-preview-wrap img {
            width: 80px; height: 80px; border-radius: 50%;
            object-fit: cover; border: 3px solid #e0e7ff; transition: transform 0.2s;
        }
        .foto-preview-wrap img:hover { transform: scale(1.05); }
        .foto-remove-btn {
            position: absolute; top: -4px; right: -4px;
            width: 20px; height: 20px; background: #ef4444; color: white;
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; cursor: pointer; font-size: 10px;
            border: 2px solid white; transition: background 0.2s;
        }
        .foto-remove-btn:hover { background: #dc2626; }

        /* Input password wrapper */
        .pw-wrap { position: relative; }
        .pw-wrap input { padding-right: 2.25rem; }
        .pw-toggle {
            position: absolute; right: 0.75rem; top: 50%;
            transform: translateY(-50%);
            color: #9ca3af; cursor: pointer; font-size: 13px;
            transition: color 0.2s;
        }
        .pw-toggle:hover { color: #6366f1; }

        /* Modal fade/scale animation */
        @keyframes modalIn {
            from { opacity: 0; transform: translateY(8px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .modal-panel { animation: modalIn 0.18s ease-out; }

        /* Action button base */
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
            background: var(--accent, #3b82f6);
            opacity: 0; transition: opacity 0.2s ease;
        }
        .stat-card.is-active::before,
        .stat-card:hover::before { opacity: 1; }
    </style>
</head>
<body class="flex bg-[#f8fafc] dark:bg-slate-900 transition-colors duration-300">

    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-waves min-h-screen">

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

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="mb-5 flex items-start gap-2.5 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 text-xs font-semibold px-4 py-3 rounded-xl shadow-sm">
                <i class="fa-solid fa-circle-exclamation text-red-500 mt-0.5"></i>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Header --}}
        <header class="flex justify-between items-center mb-7">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 tracking-tight">Data Guru Pengajar</h2>
                <p class="text-sm text-gray-500 dark:text-slate-400 flex items-center gap-1.5 mt-0.5">
                    Beranda <i class="fa-solid fa-chevron-right text-[10px]"></i> Data Guru Pengajar
                </p>
            </div>
            @include('admin.partials.header-profile')
        </header>

        {{-- Stats --}}
        <section class="grid grid-cols-3 gap-6 mb-6">
            <div id="cardTotalGuru" style="--accent:#3b82f6" class="stat-card bg-white dark:bg-slate-800 p-5 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm flex items-center justify-between cursor-pointer transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-user-tie"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Total Guru</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100">{{ $totalGuru }} <span class="text-[10px] font-medium text-slate-400">Orang</span></h4>
                    </div>
                </div>
            </div>
            <div id="cardGuruAktif" style="--accent:#10b981" class="stat-card bg-white dark:bg-slate-800 p-5 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm flex items-center justify-between cursor-pointer transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-user-check"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Guru Aktif</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100">{{ $guruAktif }} <span class="text-[10px] font-medium text-slate-400">Orang</span></h4>
                    </div>
                </div>
            </div>
            <div id="cardGuruNonaktif" style="--accent:#ef4444" class="stat-card bg-white dark:bg-slate-800 p-5 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm flex items-center justify-between cursor-pointer transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-user-xmark"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Guru Nonaktif</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100">{{ $guruNonaktif }} <span class="text-[10px] font-medium text-slate-400">Orang</span></h4>
                    </div>
                </div>
            </div>
        </section>

        {{-- Main Content --}}
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
            {{-- Filters --}}
            <div class="p-5 border-b border-gray-100 dark:border-slate-700 flex flex-wrap gap-3 justify-between items-center">
                <form id="searchTeacherForm" action="{{ route('admin.teachers') }}" method="GET" class="flex gap-3 items-center w-full max-w-md">
                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        <input type="text" id="searchTeacherInput" name="search" value="{{ request('search') }}" placeholder="Cari nama guru / email..."
                               class="w-full pl-9 pr-4 py-2.5 text-xs border border-gray-200 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 transition">
                    </div>
                    <button type="submit" class="hidden"></button>
                </form>
                <button id="btnAddTeacher" class="bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 hover:from-indigo-600 hover:to-indigo-700 hover:shadow-lg hover:shadow-indigo-900/25 text-white px-4 py-2.5 rounded-xl text-xs font-semibold transition flex gap-2 items-center shrink-0">
                    <i class="fa-solid fa-plus"></i> Tambah Guru
                </button>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto table-scroll">
                <table class="w-full text-left border-collapse text-xs min-w-[1300px]">
                    <thead>
                        <tr class="bg-gray-50/80 dark:bg-slate-900/50 text-gray-500 dark:text-slate-400 border-b border-gray-100 dark:border-slate-700">
                            <th class="p-4 font-semibold w-12 text-center">No</th>
                            <th class="p-4 font-semibold">Foto</th>
                            <th class="p-4 font-semibold">ID Guru</th>
                            <th class="p-4 font-semibold">Nama Guru</th>
                            <th class="p-4 font-semibold">Email</th>
                            <th class="p-4 font-semibold">No. WA</th>
                            <th class="p-4 font-semibold">Jenis Kelamin</th>
                            <th class="p-4 font-semibold">Alamat</th>
                            <th class="p-4 font-semibold">Kelas</th>
                            <th class="p-4 font-semibold text-center">Status</th>
                            <th class="p-4 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 dark:text-slate-200 divide-y divide-gray-50 dark:divide-slate-700/60">
                        @forelse($teachersList as $teacher)
                            @php
                                $colors      = ['10b981','3b82f6','ec4899','f59e0b','64748b','8b5cf6'];
                                $avatarColor = $colors[$teacher->id % count($colors)];
                                $avatarUrl   = "https://ui-avatars.com/api/?name=" . urlencode($teacher->name)
                                             . "&background={$avatarColor}&color=fff";
                            @endphp
                            <tr class="teacher-row hover:bg-gray-50/70 dark:hover:bg-slate-700/40 transition-colors" data-status="{{ $teacher->status ?? 'Aktif' }}" data-search="{{ strtolower($teacher->name . ' ' . $teacher->email) }}">
                                <td class="p-4 text-center text-gray-400 font-medium">{{ $loop->iteration }}</td>

                                {{-- Foto --}}
                                <td class="p-4">
                                    @if($teacher->foto)
                                        <img src="{{ asset('storage/' . $teacher->foto) }}"
                                             alt="Foto {{ $teacher->name }}"
                                             class="w-10 h-10 rounded-full object-cover border-2 border-indigo-100 dark:border-indigo-900 shadow-sm hover:scale-110 transition-transform duration-200"
                                             onerror="this.onerror=null;this.src='{{ $avatarUrl }}'">
                                    @else
                                        <img src="{{ $avatarUrl }}"
                                             alt="Avatar {{ $teacher->name }}"
                                             class="w-10 h-10 rounded-full object-cover border-2 border-gray-200 dark:border-slate-600 shadow-sm hover:scale-110 transition-transform duration-200">
                                    @endif
                                </td>

                                {{-- ID Guru (pakai teacher_code, fallback ke format lama) --}}
                                <td class="p-4 font-semibold text-indigo-600 dark:text-indigo-400">
                                    {{ $teacher->teacher_code ?? 'G-' . sprintf('%03d', $teacher->id) }}
                                </td>

                                <td class="p-4 font-bold text-gray-800 dark:text-slate-100">{{ $teacher->name }}</td>
                                <td class="p-4 text-gray-500 dark:text-slate-400">{{ $teacher->email }}</td>
                                <td class="p-4">
                                    @if($teacher->no_wa)
                                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', $teacher->no_wa) }}" target="_blank"
                                           class="inline-flex items-center gap-1.5 text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 font-medium transition">
                                            <i class="fa-brands fa-whatsapp"></i> {{ $teacher->no_wa }}
                                        </a>
                                    @else
                                        <span class="text-gray-400 dark:text-slate-500 italic">—</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    @if(($teacher->jenis_kelamin ?? '') === 'Laki-laki')
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 text-[10px] font-bold border border-blue-100 dark:border-blue-800">
                                            <i class="fa-solid fa-mars text-[9px]"></i> Laki-laki
                                        </span>
                                    @elseif(($teacher->jenis_kelamin ?? '') === 'Perempuan')
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-pink-50 dark:bg-pink-950/30 text-pink-600 dark:text-pink-400 text-[10px] font-bold border border-pink-100 dark:border-pink-800">
                                            <i class="fa-solid fa-venus text-[9px]"></i> Perempuan
                                        </span>
                                    @else
                                        <span class="text-gray-400 dark:text-slate-500 italic">—</span>
                                    @endif
                                </td>
                                <td class="p-4 text-gray-500 dark:text-slate-400 max-w-[160px] truncate" title="{{ $teacher->alamat ?? '-' }}">
                                    {{ $teacher->alamat ?? '—' }}
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-md bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-[10px] font-bold border border-indigo-100 dark:border-indigo-800">
                                        {{ $teacher->kelas ?? 'Pra TK' }}
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    @if(($teacher->status ?? 'Aktif') === 'Aktif')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-600 dark:bg-emerald-950/30 dark:text-emerald-400 text-[10px] font-bold border border-emerald-100 dark:border-emerald-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-amber-50 text-amber-600 dark:bg-amber-950/30 dark:text-amber-400 text-[10px] font-bold border border-amber-100 dark:border-amber-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Tidak Aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <div class="flex gap-1.5 justify-center items-center">
                                        <button onclick='openEditModal({{ json_encode([
                                            "id"            => $teacher->id,
                                            "teacher_code"  => $teacher->teacher_code ?? ("G" . sprintf("%03d", $teacher->id)),
                                            "name"          => $teacher->name,
                                            "email"         => $teacher->email,
                                            "no_wa"         => $teacher->no_wa,
                                            "jenis_kelamin" => $teacher->jenis_kelamin,
                                            "kelas"         => $teacher->kelas,
                                            "alamat"        => $teacher->alamat,
                                            "foto"          => $teacher->foto,
                                            "foto_url"      => $teacher->foto
                                                                ? asset("storage/" . $teacher->foto)
                                                                : "https://ui-avatars.com/api/?name=" . urlencode($teacher->name) . "&background=" . $avatarColor . "&color=fff",
                                            "status"        => $teacher->status ?? 'Aktif',
                                        ]) }})'
                                                class="action-btn bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 hover:bg-amber-100" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                        <form action="{{ route('admin.teachers.toggle-status', $teacher->id) }}" method="POST" class="inline m-0">
                                            @csrf
                                            <button type="submit"
                                                    class="action-btn {{ ($teacher->status ?? 'Aktif') === 'Aktif' ? 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200' }}"
                                                    title="{{ ($teacher->status ?? 'Aktif') === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                <i class="fa-solid {{ ($teacher->status ?? 'Aktif') === 'Aktif' ? 'fa-user-check' : 'fa-user-slash' }}"></i>
                                            </button>
                                        </form>
                                        @if(($teacher->status ?? 'Aktif') !== 'Aktif')
                                            <button type="button" onclick="confirmDeleteTeacher({{ $teacher->id }})"
                                                    class="action-btn bg-red-50 dark:bg-red-950/30 text-red-500 dark:text-red-400 hover:bg-red-100" title="Hapus">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="p-12 text-center bg-gray-50/50 dark:bg-slate-900/50">
                                    <div class="flex flex-col items-center gap-2 text-gray-400 dark:text-slate-500">
                                        <i class="fa-solid fa-user-slash text-2xl"></i>
                                        <p class="italic text-xs">Tidak ada data guru.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        <tr id="emptyRow" class="hidden">
                            <td colspan="11" class="p-12 text-center bg-gray-50/50 dark:bg-slate-900/50">
                                <div class="flex flex-col items-center gap-2 text-gray-400 dark:text-slate-500">
                                    <i class="fa-solid fa-magnifying-glass text-2xl"></i>
                                    <p class="italic text-xs">Tidak ada data guru yang cocok.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="p-4 border-t border-gray-100 dark:border-slate-700 flex justify-between items-center text-xs text-gray-500 dark:text-slate-400">
                <p id="paginationText">Menampilkan <span id="visibleCount" class="font-semibold text-gray-700 dark:text-slate-200">{{ $teachersList->count() }}</span> dari <span id="totalCount" class="font-semibold text-gray-700 dark:text-slate-200">{{ $teachersList->count() }}</span> data</p>
                <div class="flex items-center gap-1">
                    <button class="w-6 h-6 flex items-center justify-center rounded-lg bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 text-white font-medium">1</button>
                </div>
            </div>
        </div>

    </main>

    {{-- Form Hapus Global --}}
    <form id="globalDeleteTeacherForm" method="POST" class="hidden">
        @csrf
    </form>

    {{-- Modal Konfirmasi Hapus --}}
    <div id="deleteTeacherConfirmModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50">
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
                <button type="button" onclick="closeDeleteTeacherModal()" class="px-4 py-2 bg-gray-100 dark:bg-slate-700 text-gray-600 dark:text-slate-300 rounded-xl hover:bg-gray-200 dark:hover:bg-slate-600 transition font-medium">Batal</button>
                <button type="button" onclick="submitDeleteTeacher()" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl transition font-medium shadow-sm shadow-red-900/20">Ya, Hapus Data</button>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════════ --}}
    {{-- MODAL TAMBAH GURU                           --}}
    {{-- ════════════════════════════════════════════ --}}
    <div id="addTeacherModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="modal-panel bg-white dark:bg-slate-800 rounded-3xl p-6 w-full max-w-lg shadow-xl border border-gray-100 dark:border-slate-700">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-user-plus text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base text-gray-800 dark:text-slate-100">Tambah Data Guru</h3>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500">Lengkapi data akun guru baru</p>
                    </div>
                </div>
                <button id="btnCloseModal" class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 transition">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="{{ route('admin.teachers.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body space-y-3">

                    {{-- ═══ ID GURU (readonly, otomatis) ═══ --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                            <i class="fa-solid fa-id-badge text-indigo-400 mr-1"></i>ID Guru
                            <span class="font-normal text-gray-400">(otomatis)</span>
                        </label>
                        <input type="text"
                               name="teacher_code"
                               id="addTeacherCode"
                               value="{{ $nextTeacherCode }}"
                               readonly
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 font-bold cursor-not-allowed focus:outline-none">
                    </div>

                    {{-- ═══ UPLOAD FOTO PROFIL ═══ --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                            <i class="fa-solid fa-camera text-indigo-400 mr-1"></i>Foto Profil
                            <span class="font-normal text-gray-400">(opsional, maks. 2MB)</span>
                        </label>
                        <div id="addFotoArea" class="foto-upload-area" onclick="document.getElementById('addFotoInput').click()">
                            <div id="addFotoPlaceholder" class="flex flex-col items-center gap-1 py-2">
                                <i class="fa-solid fa-cloud-arrow-up text-2xl text-indigo-300"></i>
                                <p class="text-xs text-gray-400">Klik untuk pilih foto</p>
                                <p class="text-[10px] text-gray-300">JPG, JPEG, PNG – maks 2MB</p>
                            </div>
                            <div id="addFotoPreviewWrap" class="hidden flex-col items-center gap-2">
                                <div class="foto-preview-wrap">
                                    <img id="addFotoPreview" src="" alt="Preview">
                                    <span class="foto-remove-btn" onclick="removeFoto('add', event)">
                                        <i class="fa-solid fa-xmark"></i>
                                    </span>
                                </div>
                                <p id="addFotoName" class="text-[10px] text-gray-400 truncate max-w-[180px]"></p>
                            </div>
                        </div>
                        <input type="file" id="addFotoInput" name="foto" accept=".jpg,.jpeg,.png"
                               class="hidden" onchange="previewFoto('add', this)">
                    </div>

                    {{-- Nama Guru --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                            <i class="fa-solid fa-user text-indigo-400 mr-1"></i>Nama Guru
                        </label>
                        <input type="text" name="name" required
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 placeholder-gray-400 transition"
                               placeholder="Masukkan nama lengkap guru">
                    </div>

                    {{-- Email & Password --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                                <i class="fa-solid fa-envelope text-indigo-400 mr-1"></i>Email
                            </label>
                            <input type="email" name="email" required
                                   class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 placeholder-gray-400 transition"
                                   placeholder="guru@email.com">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                                <i class="fa-solid fa-lock text-indigo-400 mr-1"></i>Password
                            </label>
                            <div class="pw-wrap">
                                <input type="password" id="addPassword" name="password" required
                                       class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 placeholder-gray-400 transition"
                                       placeholder="Masukkan password guru">
                                <span class="pw-toggle" onclick="togglePassword('addPassword', 'addPwIcon')">
                                    <i id="addPwIcon" class="fa-regular fa-eye"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- No. WA & Jenis Kelamin --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                                <i class="fa-brands fa-whatsapp text-emerald-500 mr-1"></i>No. WhatsApp
                            </label>
                            <input type="text" name="no_wa"
                                   class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 placeholder-gray-400 transition"
                                   placeholder="08xxxxxxxxxx">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                                <i class="fa-solid fa-venus-mars text-indigo-400 mr-1"></i>Jenis Kelamin
                            </label>
                            <select name="jenis_kelamin" required
                                    class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 transition">
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                    </div>

                    {{-- Kelas --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                            <i class="fa-solid fa-chalkboard text-indigo-400 mr-1"></i>Kelas
                        </label>
                        <select name="kelas" required
                                class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 transition">
                            <option value="Pra TK">Pra TK</option>
                            <option value="TK">TK</option>
                            <option value="Pra SD">Pra SD</option>
                        </select>
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                            <i class="fa-solid fa-toggle-on text-indigo-400 mr-1"></i>Status
                        </label>
                        <select name="status" required
                                class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 transition">
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                            <i class="fa-solid fa-location-dot text-indigo-400 mr-1"></i>Alamat
                        </label>
                        <textarea name="alamat" rows="2"
                                  class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 placeholder-gray-400 resize-none transition"
                                  placeholder="Masukkan alamat lengkap guru"></textarea>
                    </div>

                </div>{{-- end modal-body --}}

                <button type="submit"
                        class="w-full mt-4 bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 hover:from-indigo-600 hover:to-indigo-700 hover:shadow-lg text-white py-2.5 rounded-xl text-xs font-bold transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Data Guru
                </button>
            </form>
        </div>
    </div>

    {{-- ════════════════════════════════════════════ --}}
    {{-- MODAL EDIT GURU                             --}}
    {{-- ════════════════════════════════════════════ --}}
    <div id="editTeacherModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="modal-panel bg-white dark:bg-slate-800 rounded-3xl p-6 w-full max-w-lg shadow-xl border border-gray-100 dark:border-slate-700">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-user-pen text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base text-gray-800 dark:text-slate-100">Edit Data Guru</h3>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500">Perbarui data akun guru</p>
                    </div>
                </div>
                <button class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 transition"
                        onclick="closeEditModal()">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form id="editTeacherForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body space-y-3">

                    {{-- ═══ ID GURU (readonly, tidak bisa diubah) ═══ --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                            <i class="fa-solid fa-id-badge text-amber-400 mr-1"></i>ID Guru
                        </label>
                        <input type="text" id="editTeacherCode" readonly
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 font-bold cursor-not-allowed focus:outline-none">
                    </div>

                    {{-- ═══ UPLOAD FOTO (dengan foto lama) ═══ --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                            <i class="fa-solid fa-camera text-amber-400 mr-1"></i>Foto Profil
                            <span class="font-normal text-gray-400">(kosongkan untuk tetap memakai foto lama)</span>
                        </label>
                        <div id="editFotoLamaWrap" class="mb-2 flex items-center gap-3">
                            <div class="foto-preview-wrap">
                                <img id="editFotoLama" src="" alt="Foto Lama"
                                     class="w-14 h-14 rounded-full object-cover border-2 border-amber-100">
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 font-semibold">Foto saat ini</p>
                                <p class="text-[10px] text-gray-300">Upload baru untuk menggantinya</p>
                            </div>
                        </div>
                        <div id="editFotoArea" class="foto-upload-area" onclick="document.getElementById('editFotoInput').click()">
                            <div id="editFotoPlaceholder" class="flex flex-col items-center gap-1 py-2">
                                <i class="fa-solid fa-arrow-up-from-bracket text-2xl text-amber-300"></i>
                                <p class="text-xs text-gray-400">Klik untuk ganti foto</p>
                                <p class="text-[10px] text-gray-300">JPG, JPEG, PNG – maks 2MB</p>
                            </div>
                            <div id="editFotoPreviewWrap" class="hidden flex-col items-center gap-2">
                                <div class="foto-preview-wrap">
                                    <img id="editFotoPreview" src="" alt="Preview Baru">
                                    <span class="foto-remove-btn" onclick="removeFoto('edit', event)">
                                        <i class="fa-solid fa-xmark"></i>
                                    </span>
                                </div>
                                <p id="editFotoName" class="text-[10px] text-gray-400 truncate max-w-[180px]"></p>
                            </div>
                        </div>
                        <input type="file" id="editFotoInput" name="foto" accept=".jpg,.jpeg,.png"
                               class="hidden" onchange="previewFoto('edit', this)">
                    </div>

                    {{-- Nama Guru --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                            <i class="fa-solid fa-user text-amber-400 mr-1"></i>Nama Guru
                        </label>
                        <input type="text" id="editTeacherName" name="name" required
                               class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 placeholder-gray-400 transition"
                               placeholder="Masukkan nama lengkap guru">
                    </div>

                    {{-- Email & Password --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                                <i class="fa-solid fa-envelope text-amber-400 mr-1"></i>Email
                            </label>
                            <input type="email" id="editTeacherEmail" name="email" required
                                   class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 placeholder-gray-400 transition"
                                   placeholder="guru@email.com">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                                <i class="fa-solid fa-lock text-amber-400 mr-1"></i>Password
                                <span class="font-normal text-gray-400 text-[9px]">(kosongkan jika tidak diubah)</span>
                            </label>
                            <div class="pw-wrap">
                                <input type="password" id="editPassword" name="password"
                                       class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 placeholder-gray-400 transition"
                                       placeholder="Kosongkan jika tidak ingin mengubah password">
                                <span class="pw-toggle" onclick="togglePassword('editPassword', 'editPwIcon')">
                                    <i id="editPwIcon" class="fa-regular fa-eye"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- No. WA & Jenis Kelamin --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                                <i class="fa-brands fa-whatsapp text-emerald-500 mr-1"></i>No. WhatsApp
                            </label>
                            <input type="text" id="editTeacherWa" name="no_wa"
                                   class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 placeholder-gray-400 transition"
                                   placeholder="08xxxxxxxxxx">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                                <i class="fa-solid fa-venus-mars text-amber-400 mr-1"></i>Jenis Kelamin
                            </label>
                            <select id="editTeacherGender" name="jenis_kelamin" required
                                    class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 transition">
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                    </div>

                    {{-- Kelas --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                            <i class="fa-solid fa-chalkboard text-amber-400 mr-1"></i>Kelas
                        </label>
                        <select id="editTeacherClass" name="kelas" required
                                class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 transition">
                            <option value="Pra TK">Pra TK</option>
                            <option value="TK">TK</option>
                            <option value="Pra SD">Pra SD</option>
                        </select>
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                            <i class="fa-solid fa-toggle-on text-indigo-400 mr-1"></i>Status
                        </label>
                        <select id="editTeacherStatus" name="status" required
                                class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 transition">
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">
                            <i class="fa-solid fa-location-dot text-amber-400 mr-1"></i>Alamat
                        </label>
                        <textarea id="editTeacherAlamat" name="alamat" rows="2"
                                  class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 placeholder-gray-400 resize-none transition"
                                  placeholder="Masukkan alamat lengkap guru"></textarea>
                    </div>

                </div>{{-- end modal-body --}}

                <button type="submit"
                        class="w-full mt-4 bg-gradient-to-r from-amber-500 to-amber-600 shadow-md shadow-amber-900/20 hover:from-amber-600 hover:to-amber-700 hover:shadow-lg text-white py-2.5 rounded-xl text-xs font-bold transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    {{-- ════════════════════════════════════════════ --}}
    {{-- SCRIPTS                                     --}}
    {{-- ════════════════════════════════════════════ --}}
    <script>
    // ─────────────────────────────────────
    // TOGGLE PASSWORD VISIBILITY
    // ─────────────────────────────────────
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

    // ─────────────────────────────────────
    // MODAL TAMBAH
    // ─────────────────────────────────────
    const btnAddTeacher   = document.getElementById('btnAddTeacher');
    const btnCloseModal   = document.getElementById('btnCloseModal');
    const addTeacherModal = document.getElementById('addTeacherModal');

    btnAddTeacher.addEventListener('click', () => {
        addTeacherModal.classList.remove('hidden');
        addTeacherModal.classList.add('flex');
    });
    btnCloseModal.addEventListener('click', () => {
        addTeacherModal.classList.add('hidden');
        addTeacherModal.classList.remove('flex');
        removeFoto('add');
        resetPasswordToggle('addPassword', 'addPwIcon');
    });
    addTeacherModal.addEventListener('click', (e) => {
        if (e.target === addTeacherModal) {
            addTeacherModal.classList.add('hidden');
            addTeacherModal.classList.remove('flex');
            removeFoto('add');
            resetPasswordToggle('addPassword', 'addPwIcon');
        }
    });

    // ─────────────────────────────────────
    // MODAL EDIT
    // ─────────────────────────────────────
    window.openEditModal = function(teacher) {
        const modal = document.getElementById('editTeacherModal');
        const form  = document.getElementById('editTeacherForm');

        form.action = `/dashboard/admin/guru/update/${teacher.id}`;

        document.getElementById('editTeacherCode').value  = teacher.teacher_code   || '';
        document.getElementById('editTeacherName').value  = teacher.name           || '';
        document.getElementById('editTeacherEmail').value = teacher.email          || '';
        document.getElementById('editTeacherWa').value    = teacher.no_wa          || '';
        document.getElementById('editTeacherGender').value= teacher.jenis_kelamin  || '';
        document.getElementById('editTeacherClass').value = teacher.kelas          || 'Pra TK';
        document.getElementById('editTeacherAlamat').value= teacher.alamat         || '';
        document.getElementById('editTeacherStatus').value= teacher.status         || 'Aktif';

        // Reset password field & icon
        document.getElementById('editPassword').value = '';
        resetPasswordToggle('editPassword', 'editPwIcon');

        const fotoLama     = document.getElementById('editFotoLama');
        const fotoLamaWrap = document.getElementById('editFotoLamaWrap');
        if (teacher.foto_url) {
            fotoLama.src = teacher.foto_url;
            fotoLamaWrap.classList.remove('hidden');
        } else {
            fotoLamaWrap.classList.add('hidden');
        }

        removeFoto('edit');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    window.closeEditModal = function() {
        const modal = document.getElementById('editTeacherModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        removeFoto('edit');
        resetPasswordToggle('editPassword', 'editPwIcon');
    };

    let teacherIdToDelete = null;

    window.confirmDeleteTeacher = function(id) {
        teacherIdToDelete = id;
        const modal = document.getElementById('deleteTeacherConfirmModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    };

    window.closeDeleteTeacherModal = function() {
        teacherIdToDelete = null;
        const modal = document.getElementById('deleteTeacherConfirmModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    };

    window.submitDeleteTeacher = function() {
        if (teacherIdToDelete) {
            const form = document.getElementById('globalDeleteTeacherForm');
            if (form) {
                form.action = `/dashboard/admin/guru/delete/${teacherIdToDelete}`;
                form.submit();
            }
        }
    };

    document.getElementById('editTeacherModal').addEventListener('click', function(e) {
        if (e.target === this) closeEditModal();
    });

    // ─────────────────────────────────────
    // RESET TOGGLE PASSWORD ke default (eye)
    // ─────────────────────────────────────
    function resetPasswordToggle(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        if (input) input.type = 'password';
        if (icon) {
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // ─────────────────────────────────────
    // PREVIEW FOTO
    // ─────────────────────────────────────
    window.previewFoto = function(mode, input) {
        const file = input.files[0];
        if (!file) return;

        const allowedTypes = ['image/jpeg','image/jpg','image/png'];
        const maxSize      = 2 * 1024 * 1024;

        if (!allowedTypes.includes(file.type)) {
            alert('Format file tidak didukung.\nHanya JPG, JPEG, dan PNG yang diperbolehkan.');
            input.value = '';
            return;
        }
        if (file.size > maxSize) {
            alert('Ukuran file terlalu besar.\nMaksimal 2MB diperbolehkan.');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            const prefix = mode === 'add' ? 'add' : 'edit';
            document.getElementById(`${prefix}FotoPreview`).src          = e.target.result;
            document.getElementById(`${prefix}FotoName`).textContent     = file.name;
            document.getElementById(`${prefix}FotoPlaceholder`).classList.add('hidden');
            document.getElementById(`${prefix}FotoPreviewWrap`).classList.remove('hidden');
            document.getElementById(`${prefix}FotoPreviewWrap`).classList.add('flex');
        };
        reader.readAsDataURL(file);
    };

    // ─────────────────────────────────────
    // REMOVE PREVIEW FOTO
    // ─────────────────────────────────────
    window.removeFoto = function(mode, event) {
        if (event) event.stopPropagation();
        const prefix = mode === 'add' ? 'add' : 'edit';
        const input  = document.getElementById(`${prefix}FotoInput`);
        if (input) input.value = '';

        const preview = document.getElementById(`${prefix}FotoPreview`);
        const name    = document.getElementById(`${prefix}FotoName`);
        const ph      = document.getElementById(`${prefix}FotoPlaceholder`);
        const pw      = document.getElementById(`${prefix}FotoPreviewWrap`);

        if (preview) preview.src = '';
        if (name)    name.textContent = '';
        if (ph)      ph.classList.remove('hidden');
        if (pw) {
            pw.classList.add('hidden');
            pw.classList.remove('flex');
        }
    };

    // ─────────────────────────────────────
    // DARK MODE
    // ─────────────────────────────────────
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

        // Auto buka modal tambah jika ada validation error
        @if($errors->any() && old('_form') === 'store')
            document.getElementById('addTeacherModal').classList.remove('hidden');
            document.getElementById('addTeacherModal').classList.add('flex');
        @endif

        // ─────────────────────────────────────
        // INTERACTIVE FILTER CARDS & CLIENT-SIDE SEARCH
        // ─────────────────────────────────────
        const cardTotal = document.getElementById('cardTotalGuru');
        const cardAktif = document.getElementById('cardGuruAktif');
        const cardNonaktif = document.getElementById('cardGuruNonaktif');
        const searchInput = document.getElementById('searchTeacherInput');
        const searchForm = document.getElementById('searchTeacherForm');
        const teacherRows = document.querySelectorAll('.teacher-row');
        const emptyRow = document.getElementById('emptyRow');
        const visibleCountSpan = document.getElementById('visibleCount');
        const totalCountSpan = document.getElementById('totalCount');

        let activeFilter = localStorage.getItem('teachers_active_filter') || 'all';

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
                        'border-blue-500', 'dark:border-blue-500',
                        'border-emerald-500', 'dark:border-emerald-500',
                        'border-red-500', 'dark:border-red-500',
                        'ring-2', 'ring-blue-500/20', 'ring-emerald-500/20', 'ring-red-500/20',
                        'shadow-md', 'is-active'
                    );
                    card.classList.add('border-gray-100', 'dark:border-slate-700');
                }
            });

            // Set active classes based on current activeFilter
            if (activeFilter === 'all' && cardTotal) {
                cardTotal.classList.remove('border-gray-100', 'dark:border-slate-700');
                cardTotal.classList.add('border-blue-500', 'dark:border-blue-500', 'ring-2', 'ring-blue-500/20', 'shadow-md', 'is-active');
            } else if (activeFilter === 'Aktif' && cardAktif) {
                cardAktif.classList.remove('border-gray-100', 'dark:border-slate-700');
                cardAktif.classList.add('border-emerald-500', 'dark:border-emerald-500', 'ring-2', 'ring-emerald-500/20', 'shadow-md', 'is-active');
            } else if (activeFilter === 'Tidak Aktif' && cardNonaktif) {
                cardNonaktif.classList.remove('border-gray-100', 'dark:border-slate-700');
                cardNonaktif.classList.add('border-red-500', 'dark:border-red-500', 'ring-2', 'ring-red-500/20', 'shadow-md', 'is-active');
            }

            // 2. Filter Table Rows
            let visibleCount = 0;
            teacherRows.forEach(row => {
                const status = row.getAttribute('data-status');
                const searchText = row.getAttribute('data-search') || '';

                const matchesStatus = (activeFilter === 'all' || status === activeFilter);
                const matchesSearch = (searchQuery === '' || searchText.includes(searchQuery));

                if (matchesStatus && matchesSearch) {
                    row.classList.remove('hidden');
                    visibleCount++;
                } else {
                    row.classList.add('hidden');
                }
            });

            // 3. Manage empty row display
            if (visibleCount === 0 && teacherRows.length > 0) {
                if (emptyRow) emptyRow.classList.remove('hidden');
            } else {
                if (emptyRow) emptyRow.classList.add('hidden');
            }

            // 4. Update count display
            if (visibleCountSpan) visibleCountSpan.textContent = visibleCount;
            if (totalCountSpan) totalCountSpan.textContent = teacherRows.length;
        }

        // Card Click Listeners
        if (cardTotal) {
            cardTotal.addEventListener('click', () => {
                activeFilter = 'all';
                localStorage.setItem('teachers_active_filter', 'all');
                applyFilter();
            });
        }
        if (cardAktif) {
            cardAktif.addEventListener('click', () => {
                activeFilter = 'Aktif';
                localStorage.setItem('teachers_active_filter', 'Aktif');
                applyFilter();
            });
        }
        if (cardNonaktif) {
            cardNonaktif.addEventListener('click', () => {
                activeFilter = 'Tidak Aktif';
                localStorage.setItem('teachers_active_filter', 'Tidak Aktif');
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