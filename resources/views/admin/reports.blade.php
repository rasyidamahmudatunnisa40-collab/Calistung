@php
    $reportsData = [];
    foreach ($students as $student) {
        foreach ($student->progress as $progress) {
            $attendance = \App\Models\Attendance::where('student_id', $student->id)
                ->where('attendance_date', $progress->assessment_date)
                ->first();

            $reportsData[] = [
                'id'              => $progress->id,
                'reportId'        => 'LPR-' . str_pad($progress->id, 3, '0', STR_PAD_LEFT),
                'studentId'       => $student->id,
                'childName'       => $student->name,
                'parentName'      => $student->parent ? ($student->parent->father_name ?: $student->parent->mother_name) : '-',
                'teacherName'     => $progress->teacher ? $progress->teacher->name : '-',
                'date'            => \Carbon\Carbon::parse($progress->assessment_date)->translatedFormat('d M Y'),
                'type'            => 'Harian',
                'parentNotes'     => $progress->parent_notes ?? '',
                'teacherNotes'    => $progress->general_comments ?? '',
                'scoreRead'       => $progress->rating_membaca ?? '-',
                'scoreWrite'      => $progress->rating_menulis ?? '-',
                'scoreMath'       => $progress->rating_berhitung ?? '-',
                'status'          => $progress->parent_status,
                'class'           => $student->class_group,
                'attendanceStatus'=> $attendance?->status ?? 'H',
                'arrivalTime'     => $attendance && $attendance->arrival_time ? substr($attendance->arrival_time, 0, 5) : '-',
                'attendanceNotes' => $attendance ? ($attendance->notes ?? '-') : '-',
                // Gunakan accessor photo_url — otomatis fallback ke default avatar jika foto tidak ada
                // Sinkronisasi: perubahan foto di menu Data Anak langsung terefleksi di sini
                'photo'           => $student->photo_url,
                'dob'             => $student->entry_date ? \Carbon\Carbon::parse($student->entry_date)->translatedFormat('d F Y') : '',
                'gender'          => $student->gender ?? '',
                'studentCode'     => $student->student_code ?? '',
                'parentPhone'     => $student->parent ? ($student->parent->phone ?? '') : '',
                'studentStatus'   => $student->status,
            ];
        }
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Perkembangan - Panel Admin</title>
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
        .stat-icon {
            box-shadow: 0 4px 10px -2px rgba(0,0,0,0.08);
        }

        /* === Badges (pill style) === */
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
        #reportsTableBody tr { transition: background-color .15s ease; }
        .table-sticky-head { position: sticky; top: 0; z-index: 5; backdrop-filter: blur(2px); }

        /* =============================================
           PROFESSIONAL PRINT AREA STYLES
        ============================================= */
        #printArea {
            display: none;
            font-family: 'Poppins', 'Inter', sans-serif;
        }

        /* === PRINT HEADER === */
        .print-header {
            background: #ffffff;
            border-bottom: 4px solid #0d47a1;
            padding: 18px 28px 0 28px;
            position: relative;
            overflow: hidden;
        }
        .print-header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 14px;
        }
        .print-header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .print-header-logo {
            width: 72px;
            height: 72px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .print-header-title h1 {
            font-size: 11px;
            font-weight: 600;
            color: #0d47a1;
            margin: 0 0 2px 0;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }
        .print-header-title h2 {
            font-size: 20px;
            font-weight: 800;
            color: #0d47a1;
            margin: 0 0 2px 0;
            letter-spacing: -0.3px;
            line-height: 1.1;
        }
        .print-header-title h3 {
            font-size: 11px;
            font-weight: 600;
            color: #1565c0;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .print-header-address {
            font-size: 10px;
            color: #37474f;
            margin-top: 6px;
            display: flex;
            align-items: flex-start;
            gap: 5px;
        }
        .print-header-address i {
            color: #0d47a1;
            margin-top: 1px;
            font-size: 10px;
        }
        .print-header-contact {
            text-align: right;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .print-contact-item {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            font-size: 10px;
            color: #37474f;
        }
        .print-contact-item i {
            color: #0d47a1;
            width: 14px;
            text-align: center;
        }
        /* Wave decoration */
        .print-header-wave {
            width: 100%;
            height: 28px;
            display: block;
            margin-top: 0;
        }

        /* === PRINT TITLE SECTION === */
        .print-title-section {
            text-align: center;
            padding: 18px 28px 12px 28px;
            border-bottom: 1px solid #e0e0e0;
            margin-bottom: 16px;
        }
        .print-title-section .decorative-line {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 6px;
        }
        .decorative-line::before,
        .decorative-line::after {
            content: '';
            height: 2px;
            width: 60px;
            background: #c8a415;
        }
        .print-title-section h2 {
            font-size: 20px;
            font-weight: 800;
            color: #0d47a1;
            margin: 0;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .print-date-line {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            font-size: 11px;
            color: #546e7a;
            margin-top: 5px;
            font-weight: 500;
        }
        .print-date-line i {
            color: #0d47a1;
        }

        /* === INFO + SUMMARY ROW === */
        .print-cards-row {
            display: flex;
            gap: 14px;
            padding: 0 28px;
            margin-bottom: 16px;
            align-items: stretch;
        }

        /* === CHILD INFO CARD === */
        .print-info-card {
            flex: 1.2;
            border: 1.5px solid #bbdefb;
            border-radius: 12px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(13,71,161,0.07);
        }
        .print-card-header {
            background: #0d47a1;
            color: #ffffff;
            padding: 8px 14px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .print-info-body {
            display: flex;
            gap: 14px;
            padding: 14px;
            align-items: flex-start;
        }
        .print-child-photo {
            width: 80px;
            height: 95px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #bbdefb;
            flex-shrink: 0;
            background: #e3f2fd;
        }
        .print-child-photo-placeholder {
            width: 80px;
            height: 95px;
            border-radius: 8px;
            border: 2px solid #bbdefb;
            background: #e3f2fd;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #90caf9;
            font-size: 28px;
        }
        .print-info-table {
            flex: 1;
        }
        .print-info-row {
            display: flex;
            align-items: flex-start;
            padding: 4px 0;
            border-bottom: 1px solid #f5f5f5;
            font-size: 10.5px;
        }
        .print-info-row:last-child {
            border-bottom: none;
        }
        .print-info-icon {
            color: #0d47a1;
            width: 18px;
            flex-shrink: 0;
            font-size: 10px;
            margin-top: 1px;
        }
        .print-info-label {
            color: #546e7a;
            font-weight: 500;
            width: 100px;
            flex-shrink: 0;
        }
        .print-info-sep {
            color: #90a4ae;
            margin: 0 6px;
        }
        .print-info-value {
            color: #0d1b2a;
            font-weight: 600;
        }

        /* === SUMMARY CARD === */
        .print-summary-card {
            flex: 0.8;
            border: 1.5px solid #bbdefb;
            border-radius: 12px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(13,71,161,0.07);
        }
        .print-summary-list {
            padding: 10px 14px;
        }
        .print-summary-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 7px 0;
            border-bottom: 1px solid #f0f4f8;
            font-size: 10.5px;
        }
        .print-summary-item:last-child {
            border-bottom: none;
        }
        .print-summary-left {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #37474f;
            font-weight: 500;
        }
        .print-summary-left .si {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            flex-shrink: 0;
        }
        .si-total { background: #e3f2fd; color: #0d47a1; }
        .si-approved { background: #e8f5e9; color: #2e7d32; }
        .si-waiting { background: #fff8e1; color: #f57f17; }
        .si-rejected { background: #fce4ec; color: #c62828; }
        .print-summary-count {
            font-size: 14px;
            font-weight: 800;
            color: #0d47a1;
        }

        /* === HISTORY TABLE === */
        .print-section {
            padding: 0 28px;
            margin-bottom: 14px;
        }
        .print-section-header {
            background: #0d47a1;
            color: #ffffff;
            padding: 8px 14px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 7px;
            border-radius: 10px 10px 0 0;
        }
        .print-history-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
            background: #ffffff;
            border: 1px solid #bbdefb;
            border-top: none;
            border-radius: 0 0 10px 10px;
            overflow: hidden;
        }
        .print-history-table thead tr {
            background: #e3f2fd;
        }
        .print-history-table thead th {
            padding: 8px 7px;
            font-weight: 700;
            color: #0d47a1;
            border: 1px solid #bbdefb;
            text-align: center;
        }
        .print-history-table tbody td {
            padding: 7px 7px;
            border: 1px solid #e0e0e0;
            color: #212121;
            vertical-align: middle;
            text-align: center;
        }
        .print-history-table tbody tr:nth-child(even) {
            background: #f8fbff;
        }
        .print-history-table .td-left {
            text-align: left;
        }
        /* Rating / Score Badges */
        .pb-bsb  { display:inline-block; padding:2px 6px; border-radius:5px; font-size:8.5px; font-weight:800; background:#e8f5e9; color:#1b5e20; }
        .pb-bsh  { display:inline-block; padding:2px 6px; border-radius:5px; font-size:8.5px; font-weight:800; background:#e3f2fd; color:#0d47a1; }
        .pb-b    { display:inline-block; padding:2px 6px; border-radius:5px; font-size:8.5px; font-weight:800; background:#e3f2fd; color:#0d47a1; }
        .pb-mb   { display:inline-block; padding:2px 6px; border-radius:5px; font-size:8.5px; font-weight:800; background:#fff8e1; color:#e65100; }
        .pb-bb   { display:inline-block; padding:2px 6px; border-radius:5px; font-size:8.5px; font-weight:800; background:#fce4ec; color:#b71c1c; }
        /* Attendance Badges */
        .att-hadir  { display:inline-block; padding:2px 7px; border-radius:5px; font-size:8.5px; font-weight:800; background:#e8f5e9; color:#1b5e20; border:1px solid #a5d6a7; }
        .att-sakit  { display:inline-block; padding:2px 7px; border-radius:5px; font-size:8.5px; font-weight:800; background:#e3f2fd; color:#0d47a1; border:1px solid #90caf9; }
        .att-izin   { display:inline-block; padding:2px 7px; border-radius:5px; font-size:8.5px; font-weight:800; background:#fff8e1; color:#e65100; border:1px solid #ffe082; }
        .att-alpa   { display:inline-block; padding:2px 7px; border-radius:5px; font-size:8.5px; font-weight:800; background:#fce4ec; color:#b71c1c; border:1px solid #f48fb1; }
        .att-other  { display:inline-block; padding:2px 7px; border-radius:5px; font-size:8.5px; font-weight:800; background:#f5f5f5; color:#546e7a; border:1px solid #cfd8dc; }
        /* Status Badges */
        .status-disetujui { display:inline-block; padding:2px 7px; border-radius:5px; font-size:8.5px; font-weight:800; background:#e8f5e9; color:#1b5e20; border:1px solid #a5d6a7; }
        .status-menunggu  { display:inline-block; padding:2px 7px; border-radius:5px; font-size:8.5px; font-weight:800; background:#fff8e1; color:#e65100; border:1px solid #ffe082; }
        .status-ditolak   { display:inline-block; padding:2px 7px; border-radius:5px; font-size:8.5px; font-weight:800; background:#fce4ec; color:#b71c1c; border:1px solid #f48fb1; }
        .status-belum     { display:inline-block; padding:2px 7px; border-radius:5px; font-size:8.5px; font-weight:800; background:#f5f5f5; color:#546e7a; border:1px solid #cfd8dc; }

        /* === TEACHER NOTES CARD === */
        .print-notes-card {
            border: 1.5px solid #bbdefb;
            border-radius: 10px;
            overflow: hidden;
            background: #f8fbff;
        }
        .print-notes-body {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 14px;
        }
        .print-notes-icon {
            color: #0d47a1;
            font-size: 18px;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .print-notes-label {
            font-size: 10px;
            font-weight: 700;
            color: #0d47a1;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 3px;
        }
        .print-notes-text {
            font-size: 10.5px;
            color: #37474f;
            line-height: 1.6;
        }

        /* === SIGNATURE SECTION === */
        .print-signature-section {
            display: flex;
            justify-content: space-between;
            padding: 0 28px;
            margin-bottom: 14px;
            gap: 16px;
        }
        .print-signature-block {
            flex: 1;
            text-align: center;
        }
        .print-sig-title {
            font-size: 10px;
            font-weight: 700;
            color: #37474f;
            margin-bottom: 2px;
        }
        .print-sig-subtitle {
            font-size: 9px;
            color: #78909c;
            margin-bottom: 40px;
        }
        .print-sig-line {
            border-bottom: 1.5px solid #546e7a;
            margin: 0 10px 5px 10px;
        }
        .print-sig-name {
            font-size: 10.5px;
            font-weight: 700;
            color: #0d1b2a;
        }
        .print-sig-nip {
            font-size: 9px;
            color: #78909c;
            margin-top: 1px;
        }

        /* === FOOTER === */
        .print-footer {
            background: #0d47a1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 28px;
            gap: 20px;
            margin-top: 4px;
        }
        .print-footer-quote {
            display: flex;
            align-items: flex-start;
            gap: 6px;
            flex: 1;
        }
        .print-footer-quote .qi {
            color: #c8a415;
            font-size: 18px;
            line-height: 1;
            margin-top: -3px;
        }
        .print-footer-quote p {
            font-size: 9px;
            color: #e3f2fd;
            font-style: italic;
            margin: 0;
            line-height: 1.5;
        }
        .print-footer-info {
            text-align: right;
            flex-shrink: 0;
        }
        .print-footer-info p {
            font-size: 8.5px;
            color: #90caf9;
            margin: 1px 0;
            line-height: 1.4;
        }
        .print-footer-info .doc-no {
            font-size: 9px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 3px;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }
            body {
                background: #ffffff !important;
                color: #000000 !important;
                visibility: hidden !important;
            }
            body > *:not(#printArea) {
                display: none !important;
            }
            #printArea, #printArea * {
                visibility: visible !important;
            }
            #printArea {
                display: block !important;
                position: absolute;
                left: 0;
                top: 0;
                width: 210mm !important;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                background-color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                color-adjust: exact;
            }
            .print-footer,
            .print-header,
            .print-card-header,
            .print-section-header {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body class="flex bg-[#f8fafc] dark:bg-slate-900 dark:bg-slate-900 transition-colors duration-300">

    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-waves min-h-screen">
        
        <!-- Header -->
        <header class="flex justify-between items-center mb-7">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 tracking-tight">Laporan Perkembangan</h2>
                <p class="text-sm text-gray-500 dark:text-slate-400 flex items-center gap-1.5 mt-0.5">
                    <i class="fa-solid fa-house text-[11px]"></i> Beranda <i class="fa-solid fa-chevron-right text-[9px] mx-0.5 text-gray-300"></i> <span class="text-indigo-600 dark:text-indigo-400 font-semibold">Laporan Perkembangan</span>
                </p>
            </div>
            @include('admin.partials.header-profile')
        </header>

        @if(session('success'))
            <div class="bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-900/50 text-emerald-800 dark:text-emerald-400 p-4 rounded-2xl mb-6 flex items-center gap-3 text-sm">
                <i class="fa-solid fa-circle-check text-lg"></i>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900/50 text-red-800 dark:text-red-400 p-4 rounded-2xl mb-6 flex items-center gap-3 text-sm">
                <i class="fa-solid fa-triangle-exclamation text-lg"></i>
                <p class="font-medium">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Stats -->
        <section class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
            <!-- Card 1: Total Laporan -->
            <div id="cardTotal" data-status-filter="Semua" style="--accent-color:#6366f1" class="stat-card bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 pl-6 pr-5 py-5 rounded-2xl shadow-sm flex items-center justify-between transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer hover:shadow-md">
                <div class="flex items-center gap-4">
                    <div class="stat-icon w-11 h-11 bg-gradient-to-br from-indigo-50 to-blue-100 dark:from-indigo-500/10 dark:to-blue-500/10 text-indigo-600 dark:text-indigo-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-chart-line"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Total Laporan</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 mt-0.5"><span id="statTotal">0</span> <span class="text-[10px] font-medium text-slate-400">Laporan</span></h4>
                    </div>
                </div>
            </div>
            <!-- Card 2: Disetujui -->
            <div id="cardApproved" data-status-filter="Disetujui" style="--accent-color:#10b981" class="stat-card bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 pl-6 pr-5 py-5 rounded-2xl shadow-sm flex items-center justify-between transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer hover:shadow-md">
                <div class="flex items-center gap-4">
                    <div class="stat-icon w-11 h-11 bg-gradient-to-br from-emerald-50 to-green-100 dark:from-emerald-500/10 dark:to-green-500/10 text-emerald-600 dark:text-emerald-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-check-circle"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Disetujui</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 mt-0.5"><span id="statApproved">0</span> <span class="text-[10px] font-medium text-slate-400">Laporan</span></h4>
                    </div>
                </div>
            </div>
            <!-- Card 3: Menunggu -->
            <div id="cardWaiting" data-status-filter="Menunggu" style="--accent-color:#f59e0b" class="stat-card bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 pl-6 pr-5 py-5 rounded-2xl shadow-sm flex items-center justify-between transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer hover:shadow-md">
                <div class="flex items-center gap-4">
                    <div class="stat-icon w-11 h-11 bg-gradient-to-br from-amber-50 to-yellow-100 dark:from-amber-500/10 dark:to-yellow-500/10 text-amber-600 dark:text-amber-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-clock-rotate-left"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Menunggu</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 mt-0.5"><span id="statWaiting">0</span> <span class="text-[10px] font-medium text-slate-400">Laporan</span></h4>
                    </div>
                </div>
            </div>
            <!-- Card 4: Ditolak -->
            <div id="cardRejected" data-status-filter="Ditolak" style="--accent-color:#ef4444" class="stat-card bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 pl-6 pr-5 py-5 rounded-2xl shadow-sm flex items-center justify-between transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer hover:shadow-md">
                <div class="flex items-center gap-4">
                    <div class="stat-icon w-11 h-11 bg-gradient-to-br from-red-50 to-rose-100 dark:from-red-500/10 dark:to-rose-500/10 text-red-600 dark:text-red-400 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-xmark-circle"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Ditolak</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 mt-0.5"><span id="statRejected">0</span> <span class="text-[10px] font-medium text-slate-400">Laporan</span></h4>
                    </div>
                </div>
            </div>
            <!-- Card 5: Data Anak Nonaktif -->
            <div id="cardInactive" data-status-filter="Nonaktif" style="--accent-color:#64748b" class="stat-card bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 pl-6 pr-5 py-5 rounded-2xl shadow-sm flex items-center justify-between transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer hover:shadow-md">
                <div class="flex items-center gap-4">
                    <div class="stat-icon w-11 h-11 bg-gradient-to-br from-slate-100 to-slate-200 text-slate-600 dark:from-slate-700 dark:to-slate-700 dark:text-slate-300 rounded-xl flex items-center justify-center text-lg"><i class="fa-solid fa-user-slash"></i></div>
                    <div>
                        <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Anak Nonaktif</p>
                        <h4 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 mt-0.5"><span id="statInactive">0</span> <span class="text-[10px] font-medium text-slate-400">Laporan</span></h4>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content -->
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12">
                <!-- Table Section -->
                <div class="bg-white dark:bg-slate-800 dark:border-slate-700 rounded-3xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
                    <!-- Filters -->
                    <div class="p-5 border-b border-gray-100 dark:border-slate-700 flex flex-wrap justify-between items-center gap-3">
                        <div class="flex gap-3 items-center w-full max-w-lg">
                            <div class="relative flex-1">
                                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="text" id="searchQuery" placeholder="Cari nama anak / wali kelas / guru..." class="w-full pl-10 pr-4 py-2.5 text-xs border border-gray-200 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-500/20 focus:border-indigo-400 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 placeholder-gray-400 transition">
                            </div>
                            <select id="filterClass" class="text-xs border border-gray-200 dark:border-slate-600 rounded-xl px-3.5 py-2.5 text-gray-600 dark:text-slate-300 bg-gray-50 dark:bg-slate-900/50 outline-none focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-500/20 focus:border-indigo-400 transition cursor-pointer">
                                <option value="Semua">Semua Kelas</option>
                                <option value="Pra TK">Pra TK</option>
                                <option value="TK">TK</option>
                                <option value="Pra SD">Pra SD</option>
                            </select>
                        </div>
                        <span class="text-[11px] text-gray-400 dark:text-slate-500 font-medium flex items-center gap-1.5"><i class="fa-solid fa-circle-info"></i> Klik baris untuk lihat detail laporan</span>
                    </div>
                    
                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="table-sticky-head bg-gray-50/95 dark:bg-slate-900/80 text-gray-500 dark:text-slate-400 border-b border-gray-100 dark:border-slate-700">
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide text-center">No</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide">Nama Anak</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide">Kelas</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide">Guru</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide text-center">Status Anak</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide text-center">Absensi</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide text-center">Jam Masuk</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide text-center">Membaca</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide text-center">Menulis</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide text-center">Berhitung</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide">Status Validasi</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide">Tanggal Laporan</th>
                                    <th class="p-4 font-bold text-[10.5px] uppercase tracking-wide text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="reportsTableBody" class="text-gray-700 dark:text-slate-200 divide-y divide-gray-50 dark:divide-slate-700/60">
                                <!-- Dynamic rows filled by JS -->
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination -->
                    <div class="p-4 border-t border-gray-100 dark:border-slate-700 flex justify-between items-center text-xs text-gray-500 dark:text-slate-400">
                        <p id="paginationInfo">Menampilkan 1 - 5 dari 5 data</p>
                        <div class="flex items-center gap-1">
                            <button class="w-7 h-7 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700 transition"><i class="fa-solid fa-chevron-left text-[10px]"></i></button>
                            <button class="w-7 h-7 flex items-center justify-center rounded-lg bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 text-white font-bold">1</button>
                            <button class="w-7 h-7 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700 font-medium transition">2</button>
                            <button class="w-7 h-7 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700 font-medium transition">3</button>
                            <span class="px-1 text-gray-300 dark:text-slate-600">···</span>
                            <button class="w-7 h-7 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700 font-medium transition">9</button>
                            <button class="w-7 h-7 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700 transition"><i class="fa-solid fa-chevron-right text-[10px]"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <!-- Modal Detail Laporan -->
    <div id="detailModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-all duration-300">
        <div class="bg-white dark:bg-slate-800 dark:border-slate-700 rounded-[2rem] p-6 w-full max-w-4xl shadow-2xl border border-gray-100 dark:border-slate-700 transform transition-all mx-4">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6 border-b pb-4 border-gray-100 dark:border-slate-700">
                <div>
                    <h3 class="font-extrabold text-lg text-gray-800 dark:text-slate-100 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center"><i class="fa-solid fa-file-invoice text-sm"></i></span> Detail Laporan Perkembangan Anak
                    </h3>
                </div>
                <button id="btnCloseDetailModal" class="text-gray-400 hover:text-red-500 transition-colors p-1.5 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-full"><i class="fa-solid fa-xmark text-xl"></i></button>
            </div>

            <!-- Content Area -->
            <div class="space-y-6 max-h-[70vh] overflow-y-auto pr-2">
                <!-- Info Grid / Profil Anak -->
                <div class="bg-gradient-to-br from-indigo-50/60 to-blue-50/30 dark:bg-slate-900/50 p-5 rounded-[1.5rem] border border-indigo-100/40 dark:border-slate-700/50 flex flex-wrap md:flex-nowrap justify-between gap-4 text-xs">
                    <div class="flex items-center gap-4">
                        <!-- Foto profil anak — diisi oleh JS dari data siswa (sinkronisasi otomatis) -->
                        <img
                            id="modalChildPhoto"
                            src="{{ asset('assets/images/default-avatar.svg') }}"
                            alt="Foto Anak"
                            class="w-24 h-24 rounded-full object-cover border-4 border-white dark:border-indigo-900 bg-indigo-50 dark:bg-indigo-950/50 flex-shrink-0 shadow-lg"
                            onerror="this.src='{{ asset('assets/images/default-avatar.svg') }}'"
                            style="min-width:96px;min-height:96px;"
                        >
                        <div>
                            <span class="text-gray-400 dark:text-slate-500 block mb-0.5 font-medium">Nama Anak</span>
                            <span id="modalChildName" class="font-extrabold text-base text-gray-800 dark:text-slate-100"></span>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-6 flex-1 justify-end text-right">
                        <div>
                            <span class="text-gray-400 dark:text-slate-500 block mb-1 font-medium">Kelas</span>
                             <span id="modalChildClass" class="font-bold text-indigo-700 dark:text-indigo-400 text-sm"></span>
                        </div>
                        <div>
                            <span class="text-gray-400 dark:text-slate-500 block mb-1 font-medium">Orang Tua / Wali</span>
                            <span id="modalChildParent" class="font-semibold text-gray-700 dark:text-slate-300"></span>
                        </div>
                        <div>
                            <span class="text-gray-400 dark:text-slate-500 block mb-1 font-medium">Total Laporan</span>
                            <span id="modalChildTotalReports" class="font-bold text-gray-800 dark:text-slate-200"></span>
                        </div>
                    </div>
                </div>

                <!-- Tabel Riwayat Laporan -->
                <div>
                    <h4 class="font-bold text-xs text-gray-700 dark:text-slate-300 uppercase tracking-wider mb-3 flex items-center gap-1.5"><i class="fa-solid fa-clock-rotate-left text-indigo-600 dark:text-indigo-400"></i>Riwayat Seluruh Laporan</h4>
                    <div class="overflow-x-auto border border-gray-100 dark:border-slate-700 rounded-2xl">
                        <table class="w-full text-left border-collapse text-[11px]">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-slate-900/50 text-gray-500 dark:text-slate-400 border-b border-gray-100 dark:border-slate-700">
                                    <th class="p-3 font-semibold text-center" style="width: 40px;">No</th>
                                    <th class="p-3 font-semibold" style="width: 100px;">Tanggal</th>
                                    <th class="p-3 font-semibold" style="width: 100px;">Guru</th>
                                    <th class="p-3 font-semibold text-center" style="width: 65px;">Absensi</th>
                                    <th class="p-3 font-semibold text-center" style="width: 75px;">Jam Masuk</th>
                                    <th class="p-3 font-semibold text-center" style="width: 65px;">Membaca</th>
                                    <th class="p-3 font-semibold text-center" style="width: 65px;">Menulis</th>
                                    <th class="p-3 font-semibold text-center" style="width: 65px;">Berhitung</th>
                                    <th class="p-3 font-semibold">Catatan Guru</th>
                                    <th class="p-3 font-semibold">Catatan Orang Tua</th>
                                    <th class="p-3 font-semibold" style="width: 100px;">Status</th>
                                </tr>
                            </thead>
                            <tbody id="modalHistoryTableBody" class="text-gray-700 dark:text-slate-200 divide-y divide-gray-50 dark:divide-slate-700">
                                <!-- Dynamic rows filled by JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Footer / Action Buttons -->
            <div id="detailModalButtonsContainer" class="flex gap-3 pt-5 border-t border-gray-100 dark:border-slate-700 mt-6">
                <button id="btnCloseDetailModal2" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-slate-700 dark:hover:bg-slate-600 dark:text-slate-200 text-xs font-bold rounded-xl transition text-center">Tutup</button>
                 <button onclick="window.printCurrentReport()" class="flex-1 py-2.5 bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 hover:from-indigo-600 hover:to-indigo-700 text-white text-xs font-bold rounded-xl transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-print"></i> Cetak Laporan
                </button>
            </div>
        </div>
    </div>

    <!-- Hidden global delete form -->
    <form id="globalDeleteForm" method="POST" action="" class="hidden">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
    </form>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteConfirmModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-opacity duration-300 opacity-0">
        <div class="bg-white dark:bg-slate-800 dark:border-slate-700 rounded-[2rem] p-6 w-full max-w-sm shadow-2xl border border-gray-100 dark:border-slate-700 transform scale-90 opacity-0 transition-all duration-300 mx-4 flex flex-col items-center text-center">
            <!-- Warning Icon -->
            <div class="w-16 h-16 bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-400 rounded-full flex items-center justify-center text-3xl mb-4">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            
            <h3 class="font-extrabold text-lg text-gray-800 dark:text-slate-100 mb-2">
                Konfirmasi Hapus
            </h3>
            <p class="text-sm text-gray-500 dark:text-slate-400 mb-6 leading-relaxed">
                Apakah Anda yakin ingin menghapus laporan perkembangan ini?
            </p>
            
            <div class="flex gap-3 w-full">
                <button onclick="closeDeleteConfirmModal()" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-slate-700 dark:hover:bg-slate-600 dark:text-slate-200 text-xs font-bold rounded-xl transition text-center">
                    Batal
                </button>
                <button id="btnConfirmDeleteYes" class="flex-1 py-2.5 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl shadow-md shadow-red-900/20 transition text-center">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = '{{ csrf_token() }}';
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

        // Dynamic reports logic
        let reports = [];
        let currentActiveStudentId = null;

        function parseDate(str) {
            if (!str || str === '-') return null;
            if (str.includes('/')) {
                const parts = str.split('/');
                return new Date(parts[2], parts[1] - 1, parts[0]);
            }
            const months = {
                'jan': 0, 'feb': 1, 'mar': 2, 'apr': 3, 'mei': 4, 'jun': 5,
                'jul': 6, 'ags': 7, 'sep': 8, 'okt': 9, 'nov': 10, 'des': 11,
                'januari': 0, 'februari': 1, 'maret': 2, 'april': 3, 'mei': 4, 'juni': 5,
                'juli': 6, 'agustus': 7, 'september': 8, 'oktober': 9, 'november': 10, 'desember': 11
            };
            const parts = str.split(' ');
            if (parts.length === 3) {
                const day = parseInt(parts[0], 10);
                const monthName = parts[1].toLowerCase();
                const year = parseInt(parts[2], 10);
                const month = months[monthName] !== undefined ? months[monthName] : 0;
                return new Date(year, month, day);
            }
            return new Date(str);
        }

        function formatToIndonesianShortDate(dateStr) {
            const date = parseDate(dateStr);
            if (!date || isNaN(date.getTime())) return dateStr;
            const shortMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
            return `${date.getDate()} ${shortMonths[date.getMonth()]} ${date.getFullYear()}`;
        }

        function formatIndonesianDate(dateStr) {
            if (!dateStr || dateStr === '-') return '-';
            const shortMonths = {
                'Jan': 'Januari', 'Feb': 'Februari', 'Mar': 'Maret', 'Apr': 'April',
                'Mei': 'Mei', 'Jun': 'Juni', 'Jul': 'Juli', 'Ags': 'Agustus',
                'Sep': 'September', 'Okt': 'Oktober', 'Nov': 'November', 'Des': 'Desember'
            };
            const parts = dateStr.split(' ');
            if (parts.length === 3) {
                const month = shortMonths[parts[1]] || parts[1];
                return `${parts[0]} ${month} ${parts[2]}`;
            }
            return dateStr;
        }

        // ─── Helper: rating badge class ─────────────────────────────────
        function getRatingBadgeClass(val) {
            if (!val) return 'pb-mb';
            const v = val.toUpperCase();
            if (v === 'BSB') return 'pb-bsb';
            if (v === 'BSH') return 'pb-bsh';
            if (v === 'B')   return 'pb-b';
            if (v === 'MB')  return 'pb-mb';
            if (v === 'BB')  return 'pb-bb';
            return 'pb-mb';
        }

        function getRatingLabel(val) {
            if (!val) return 'MB';
            const v = val.toUpperCase();
            if (v === 'BSB') return 'BSB<br><span style="font-size:7.5px;font-weight:500;">Sangat Baik</span>';
            if (v === 'BSH') return 'BSH<br><span style="font-size:7.5px;font-weight:500;">Sesuai Harapan</span>';
            if (v === 'B')   return 'B<br><span style="font-size:7.5px;font-weight:500;">Baik</span>';
            if (v === 'MB')  return 'MB<br><span style="font-size:7.5px;font-weight:500;">Mulai Berkembang</span>';
            if (v === 'BB')  return 'BB<br><span style="font-size:7.5px;font-weight:500;">Belum Berkembang</span>';
            return val;
        }

        // ─── Helper: attendance badge ────────────────────────────────────
        function getPrintAttBadge(val) {
            const s = val ? val.trim().toUpperCase() : '';
            if (s === 'H' || s === 'HADIR') return `<span class="att-hadir">Hadir</span>`;
            if (s === 'S' || s === 'SAKIT') return `<span class="att-sakit">Sakit</span>`;
            if (s === 'I' || s === 'IZIN')  return `<span class="att-izin">Izin</span>`;
            if (s === 'A' || s === 'ALPA')  return `<span class="att-alpa">Alpa</span>`;
            return `<span class="att-other">${val || '-'}</span>`;
        }

        // ─── Helper: status badge ────────────────────────────────────────
        function getPrintStatusBadge(status) {
            const s = status || '';
            if (s === 'Disetujui') return `<span class="status-disetujui">Disetujui</span>`;
            if (s === 'Ditolak')   return `<span class="status-ditolak">Ditolak</span>`;
            if (s === 'Belum Validasi' || s === 'Menunggu' || s === 'Menunggu Orang Tua')
                return `<span class="status-menunggu">Menunggu</span>`;
            if (s === 'Tervalidasi' || s === 'Menunggu Admin')
                return `<span class="status-menunggu">Menunggu Admin</span>`;
            return `<span class="status-belum">${s || 'Belum Ada'}</span>`;
        }

        function preparePrintArea(studentId) {
            const childReports = reports.filter(item => item.studentId == studentId);
            if (childReports.length === 0) return false;

            // Sort by id descending so latest is first
            childReports.sort((a, b) => b.id - a.id);
            const latest = childReports[0];

            // ── Basic child info ──
            document.getElementById('printChildName').textContent = latest.childName;
            document.getElementById('printChildClass').textContent = `Kelas ${latest.class}`;
            document.getElementById('printChildParent').textContent = latest.parentName || '-';
            document.getElementById('printParentName').textContent = latest.parentName || '-';

            // ── Photo ──
            const photo = latest.photo || null;
            const photoEl = document.getElementById('printChildPhoto');
            const placeholderEl = document.getElementById('printPhotoPlaceholder');
            if (photo) {
                photoEl.src = photo;
                photoEl.style.display = 'block';
                placeholderEl.style.display = 'none';
            } else {
                photoEl.style.display = 'none';
                placeholderEl.style.display = 'flex';
            }

            // ── DOB ──
            if (latest.dob && latest.dob !== '-' && latest.dob !== '') {
                document.getElementById('printChildDOB').textContent = latest.dob;
                document.getElementById('printRowDOB').style.display = 'flex';
            } else {
                document.getElementById('printRowDOB').style.display = 'none';
            }

            // ── Gender ──
            if (latest.gender && latest.gender !== '-' && latest.gender !== '') {
                const genderMap = { 'L': 'Laki-laki', 'P': 'Perempuan', 'Laki-laki': 'Laki-laki', 'Perempuan': 'Perempuan' };
                document.getElementById('printChildGender').textContent = genderMap[latest.gender] || latest.gender;
                document.getElementById('printRowGender').style.display = 'flex';
            } else {
                document.getElementById('printRowGender').style.display = 'none';
            }

            // ── Student Code ──
            if (latest.studentCode && latest.studentCode !== '-' && latest.studentCode !== '') {
                document.getElementById('printChildCode').textContent = latest.studentCode;
                document.getElementById('printRowStudentCode').style.display = 'flex';
            } else {
                document.getElementById('printRowStudentCode').style.display = 'none';
            }

            // ── Summary Counts ──
            const total    = childReports.length;
            const approved = childReports.filter(r => r.status === 'Disetujui').length;
            const waiting  = childReports.filter(r => ['Belum Validasi','Menunggu','Menunggu Orang Tua'].includes(r.status)).length;
            const rejected = childReports.filter(r => r.status === 'Ditolak').length;
            document.getElementById('printSumTotal').textContent    = total;
            document.getElementById('printSumApproved').textContent = approved;
            document.getElementById('printSumWaiting').textContent  = waiting;
            document.getElementById('printSumRejected').textContent = rejected;

            // ── Teacher Name ──
            let teacherName = '-';
            if (latest.teacherName) teacherName = latest.teacherName;
            document.getElementById('printTeacherName').textContent = teacherName;

            // ── History Table ──
            const tbody = document.getElementById('printHistoryTableBody');
            tbody.innerHTML = '';
            childReports.forEach((r, idx) => {
                const tr = document.createElement('tr');
                const pnotes = r.parentNotes
                    ? r.parentNotes
                    : '<span style="color:#90a4ae;font-style:italic;">-</span>';
                tr.innerHTML = `
                    <td>${idx + 1}</td>
                    <td class="td-left" style="font-weight:600;">${r.date}</td>
                    <td class="td-left">${r.teacherName || '-'}</td>
                    <td>${getPrintAttBadge(r.attendanceStatus)}</td>
                    <td>${r.arrivalTime || '-'}</td>
                    <td><span class="${getRatingBadgeClass(r.scoreRead)}">${getRatingLabel(r.scoreRead)}</span></td>
                    <td><span class="${getRatingBadgeClass(r.scoreWrite)}">${getRatingLabel(r.scoreWrite)}</span></td>
                    <td><span class="${getRatingBadgeClass(r.scoreMath)}">${getRatingLabel(r.scoreMath)}</span></td>
                    <td class="td-left" style="font-style:italic;color:#455a64;">${r.teacherNotes || '<span style="color:#90a4ae;">Belum ada catatan</span>'}</td>
                    <td class="td-left">${pnotes}</td>
                    <td>${getPrintStatusBadge(r.status)}</td>
                `;
                tbody.appendChild(tr);
            });

            // ── Teacher Notes Card ──
            const latestNote = childReports.length > 0 ? (childReports[0].teacherNotes || '') : '';
            const notesSection = document.getElementById('printNotesSection');
            if (latestNote && latestNote.trim() !== '' && latestNote !== '-') {
                const allNotes = [...new Set(childReports.map(r => r.teacherNotes).filter(n => n && n.trim() !== '' && n !== '-'))];
                document.getElementById('printTeacherNotesText').innerHTML = allNotes.join('<br>');
                notesSection.style.display = 'block';
            } else {
                notesSection.style.display = 'none';
            }

            // ── Contact info ──
            const contactEl = document.getElementById('printHeaderContact');
            if (contactEl) {
                let html = '';
                if (latest.parentPhone && latest.parentPhone !== '-' && latest.parentPhone !== '') {
                    html += `<div class="print-contact-item"><i class="fa-solid fa-phone"></i><span>${latest.parentPhone}</span></div>`;
                }
                contactEl.innerHTML = html;
            }

            return true;
        }

        window.printCurrentReport = async function() {
            if (currentActiveStudentId && preparePrintArea(currentActiveStudentId)) {
                try {
                    const response = await fetch('{{ route('print.generate') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ document_type: 'report' })
                    });
                    if (response.ok) {
                        const data = await response.json();
                        document.getElementById('printDocNo').textContent = data.doc_no;
                        const originSpan = document.getElementById('printOrigin');
                        if (originSpan) {
                            originSpan.textContent = data.source;
                        }
                    }
                } catch (e) {
                    console.error('Gagal generate nomor dokumen:', e);
                }
                window.print();
            } else {
                alert('Data laporan belum siap untuk dicetak.');
            }
        }

        function initData() {
            reports = @json($reportsData);
        }

        let activeStatusFilter = 'Semua';

        function updateCardStyles() {
            const cardStyles = {
                'Semua': {
                    active: ['border-indigo-400', 'dark:border-indigo-500', 'ring-2', 'ring-indigo-100', 'dark:ring-indigo-900/30', 'bg-indigo-50/50', 'dark:bg-slate-700/30'],
                    inactive: ['bg-white', 'dark:bg-slate-800', 'border-gray-100', 'dark:border-slate-700']
                },
                'Disetujui': {
                    active: ['border-emerald-400', 'dark:border-emerald-500', 'ring-2', 'ring-emerald-100', 'dark:ring-emerald-900/30', 'bg-emerald-50/50', 'dark:bg-slate-700/30'],
                    inactive: ['bg-white', 'dark:bg-slate-800', 'border-gray-100', 'dark:border-slate-700']
                },
                'Menunggu': {
                    active: ['border-amber-400', 'dark:border-amber-500', 'ring-2', 'ring-amber-100', 'dark:ring-amber-900/30', 'bg-amber-50/50', 'dark:bg-slate-700/30'],
                    inactive: ['bg-white', 'dark:bg-slate-800', 'border-gray-100', 'dark:border-slate-700']
                },
                'Ditolak': {
                    active: ['border-red-400', 'dark:border-red-500', 'ring-2', 'ring-red-100', 'dark:ring-red-900/30', 'bg-red-50/50', 'dark:bg-slate-700/30'],
                    inactive: ['bg-white', 'dark:bg-slate-800', 'border-gray-100', 'dark:border-slate-700']
                },
                'Nonaktif': {
                    active: ['border-slate-400', 'dark:border-slate-500', 'ring-2', 'ring-slate-200', 'dark:ring-slate-800', 'bg-slate-50/50', 'dark:bg-slate-700/30'],
                    inactive: ['bg-white', 'dark:bg-slate-800', 'border-gray-100', 'dark:border-slate-700']
                }
            };

            document.querySelectorAll('.stat-card').forEach(card => {
                const cardFilter = card.getAttribute('data-status-filter');
                
                // Clear all active/inactive classes first
                Object.values(cardStyles).forEach(style => {
                    card.classList.remove(...style.active);
                    card.classList.remove(...style.inactive);
                });

                if (cardFilter === activeStatusFilter) {
                    card.classList.add(...cardStyles[cardFilter].active);
                } else {
                    card.classList.add(...cardStyles[cardFilter].inactive);
                }
            });
        }

        function renderStats() {
            const totalCount = reports.length;
            const waitingCount = reports.filter(r => {
                const display = getStatusText(r.status);
                return r.status === 'Belum Validasi' || r.status === 'Menunggu' || r.status === 'Tervalidasi' || display === 'Menunggu Admin' || display === 'Menunggu Orang Tua';
            }).length;
            const approvedCount = reports.filter(r => r.status === 'Disetujui').length;
            const rejectedCount = reports.filter(r => r.status === 'Ditolak').length;
            const inactiveCount = reports.filter(r => r.studentStatus !== 'Aktif').length;

            document.getElementById('statTotal').textContent = totalCount;
            document.getElementById('statWaiting').textContent = waitingCount;
            document.getElementById('statApproved').textContent = approvedCount;
            document.getElementById('statRejected').textContent = rejectedCount;
            document.getElementById('statInactive').textContent = inactiveCount;
        }

        function getScoreColorClass(score) {
            if (score === 'BSB') return 'text-indigo-600 dark:text-indigo-400';
            if (score === 'B' || score === 'BSH') return 'text-emerald-600 dark:text-emerald-400';
            if (score === 'MB') return 'text-amber-500 dark:text-amber-400';
            return 'text-red-600 dark:text-red-400';
        }

        function getStatusBadgeClass(status) {
            if (status === 'Belum Validasi' || status === 'Menunggu' || status === 'Menunggu Orang Tua') {
                return "bg-amber-50 text-amber-600 border border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20";
            } else if (status === 'Tervalidasi' || status === 'Menunggu Admin') {
                return "bg-indigo-50 text-indigo-600 border border-indigo-200 dark:bg-indigo-500/10 dark:text-indigo-400 dark:border-indigo-500/20";
            } else if (status === 'Disetujui') {
                return "bg-emerald-50 text-emerald-600 border border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20";
            } else if (status === 'Ditolak') {
                return "bg-red-50 text-red-600 border border-red-200 dark:bg-red-500/10 dark:text-red-400 dark:border-red-500/20";
            }
            return "bg-gray-50 text-gray-600 border border-gray-200 dark:bg-slate-700/50 dark:text-slate-400 dark:border-slate-600";
        }

        function getStatusText(status) {
            if (status === 'Belum Validasi' || status === 'Menunggu') {
                return 'Menunggu Orang Tua';
            }
            if (status === 'Tervalidasi') {
                return 'Menunggu Admin';
            }
            return status;
        }

        function getAttendanceBadgeClass(val) {
            const status = val ? val.trim().toUpperCase() : '';
            if (status === 'H' || status === 'HADIR') {
                return "bg-emerald-50 text-emerald-600 border border-emerald-200 dark:bg-emerald-950/30 dark:text-emerald-400 dark:border-emerald-800";
            }
            if (status === 'S' || status === 'SAKIT') {
                return "bg-blue-50 text-blue-600 border border-blue-200 dark:bg-blue-950/30 dark:text-blue-400 dark:border-blue-800";
            }
            if (status === 'I' || status === 'IZIN') {
                return "bg-amber-50 text-amber-600 border border-amber-200 dark:bg-amber-950/30 dark:text-amber-400 dark:border-amber-800";
            }
            if (status === 'A' || status === 'ALPA') {
                return "bg-red-50 text-red-600 border border-red-200 dark:bg-red-950/30 dark:text-red-400 dark:border-red-800";
            }
            return "bg-gray-50 text-gray-500 border border-gray-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700";
        }

        function getAttendanceText(val) {
            const status = val ? val.trim().toUpperCase() : '';
            if (status === 'H' || status === 'HADIR') return 'Hadir';
            if (status === 'S' || status === 'SAKIT') return 'Sakit';
            if (status === 'I' || status === 'IZIN') return 'Izin';
            if (status === 'A' || status === 'ALPA') return 'Alpa';
            return '-';
        }

        function renderTable() {
            const tbody = document.getElementById('reportsTableBody');
            tbody.innerHTML = '';

            const classFilter = document.getElementById('filterClass').value;
            const search = document.getElementById('searchQuery').value.toLowerCase().trim();

            // Group by studentId and get the latest report for each child
            const latestReportsMap = {};
            reports.forEach(r => {
                const existing = latestReportsMap[r.studentId];
                if (!existing || r.id > existing.id) {
                    latestReportsMap[r.studentId] = r;
                }
            });
            const latestReports = Object.values(latestReportsMap);

            let filtered = latestReports.filter(r => {
                const matchClass = (classFilter === 'Semua' || r.class === classFilter);
                
                let matchStatus = false;
                if (activeStatusFilter === 'Semua') {
                    matchStatus = true;
                } else if (activeStatusFilter === 'Nonaktif') {
                    matchStatus = (r.studentStatus !== 'Aktif');
                } else if (activeStatusFilter === 'Menunggu') {
                    const displayStatus = getStatusText(r.status);
                    matchStatus = (r.status === 'Belum Validasi' || r.status === 'Menunggu' || r.status === 'Tervalidasi' || displayStatus === 'Menunggu Admin' || displayStatus === 'Menunggu Orang Tua');
                } else {
                    const displayStatusText = getStatusText(r.status);
                    matchStatus = (r.status === activeStatusFilter || displayStatusText === activeStatusFilter);
                }

                const matchSearch = (!search || 
                    r.childName.toLowerCase().includes(search) || 
                    r.teacherName.toLowerCase().includes(search) ||
                    r.parentName.toLowerCase().includes(search)
                );
                return matchClass && matchStatus && matchSearch;
            });

            if (filtered.length === 0) {
                tbody.innerHTML = `<tr><td colspan="13" class="p-12 text-center">
                    <div class="flex flex-col items-center gap-3 text-gray-400 dark:text-slate-500">
                        <div class="w-14 h-14 rounded-full bg-gray-50 dark:bg-slate-900/50 flex items-center justify-center text-2xl">
                            <i class="fa-solid fa-folder-open"></i>
                        </div>
                        <p class="font-semibold text-sm text-gray-500 dark:text-slate-400">Tidak ada data laporan yang cocok</p>
                        <p class="text-[11px]">Coba ubah kata kunci pencarian atau filter kelas</p>
                    </div>
                </td></tr>`;
                document.getElementById('paginationInfo').textContent = 'Menampilkan 0 dari 0 data';
                return;
            }

            filtered.forEach((r, idx) => {
                const tr = document.createElement('tr');
                tr.className = "hover:bg-indigo-50/40 dark:hover:bg-slate-700/50 transition cursor-pointer";
                tr.onclick = (e) => {
                    if (e.target.closest('button') || e.target.closest('form')) return;
                    openDetail(r.studentId);
                };

                const displayStatusText = getStatusText(r.status);
                const isStudentActive = r.studentStatus === 'Aktif';
                const studentStatusBadge = isStudentActive 
                    ? `<span title="Aktif" class="badge-pill bg-emerald-50 text-emerald-600 border border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20"><span class="dot bg-emerald-500"></span>Aktif</span>`
                    : `<span title="Nonaktif" class="badge-pill bg-slate-100 text-slate-500 border border-slate-200 dark:bg-slate-700/50 dark:text-slate-400 dark:border-slate-600"><span class="dot bg-slate-400"></span>Nonaktif</span>`;

                const deleteButton = isStudentActive ? '' : `
                    <button onclick="confirmDelete(${r.id})" title="Hapus Laporan" class="text-xs border border-red-200 dark:border-red-900/50 bg-red-50 dark:bg-red-950/20 hover:bg-red-100 dark:hover:bg-red-950/40 text-red-600 dark:text-red-400 font-semibold p-2 rounded-xl shadow-sm transition flex items-center justify-center w-8 h-8">
                        <i class="fa-regular fa-trash-can text-sm"></i>
                    </button>
                `;

                tr.innerHTML = `
                    <td class="p-4 text-center text-gray-400 dark:text-slate-500 font-medium">${idx + 1}</td>
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <img
                                src="${r.photo}"
                                alt="${r.childName}"
                                class="w-[44px] h-[44px] rounded-full object-cover border-2 border-indigo-100 dark:border-indigo-900 flex-shrink-0 bg-indigo-50"
                                onerror="this.src='{{ asset('assets/images/default-avatar.svg') }}'"
                                style="min-width:44px;min-height:44px;"
                            >
                            <div>
                                <p class="font-bold text-gray-800 dark:text-slate-100 leading-tight">${r.childName}</p>
                                <p class="text-[10px] text-gray-400 dark:text-slate-500 mt-0.5">${r.class}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-4">
                        <span class="badge-pill bg-indigo-50 text-indigo-600 border border-indigo-200 dark:bg-indigo-500/10 dark:text-indigo-400 dark:border-indigo-500/20">${r.class}</span>
                    </td>
                    <td class="p-4 text-gray-600 dark:text-slate-300 font-medium">${r.teacherName}</td>
                    <td class="p-4 text-center">${studentStatusBadge}</td>
                    
                    <td class="p-4 text-center">
                        <span class="badge-pill ${getAttendanceBadgeClass(r.attendanceStatus)}">
                            ${getAttendanceText(r.attendanceStatus)}
                        </span>
                    </td>
                    <td class="p-4 text-center text-gray-700 dark:text-slate-300 font-semibold">${r.arrivalTime || '-'}</td>
                    
                    <td class="p-4 text-center font-bold ${getScoreColorClass(r.scoreRead)}">${r.scoreRead}</td>
                    <td class="p-4 text-center font-bold ${getScoreColorClass(r.scoreWrite)}">${r.scoreWrite}</td>
                    <td class="p-4 text-center font-bold ${getScoreColorClass(r.scoreMath)}">${r.scoreMath}</td>
                    <td class="p-4"><span class="badge-pill ${getStatusBadgeClass(r.status)}">${displayStatusText}</span></td>
                    <td class="p-4 text-gray-600 dark:text-slate-300 font-medium">${r.date}</td>
                    <td class="p-4">
                        <div class="flex items-center justify-center gap-2">
                            <button onclick="openDetail(${r.studentId})" title="Lihat Detail" class="text-xs border border-indigo-200 dark:border-indigo-900/50 bg-indigo-50 dark:bg-indigo-950/20 hover:bg-indigo-100 dark:hover:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 font-semibold p-2 rounded-xl shadow-sm transition flex items-center justify-center w-8 h-8">
                                <i class="fa-solid fa-eye text-sm"></i>
                            </button>
                            ${deleteButton}
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });

            document.getElementById('paginationInfo').textContent = `Menampilkan 1 - ${filtered.length} dari ${filtered.length} data`;
        }

        window.openDetail = function(studentId) {
            const childReports = reports.filter(item => item.studentId == studentId);
            if (childReports.length === 0) return;

            currentActiveStudentId = studentId;

            // Sort by id descending so latest is first
            childReports.sort((a, b) => b.id - a.id);

            const latest = childReports[0];

            document.getElementById('modalChildName').textContent = latest.childName;
            document.getElementById('modalChildClass').textContent = `Kelas ${latest.class}`;
            document.getElementById('modalChildParent').textContent = latest.parentName;
            document.getElementById('modalChildTotalReports').textContent = `${childReports.length} Laporan`;
            
            const photoEl = document.getElementById('modalChildPhoto');
            if (photoEl) {
                photoEl.src = latest.photo || '{{ asset('assets/images/default-avatar.svg') }}';
            }

            const tbody = document.getElementById('modalHistoryTableBody');
            tbody.innerHTML = '';

            childReports.forEach((r, idx) => {
                const tr = document.createElement('tr');
                tr.className = "hover:bg-gray-50/50 dark:hover:bg-slate-700/30 transition";
                const displayStatusText = getStatusText(r.status);

                tr.innerHTML = `
                    <td class="p-3 text-center text-gray-500 dark:text-slate-400">${idx + 1}</td>
                    <td class="p-3 font-semibold text-gray-800 dark:text-slate-200">${r.date}</td>
                    <td class="p-3 text-gray-600 dark:text-slate-300 font-medium">${r.teacherName}</td>
                    <td class="p-3 text-center">
                        <span class="badge-pill ${getAttendanceBadgeClass(r.attendanceStatus)}">
                            ${getAttendanceText(r.attendanceStatus)}
                        </span>
                    </td>
                    <td class="p-3 text-center text-gray-700 dark:text-slate-300 font-medium">${r.arrivalTime || '-'}</td>
                    <td class="p-3 text-center font-bold ${getScoreColorClass(r.scoreRead)}">${r.scoreRead}</td>
                    <td class="p-3 text-center font-bold ${getScoreColorClass(r.scoreWrite)}">${r.scoreWrite}</td>
                    <td class="p-3 text-center font-bold ${getScoreColorClass(r.scoreMath)}">${r.scoreMath}</td>
                    <td class="p-3 text-gray-600 dark:text-slate-300 whitespace-normal leading-relaxed italic max-w-[200px] break-words">"${r.teacherNotes}"</td>
                    <td class="p-3 text-gray-600 dark:text-slate-300 whitespace-normal leading-relaxed max-w-[200px] break-words">${r.parentNotes || '<span class="text-gray-400 italic">Belum ada catatan</span>'}</td>
                    <td class="p-3"><span class="badge-pill ${getStatusBadgeClass(r.status)}">${displayStatusText}</span></td>
                `;
                tbody.appendChild(tr);
            });

            const modal = document.getElementById('detailModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        window.closeDetailModal = function() {
            const modal = document.getElementById('detailModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        let reportIdToDelete = null;

        window.confirmDelete = function(id) {
            reportIdToDelete = id;
            const modal = document.getElementById('deleteConfirmModal');
            const container = modal.querySelector('div');
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            // Force repaint to trigger CSS transitions
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
                container.classList.remove('scale-90', 'opacity-0');
                container.classList.add('scale-100', 'opacity-100');
            }, 10);
        };

        window.closeDeleteConfirmModal = function() {
            const modal = document.getElementById('deleteConfirmModal');
            const container = modal.querySelector('div');
            
            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0');
            container.classList.remove('scale-100', 'opacity-100');
            container.classList.add('scale-90', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        };

        document.addEventListener('DOMContentLoaded', () => {
            initData();
            renderStats();
            renderTable();

            document.getElementById('btnCloseDetailModal').addEventListener('click', closeDetailModal);
            document.getElementById('btnCloseDetailModal2').addEventListener('click', closeDetailModal);

            document.getElementById('filterClass').addEventListener('change', renderTable);
            document.getElementById('searchQuery').addEventListener('input', renderTable);

            // Add click listeners to statistic cards
            document.querySelectorAll('.stat-card').forEach(card => {
                card.addEventListener('click', () => {
                    const selectedFilter = card.getAttribute('data-status-filter');
                    if (activeStatusFilter === selectedFilter) {
                        activeStatusFilter = 'Semua';
                    } else {
                        activeStatusFilter = selectedFilter;
                    }
                    updateCardStyles();
                    renderTable();
                });
            });

            // Confirm delete trigger
            document.getElementById('btnConfirmDeleteYes').addEventListener('click', () => {
                if (reportIdToDelete) {
                    const form = document.getElementById('globalDeleteForm');
                    form.action = `/dashboard/admin/validasi/delete/${reportIdToDelete}`;
                    form.submit();
                }
            });

            // Initial styling for active card
            updateCardStyles();
        });
    </script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<div id="printArea">

    <!-- ══ HEADER ══ -->
    <div class="print-header">
        <div class="print-header-inner">
            <!-- Logo + Nama -->
            <div class="print-header-left">
                <img src="{{ asset('assets/images/logo/logo-rb.png') }}" alt="Logo" class="print-header-logo">
                <div class="print-header-title">
                    <h1>Sistem Monitoring</h1>
                    <h2>Perkembangan Anak</h2>
                    <h3>Rumah Belajar Fatimah Az-Zahra</h3>
                    <div class="print-header-address">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Tegal Kawung RT 01/08, Kel. Cipageran, Cimahi Utara</span>
                    </div>
                </div>
            </div>
            <!-- Kontak -->
            <div class="print-header-contact" id="printHeaderContact">
                {{-- Kontak akan diisi JS bila ada --}}
            </div>
        </div>
        <!-- Wave SVG -->
        <svg class="print-header-wave" viewBox="0 0 900 28" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 0 C150 28 300 0 450 14 C600 28 750 0 900 14 L900 28 L0 28 Z" fill="#0d47a1" opacity="0.12"/>
            <path d="M0 8 C200 28 400 0 600 18 C750 32 850 8 900 18 L900 28 L0 28 Z" fill="#0d47a1" opacity="0.18"/>
        </svg>
    </div>

    <!-- ══ TITLE ══ -->
    <div class="print-title-section">
        <div class="decorative-line">
            <h2>Laporan Perkembangan Anak</h2>
        </div>
        <div class="print-date-line">
            <i class="fa-regular fa-calendar-check"></i>
            <span>Dicetak pada : <strong id="printPrintDate">{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</strong></span>
        </div>
    </div>

    <!-- ══ INFO CARD + SUMMARY CARD ══ -->
    <div class="print-cards-row">

        <!-- Informasi Anak -->
        <div class="print-info-card">
            <div class="print-card-header">
                <i class="fa-solid fa-child"></i> Informasi Anak
            </div>
            <div class="print-info-body">
                <!-- Photo -->
                <div id="printPhotoWrapper">
                    <div class="print-child-photo-placeholder" id="printPhotoPlaceholder">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <img id="printChildPhoto" class="print-child-photo" src="" alt="Foto Anak" style="display:none;" onerror="this.src='{{ asset('assets/images/default-avatar.svg') }}'">
                </div>
                <!-- Data -->
                <div class="print-info-table">
                    <div class="print-info-row">
                        <span class="print-info-icon"><i class="fa-solid fa-user"></i></span>
                        <span class="print-info-label">Nama Anak</span>
                        <span class="print-info-sep">:</span>
                        <span class="print-info-value" id="printChildName">-</span>
                    </div>
                    <div class="print-info-row">
                        <span class="print-info-icon"><i class="fa-solid fa-graduation-cap"></i></span>
                        <span class="print-info-label">Kelas</span>
                        <span class="print-info-sep">:</span>
                        <span class="print-info-value" id="printChildClass">-</span>
                    </div>
                    <div class="print-info-row" id="printRowDOB" style="display:none;">
                        <span class="print-info-icon"><i class="fa-solid fa-calendar-check"></i></span>
                        <span class="print-info-label">Tanggal Masuk</span>
                        <span class="print-info-sep">:</span>
                        <span class="print-info-value" id="printChildDOB">-</span>
                    </div>
                    <div class="print-info-row" id="printRowGender" style="display:none;">
                        <span class="print-info-icon"><i class="fa-solid fa-venus-mars"></i></span>
                        <span class="print-info-label">Jenis Kelamin</span>
                        <span class="print-info-sep">:</span>
                        <span class="print-info-value" id="printChildGender">-</span>
                    </div>
                    <div class="print-info-row">
                        <span class="print-info-icon"><i class="fa-solid fa-users"></i></span>
                        <span class="print-info-label">Orang Tua / Wali</span>
                        <span class="print-info-sep">:</span>
                        <span class="print-info-value" id="printChildParent">-</span>
                    </div>
                    <div class="print-info-row" id="printRowStudentCode" style="display:none;">
                        <span class="print-info-icon"><i class="fa-solid fa-id-card"></i></span>
                        <span class="print-info-label">Nomor Induk</span>
                        <span class="print-info-sep">:</span>
                        <span class="print-info-value" id="printChildCode">-</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ringkasan Laporan -->
        <div class="print-summary-card">
            <div class="print-card-header">
                <i class="fa-solid fa-file-lines"></i> Ringkasan Laporan
            </div>
            <div class="print-summary-list">
                <div class="print-summary-item">
                    <div class="print-summary-left">
                        <span class="si si-total"><i class="fa-solid fa-file"></i></span>
                        Total Laporan
                    </div>
                    <span class="print-summary-count" id="printSumTotal">0</span>
                </div>
                <div class="print-summary-item">
                    <div class="print-summary-left">
                        <span class="si si-approved"><i class="fa-solid fa-check"></i></span>
                        Disetujui Orang Tua
                    </div>
                    <span class="print-summary-count" id="printSumApproved" style="color:#2e7d32;">0</span>
                </div>
                <div class="print-summary-item">
                    <div class="print-summary-left">
                        <span class="si si-waiting"><i class="fa-solid fa-clock"></i></span>
                        Menunggu Validasi
                    </div>
                    <span class="print-summary-count" id="printSumWaiting" style="color:#f57f17;">0</span>
                </div>
                <div class="print-summary-item">
                    <div class="print-summary-left">
                        <span class="si si-rejected"><i class="fa-solid fa-xmark"></i></span>
                        Belum Disetujui
                    </div>
                    <span class="print-summary-count" id="printSumRejected" style="color:#c62828;">0</span>
                </div>
            </div>
        </div>

    </div>{{-- /.print-cards-row --}}

    <!-- ══ RIWAYAT LAPORAN ══ -->
    <div class="print-section">
        <div class="print-section-header">
            <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Seluruh Laporan
        </div>
        <table class="print-history-table">
            <thead>
                <tr>
                    <th style="width:28px;">No</th>
                    <th style="width:70px;">Tanggal</th>
                    <th style="width:80px;">Guru</th>
                    <th style="width:52px;">Absensi</th>
                    <th style="width:52px;">Jam Masuk</th>
                    <th colspan="3" style="background:#dceeff;">Penilaian Perkembangan</th>
                    <th>Catatan Guru</th>
                    <th>Catatan Orang Tua</th>
                    <th style="width:64px;">Status</th>
                </tr>
                <tr style="background:#dceeff; font-size:8.5px;">
                    <th colspan="5" style="background:#e3f2fd;"></th>
                    <th style="width:52px;">Membaca</th>
                    <th style="width:52px;">Menulis</th>
                    <th style="width:56px;">Berhitung</th>
                    <th colspan="3" style="background:#e3f2fd;"></th>
                </tr>
            </thead>
            <tbody id="printHistoryTableBody">
                <!-- filled by JS -->
            </tbody>
        </table>
    </div>

    <!-- ══ CATATAN GURU (conditional) ══ -->
    <div class="print-section" id="printNotesSection" style="display:none;">
        <div class="print-notes-card">
            <div class="print-card-header">
                <i class="fa-solid fa-note-sticky"></i> Catatan Guru
            </div>
            <div class="print-notes-body">
                <i class="fa-solid fa-comment-dots print-notes-icon"></i>
                <div>
                    <div class="print-notes-label">Catatan</div>
                    <div class="print-notes-text" id="printTeacherNotesText">-</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ══ TANDA TANGAN ══ -->
    <div class="print-signature-section">
        <div class="print-signature-block">
            <div class="print-sig-title">Guru Kelas</div>
            <div class="print-sig-subtitle"></div>
            <div class="print-sig-line"></div>
            <div class="print-sig-name" id="printTeacherName">-</div>
        </div>
        <div class="print-signature-block">
            <div class="print-sig-title">Mengetahui,</div>
            <div class="print-sig-subtitle">Kepala Rumah Belajar</div>
            <div class="print-sig-line"></div>
            <div class="print-sig-name">-</div>
        </div>
        <div class="print-signature-block">
            <div class="print-sig-title">Orang Tua / Wali</div>
            <div class="print-sig-subtitle"></div>
            <div class="print-sig-line"></div>
            <div class="print-sig-name" id="printParentName">-</div>
        </div>
    </div>

    <!-- ══ FOOTER ══ -->
    <div class="print-footer" data-origin="{{ $origin ?? 'Panel' }}">
        <div class="print-footer-quote">
            <span class="qi">&#8220;</span>
            <p>Setiap anak adalah bintang,<br>dan setiap perkembangan adalah cahaya yang patut dirayakan.</p>
        </div>
        <div class="print-footer-info">
            <p class="doc-no">No. Dokumen : <span id="printDocNo">Loading...</span></p>
            <p>Tanggal Cetak : {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p>Dicetak otomatis oleh <span id="printOrigin">{{ $origin ?? 'Panel' }}</span></p>
            <p>Rumah Belajar Fatimah Az-Zahra</p>
        </div>
    </div>

</div>
</body>
</html>