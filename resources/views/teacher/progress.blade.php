<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Perkembangan Anak - Sistem Monitoring Calistung</title>
    @include('partials.pwa-head')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="{{ asset('assets/css/dashboard.css') . '?v=' . time() }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            corePlugins: {
                preflight: false,
            }
        }
    </script>
</head>
<body>
<script>
    if (localStorage.getItem('calistung_theme') === 'dark') {
        document.body.classList.add('dark-theme');
    }
</script>

<div class="dashboard-layout">
    
    @include('teacher.partials.sidebar')

    <main class="main-content">
        
        <!-- Header -->
        <header class="mb-4">
            @include('teacher.partials.header')

            <!-- Page Title -->
            <div class="text-start">
                <h1 class="page-title" style="font-size: 2rem; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.5px;">Perkembangan Anak</h1>
                <p class="welcome-subtitle" style="color: #475569; margin: 4px 0 0 0; font-size: 1rem; font-weight: 500;">Dashboard > Perkembangan Anak</p>
            </div>
        </header>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px; font-weight: 600; border: none; background-color: #ecfdf5; color: #059669; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px; font-weight: 600; border: none; background-color: #fef2f2; color: #b91c1c; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <section class="row g-4">
            <div class="col-lg-12">
                <div class="section-card">
                    <div class="section-card-header align-items-center">
                        <h3 class="section-card-title">Daftar Perkembangan Anak</h3>
                        <div class="d-flex gap-2 align-items-center">
                            <form action="{{ route('teacher.progress') }}" method="GET" class="search-input-container m-0">
                                <input type="text" name="search" id="searchChild" value="{{ request('search') }}" placeholder="Cari nama anak...">
                                <i class="bi bi-search search-icon"></i>
                            </form>
                        </div>
                    </div>

                    <div class="table-custom-container" style="overflow-x: auto;">
                        <table class="table-custom" id="childTable">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th style="width: 60px;">Foto</th>
                                    <th>ID Anak</th>
                                    <th>Nama</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Agama</th>
                                    <th>Asal Sekolah</th>
                                    <th>Kelas Bimbingan</th>
                                    <th>Tanggal Masuk</th>
                                    <th>Waktu Bimbingan</th>
                                    <th>Status</th>
                                    <th style="width: 100px; text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($studentsList as $idx => $student)
                                @php
                                    $isInactive = $student->status !== 'Aktif';
                                @endphp
                                <tr data-id="{{ $student->id }}" class="{{ $isInactive ? 'table-secondary opacity-60 text-gray-500 bg-gray-100/50' : '' }}">
                                    <td>{{ $idx + 1 }}</td>
                                    <td>
                                        <img 
                                            src="{{ $student->photo_url }}" 
                                            alt="{{ $student->name }}" 
                                            class="rounded-full object-cover" 
                                            style="width: 32px; height: 32px; min-width: 32px; min-height: 32px;" 
                                            onerror="this.src='{{ asset('assets/images/default-avatar.svg') }}'"
                                        >
                                    </td>
                                    <td>{{ $student->student_code }}</td>
                                    <td class="child-name-cell font-semibold">{{ $student->name }}</td>
                                    <td><span class="gender-badge {{ $student->gender == 'Laki-laki' ? 'laki-laki' : 'perempuan' }}">{{ $student->gender }}</span></td>
                                    <td>{{ $student->religion }}</td>
                                    <td>{{ $student->school_origin }}</td>
                                    <td><span class="class-badge" style="background:#fcf6bd; color:#d4a373; padding:4px 8px; border-radius:6px; font-weight:bold; font-size:0.8rem;">{{ $student->class_group }}</span></td>
                                    <td>{{ \Carbon\Carbon::parse($student->entry_date)->format('d/m/Y') }}</td>
                                    <td>{{ $student->schedule_package }}</td>
                                    <td><span class="status-badge" style="background:{{ $student->status == 'Aktif' ? '#ecfdf5' : '#fee2e2' }}; color:{{ $student->status == 'Aktif' ? '#059669' : '#b91c1c' }}; padding:4px 8px; border-radius:6px; font-weight:bold; font-size:0.75rem;">{{ $student->status == 'Aktif' ? 'Aktif' : 'Nonaktif' }}</span></td>
                                    <td style="text-align: center;">
                                        <div class="flex items-center justify-center gap-2">
                                            @if($isInactive)
                                                <a href="javascript:void(0)" class="w-8 h-8 bg-gray-300 text-gray-500 rounded-lg flex items-center justify-center text-decoration-none cursor-not-allowed opacity-50" title="Data anak ini berstatus Nonaktif" disabled>
                                                    <i class="fa-solid fa-chart-line text-[0.85rem]"></i>
                                                </a>
                                                <a href="javascript:void(0)" class="w-8 h-8 bg-gray-300 text-gray-500 rounded-lg flex items-center justify-center text-decoration-none cursor-not-allowed opacity-50" title="Data anak ini berstatus Nonaktif" disabled>
                                                    <i class="fa-solid fa-eye text-[0.85rem]"></i>
                                                </a>
                                            @else
                                                <a href="{{ route('teacher.progress.input') }}?student_id={{ $student->id }}" class="w-8 h-8 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg transition-all flex items-center justify-center text-decoration-none" title="Input Perkembangan">
                                                    <i class="fa-solid fa-chart-line text-[0.85rem]"></i>
                                                </a>
                                                <a href="{{ route('teacher.reports') }}?student_id={{ $student->id }}" class="w-8 h-8 bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200 rounded-lg transition-all flex items-center justify-center text-decoration-none" title="Lihat Detail">
                                                    <i class="fa-solid fa-eye text-[0.85rem]"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="12" class="p-8 text-center text-gray-400 bg-gray-50/50 italic">Tidak ada siswa bimbingan pada kelas {{ Auth::user()->kelas }} ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination-container">
                        <span id="paginationInfo">Menampilkan 1 - {{ $studentsList->count() }} dari {{ $studentsList->count() }} data</span>
                        <div class="pagination-buttons">
                            <button class="pagination-btn">Sebelumnya</button>
                            <button class="pagination-btn active">1</button>
                            <button class="pagination-btn">Selanjutnya</button>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // 1. Sidebar Collapse
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });
    }

    // 2. Client-side Search filter
    const searchInput = document.getElementById('searchChild');
    const tableRows = document.querySelectorAll('#childTable tbody tr:not(.empty-row)');
    const paginationInfo = document.getElementById('paginationInfo');

    if (searchInput) {
        searchInput.addEventListener('keyup', () => {
            const searchQuery = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;

            tableRows.forEach(row => {
                const name = row.querySelector('.child-name-cell').textContent.toLowerCase();
                if (name.includes(searchQuery)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            paginationInfo.textContent = `Menampilkan 1 - ${visibleCount} dari ${visibleCount} data`;
        });
    }

    // Theme Management
    window.addEventListener('DOMContentLoaded', () => {
        const themeToggleBtn = document.getElementById('themeToggleBtn');
        const themeToggleIcon = document.getElementById('themeToggleIcon');
        const themeToggleText = document.getElementById('themeToggleText');
        const themeToggleTrack = document.getElementById('themeToggleTrack');
        const themeToggleThumb = document.getElementById('themeToggleThumb');

        function applyTheme(theme) {
            if (theme === 'dark') {
                document.body.classList.add('dark-theme');
                if (themeToggleIcon) themeToggleIcon.className = 'bi bi-sun-fill';
                if (themeToggleText) themeToggleText.textContent = 'Mode Terang';
                if (themeToggleTrack) themeToggleTrack.style.background = '#3b82f6';
                if (themeToggleThumb) themeToggleThumb.style.left = '18px';
            } else {
                document.body.classList.remove('dark-theme');
                if (themeToggleIcon) themeToggleIcon.className = 'bi bi-moon-fill';
                if (themeToggleText) themeToggleText.textContent = 'Mode Gelap';
                if (themeToggleTrack) themeToggleTrack.style.background = '#cbd5e1';
                if (themeToggleThumb) themeToggleThumb.style.left = '2px';
            }
        }

        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', () => {
                const isDark = document.body.classList.contains('dark-theme');
                const nextTheme = isDark ? 'light' : 'dark';
                localStorage.setItem('calistung_theme', nextTheme);
                applyTheme(nextTheme);
            });
        }

        applyTheme(localStorage.getItem('calistung_theme') || 'light');
    });
</script>
</body>
</html>