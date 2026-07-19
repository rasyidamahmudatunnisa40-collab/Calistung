<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Data Anak / Siswa - Panel Admin</title>
    @include('partials.pwa-head')
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' }</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .bg-waves {
            background-color: #eff6ff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23dbeafe' fill-opacity='1' d='M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,213.3C672,224,768,224,864,213.3C960,203,1056,181,1152,176C1248,171,1344,181,1392,186.7L1440,192L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z'%3E%3C/path%3E%3Cpath fill='%23bfdbfe' fill-opacity='0.6' d='M0,128L48,144C96,160,192,192,288,197.3C384,203,480,181,576,154.7C672,128,768,96,864,117.3C960,139,1056,213,1152,229.3C1248,245,1344,203,1392,181.3L1440,160L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: top center;
        }
        ::-webkit-scrollbar { height: 8px; width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
        .dark ::-webkit-scrollbar-thumb { background: #475569; }
        .stat-card { position: relative; overflow: hidden; }
        .stat-card::after {
            content: '';
            position: absolute; inset: 0;
            border: 2px solid transparent;
            border-radius: inherit;
            transition: border-color .2s ease;
            pointer-events: none;
        }
        .stat-card.is-active::after { border-color: var(--accent, #4f46e5); }
        .table-row-in { animation: rowFade .25s ease both; }
        @keyframes rowFade { from { opacity: 0; transform: translateY(2px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="flex bg-[#f8fafc] dark:bg-slate-900 transition-colors duration-300">

    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-waves min-h-screen">

        {{-- Flash Success --}}
        @if(session('success'))
            <div id="flashMsg" class="mb-5 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold px-4 py-3 rounded-2xl shadow-sm dark:bg-emerald-950/30 dark:border-emerald-900/40 dark:text-emerald-300">
                <span class="w-7 h-7 rounded-full bg-emerald-100 dark:bg-emerald-900/40 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-circle-check text-emerald-500 dark:text-emerald-400"></i>
                </span>
                <span>Berhasil: {{ session('success') }}</span>
                <button onclick="document.getElementById('flashMsg').remove()" class="ml-auto w-6 h-6 rounded-full flex items-center justify-center text-emerald-400 hover:text-emerald-700 hover:bg-emerald-100 dark:hover:bg-emerald-900/40 transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        <header class="flex flex-wrap justify-between items-center gap-4 mb-7">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 tracking-tight">Data Anak / Siswa</h2>
                <p class="text-sm text-gray-500 dark:text-slate-400 mt-1 flex items-center gap-1.5">
                    Beranda <i class="fa-solid fa-chevron-right text-[9px] text-gray-400"></i> <span class="text-indigo-500 font-medium">Data Anak / Siswa</span>
                </p>
            </div>
            @include('admin.partials.header-profile')
        </header>

        {{-- Stat Cards --}}
        <section class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
            <div id="cardSiswaAktif" style="--accent:#3b82f6" class="stat-card bg-white dark:bg-slate-800 p-5 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm flex items-center justify-between cursor-pointer transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-user-group"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Siswa Aktif</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 leading-tight">{{ $siswaAktifCount }} <span class="text-[10px] font-medium text-slate-400">Anak</span></h4>
                    </div>
                </div>
            </div>
            <div id="cardPraTk" style="--accent:#ec4899" class="stat-card bg-white dark:bg-slate-800 p-5 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm flex items-center justify-between cursor-pointer transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 bg-pink-50 dark:bg-pink-950/40 text-pink-600 dark:text-pink-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-shapes"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Pra TK</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 leading-tight">{{ $praTkCount }} <span class="text-[10px] font-medium text-slate-400">Anak</span></h4>
                    </div>
                </div>
            </div>
            <div id="cardTk" style="--accent:#8b5cf6" class="stat-card bg-white dark:bg-slate-800 p-5 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm flex items-center justify-between cursor-pointer transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 bg-purple-50 dark:bg-purple-950/40 text-purple-600 dark:text-purple-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-cubes"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">TK</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 leading-tight">{{ $tkCount }} <span class="text-[10px] font-medium text-slate-400">Anak</span></h4>
                    </div>
                </div>
            </div>
            <div id="cardPraSd" style="--accent:#f59e0b" class="stat-card bg-white dark:bg-slate-800 p-5 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm flex items-center justify-between cursor-pointer transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-book-open"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Pra SD</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 leading-tight">{{ $praSdCount }} <span class="text-[10px] font-medium text-slate-400">Anak</span></h4>
                    </div>
                </div>
            </div>
            <div id="cardTidakAktif" style="--accent:#ef4444" class="stat-card bg-white dark:bg-slate-800 p-5 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm flex items-center justify-between cursor-pointer transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 bg-red-50 dark:bg-red-950/40 text-red-600 dark:text-red-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-user-xmark"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Tidak Aktif</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 leading-tight">{{ $siswaTidakAktif }} <span class="text-[10px] font-medium text-slate-400">Anak</span></h4>
                    </div>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12">
                <div class="bg-white dark:bg-slate-800 dark:border-slate-700 rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

                    <div class="p-5 border-b border-gray-100 dark:border-slate-700 flex flex-wrap justify-between items-center gap-3">
                        <form id="searchStudentForm" action="{{ route('admin.students') }}" method="GET" class="flex gap-3 items-center w-full max-w-md">
                            <div class="relative flex-1">
                                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="text" id="searchStudentInput" name="search" value="{{ request('search') }}" placeholder="Cari nama anak / ID siswa..." class="w-full pl-10 pr-4 py-2.5 text-xs border border-gray-200 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 transition">
                            </div>
                            <button type="submit" class="hidden"></button>
                        </form>
                        <button id="btnAddStudent" class="bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 hover:from-indigo-600 hover:to-indigo-700 hover:shadow-lg text-white px-5 py-2.5 rounded-xl text-xs font-semibold transition-all flex gap-2 items-center">
                            <i class="fa-solid fa-plus"></i> Tambah Anak
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs min-w-[1200px]">
                            <thead>
                                <tr class="bg-gray-50/80 dark:bg-slate-900/50 text-gray-500 dark:text-slate-400 border-b border-gray-100 dark:border-slate-700">
                                    <th class="p-4 font-semibold whitespace-nowrap">No</th>
                                    <th class="p-4 font-semibold whitespace-nowrap">Foto</th>
                                    <th class="p-4 font-semibold whitespace-nowrap">ID Anak</th>
                                    <th class="p-4 font-semibold whitespace-nowrap">Nama</th>
                                    <th class="p-4 font-semibold whitespace-nowrap">Nama Ayah</th>
                                    <th class="p-4 font-semibold whitespace-nowrap">Nama Ibu</th>
                                    <th class="p-4 font-semibold whitespace-nowrap">Jenis Kelamin</th>
                                    <th class="p-4 font-semibold whitespace-nowrap">Agama</th>
                                    <th class="p-4 font-semibold whitespace-nowrap">Asal Sekolah</th>
                                    <th class="p-4 font-semibold whitespace-nowrap">Kelas Bimbingan</th>
                                    <th class="p-4 font-semibold whitespace-nowrap">Tanggal Masuk</th>
                                    <th class="p-4 font-semibold whitespace-nowrap">Waktu Bimbingan</th>
                                    <th class="p-4 font-semibold whitespace-nowrap">Status</th>
                                    <th class="p-4 font-semibold text-center whitespace-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="studentsTableBody" class="text-gray-700 dark:text-slate-200 divide-y divide-gray-50 dark:divide-slate-700">
                                @forelse($studentsList as $student)
                                    @php
                                        $colors = ['f472b6', '3b82f6', 'ec4899', 'f59e0b', '10b981', '8b5cf6'];
                                        $avatarColor = $colors[$student->id % count($colors)];
                                    @endphp
                                    <tr class="student-row table-row-in hover:bg-indigo-50/40 dark:hover:bg-slate-700/60 transition-colors" data-status="{{ $student->status ?? 'Aktif' }}" data-class="{{ $student->class_group ?? 'Pra TK' }}" data-search="{{ strtolower($student->name . ' ' . ($student->student_code ?? '') . ' ' . ($student->parent->father_name ?? '') . ' ' . ($student->parent->mother_name ?? '')) }}">
                                        <td class="p-4 text-center text-gray-400 dark:text-slate-500 font-medium">{{ $loop->iteration }}</td>
                                        <td class="p-4">
                                            {{-- ✅ Tampilkan foto upload jika ada, fallback ke avatar via onerror --}}
                                            <img
                                                src="{{ $student->photo ? asset('storage/' . $student->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($student->name) . '&background=' . $avatarColor . '&color=fff' }}"
                                                onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background={{ $avatarColor }}&color=fff';"
                                                class="w-9 h-9 rounded-full border-2 border-white dark:border-slate-700 shadow-sm object-cover">
                                        </td>
                                        <td class="p-4 font-semibold text-indigo-600 dark:text-indigo-400">{{ $student->student_code }}</td>
                                        <td class="p-4 font-bold text-gray-800 dark:text-slate-100 whitespace-nowrap">{{ $student->name }}</td>
                                        <td class="p-4 text-gray-500 dark:text-slate-400">{{ $student->parent->father_name ?? '-' }}</td>
                                        <td class="p-4 text-gray-500 dark:text-slate-400">{{ $student->parent->mother_name ?? '-' }}</td>
                                        <td class="p-4 text-gray-500 dark:text-slate-400">{{ $student->gender }}</td>
                                        <td class="p-4 text-gray-500 dark:text-slate-400">{{ $student->religion }}</td>
                                        <td class="p-4 text-gray-500 dark:text-slate-400">{{ $student->school_origin }}</td>
                                        <td class="p-4">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-200">{{ $student->class_group }}</span>
                                        </td>
                                        <td class="p-4 text-gray-500 dark:text-slate-400 whitespace-nowrap">{{ \Carbon\Carbon::parse($student->entry_date)->format('d/m/Y') }}</td>
                                        <td class="p-4 text-gray-500 dark:text-slate-400 whitespace-nowrap">{{ $student->schedule_package }}</td>
                                        <td class="p-4">
                                            @if($student->status === 'Aktif')
                                                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-md text-[10px] font-bold border border-emerald-100 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-900/30">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-600 px-2.5 py-1 rounded-md text-[10px] font-bold border border-red-100 dark:bg-red-950/20 dark:text-red-400 dark:border-red-900/30">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Tidak Aktif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="p-4" onclick="event.stopPropagation();">
                                            <div class="flex gap-2 justify-center">
                                                <form action="{{ route('admin.students.toggle-status', $student->id) }}" method="POST" class="inline m-0">
                                                    @csrf
                                                    <button type="submit"
                                                            class="w-8 h-8 {{ ($student->status ?? 'Aktif') === 'Aktif' ? 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-950/30 dark:text-emerald-400 dark:hover:bg-emerald-900/40' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600' }} rounded-lg flex items-center justify-center transition"
                                                            title="{{ ($student->status ?? 'Aktif') === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                        <i class="fa-solid {{ ($student->status ?? 'Aktif') === 'Aktif' ? 'fa-user-check' : 'fa-user-slash' }} text-[11px]"></i>
                                                    </button>
                                                </form>
                                                <button onclick='openEditModal({{ json_encode($student) }})' class="w-8 h-8 bg-amber-50 text-amber-600 hover:bg-amber-100 dark:bg-amber-950/30 dark:text-amber-400 dark:hover:bg-amber-900/40 rounded-lg flex items-center justify-center transition" title="Edit"><i class="fa-solid fa-pen"></i></button>
                                                @if(($student->status ?? 'Aktif') !== 'Aktif')
                                                    <button type="button" onclick="confirmDeleteStudent({{ $student->id }})" class="w-8 h-8 bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-950/30 dark:text-red-400 dark:hover:bg-red-900/40 rounded-lg flex items-center justify-center transition" title="Hapus"><i class="fa-regular fa-trash-can"></i></button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="14" class="p-14 text-center">
                                            <div class="flex flex-col items-center gap-2 text-gray-400 dark:text-slate-500">
                                                <div class="w-14 h-14 rounded-full bg-gray-50 dark:bg-slate-900/50 flex items-center justify-center text-2xl mb-1">
                                                    <i class="fa-solid fa-users-slash"></i>
                                                </div>
                                                <p class="font-medium text-sm">Tidak ada data siswa.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                                <tr id="emptyRow" class="hidden">
                                    <td colspan="14" class="p-14 text-center">
                                        <div class="flex flex-col items-center gap-2 text-gray-400 dark:text-slate-500">
                                            <div class="w-14 h-14 rounded-full bg-gray-50 dark:bg-slate-900/50 flex items-center justify-center text-2xl mb-1">
                                                <i class="fa-solid fa-magnifying-glass"></i>
                                            </div>
                                            <p class="font-medium text-sm">Tidak ada data anak yang cocok.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="p-4 border-t border-gray-100 dark:border-slate-700 flex flex-wrap justify-between items-center gap-3 text-xs text-gray-500 dark:text-slate-400">
                        <p id="paginationText">Menampilkan <span id="visibleCount" class="font-semibold text-gray-700 dark:text-slate-200">{{ $studentsList->count() }}</span> dari <span id="totalCount" class="font-semibold text-gray-700 dark:text-slate-200">{{ $studentsList->count() }}</span> data</p>
                        <div class="flex items-center gap-1">
                            <button class="w-7 h-7 flex items-center justify-center rounded-lg bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 text-white font-semibold">1</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    {{-- Form Hapus Global --}}
    <form id="globalDeleteStudentForm" method="POST" class="hidden">
        @csrf
    </form>

    {{-- Modal Konfirmasi Hapus --}}
    <div id="deleteStudentConfirmModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="bg-white dark:bg-slate-800 dark:border-slate-700 rounded-3xl p-6 w-full max-w-sm shadow-2xl border border-gray-100">
            <div class="flex items-center gap-3 mb-4 text-red-600 dark:text-red-500">
                <div class="w-11 h-11 bg-red-50 dark:bg-red-950/30 rounded-xl flex items-center justify-center text-lg">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 class="font-bold text-base text-gray-800 dark:text-slate-100">Konfirmasi Hapus Data</h3>
            </div>
            <div class="space-y-1.5 mb-6">
                <p class="text-xs text-gray-600 dark:text-slate-300">Apakah Anda yakin ingin menghapus data siswa ini?</p>
                <p class="text-xs text-red-500 font-semibold">Data yang sudah dihapus tidak dapat dikembalikan.</p>
            </div>
            <div class="flex gap-3 justify-end text-xs">
                <button type="button" onclick="closeDeleteStudentModal()" class="px-4 py-2.5 bg-gray-100 dark:bg-slate-700 text-gray-600 dark:text-slate-300 rounded-xl hover:bg-gray-200 dark:hover:bg-slate-600 transition font-semibold">Batal</button>
                <button type="button" onclick="submitDeleteStudent()" class="px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl transition font-semibold shadow-md shadow-red-900/20">Ya, Hapus Data</button>
            </div>
        </div>
    </div>

    {{-- ===================== MODAL TAMBAH ===================== --}}
    <div id="addStudentModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="bg-white dark:bg-slate-800 dark:border-slate-700 rounded-3xl p-6 w-full max-w-md shadow-2xl border border-gray-100 transform transition-all max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-5 pb-4 border-b border-gray-100 dark:border-slate-700">
                <h3 class="font-bold text-lg text-gray-800 dark:text-slate-100">Tambah Data Anak</h3>
                <button id="btnCloseModal" class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 transition"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            {{-- ✅ Tambah enctype untuk upload file --}}
            <form action="{{ route('admin.students.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                {{-- ✅ Field Upload Foto Profil --}}
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-2">Foto Profil</label>
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-full bg-gray-100 dark:bg-slate-700 border-2 border-dashed border-gray-300 dark:border-slate-500 flex items-center justify-center overflow-hidden flex-shrink-0">
                            <i class="fa-solid fa-user text-gray-300 dark:text-slate-500 text-2xl" id="addPhotoIcon"></i>
                            <img id="addPhotoImg" src="" class="w-full h-full object-cover hidden" alt="Preview Foto">
                        </div>
                        <div class="flex-1">
                            <label for="addPhotoInput" class="cursor-pointer inline-flex items-center gap-2 px-3 py-2 border border-gray-200 dark:border-slate-600 rounded-xl text-xs text-gray-600 dark:text-slate-300 bg-gray-50 dark:bg-slate-700 hover:bg-gray-100 dark:hover:bg-slate-600 transition font-medium">
                                <i class="fa-solid fa-upload text-indigo-500"></i> Pilih Foto
                            </label>
                            <input type="file" id="addPhotoInput" name="photo" accept="image/*" class="hidden">
                            <p class="text-[10px] text-gray-400 dark:text-slate-500 mt-1.5">Format: JPG, PNG, maks. 2MB. (Opsional)</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">ID Anak</label>
                        <input type="text" name="student_code" value="{{ $nextStudentCode }}" readonly required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs bg-gray-100 dark:bg-slate-700 font-bold text-indigo-600 dark:text-indigo-400 outline-none cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Jenis Kelamin</label>
                        <select name="gender" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Agama</label>
                        <select name="religion" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Konghucu">Konghucu</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Asal Sekolah</label>
                    <input type="text" name="school_origin" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Kelas Bimbingan</label>
                        <select name="class_group" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                            <option value="Pra TK">Pra TK</option>
                            <option value="TK">TK</option>
                            <option value="Pra SD">Pra SD</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Status</label>
                        <select name="status" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Tanggal Masuk Bimbingan</label>
                        <input type="date" name="entry_date" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Waktu Bimbingan</label>
                        <select name="schedule_package" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                            <option value="3x1 minggu">3x1 minggu</option>
                            <option value="6x1 minggu">6x1 minggu</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Orang Tua / Wali</label>
                    <select name="parent_id" class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                        <option value="">Pilih Orang Tua / Wali</option>
                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}">Ayah {{ $parent->father_name }} / Ibu {{ $parent->mother_name }} ({{ $parent->parent_code }})</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full mt-2 bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 hover:from-indigo-600 hover:to-indigo-700 hover:shadow-lg text-white py-3 rounded-xl text-xs font-bold transition-all">
                    Simpan Data Anak
                </button>
            </form>
        </div>
    </div>

    {{-- ===================== MODAL EDIT ===================== --}}
    <div id="editStudentModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="bg-white dark:bg-slate-800 dark:border-slate-700 rounded-3xl p-6 w-full max-w-md shadow-2xl border border-gray-100 transform transition-all max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-5 pb-4 border-b border-gray-100 dark:border-slate-700">
                <h3 class="font-bold text-lg text-gray-800 dark:text-slate-100">Edit Data Anak</h3>
                <button id="btnEditCloseModal" class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 transition" onclick="closeEditModal()"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            {{-- ✅ Tambah enctype untuk upload file --}}
            <form id="editStudentForm" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                {{-- ✅ Field Upload Foto Profil Edit --}}
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-2">Foto Profil</label>
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-full bg-gray-100 dark:bg-slate-700 border-2 border-dashed border-gray-300 dark:border-slate-500 flex items-center justify-center overflow-hidden flex-shrink-0">
                            <i class="fa-solid fa-user text-gray-300 dark:text-slate-500 text-2xl" id="editPhotoIcon"></i>
                            <img id="editPhotoImg" src="" class="w-full h-full object-cover hidden" alt="Preview Foto">
                        </div>
                        <div class="flex-1">
                            <label for="editPhotoInput" class="cursor-pointer inline-flex items-center gap-2 px-3 py-2 border border-gray-200 dark:border-slate-600 rounded-xl text-xs text-gray-600 dark:text-slate-300 bg-gray-50 dark:bg-slate-700 hover:bg-gray-100 dark:hover:bg-slate-600 transition font-medium">
                                <i class="fa-solid fa-upload text-indigo-500"></i> Ganti Foto
                            </label>
                            <input type="file" id="editPhotoInput" name="photo" accept="image/*" class="hidden">
                            <p class="text-[10px] text-gray-400 dark:text-slate-500 mt-1.5">Biarkan kosong jika tidak ingin mengubah foto.</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">ID Anak</label>
                        <input type="text" id="editStudentCode" name="student_code" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Nama Lengkap</label>
                        <input type="text" id="editStudentName" name="name" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Jenis Kelamin</label>
                        <select id="editStudentGender" name="gender" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Agama</label>
                        <select id="editStudentReligion" name="religion" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Konghucu">Konghucu</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Asal Sekolah</label>
                    <input type="text" id="editStudentSchool" name="school_origin" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Kelas Bimbingan</label>
                        <select id="editStudentClass" name="class_group" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                            <option value="Pra TK">Pra TK</option>
                            <option value="TK">TK</option>
                            <option value="Pra SD">Pra SD</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Status</label>
                        <select id="editStudentStatus" name="status" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Tanggal Masuk Bimbingan</label>
                        <input type="date" id="editStudentDate" name="entry_date" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Waktu Bimbingan</label>
                        <select id="editStudentTime" name="schedule_package" required class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                            <option value="3x1 minggu">3x1 minggu</option>
                            <option value="6x1 minggu">6x1 minggu</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1">Orang Tua / Wali</label>
                    <select id="editStudentParent" name="parent_id" class="w-full px-3 py-2.5 border border-gray-200 dark:border-slate-600 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-900/40 focus:border-indigo-500 bg-gray-50 dark:bg-slate-700 dark:text-slate-100 transition">
                        <option value="">Pilih Orang Tua / Wali</option>
                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}">Ayah {{ $parent->father_name }} / Ibu {{ $parent->mother_name }} ({{ $parent->parent_code }})</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full mt-2 bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 hover:from-indigo-600 hover:to-indigo-700 hover:shadow-lg text-white py-3 rounded-xl text-xs font-bold transition-all">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <script>
        // ===================== MODAL TAMBAH =====================
        const btnAddStudent = document.getElementById('btnAddStudent');
        const btnCloseModal = document.getElementById('btnCloseModal');
        const addStudentModal = document.getElementById('addStudentModal');

        btnAddStudent.addEventListener('click', () => {
            addStudentModal.classList.remove('hidden');
            addStudentModal.classList.add('flex');
        });

        btnCloseModal.addEventListener('click', () => {
            addStudentModal.classList.add('hidden');
            addStudentModal.classList.remove('flex');
            // Reset preview foto tambah
            document.getElementById('addPhotoImg').src = '';
            document.getElementById('addPhotoImg').classList.add('hidden');
            document.getElementById('addPhotoIcon').classList.remove('hidden');
            document.getElementById('addPhotoInput').value = '';
        });

        // ===================== PREVIEW FOTO TAMBAH =====================
        document.getElementById('addPhotoInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    const img = document.getElementById('addPhotoImg');
                    const icon = document.getElementById('addPhotoIcon');
                    img.src = ev.target.result;
                    img.classList.remove('hidden');
                    icon.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        // ===================== PREVIEW FOTO EDIT =====================
        document.getElementById('editPhotoInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    const img = document.getElementById('editPhotoImg');
                    const icon = document.getElementById('editPhotoIcon');
                    img.src = ev.target.result;
                    img.classList.remove('hidden');
                    icon.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        // ===================== MODAL EDIT =====================
        window.openEditModal = function(student) {
            const modal = document.getElementById('editStudentModal');
            const form = document.getElementById('editStudentForm');

            form.action = `/dashboard/admin/siswa/update/${student.id}`;

            document.getElementById('editStudentCode').value = student.student_code;
            document.getElementById('editStudentName').value = student.name;
            document.getElementById('editStudentGender').value = student.gender;
            document.getElementById('editStudentReligion').value = student.religion;
            document.getElementById('editStudentSchool').value = student.school_origin;
            document.getElementById('editStudentClass').value = student.class_group;
            document.getElementById('editStudentStatus').value = student.status;
            document.getElementById('editStudentDate').value = student.entry_date;
            document.getElementById('editStudentTime').value = student.schedule_package;
            document.getElementById('editStudentParent').value = student.parent_id || '';

            // ✅ Tampilkan foto yang sudah ada (jika ada)
            const editImg = document.getElementById('editPhotoImg');
            const editIcon = document.getElementById('editPhotoIcon');
            if (student.photo) {
                editImg.src = '/storage/' + student.photo;
                editImg.classList.remove('hidden');
                editIcon.classList.add('hidden');
            } else {
                editImg.src = '';
                editImg.classList.add('hidden');
                editIcon.classList.remove('hidden');
            }

            // Reset input file agar tidak mengirim file lama
            document.getElementById('editPhotoInput').value = '';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        window.closeEditModal = function() {
            const modal = document.getElementById('editStudentModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        let studentIdToDelete = null;

        window.confirmDeleteStudent = function(id) {
            studentIdToDelete = id;
            const modal = document.getElementById('deleteStudentConfirmModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        };

        window.closeDeleteStudentModal = function() {
            studentIdToDelete = null;
            const modal = document.getElementById('deleteStudentConfirmModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        };

        window.submitDeleteStudent = function() {
            if (studentIdToDelete) {
                const form = document.getElementById('globalDeleteStudentForm');
                if (form) {
                    form.action = `/dashboard/admin/siswa/delete/${studentIdToDelete}`;
                    form.submit();
                }
            }
        };
    </script>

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

            // ─────────────────────────────────────
            // INTERACTIVE FILTER CARDS & CLIENT-SIDE SEARCH FOR STUDENTS
            // ─────────────────────────────────────
            const cardSiswaAktif = document.getElementById('cardSiswaAktif');
            const cardPraTk = document.getElementById('cardPraTk');
            const cardTk = document.getElementById('cardTk');
            const cardPraSd = document.getElementById('cardPraSd');
            const cardTidakAktif = document.getElementById('cardTidakAktif');
            const searchInput = document.getElementById('searchStudentInput');
            const searchForm = document.getElementById('searchStudentForm');
            const studentRows = document.querySelectorAll('.student-row');
            const emptyRow = document.getElementById('emptyRow');
            const visibleCountSpan = document.getElementById('visibleCount');
            const totalCountSpan = document.getElementById('totalCount');

            let activeFilter = localStorage.getItem('students_active_filter') || 'Siswa Aktif';

            if (searchForm) {
                searchForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                });
            }

            function applyFilter() {
                const searchQuery = searchInput ? searchInput.value.toLowerCase().trim() : '';

                // 1. Manage Active Card Styling
                [cardSiswaAktif, cardPraTk, cardTk, cardPraSd, cardTidakAktif].forEach(card => {
                    if (card) card.classList.remove('is-active');
                });

                if (activeFilter === 'Siswa Aktif' && cardSiswaAktif) cardSiswaAktif.classList.add('is-active');
                else if (activeFilter === 'Pra TK' && cardPraTk) cardPraTk.classList.add('is-active');
                else if (activeFilter === 'TK' && cardTk) cardTk.classList.add('is-active');
                else if (activeFilter === 'Pra SD' && cardPraSd) cardPraSd.classList.add('is-active');
                else if (activeFilter === 'Tidak Aktif' && cardTidakAktif) cardTidakAktif.classList.add('is-active');

                // 2. Filter Table Rows
                let visibleCount = 0;
                studentRows.forEach(row => {
                    const status = row.getAttribute('data-status');
                    const classGroup = row.getAttribute('data-class');
                    const searchText = row.getAttribute('data-search') || '';

                    let matchesStatus = false;
                    if (activeFilter === 'Siswa Aktif') {
                        matchesStatus = (status === 'Aktif');
                    } else if (activeFilter === 'Pra TK') {
                        matchesStatus = (status === 'Aktif' && classGroup === 'Pra TK');
                    } else if (activeFilter === 'TK') {
                        matchesStatus = (status === 'Aktif' && classGroup === 'TK');
                    } else if (activeFilter === 'Pra SD') {
                        matchesStatus = (status === 'Aktif' && classGroup === 'Pra SD');
                    } else if (activeFilter === 'Tidak Aktif') {
                        matchesStatus = (status === 'Tidak Aktif');
                    }

                    const matchesSearch = (searchQuery === '' || searchText.includes(searchQuery));

                    if (matchesStatus && matchesSearch) {
                        row.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        row.classList.add('hidden');
                    }
                });

                // 3. Manage empty row display
                if (visibleCount === 0 && studentRows.length > 0) {
                    if (emptyRow) emptyRow.classList.remove('hidden');
                } else {
                    if (emptyRow) emptyRow.classList.add('hidden');
                }

                // 4. Update count display
                if (visibleCountSpan) visibleCountSpan.textContent = visibleCount;
                if (totalCountSpan) totalCountSpan.textContent = studentRows.length;
            }

            // Card Click Listeners
            if (cardSiswaAktif) {
                cardSiswaAktif.addEventListener('click', () => {
                    activeFilter = 'Siswa Aktif';
                    localStorage.setItem('students_active_filter', 'Siswa Aktif');
                    applyFilter();
                });
            }
            if (cardPraTk) {
                cardPraTk.addEventListener('click', () => {
                    activeFilter = 'Pra TK';
                    localStorage.setItem('students_active_filter', 'Pra TK');
                    applyFilter();
                });
            }
            if (cardTk) {
                cardTk.addEventListener('click', () => {
                    activeFilter = 'TK';
                    localStorage.setItem('students_active_filter', 'TK');
                    applyFilter();
                });
            }
            if (cardPraSd) {
                cardPraSd.addEventListener('click', () => {
                    activeFilter = 'Pra SD';
                    localStorage.setItem('students_active_filter', 'Pra SD');
                    applyFilter();
                });
            }
            if (cardTidakAktif) {
                cardTidakAktif.addEventListener('click', () => {
                    activeFilter = 'Tidak Aktif';
                    localStorage.setItem('students_active_filter', 'Tidak Aktif');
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