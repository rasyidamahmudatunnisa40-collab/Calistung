@php
    if (!function_exists('getAttendanceText')) {
        function getAttendanceText($val) {
            $status = $val ? trim(strtoupper($val)) : '';
            if ($status === 'H' || $status === 'HADIR') return 'Hadir';
            if ($status === 'S' || $status === 'SAKIT') return 'Sakit';
            if ($status === 'I' || $status === 'IZIN') return 'Izin';
            if ($status === 'A' || $status === 'ALPA') return 'Alpa';
            return '-';
        }
    }

    if (!function_exists('getAttendanceBadgeClass')) {
        function getAttendanceBadgeClass($val) {
            $status = $val ? trim(strtoupper($val)) : '';
            if ($status === 'H' || $status === 'HADIR') {
                return "bg-emerald-50 text-emerald-600 border border-emerald-200 dark:bg-emerald-950/30 dark:text-emerald-400 dark:border-emerald-800";
            }
            if ($status === 'S' || $status === 'SAKIT') {
                return "bg-blue-50 text-blue-600 border border-blue-200 dark:bg-blue-950/30 dark:text-blue-400 dark:border-blue-800";
            }
            if ($status === 'I' || $status === 'IZIN') {
                return "bg-amber-50 text-amber-600 border border-amber-200 dark:bg-amber-950/30 dark:text-amber-400 dark:border-amber-800";
            }
            if ($status === 'A' || $status === 'ALPA') {
                return "bg-red-50 text-red-600 border border-red-200 dark:bg-red-950/30 dark:text-red-400 dark:border-red-800";
            }
            return "bg-gray-50 text-gray-500 border border-gray-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700";
        }
    }

    if (!function_exists('getScoreBadgeClass')) {
        function getScoreBadgeClass($score) {
            $score = trim(strtoupper($score));
            if ($score === 'BSB') {
                return 'bg-indigo-50 text-indigo-600 border border-indigo-200 dark:bg-indigo-950/30 dark:text-indigo-400 dark:border-indigo-800';
            } elseif ($score === 'B' || $score === 'BSH') {
                return 'bg-emerald-50 text-emerald-600 border border-emerald-200 dark:bg-emerald-950/30 dark:text-emerald-400 dark:border-emerald-800';
            } elseif ($score === 'MB') {
                return 'bg-amber-50 text-amber-600 border border-amber-200 dark:bg-amber-950/30 dark:text-amber-400 dark:border-amber-800';
            } else {
                return 'bg-red-50 text-red-600 border border-red-200 dark:bg-red-950/30 dark:text-red-400 dark:border-red-800';
            }
        }
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Perkembangan Harian - Aisyah Putri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' }</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        #printArea {
            display: none;
        }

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

    @include('parent.sidebar')

    <main class="flex-1 ml-64 p-8 bg-waves min-h-screen">
        <header class="flex justify-between items-center mb-6 border-b pb-4 border-gray-100 dark:border-slate-700">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-slate-100 mb-2">Laporan Perkembangan Harian</h2>
                @if($students->isNotEmpty() && $activeStudent)
                <div class="flex items-center gap-2 text-sm text-indigo-700 font-medium">
                    <span>Memantau anak:</span>
                    <form action="" method="GET" class="inline" id="studentSelectForm">
                        <select name="student_id" onchange="this.form.submit()" class="bg-transparent border-none font-bold text-indigo-700 dark:text-indigo-400 cursor-pointer focus:ring-0 focus:outline-none">
                            @foreach($students as $std)
                                <option value="{{ $std->id }}" {{ $activeStudent->id == $std->id ? 'selected' : '' }}>{{ $std->name }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                @else
                <p class="text-sm text-gray-500 dark:text-slate-400">Belum ada data anak terhubung.</p>
                @endif
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="font-bold text-gray-800 dark:text-slate-100 text-sm">Orang Tua</p>
                    <p class="text-gray-500 dark:text-slate-400 text-xs">Orang Tua 👋</p>
                </div>
                <img src="https://ui-avatars.com/api/?name=Orang+Tua&background=4f46e5&color=fff" class="w-10 h-10 rounded-full border-2 border-indigo-100">
            </div>
        </header>

        @if($activeStudent)
        <!-- Profil Anak -->
        <div class="bg-gradient-to-br from-white to-indigo-50/50 dark:from-slate-800 dark:to-slate-800/80 p-6 rounded-[2rem] border border-indigo-100/50 dark:border-slate-700 shadow-sm relative mb-6 flex items-center justify-between">
            <div class="flex gap-6 items-center">
                <img src="{{ $activeStudent->photo ? asset('storage/' . $activeStudent->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($activeStudent->name) . '&background=f472b6&color=fff' }}" class="w-20 h-20 rounded-full object-cover ring-4 ring-white shadow-md">
                <div class="flex-1">
                    <h3 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 mb-1 tracking-tight">{{ $activeStudent->name }}</h3>
                    <p class="text-xs text-gray-500 dark:text-slate-400 mb-1">Kode Siswa: {{ $activeStudent->student_code }} &bull; <span class="text-indigo-600 dark:text-indigo-400 font-bold bg-indigo-50 dark:bg-indigo-950/50 px-2 py-0.5 rounded text-[10px]">{{ $activeStudent->status }}</span></p>
                    <p class="text-xs font-semibold text-gray-600 dark:text-slate-300"><i class="fa-solid fa-graduation-cap text-indigo-500 mr-1"></i> Kelas: {{ $activeStudent->class_group }} &bull; Paket: {{ $activeStudent->schedule_package }}</p>
                </div>
            </div>
            <div class="hidden md:flex gap-4">
    <!-- Kehadiran % -->
    <div class="text-center px-4 border-r border-gray-100 dark:border-slate-700">
        <p class="text-3xl font-black text-indigo-600 dark:text-indigo-400 mb-1">
            {{ $attendancePercentage }}<span class="text-sm text-gray-400 font-medium">%</span>
        </p>
        <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">Kehadiran</p>
        <div class="w-16 h-1 bg-indigo-100 rounded-full mt-1 mx-auto overflow-hidden">
            <div class="h-full bg-indigo-500 rounded-full" style="width: {{ $attendancePercentage }}%"></div>
        </div>
    </div>

    <!-- Tervalidasi -->
    <div class="text-center px-4">
        <p class="text-3xl font-black text-violet-500 dark:text-violet-400 mb-1">
            {{ $totalValidated ?? 0 }}<span class="text-sm text-gray-400 font-medium">✓</span>
        </p>
        <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">Tervalidasi</p>
    </div>
</div>
            </div>
        </div>
        @else
        <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl text-center shadow-sm border border-gray-100 dark:border-slate-700 mb-6">
            <i class="fa-solid fa-user-slash text-5xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 dark:text-slate-400 font-bold">Belum ada siswa yang terhubung dengan akun Anda.</p>
        </div>
        @endif

        <div class="bg-white dark:bg-slate-800 dark:border-slate-700 p-6 rounded-[2rem] border border-gray-100 dark:border-slate-700 shadow-[0_8px_30px_rgb(0,0,0,0.04)] h-full">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end border-b pb-4 border-gray-100 dark:border-slate-700 mb-6 gap-4">
                <div>
                    <h3 class="font-bold text-lg text-gray-800 dark:text-slate-100 mb-1">Daftar Riwayat Harian & Validasi</h3>
                    <p class="text-xs text-gray-500 dark:text-slate-400">Mohon lakukan validasi (Konfirmasi) pada setiap laporan harian agar terekap ke Laporan Anak.</p>
                </div>
                
                <div class="flex flex-col items-end gap-3 w-full md:w-auto">
                    @if($activeStudent)
                    <button onclick="printStudentReport()" class="text-xs bg-[#4f46e5] hover:bg-[#4338ca] text-white font-bold px-3.5 py-1.5 rounded-xl transition flex items-center gap-1.5 border-0 shadow-sm">
                        <i class="fa-solid fa-print"></i> Cetak Laporan
                    </button>
                    @endif
                    <!-- Filter Buttons -->
                    <div class="flex items-center bg-gray-50 dark:bg-slate-900 p-1 rounded-xl border border-gray-100 dark:border-slate-700">
                        <button onclick="setFilter('semua')" id="filter-semua" class="px-4 py-1.5 text-xs font-bold rounded-lg bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 shadow-sm transition">Semua</button>
                        <button onclick="setFilter('hari')" id="filter-hari" class="px-4 py-1.5 text-xs font-bold rounded-lg text-gray-500 hover:text-gray-700 dark:text-slate-400 transition">Per Hari</button>
                        <button onclick="setFilter('minggu')" id="filter-minggu" class="px-4 py-1.5 text-xs font-bold rounded-lg text-gray-500 hover:text-gray-700 dark:text-slate-400 transition">Per Minggu</button>
                        <button onclick="setFilter('bulan')" id="filter-bulan" class="px-4 py-1.5 text-xs font-bold rounded-lg text-gray-500 hover:text-gray-700 dark:text-slate-400 transition">Per Bulan</button>
                    </div>
                    
                    <!-- Legend -->
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-indigo-100 dark:bg-indigo-950 border border-indigo-500 inline-block"></span><span class="text-[10px] text-gray-500 font-medium mr-2">Tervalidasi</span>
                        <span class="w-3 h-3 rounded-full bg-amber-100 border border-amber-500 inline-block"></span><span class="text-[10px] text-gray-500 font-medium">Belum Validasi</span>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto mt-2">
                <table class="w-full text-left border-collapse text-xs border border-gray-100 dark:border-slate-700">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-slate-900/50 text-gray-600 dark:text-slate-300 font-bold border-b border-gray-200 dark:border-slate-600">
                            <th class="p-3 border-r border-gray-100 dark:border-slate-700">Tanggal</th>
                            <th class="p-3 text-center border-r border-gray-100 dark:border-slate-700">Absensi</th>
                            <th class="p-3 text-center border-r border-gray-100 dark:border-slate-700">Jam Masuk</th>
                            <th class="p-3 text-center border-r border-gray-100 dark:border-slate-700">Membaca</th>
                            <th class="p-3 text-center border-r border-gray-100 dark:border-slate-700">Menulis</th>
                            <th class="p-3 text-center border-r border-gray-100 dark:border-slate-700">Berhitung</th>
                            <th class="p-3 border-r border-gray-100 dark:border-slate-700">Materi</th>
                            <th class="p-3 border-r border-gray-100 dark:border-slate-700"><i class="fa-solid fa-chalkboard-user mr-1 text-indigo-600 dark:text-indigo-400"></i> Guru Pengajar</th>
                            <th class="p-3 border-r border-gray-100 dark:border-slate-700">Catatan Guru</th>
                            <th class="p-3 text-center" style="width: 140px;">Status / Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="historyTableBody" class="text-gray-700 dark:text-slate-200 divide-y divide-gray-100">
                        @if($activeStudent && $historyList->isNotEmpty())
                            @foreach($historyList as $progress)
                                <tr class="hover:bg-gray-50 dark:hover:bg-slate-700" data-date="{{ $progress->assessment_date }}">
                                    <td class="p-3 border-r border-gray-100 dark:border-slate-700 text-center text-gray-500 dark:text-slate-400">
                                        {{ \Carbon\Carbon::parse($progress->assessment_date)->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="p-3 text-center border-r border-gray-100 dark:border-slate-700 font-semibold">
                                        @if($progress->attendance)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ getAttendanceBadgeClass($progress->attendance->status) }}">
                                                {{ getAttendanceText($progress->attendance->status) }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 font-bold">-</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-center border-r border-gray-100 dark:border-slate-700 font-semibold text-gray-700 dark:text-slate-300">
                                        {{ $progress->attendance && $progress->attendance->arrival_time ? substr($progress->attendance->arrival_time, 0, 5) : '-' }}
                                    </td>
                                    <td class="p-3 text-center font-bold border-r border-gray-100 dark:border-slate-700">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ getScoreBadgeClass($progress->rating_membaca) }}">
                                            {{ $progress->rating_membaca }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-center font-bold border-r border-gray-100 dark:border-slate-700">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ getScoreBadgeClass($progress->rating_menulis) }}">
                                            {{ $progress->rating_menulis }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-center font-bold border-r border-gray-100 dark:border-slate-700">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ getScoreBadgeClass($progress->rating_berhitung) }}">
                                            {{ $progress->rating_berhitung }}
                                        </span>
                                    </td>
                                    <td class="p-3 border-r border-gray-100 dark:border-slate-700 leading-relaxed font-medium text-gray-800 dark:text-slate-200">
                                        {{ $progress->materi_pembahasan }}
                                    </td>
                                    <td class="p-3 border-r border-gray-100 dark:border-slate-700 leading-relaxed font-bold text-indigo-700 dark:text-indigo-400 bg-indigo-50/30">
                                        {{ $progress->teacher ? $progress->teacher->name : 'Guru' }}
                                    </td>
                                    <td class="p-3 border-r border-gray-100 dark:border-slate-700 leading-relaxed italic text-gray-600 dark:text-slate-400">
                                        "{{ $progress->general_comments }}"
                                    </td>
                                    <td class="p-3 text-center">
                                        @if($progress->parent_status == 'Tervalidasi')
                                            <button disabled class="px-3 py-1.5 w-full bg-amber-50 text-amber-600 border border-amber-200 rounded-lg font-semibold text-[10px] cursor-not-allowed">
                                                <i class="fa-solid fa-clock"></i> Menunggu Review
                                            </button>
                                        @elseif($progress->parent_status == 'Disetujui')
                                            <button disabled class="px-3 py-1.5 w-full bg-emerald-50 text-emerald-600 border border-emerald-200 rounded-lg font-semibold text-[10px] cursor-not-allowed">
                                                <i class="fa-solid fa-circle-check"></i> Disetujui Admin
                                            </button>
                                        @elseif($progress->parent_status == 'Ditolak')
                                            <button disabled class="px-3 py-1.5 w-full bg-red-50 text-red-600 border border-red-200 rounded-lg font-semibold text-[10px] cursor-not-allowed">
                                                <i class="fa-solid fa-circle-xmark"></i> Ditolak Admin
                                            </button>
                                        @else
                                            <button onclick="validateReport({{ $progress->id }}, '{{ \Carbon\Carbon::parse($progress->assessment_date)->translatedFormat('d M Y') }}', '{{ addslashes($progress->materi_pembahasan) }}', '{{ $progress->teacher ? addslashes($progress->teacher->name) : 'Guru' }}')" class="px-3 py-1.5 w-full bg-amber-500 hover:bg-amber-600 text-white rounded-lg font-semibold text-[10px] shadow-sm transition">
                                                <i class="fa-solid fa-signature"></i> Validasi
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="10" class="p-8 text-center text-gray-500 dark:text-slate-400 bg-gray-50 dark:bg-slate-900/50 italic rounded-b-xl">Belum ada riwayat laporan perkembangan.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    
    <!-- Modal Validasi Laporan -->
    <div id="validationModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="bg-white dark:bg-slate-800 dark:border-slate-700 rounded-3xl p-6 w-full max-w-md shadow-xl border border-gray-100 dark:border-slate-700 transform transition-all mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-lg text-gray-800 dark:text-slate-100 flex items-center gap-2">
                    <i class="fa-solid fa-file-signature text-indigo-600 dark:text-indigo-400"></i> Validasi Laporan
                </h3>
                <button id="btnCloseValidationModal" class="text-gray-400 hover:text-red-500 transition"><i class="fa-solid fa-xmark text-xl"></i></button>
            </div>
            
            <div class="bg-indigo-50/50 dark:bg-indigo-950/20 p-4 rounded-2xl mb-4 border border-indigo-100/30">
                <div class="grid grid-cols-2 gap-y-2 text-xs">
                    <span class="text-gray-400 font-medium">Tanggal Laporan</span>
                    <span id="modalReportDate" class="font-bold text-gray-800 dark:text-slate-200"></span>
                    
                    <span class="text-gray-400 font-medium">Materi Pelajaran</span>
                    <span id="modalReportTopic" class="font-semibold text-gray-800 dark:text-slate-200"></span>
                    
                    <span class="text-gray-400 font-medium">Guru Pengajar</span>
                    <span id="modalReportTeacher" class="font-semibold text-indigo-700 dark:text-indigo-400"></span>
                </div>
            </div>

            <form id="validationForm" class="space-y-4" method="POST">
                @csrf
                <input type="hidden" id="modalReportId">
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-2">Catatan / Tanggapan Orang Tua (Opsional)</label>
                    <textarea name="parent_notes" id="inputParentNotes" rows="3" class="w-full px-3.5 py-2.5 border border-gray-200 dark:border-slate-600 rounded-2xl text-xs focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 bg-gray-50 dark:bg-slate-900/50 dark:text-slate-100 placeholder-gray-400" placeholder="Tuliskan umpan balik atau tanggapan Anda mengenai perkembangan anak..."></textarea>
                </div>
                
                <div class="flex gap-3 pt-2">
                    <button type="button" id="btnCancelValidation" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-slate-700 dark:hover:bg-slate-600 dark:text-slate-200 text-xs font-bold rounded-xl transition">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 hover:from-indigo-600 hover:to-indigo-700 text-white text-xs font-bold rounded-xl transition">Konfirmasi Validasi</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        window.setFilter = function(filterStr) {
            const filters = ['semua', 'hari', 'minggu', 'bulan'];
            filters.forEach(f => {
                const btn = document.getElementById('filter-' + f);
                if (f === filterStr) {
                    btn.className = "px-4 py-1.5 text-xs font-bold rounded-lg bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 shadow-sm transition";
                } else {
                    btn.className = "px-4 py-1.5 text-xs font-bold rounded-lg text-gray-500 hover:text-gray-700 dark:text-slate-400 transition";
                }
            });

            const rows = document.querySelectorAll('#historyTableBody tr');
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            rows.forEach(row => {
                const dateStr = row.getAttribute('data-date');
                if (!dateStr) return;
                const rowDate = new Date(dateStr);
                rowDate.setHours(0, 0, 0, 0);
                
                const diffTime = Math.abs(today - rowDate);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                if (filterStr === 'semua') {
                    row.style.display = '';
                } else if (filterStr === 'hari') {
                    if (rowDate.toDateString() === today.toDateString()) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                } else if (filterStr === 'minggu') {
                    if (diffDays <= 7) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                } else if (filterStr === 'bulan') {
                    if (diffDays <= 30) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        }

        window.validateReport = function(id, date, topic, teacher) {
            document.getElementById('modalReportId').value = id;
            document.getElementById('modalReportDate').textContent = date;
            document.getElementById('modalReportTopic').textContent = topic;
            document.getElementById('modalReportTeacher').textContent = teacher;
            document.getElementById('inputParentNotes').value = '';

            const form = document.getElementById('validationForm');
            form.action = `/dashboard/orang-tua/laporan/validate/${id}`;

            const modal = document.getElementById('validationModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('validationModal');
            const closeBtn = document.getElementById('btnCloseValidationModal');
            const cancelBtn = document.getElementById('btnCancelValidation');

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            closeBtn.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);
        });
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
        });
    </script>
    <script>
        function getAttendanceText(val) {
            const status = val ? val.trim().toUpperCase() : '';
            if (status === 'H' || status === 'HADIR') return 'Hadir';
            if (status === 'S' || status === 'SAKIT') return 'Sakit';
            if (status === 'I' || status === 'IZIN') return 'Izin';
            if (status === 'A' || status === 'ALPA') return 'Alpa';
            return '-';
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

        const activeStudentData = {
            name: "{{ $activeStudent ? $activeStudent->name : '' }}",
            class: "{{ $activeStudent ? $activeStudent->class_group : '' }}",
            parentName: "{{ $activeStudent && $activeStudent->parent ? ($activeStudent->parent->father_name ?: $activeStudent->parent->mother_name) : '' }}",
            photo: "{{ $activeStudent && $activeStudent->photo ? asset('storage/' . $activeStudent->photo) : '' }}",
            dob: "{{ $activeStudent && $activeStudent->entry_date ? \Carbon\Carbon::parse($activeStudent->entry_date)->translatedFormat('d F Y') : '' }}",
            gender: "{{ $activeStudent ? ($activeStudent->gender ?? '') : '' }}",
            studentCode: "{{ $activeStudent ? ($activeStudent->student_code ?? '') : '' }}",
            parentPhone: "{{ $activeStudent && $activeStudent->parent ? ($activeStudent->parent->phone ?? '') : '' }}",
            history: [
                @if($activeStudent)
                    @foreach($historyList->sortByDesc('assessment_date') as $progress)
                    {
                        date: "{{ \Carbon\Carbon::parse($progress->assessment_date)->translatedFormat('d M Y') }}",
                        attendance: "{{ $progress->attendance ? $progress->attendance->status : '-' }}",
                        arrivalTime: "{{ $progress->attendance && $progress->attendance->arrival_time ? substr($progress->attendance->arrival_time, 0, 5) : '-' }}",
                        attendanceNotes: "{{ $progress->attendance ? addslashes($progress->attendance->notes ?? '-') : '-' }}",
                        read: "{{ $progress->rating_membaca }}",
                        write: "{{ $progress->rating_menulis }}",
                        count: "{{ $progress->rating_berhitung }}",
                        teacherNotes: "{{ addslashes($progress->general_comments) }}",
                        parentNotes: "{{ addslashes($progress->parent_notes ?? '') }}",
                        teacherName: "{{ $progress->teacher ? $progress->teacher->name : '-' }}",
                        status: "{{ $progress->parent_status }}"
                    },
                    @endforeach
                @endif
            ]
        };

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

        async function printStudentReport() {
            if (!activeStudentData.name) {
                alert('Tidak ada data siswa.');
                return;
            }

            // ── Basic child info ──
            document.getElementById('printChildName').textContent = activeStudentData.name;
            document.getElementById('printChildClass').textContent = `Kelas ${activeStudentData.class}`;
            document.getElementById('printChildParent').textContent = activeStudentData.parentName || '-';
            document.getElementById('printParentName').textContent = activeStudentData.parentName || '-';

            // ── Photo ──
            const photo = activeStudentData.photo || null;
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
            if (activeStudentData.dob && activeStudentData.dob !== '-' && activeStudentData.dob !== '') {
                document.getElementById('printChildDOB').textContent = activeStudentData.dob;
                document.getElementById('printRowDOB').style.display = 'flex';
            } else {
                document.getElementById('printRowDOB').style.display = 'none';
            }

            // ── Gender ──
            if (activeStudentData.gender && activeStudentData.gender !== '-' && activeStudentData.gender !== '') {
                const genderMap = { 'L': 'Laki-laki', 'P': 'Perempuan', 'Laki-laki': 'Laki-laki', 'Perempuan': 'Perempuan' };
                document.getElementById('printChildGender').textContent = genderMap[activeStudentData.gender] || activeStudentData.gender;
                document.getElementById('printRowGender').style.display = 'flex';
            } else {
                document.getElementById('printRowGender').style.display = 'none';
            }

            // ── Student Code ──
            if (activeStudentData.studentCode && activeStudentData.studentCode !== '-' && activeStudentData.studentCode !== '') {
                document.getElementById('printChildCode').textContent = activeStudentData.studentCode;
                document.getElementById('printRowStudentCode').style.display = 'flex';
            } else {
                document.getElementById('printRowStudentCode').style.display = 'none';
            }

            // ── Summary Counts ──
            const history = activeStudentData.history;
            const total    = history.length;
            const approved = history.filter(r => r.status === 'Disetujui').length;
            const waiting  = history.filter(r => ['Belum Validasi','Menunggu','Menunggu Orang Tua'].includes(r.status)).length;
            const rejected = history.filter(r => r.status === 'Ditolak').length;
            document.getElementById('printSumTotal').textContent    = total;
            document.getElementById('printSumApproved').textContent = approved;
            document.getElementById('printSumWaiting').textContent  = waiting;
            document.getElementById('printSumRejected').textContent = rejected;

            // ── Teacher Name ──
            let teacherName = '-';
            if (history.length > 0 && history[0].teacherName) teacherName = history[0].teacherName;
            document.getElementById('printTeacherName').textContent = teacherName;

            // ── History Table ──
            const tbody = document.getElementById('printHistoryTableBody');
            tbody.innerHTML = '';
            history.forEach((r, idx) => {
                const tr = document.createElement('tr');
                const pnotes = r.parentNotes
                    ? r.parentNotes
                    : '<span style="color:#90a4ae;font-style:italic;">-</span>';
                tr.innerHTML = `
                    <td>${idx + 1}</td>
                    <td class="td-left" style="font-weight:600;">${r.date}</td>
                    <td class="td-left">${r.teacherName || '-'}</td>
                    <td>${getPrintAttBadge(r.attendance)}</td>
                    <td>${r.arrivalTime || '-'}</td>
                    <td><span class="${getRatingBadgeClass(r.read)}">${getRatingLabel(r.read)}</span></td>
                    <td><span class="${getRatingBadgeClass(r.write)}">${getRatingLabel(r.write)}</span></td>
                    <td><span class="${getRatingBadgeClass(r.count)}">${getRatingLabel(r.count)}</span></td>
                    <td class="td-left" style="font-style:italic;color:#455a64;">${r.teacherNotes || '<span style="color:#90a4ae;">Belum ada catatan</span>'}</td>
                    <td class="td-left">${pnotes}</td>
                    <td>${getPrintStatusBadge(r.status)}</td>
                `;
                tbody.appendChild(tr);
            });

            // ── Teacher Notes Card ──
            const latestNote = history.length > 0 ? (history[0].teacherNotes || '') : '';
            const notesSection = document.getElementById('printNotesSection');
            if (latestNote && latestNote.trim() !== '' && latestNote !== '-') {
                const allNotes = [...new Set(history.map(r => r.teacherNotes).filter(n => n && n.trim() !== '' && n !== '-'))];
                document.getElementById('printTeacherNotesText').innerHTML = allNotes.join('<br>');
                notesSection.style.display = 'block';
            } else {
                notesSection.style.display = 'none';
            }

            // ── Contact info ──
            const contactEl = document.getElementById('printHeaderContact');
            if (contactEl) {
                let html = '';
                if (activeStudentData.parentPhone && activeStudentData.parentPhone !== '-' && activeStudentData.parentPhone !== '') {
                    html += `<div class="print-contact-item"><i class="fa-solid fa-phone"></i><span>${activeStudentData.parentPhone}</span></div>`;
                }
                contactEl.innerHTML = html;
            }

            let latestDate = '-';
            if (activeStudentData.history.length > 0) {
                latestDate = activeStudentData.history[0].date;
            }
            document.getElementById('printPrintDate').textContent = formatIndonesianDate(latestDate);

            try {
                const response = await fetch('{{ route('print.generate') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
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
        }
    </script>

    <!-- Print Container (Only visible during print) -->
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
                        <img id="printChildPhoto" class="print-child-photo" src="" alt="Foto Anak" style="display:none;">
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
                            <span class="print-info-icon"><i class="fa-solid fa-calendar"></i></span>
                            <span class="print-info-label">Tanggal Lahir</span>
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

