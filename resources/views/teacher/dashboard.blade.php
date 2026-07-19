<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - Sistem Monitoring Calistung</title>
    @include('partials.pwa-head')

    <!-- Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/dashboard.css') . '?v=' . time() }}" rel="stylesheet">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* ===== Base polish (safe overrides on top of dashboard.css) ===== */
        body { background-color: #f8fafc; }
        body.dark-theme { background-color: #0f172a; }

        /* ===== Top bar ===== */
        #sidebarToggle {
            width: 40px; height: 40px;
            border-radius: 10px !important;
            display: flex; align-items: center; justify-content: center;
            transition: background-color .15s ease, color .15s ease;
        }
        #sidebarToggle:hover { background-color: #f1f5f9 !important; }
        body.dark-theme #sidebarToggle:hover { background-color: #1e293b !important; }

        .user-profile-dropdown {
            transition: box-shadow .15s ease, border-color .15s ease, transform .1s ease;
        }
        .user-profile-dropdown:hover {
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
            border-color: #cbd5e1 !important;
        }
        body.dark-theme .user-profile-dropdown {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        body.dark-theme .user-profile-dropdown .profile-name { color: #e2e8f0 !important; }

        .page-title { }
        body.dark-theme .page-title { color: #f1f5f9 !important; }
        body.dark-theme .welcome-subtitle { color: #94a3b8 !important; }

        /* Kelas diampu info card */
        .kelas-info-card {
            transition: box-shadow .15s ease, transform .15s ease;
        }
        .kelas-info-card:hover { box-shadow: 0 8px 20px rgba(5, 150, 105, 0.12); }
        body.dark-theme .kelas-info-card {
            background-color: rgba(5, 150, 105, 0.08) !important;
            border-color: #059669 !important;
        }
        body.dark-theme .kelas-info-card .kelas-info-title { color: #f1f5f9 !important; }
        body.dark-theme .kelas-info-card .kelas-info-caption { color: #94a3b8 !important; }
        body.dark-theme .kelas-info-card .kelas-info-label { color: #94a3b8 !important; }

        /* ===== Metric summary cards ===== */
        .summary-card {
            border-radius: 20px !important;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06) !important;
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12) !important;
        }
        .card-icon-container {
            border-radius: 12px !important;
            backdrop-filter: blur(2px);
        }
        .card-label { opacity: 0.92; }
        .card-value { letter-spacing: -0.5px; }
        .card-action {
            display: inline-flex; align-items: center; gap: 4px;
            transition: gap .15s ease;
        }
        .card-action:hover { gap: 8px; }

        /* ===== Section cards ===== */
        .section-card {
            border-radius: 20px !important;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.05) !important;
            border: 1px solid #f1f5f9 !important;
        }
        body.dark-theme .section-card {
            background-color: #1e293b !important;
            border-color: #334155 !important;
        }
        .section-card-title { font-weight: 800 !important; color: #0f172a; }
        body.dark-theme .section-card-title { color: #f1f5f9 !important; }

        .btn-secondary-custom {
            border-radius: 10px !important;
            font-weight: 700 !important;
            transition: background-color .15s ease, transform .1s ease;
        }
        .btn-secondary-custom:hover { transform: translateY(-1px); }

        /* ===== Chart section enhancements ===== */
        .charts-row {
            display: flex;
            gap: 24px;
            align-items: stretch;
        }
        .chart-card-main {
            flex: 1 1 68%;
            min-width: 0;
        }
        .chart-card-side {
            flex: 1 1 32%;
            min-width: 280px;
            display: flex;
            flex-direction: column;
        }
        @media (max-width: 991px) {
            .charts-row { flex-direction: column; }
            .chart-card-main, .chart-card-side { flex: 1 1 100%; }
        }

        .section-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 4px;
        }
        .section-card-subtitle {
            font-size: 0.8rem;
            color: #64748b;
            margin: 0 0 18px 0;
            font-weight: 500;
        }

        .filter-dropdown-group {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }
        .custom-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #334155;
            background-color: #f8fafc;
            transition: border-color .15s ease, background-color .15s ease, box-shadow .15s ease;
        }
        .custom-select:hover { border-color: #94a3b8; }
        .custom-select:focus { outline: none; border-color: #3b82f6; background-color: #fff; box-shadow: 0 0 0 3px rgba(59,130,246,0.12); }

        .chart-container {
            position: relative;
            height: 280px;
            margin-bottom: 8px;
        }

        .chart-empty-state {
            display: none;
            position: absolute;
            inset: 0;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #94a3b8;
            text-align: center;
        }
        .chart-empty-state i { font-size: 1.8rem; }
        .chart-empty-state span { font-size: 0.85rem; font-weight: 600; }

        .student-summary-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
            margin: 18px 0 12px 0;
        }

        .indicator-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 18px;
        }
        @media (max-width: 700px) {
            .indicator-grid { grid-template-columns: 1fr; }
        }
        .indicator-card {
            border: 1px solid;
            border-radius: 14px;
            padding: 14px;
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .indicator-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
        }
        .indicator-card-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }
        .indicator-badge {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 800;
            color: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.12);
        }
        .badge-b { background: linear-gradient(135deg, #10b981, #059669); }
        .badge-mb { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .indicator-label { font-size: 0.85rem; font-weight: 700; }
        .indicator-description { font-size: 0.78rem; color: #64748b; margin: 0; line-height: 1.4; }

        .legend-container {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            padding-top: 14px;
            border-top: 1px dashed #e2e8f0;
        }
        .legend-item { font-size: 0.75rem; color: #64748b; font-weight: 500; }
        .legend-abbr { font-weight: 800; margin-right: 3px; }

        /* ===== Class average donut card ===== */
        .donut-card-header { margin-bottom: 4px; }
        .donut-wrap {
            position: relative;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 8px 0 18px;
        }
        .donut-center-label {
            position: absolute;
            text-align: center;
            pointer-events: none;
        }
        .donut-center-value {
            font-size: 1.7rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
        }
        .donut-center-caption {
            font-size: 0.7rem;
            color: #64748b;
            font-weight: 600;
        }
        .donut-legend {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .donut-legend-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.8rem;
            font-weight: 600;
            color: #334155;
            padding: 9px 12px;
            border-radius: 12px;
            background: #f8fafc;
            transition: background-color .15s ease;
        }
        .donut-legend-item:hover { background: #f1f5f9; }
        .donut-legend-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .donut-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
            box-shadow: 0 0 0 3px rgba(0,0,0,0.03);
        }
        .donut-legend-value { color: #0f172a; font-weight: 800; }

        /* ===== Dark theme support for chart cards ===== */
        body.dark-theme .custom-select {
            background-color: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
        }
        body.dark-theme .student-summary-title { color: #f1f5f9; }
        body.dark-theme .indicator-description { color: #94a3b8; }
        body.dark-theme .legend-container { border-top-color: #334155; }
        body.dark-theme .donut-legend-item { background: #0f172a; }
        body.dark-theme .donut-legend-item { color: #cbd5e1; }
        body.dark-theme .donut-legend-value { color: #f1f5f9; }
        body.dark-theme .donut-center-value { color: #f1f5f9; }
        body.dark-theme .section-card-subtitle { color: #94a3b8; }

        /* ===== Alerts ===== */
        .alert { border-radius: 14px !important; }
    </style>
</head>
<body>
<script>
    if (localStorage.getItem('calistung_theme') === 'dark') {
        document.body.classList.add('dark-theme');
    }
</script>

<div class="dashboard-layout">

    <!-- SIDEBAR -->
    @include('teacher.partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- Header -->
        <header class="mb-4">
            @include('teacher.partials.header')

            <!-- Page Title -->
            <div class="text-start">
                <h1 class="page-title" style="font-size: 2rem; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.5px;">Dashboard Guru</h1>
                <p class="welcome-subtitle" style="color: #475569; margin: 4px 0 0 0; font-size: 1rem; font-weight: 500;">Selamat datang, {{ Auth::user()->name }} 👋</p>
            </div>
        </header>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="font-weight: 600; border: none; background-color: #ecfdf5; color: #059669; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="font-weight: 600; border: none; background-color: #fef2f2; color: #b91c1c; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Metric Cards Grid with Beautiful Gradients -->
        <section class="row g-4 mb-5">
            <!-- Jumlah Anak -->
            <div class="col-xl-3 col-md-6">
                <div class="summary-card card-purple">
                    <i class="bi bi-people-fill card-bg-icon"></i>
                    <div>
                        <div class="card-icon-container">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div class="card-label">Jumlah Anak</div>
                        <div class="card-value">{{ $jumlahAnak }} <span class="card-value-unit">Anak</span></div>
                    </div>
                    <span class="card-action" style="visibility: hidden;">Lihat Detail <i class="bi bi-arrow-right"></i></span>
                </div>
            </div>

            <!-- Data Perkembangan -->
            <div class="col-xl-3 col-md-6">
                <div class="summary-card card-blue">
                    <i class="bi bi-bar-chart-line-fill card-bg-icon"></i>
                    <div>
                        <div class="card-icon-container">
                            <i class="bi bi-bar-chart-line-fill"></i>
                        </div>
                        <div class="card-label">Data Perkembangan</div>
                        <div class="card-value"><span id="cardProgressCount">{{ $dataPerkembanganCount }}</span> <span class="card-value-unit">Data</span></div>
                    </div>
                    <a href="{{ route('teacher.progress') }}" class="card-action">Lihat Detail <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

            <!-- Absensi Hari Ini -->
            <div class="col-xl-3 col-md-6">
                <div class="summary-card card-green">
                    <i class="bi bi-calendar-check-fill card-bg-icon"></i>
                    <div>
                        <div class="card-icon-container">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>
                        <div class="card-label">Absensi Hari Ini</div>
                        <div class="card-value"><span id="cardAttendanceCount">{{ $absensiHadir }}/{{ $jumlahAnak }}</span> <span class="card-value-unit">Anak</span></div>
                    </div>
                    <a href="{{ route('teacher.attendance') }}" class="card-action">Lihat Detail <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

            <!-- Foto Kegiatan -->
            <div class="col-xl-3 col-md-6">
                <div class="summary-card card-orange">
                    <i class="bi bi-camera-fill card-bg-icon"></i>
                    <div>
                        <div class="card-icon-container">
                            <i class="bi bi-camera-fill"></i>
                        </div>
                        <div class="card-label">Foto Kegiatan</div>
                        <div class="card-value"><span id="cardPhotosCount">{{ $fotoKegiatanCount }}</span> <span class="card-value-unit">Foto</span></div>
                    </div>
                    <a href="{{ route('teacher.gallery') }}" class="card-action">Lihat Detail <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </section>

        <!-- Charts and Lists Section -->
        <section class="charts-row mb-4">

            <!-- Left: Student Progress Line Chart -->
            <div class="chart-card-main">
                <div class="section-card h-100">
                    <div class="section-card-header">
                        <h3 class="section-card-title">Perkembangan Anak</h3>
                        <a href="{{ route('teacher.reports') }}" class="btn-secondary-custom">Lihat Semua</a>
                    </div>
                    <p class="section-card-subtitle">Tren nilai membaca, menulis, dan berhitung per anak.</p>

                    <!-- Filters inside card -->
                    <div class="filter-dropdown-group">
                        <select class="custom-select" id="dashStudentSelect">
                            @foreach ($myStudents as $student)
                                <option value="{{ $student['id'] }}">{{ $student['name'] }} {{ $student['status'] !== 'Aktif' ? '(Nonaktif)' : '' }}</option>
                            @endforeach
                        </select>
                        <select class="custom-select" id="dashPeriodSelect">
                            <option value="mei_2024">Mei 2024</option>
                            <option value="juni_2024">Juni 2024</option>
                        </select>
                    </div>

                    <!-- Line Chart Canvas -->
                    <div class="chart-container">
                        <canvas id="progressChart"></canvas>
                        <div class="chart-empty-state" id="chartEmptyState">
                            <i class="bi bi-bar-chart-line"></i>
                            <span>Belum ada data perkembangan untuk anak ini.</span>
                        </div>
                    </div>

                    <!-- Progress Summary (Aisyah Putri) -->
                    <div class="student-summary-title" id="dashSummaryTitle">Ringkasan Perkembangan Aisyah Putri</div>
                    <div class="indicator-grid" id="dashSummaryGrid">
                        <!-- Membaca Card -->
                        <div class="indicator-card" style="background: rgba(59, 130, 246, 0.02); border-color: rgba(59, 130, 246, 0.1);">
                            <div class="indicator-card-header">
                                <div class="indicator-badge badge-b">B</div>
                                <div class="indicator-label" style="color: #1d4ed8;">Membaca</div>
                            </div>
                            <p class="indicator-description">Mulai lancar membaca suku kata.</p>
                        </div>
                        <!-- Menulis Card -->
                        <div class="indicator-card" style="background: rgba(16, 185, 129, 0.02); border-color: rgba(16, 185, 129, 0.1);">
                            <div class="indicator-card-header">
                                <div class="indicator-badge badge-b">B</div>
                                <div class="indicator-label" style="color: #047857;">Menulis</div>
                            </div>
                            <p class="indicator-description">Mulai menulis huruf dengan baik.</p>
                        </div>
                        <!-- Berhitung Card -->
                        <div class="indicator-card" style="background: rgba(249, 115, 22, 0.02); border-color: rgba(249, 115, 22, 0.1);">
                            <div class="indicator-card-header">
                                <div class="indicator-badge badge-mb">MB</div>
                                <div class="indicator-label" style="color: #c2410c;">Berhitung</div>
                            </div>
                            <p class="indicator-description">Mulai memahami berhitung 1-10.</p>
                        </div>
                    </div>

                    <!-- Progress Indicator Legend -->
                    <div class="legend-container">
                        <div class="legend-item">
                            <span class="legend-abbr" style="color: #c2410c;">MB</span> (Mulai Berkembang)
                        </div>
                        <div class="legend-item">
                            <span class="legend-abbr" style="color: #15803d;">B</span> (Berkembang)
                        </div>
                        <div class="legend-item">
                            <span class="legend-abbr" style="color: #0369a1;">BSH</span> (Berkembang Sesuai Harapan)
                        </div>
                        <div class="legend-item">
                            <span class="legend-abbr" style="color: #6b21a8;">BSB</span> (Berkembang Sangat Baik)
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Class Average Donut Chart -->
            <div class="chart-card-side">
                <div class="section-card h-100">
                    <div class="donut-card-header">
                        <h3 class="section-card-title">Rata-rata Kelas</h3>
                    </div>
                    <p class="section-card-subtitle">Capaian rata-rata seluruh anak di kelas {{ $teacherClass }}.</p>

                    <div class="donut-wrap">
                        <canvas id="classAverageDonut"></canvas>
                        <div class="donut-center-label">
                            <div class="donut-center-value" id="donutCenterValue">-</div>
                            <div class="donut-center-caption">Rata-rata</div>
                        </div>
                    </div>

                    <div class="donut-legend" id="donutLegend">
                        <div class="donut-legend-item">
                            <div class="donut-legend-left">
                                <span class="donut-dot" style="background:#3b82f6;"></span>
                                Membaca
                            </div>
                            <span class="donut-legend-value" id="donutValRead">-</span>
                        </div>
                        <div class="donut-legend-item">
                            <div class="donut-legend-left">
                                <span class="donut-dot" style="background:#10b981;"></span>
                                Menulis
                            </div>
                            <span class="donut-legend-value" id="donutValWrite">-</span>
                        </div>
                        <div class="donut-legend-item">
                            <div class="donut-legend-left">
                                <span class="donut-dot" style="background:#f97316;"></span>
                                Berhitung
                            </div>
                            <span class="donut-legend-value" id="donutValCount">-</span>
                        </div>
                    </div>
                </div>
            </div>

        </section>

    </main>

</div>

<!-- Interactive Chart, Sidebar Toggle & Attendance Script -->
<script>
    // 0. Sidebar Collapse
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });
    }

    // Repository data of student metrics & default chart states
    const studentDashData = @json($studentDashData);

    // 1. Chart.js Setup (Line chart)
    const chartEl = document.getElementById('progressChart');
    const chartEmptyState = document.getElementById('chartEmptyState');
    let ctx = null;
    let readGrad = null, writeGrad = null, countGrad = null;

    if (chartEl) {
        ctx = chartEl.getContext('2d');
        // Custom gradient helpers
        readGrad = ctx.createLinearGradient(0, 0, 0, 260);
        readGrad.addColorStop(0, 'rgba(59, 130, 246, 0.25)');
        readGrad.addColorStop(1, 'rgba(59, 130, 246, 0.0)');

        writeGrad = ctx.createLinearGradient(0, 0, 0, 260);
        writeGrad.addColorStop(0, 'rgba(16, 185, 129, 0.25)');
        writeGrad.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

        countGrad = ctx.createLinearGradient(0, 0, 0, 260);
        countGrad.addColorStop(0, 'rgba(249, 115, 22, 0.25)');
        countGrad.addColorStop(1, 'rgba(249, 115, 22, 0.0)');
    }

    let progressChart = null;

    function renderDashChart(studentId) {
        if (!ctx) return;
        const student = studentDashData[studentId];
        if (!student) return;

        const labels = [...student.chart.labels];
        const rData = [...student.chart.membaca];
        const wData = [...student.chart.menulis];
        const cData = [...student.chart.berhitung];

        const hasData = labels.length > 0 && (rData.length || wData.length || cData.length);
        if (chartEmptyState) {
            chartEmptyState.style.display = hasData ? 'none' : 'flex';
        }
        chartEl.style.display = hasData ? 'block' : 'none';

        if (progressChart !== null) {
            progressChart.destroy();
        }

        if (!hasData) return;

        progressChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Membaca',
                        data: rData,
                        borderColor: '#3b82f6',
                        backgroundColor: readGrad,
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: '#3b82f6',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointHoverBorderWidth: 3,
                        cubicInterpolationMode: 'monotone'
                    },
                    {
                        label: 'Menulis',
                        data: wData,
                        borderColor: '#10b981',
                        backgroundColor: writeGrad,
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointHoverBorderWidth: 3,
                        cubicInterpolationMode: 'monotone'
                    },
                    {
                        label: 'Berhitung',
                        data: cData,
                        borderColor: '#f97316',
                        backgroundColor: countGrad,
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: '#f97316',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointHoverBorderWidth: 3,
                        cubicInterpolationMode: 'monotone'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                animation: {
                    duration: 600,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: {
                                family: 'Plus Jakarta Sans',
                                weight: '600',
                                size: 11
                            },
                            color: '#475569',
                            padding: 18,
                            boxWidth: 8,
                            boxHeight: 8
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        titleFont: {
                            family: 'Plus Jakarta Sans',
                            weight: '700',
                            size: 12
                        },
                        bodyFont: {
                            family: 'Plus Jakarta Sans',
                            size: 11
                        },
                        padding: 12,
                        cornerRadius: 10,
                        usePointStyle: true,
                        boxPadding: 4
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#64748b',
                            font: { family: 'Plus Jakarta Sans', weight: '600', size: 11 }
                        }
                    },
                    y: {
                        min: 0,
                        max: 100,
                        border: { dash: [5, 5] },
                        grid: { color: '#e2e8f0' },
                        ticks: {
                            stepSize: 25,
                            color: '#64748b',
                            font: { family: 'Plus Jakarta Sans', weight: '600', size: 11 },
                            callback: (val) => val
                        }
                    }
                }
            }
        });

        // Update indicators
        const summaryGrid = document.getElementById('dashSummaryGrid');
        const summaryTitle = document.getElementById('dashSummaryTitle');
        summaryTitle.textContent = `Ringkasan Perkembangan ${student.name}`;

        let latestRead = student.summary.read.val;
        let latestWrite = student.summary.write.val;
        let latestCount = student.summary.count.val;
        let latestReadDesc = student.summary.read.desc;
        let latestWriteDesc = student.summary.write.desc;
        let latestCountDesc = student.summary.count.desc;

        const mapBadge = (val) => val === "BSB" ? "badge-b" : val === "B" ? "badge-b" : "badge-mb";

        summaryGrid.innerHTML = `
            <div class="indicator-card" style="background: rgba(59, 130, 246, 0.02); border-color: rgba(59, 130, 246, 0.1);">
                <div class="indicator-card-header">
                    <div class="indicator-badge ${mapBadge(latestRead)}">${latestRead}</div>
                    <div class="indicator-label" style="color: #1d4ed8;">Membaca</div>
                </div>
                <p class="indicator-description">${latestReadDesc}</p>
            </div>
            <div class="indicator-card" style="background: rgba(16, 185, 129, 0.02); border-color: rgba(16, 185, 129, 0.1);">
                <div class="indicator-card-header">
                    <div class="indicator-badge ${mapBadge(latestWrite)}">${latestWrite}</div>
                    <div class="indicator-label" style="color: #047857;">Menulis</div>
                </div>
                <p class="indicator-description">${latestWriteDesc}</p>
            </div>
            <div class="indicator-card" style="background: rgba(249, 115, 22, 0.02); border-color: rgba(249, 115, 22, 0.1);">
                <div class="indicator-card-header">
                    <div class="indicator-badge ${mapBadge(latestCount)}">${latestCount}</div>
                    <div class="indicator-label" style="color: #c2410c;">Berhitung</div>
                </div>
                <p class="indicator-description">${latestCountDesc}</p>
            </div>
        `;
    }

    // 2. Class Average Donut Chart
    const donutEl = document.getElementById('classAverageDonut');
    let classAverageDonut = null;

    function computeClassAverages(data) {
        const ids = Object.keys(data || {});
        if (ids.length === 0) return null;

        let sumRead = 0, sumWrite = 0, sumCount = 0, n = 0;
        const valMap = { 'MB': 25, 'B': 60, 'BSH': 80, 'BSB': 100 };

        ids.forEach((id) => {
            const s = data[id];
            if (!s || !s.summary) return;
            const r = valMap[s.summary.read?.val] ?? null;
            const w = valMap[s.summary.write?.val] ?? null;
            const c = valMap[s.summary.count?.val] ?? null;
            if (r === null || w === null || c === null) return;
            sumRead += r; sumWrite += w; sumCount += c; n++;
        });

        if (n === 0) return null;

        return {
            read: Math.round(sumRead / n),
            write: Math.round(sumWrite / n),
            count: Math.round(sumCount / n)
        };
    }

    function renderClassDonut() {
        if (!donutEl) return;
        const avg = computeClassAverages(studentDashData);
        const donutCtx = donutEl.getContext('2d');

        const values = avg ? [avg.read, avg.write, avg.count] : [1, 1, 1];
        const overall = avg ? Math.round((avg.read + avg.write + avg.count) / 3) : 0;

        document.getElementById('donutCenterValue').textContent = avg ? `${overall}` : '-';
        document.getElementById('donutValRead').textContent = avg ? `${avg.read}` : '-';
        document.getElementById('donutValWrite').textContent = avg ? `${avg.write}` : '-';
        document.getElementById('donutValCount').textContent = avg ? `${avg.count}` : '-';

        if (classAverageDonut !== null) {
            classAverageDonut.destroy();
        }

        classAverageDonut = new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Membaca', 'Menulis', 'Berhitung'],
                datasets: [{
                    data: values,
                    backgroundColor: ['#3b82f6', '#10b981', '#f97316'],
                    borderColor: '#ffffff',
                    borderWidth: 3,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                animation: {
                    duration: 600,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        enabled: !!avg,
                        backgroundColor: '#1e293b',
                        titleFont: { family: 'Plus Jakarta Sans', weight: '700', size: 12 },
                        bodyFont: { family: 'Plus Jakarta Sans', size: 11 },
                        padding: 10,
                        cornerRadius: 10,
                        callbacks: {
                            label: (item) => ` ${item.label}: ${item.raw}`
                        }
                    }
                }
            }
        });
    }

    // 3. Dynamic Attendance Logic Removed
    // 4. Save Attendance Alert & Persist to LocalStorage Removed

    // 5. Initialize from LocalStorage on page load
    window.addEventListener('DOMContentLoaded', () => {
        // Card metrics are initialized from PHP variables directly.

        // Initialize Attendance Log status Removed

        // Initialize Student Progress Selection
        const dashStudentSelect = document.getElementById('dashStudentSelect');
        if (dashStudentSelect) {
            dashStudentSelect.addEventListener('change', (e) => {
                renderDashChart(e.target.value);
            });
        }

        // Load Default Chart
        const defaultStudentId = "{{ count($myStudents) > 0 ? $myStudents[0]['id'] : '' }}";
        if (defaultStudentId) {
            renderDashChart(defaultStudentId);
        }

        // Render class average donut once on load
        renderClassDonut();

        // Dynamic Date display
        const currentDateText = document.getElementById('currentDateText');
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const today = new Date();
        if (currentDateText) {
            currentDateText.textContent = today.toLocaleDateString('id-ID', options);
        }

        // Sync Teacher Profile from LocalStorage
        const savedProfile = JSON.parse(localStorage.getItem('calistung_teacher_profile'));
        if (savedProfile) {
            if (savedProfile.name) {
                const greetingEl = document.querySelector('.sidebar-teacher-card h6');
                if (greetingEl) greetingEl.textContent = `Hai, ${savedProfile.name} 👋`;

                const profileNameEl = document.querySelector('.user-profile-dropdown .profile-name');
                if (profileNameEl) profileNameEl.textContent = savedProfile.name;
            }
            if (savedProfile.avatar) {
                const avatarEl = document.querySelector('.user-profile-dropdown svg.avatar-img');
                if (avatarEl) {
                    const newImg = document.createElement('img');
                    newImg.src = savedProfile.avatar;
                    newImg.className = 'avatar-img';
                    newImg.style.width = '36px';
                    newImg.style.height = '36px';
                    newImg.style.borderRadius = '50%';
                    newImg.style.objectFit = 'cover';
                    avatarEl.replaceWith(newImg);
                } else {
                    const existingImg = document.querySelector('.user-profile-dropdown img.avatar-img');
                    if (existingImg) existingImg.src = savedProfile.avatar;
                }
            }
        }

        // Dark Mode Toggle Logic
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
                if(themeToggleTrack) themeToggleTrack.style.background = '#3b82f6';
                if(themeToggleThumb) themeToggleThumb.style.left = '18px';
            } else {
                document.body.classList.remove('dark-theme');
                if (themeToggleIcon) themeToggleIcon.className = 'bi bi-moon-fill';
                if (themeToggleText) themeToggleText.textContent = 'Mode Gelap';
                if(themeToggleTrack) themeToggleTrack.style.background = '#cbd5e1';
                if(themeToggleThumb) themeToggleThumb.style.left = '2px';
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