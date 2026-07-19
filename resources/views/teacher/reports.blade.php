<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Perkembangan - Sistem Monitoring Calistung</title>
    @include('partials.pwa-head')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="{{ asset('assets/css/dashboard.css') . '?v=' . time() }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            corePlugins: {
                preflight: false,
            }
        }
    </script>

    <style>
        /* Specific page styling for Laporan Perkembangan */
        .filter-section-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px 25px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.02);
            margin-bottom: 25px;
        }

        .summary-circle-container {
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 20px 0;
        }

        .summary-circle-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .summary-circle {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 12px;
            background: #ffffff;
            transition: all 0.3s ease;
        }

        .summary-circle.green {
            border: 3.5px solid #10b981;
            color: #10b981;
            box-shadow: 0 6px 15px rgba(16, 185, 129, 0.08);
        }

        .summary-circle.orange {
            border: 3.5px solid #f97316;
            color: #f97316;
            box-shadow: 0 6px 15px rgba(249, 115, 22, 0.08);
        }

        .summary-circle.blue {
            border: 3.5px solid #3b82f6;
            color: #3b82f6;
            box-shadow: 0 6px 15px rgba(59, 130, 246, 0.08);
        }

        .summary-circle.purple {
            border: 3.5px solid #8b5cf6;
            color: #8b5cf6;
            box-shadow: 0 6px 15px rgba(139, 92, 246, 0.08);
        }

        .summary-circle-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .bullet-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }
        .bullet-dot.green { background: #10b981; }
        .bullet-dot.orange { background: #f97316; }
        .bullet-dot.blue { background: #3b82f6; }
        .bullet-dot.purple { background: #8b5cf6; }

        /* Detail evaluation list styling */
        .evaluation-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .evaluation-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .evaluation-item:last-child {
            border-bottom: none;
        }

        .evaluation-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .evaluation-icon-box.read { background: rgba(59, 130, 246, 0.08); color: #3b82f6; }
        .evaluation-icon-box.write { background: rgba(16, 185, 129, 0.08); color: #10b981; }
        .evaluation-icon-box.count { background: rgba(249, 115, 22, 0.08); color: #f97316; }
        .evaluation-icon-box.note { background: rgba(139, 92, 246, 0.08); color: #8b5cf6; }

        .evaluation-content-text {
            flex-grow: 1;
        }

        .evaluation-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4px;
        }

        .evaluation-title {
            font-size: 0.92rem;
            font-weight: 700;
            color: #1e293b;
        }

        .evaluation-badge {
            font-size: 0.72rem;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 6px;
        }
        .evaluation-badge.b { background: #dcfce7; color: #15803d; }
        .evaluation-badge.mb { background: #ffedd5; color: #c2410c; }
        .evaluation-badge.bb { background: #fee2e2; color: #ef4444; }
        .evaluation-badge.bsb { background: #f3e8ff; color: #6b21a8; }

        .evaluation-desc {
            font-size: 0.8rem;
            color: #64748b;
            line-height: 1.45;
            margin: 0;
        }

        /* Foto kegiatan gallery grid */
        .photo-gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 15px;
        }

        .gallery-photo-item {
            border-radius: 12px;
            overflow: hidden;
            height: 90px;
            border: 1px solid #e2e8f0;
            position: relative;
        }

        .gallery-photo-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .gallery-photo-item:hover img {
            transform: scale(1.08);
        }

        /* Float Action Print button */
        .print-btn-container {
            display: flex;
            justify-content: flex-end;
            margin-top: 15px;
        }

        .btn-print-pdf {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            font-weight: 700;
            border-radius: 12px;
            font-size: 0.88rem;
            box-shadow: 0 4px 12px rgba(29, 78, 216, 0.2);
            transition: all 0.2s ease;
        }

        .btn-print-pdf:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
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

        /* PRINT MEDIA CSS RULES */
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
                <h1 class="page-title" style="font-size: 2rem; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.5px;">Laporan Perkembangan (Guru)</h1>
                <p class="welcome-subtitle" style="color: #475569; margin: 4px 0 0 0; font-size: 1rem; font-weight: 500;">Laporan > Laporan Perkembangan</p>
            </div>
        </header>

        <section class="row g-4 mb-4">
            
            <div class="col-lg-12">
                <div class="section-card">
                    <h3 class="section-card-title mb-4">Laporan Perkembangan</h3>
                    
                    <div class="table-custom-container" style="max-height: 250px; overflow-y: auto;">
                        <table class="w-full text-left border-collapse text-xs" id="reportHistoryTable">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-slate-900/50 text-gray-500 dark:text-slate-400 border-b border-gray-100 dark:border-slate-700">
                                    <th class="p-4 font-semibold text-center" style="width: 50px;">No</th>
                                    <th class="p-4 font-semibold">Nama Anak</th>
                                    <th class="p-4 font-semibold text-center">Kelas</th>
                                    <th class="p-4 font-semibold">Guru</th>
                                    <th class="p-4 font-semibold text-center">Absensi</th>
                                    <th class="p-4 font-semibold text-center">Jam Masuk</th>
                                    <th class="p-4 font-semibold text-center">Membaca</th>
                                    <th class="p-4 font-semibold text-center">Menulis</th>
                                    <th class="p-4 font-semibold text-center">Berhitung</th>
                                    <th class="p-4 font-semibold">Status Validasi</th>
                                    <th class="p-4 font-semibold">Tanggal Laporan</th>
                                    <th class="p-4 font-semibold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="reportHistoryTableBody" class="text-gray-700 dark:text-slate-200 divide-y divide-gray-50 dark:divide-slate-700">
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </section>

        <div class="print-btn-container">
            <button class="btn-print-pdf" id="btnPrintReport">
                <i class="bi bi-printer me-2"></i> Cetak / Unduh PDF
            </button>
        </div>

        <div id="detailModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-all duration-300">
            <div class="bg-white dark:bg-slate-800 dark:border-slate-700 rounded-[2rem] p-6 w-full max-w-4xl shadow-2xl border border-gray-100 dark:border-slate-700 transform transition-all mx-4 text-start">
                <div class="flex justify-between items-center mb-6 border-b pb-4 border-gray-100 dark:border-slate-700">
                    <div>
                        <h3 class="font-extrabold text-lg text-gray-800 dark:text-slate-100 flex items-center gap-2 m-0">
                            <i class="fa-solid fa-file-invoice text-emerald-600"></i> Detail Laporan Perkembangan Anak
                        </h3>
                    </div>
                    <button id="btnCloseDetailModal" class="text-gray-400 hover:text-red-500 transition-colors p-1.5 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-full border-0 bg-transparent"><i class="fa-solid fa-xmark text-xl"></i></button>
                </div>

                <div class="space-y-6 max-h-[70vh] overflow-y-auto pr-2">
                    <div class="bg-emerald-50/30 dark:bg-slate-900/50 p-5 rounded-[1.5rem] border border-emerald-100/20 dark:border-slate-700/50 flex flex-wrap md:flex-nowrap justify-between gap-4 text-xs">
                        <div class="flex items-center gap-4">
                            <!-- Foto profil anak — diisi oleh JS dari data siswa (sinkronisasi otomatis) -->
                            <img
                                id="modalChildPhoto"
                                src="{{ asset('assets/images/default-avatar.svg') }}"
                                alt="Foto Anak"
                                class="w-24 h-24 rounded-full object-cover border-4 border-emerald-100 dark:border-emerald-900 bg-emerald-50 dark:bg-emerald-950/50 flex-shrink-0 shadow-md"
                                onerror="this.src='{{ asset('assets/images/default-avatar.svg') }}'"
                                style="min-width:96px;min-height:96px;"
                            >
                            <div>
                                <span class="text-gray-400 block mb-0.5">Nama Anak</span>
                                <span id="modalChildName" class="font-extrabold text-base text-gray-800 dark:text-slate-100"></span>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-6 flex-1 justify-end text-right">
                            <div>
                                <span class="text-gray-400 block mb-1 font-medium">Kelas</span>
                                <span id="modalChildClass" class="font-bold text-emerald-700 dark:text-emerald-400 text-sm"></span>
                            </div>
                            <div>
                                <span class="text-gray-400 block mb-1 font-medium">Orang Tua / Wali</span>
                                <span id="modalChildParent" class="font-semibold text-gray-700 dark:text-slate-300"></span>
                            </div>
                            <div>
                                <span class="text-gray-400 block mb-1 font-medium">Total Laporan</span>
                                <span id="modalChildTotalReports" class="font-bold text-gray-800 dark:text-slate-200"></span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="font-bold text-xs text-gray-700 dark:text-slate-300 uppercase tracking-wider mb-3"><i class="fa-solid fa-clock-rotate-left text-emerald-600 mr-1.5"></i>Riwayat Seluruh Laporan</h4>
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
                                    </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="detailModalButtonsContainer" class="flex gap-3 pt-5 border-t border-gray-100 dark:border-slate-700 mt-6">
                    <button id="btnCloseDetailModal2" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-slate-700 dark:hover:bg-slate-600 dark:text-slate-200 text-xs font-bold rounded-xl transition text-center border-0">Tutup</button>
                    <button id="btnPrintDetailReport" class="flex-1 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 shadow-md shadow-emerald-900/20 hover:from-emerald-600 hover:to-emerald-700 text-white text-xs font-bold rounded-xl transition flex items-center justify-center gap-2 border-0">
                        <i class="fa-solid fa-print"></i> Cetak Laporan
                    </button>
                </div>
            </div>
        </div>

    </main>

</div>

<!-- ============================================================
     PRINT AREA — Professional A4 Report
     Seluruh data diisi oleh JavaScript (preparePrintArea)
============================================================ -->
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

</div>{{-- /#printArea --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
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

    // ─── Main prepare function ───────────────────────────────────────
    function preparePrintArea(studentId) {
        const baseData = reportsRepository[studentId];
        if (!baseData) return false;

        // ── Basic child info ──
        document.getElementById('printChildName').textContent = baseData.name;
        document.getElementById('printChildClass').textContent = `Kelas ${baseData.class}`;
        document.getElementById('printChildParent').textContent = baseData.parentName || '-';
        document.getElementById('printParentName').textContent = baseData.parentName || '-';

        // ── Photo ──
        const photo = baseData.photo || null;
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
        if (baseData.dob && baseData.dob !== '-' && baseData.dob !== '') {
            document.getElementById('printChildDOB').textContent = baseData.dob;
            document.getElementById('printRowDOB').style.display = 'flex';
        } else {
            document.getElementById('printRowDOB').style.display = 'none';
        }

        // ── Gender ──
        if (baseData.gender && baseData.gender !== '-' && baseData.gender !== '') {
            const genderMap = { 'L': 'Laki-laki', 'P': 'Perempuan', 'Laki-laki': 'Laki-laki', 'Perempuan': 'Perempuan' };
            document.getElementById('printChildGender').textContent = genderMap[baseData.gender] || baseData.gender;
            document.getElementById('printRowGender').style.display = 'flex';
        } else {
            document.getElementById('printRowGender').style.display = 'none';
        }

        // ── Student Code ──
        if (baseData.studentCode && baseData.studentCode !== '-' && baseData.studentCode !== '') {
            document.getElementById('printChildCode').textContent = baseData.studentCode;
            document.getElementById('printRowStudentCode').style.display = 'flex';
        } else {
            document.getElementById('printRowStudentCode').style.display = 'none';
        }

        // ── Summary Counts ──
        const history = baseData.history;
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
            // collect all unique notes
            const allNotes = [...new Set(history.map(r => r.teacherNotes).filter(n => n && n.trim() !== '' && n !== '-'))];
            document.getElementById('printTeacherNotesText').innerHTML = allNotes.join('<br>');
            notesSection.style.display = 'block';
        } else {
            notesSection.style.display = 'none';
        }

        // ── Contact info (phone from parentPhone if available) ──
        const contactEl = document.getElementById('printHeaderContact');
        if (contactEl) {
            let html = '';
            if (baseData.parentPhone && baseData.parentPhone !== '-' && baseData.parentPhone !== '') {
                html += `<div class="print-contact-item"><i class="fa-solid fa-phone"></i><span>${baseData.parentPhone}</span></div>`;
            }
            contactEl.innerHTML = html;
        }

        return true;
    }

    // 1. Sidebar Collapse
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });
    }

    // 1.5. Student Attendance Repository (Dynamic Lookup)
    const attendanceRepository = {
        @foreach($myStudents as $student)
        "{{ $student->id }}": {
            @foreach($student->attendances as $att)
            "{{ \Carbon\Carbon::parse($att->attendance_date)->translatedFormat('d M Y') }}": {
                status: "{{ $att->status }}",
                arrivalTime: "{{ $att->arrival_time ? substr($att->arrival_time, 0, 5) : '-' }}"
            },
            @endforeach
        },
        @endforeach
    };

    // 2. Student Report Repository (Dynamic)
    const reportsRepository = {
        @foreach($myStudents as $student)
        "{{ $student->id }}": {
            name: "{{ $student->name }}",
            class: "{{ $student->class_group }}",
            studentStatus: "{{ $student->status }}",
            parentName: "{{ $student->parent ? ($student->parent->father_name ?: $student->parent->mother_name) : '-' }}",
            lastUpdate: "{{ $student->progress->isNotEmpty() ? \Carbon\Carbon::parse($student->progress->max('assessment_date'))->translatedFormat('d M Y') : '-' }}",
            summary: {
                membaca: "{{ $student->progress->isNotEmpty() ? $student->progress->sortByDesc('assessment_date')->first()->rating_membaca : 'MB' }}",
                menulis: "{{ $student->progress->isNotEmpty() ? $student->progress->sortByDesc('assessment_date')->first()->rating_menulis : 'MB' }}",
                berhitung: "{{ $student->progress->isNotEmpty() ? $student->progress->sortByDesc('assessment_date')->first()->rating_berhitung : 'MB' }}"
            },
            history: [
                @foreach($student->progress->sortByDesc('assessment_date') as $p)
                @php
                    $attendance = $student->attendances->firstWhere('attendance_date', $p->assessment_date);
                @endphp
                {
                    date: "{{ \Carbon\Carbon::parse($p->assessment_date)->translatedFormat('d M Y') }}",
                    read: "{{ $p->rating_membaca }}",
                    write: "{{ $p->rating_menulis }}",
                    count: "{{ $p->rating_berhitung }}",
                    note: "{{ $p->materi_pembahasan }}",
                    status: "{{ $p->parent_status }}",
                    parentNotes: "{{ addslashes($p->parent_notes ?? '') }}",
                    teacherNotes: "{{ addslashes($p->general_comments ?? '') }}",
                    teacherName: "{{ $p->teacher ? $p->teacher->name : '-' }}",
                    attendance: "{{ $attendance?->status ?? 'H' }}",
                    arrivalTime: "{{ $attendance && $attendance->arrival_time ? substr($attendance->arrival_time, 0, 5) : '-' }}",
                    attendanceNotes: "{{ $attendance ? addslashes($attendance->notes ?? '-') : '-' }}"
                },
                @endforeach
            ],
            chartData: {
                membaca: [
                    @foreach($student->progress->sortBy('assessment_date')->take(5) as $p)
                        {{ $p->score_membaca / 20 }},
                    @endforeach
                ],
                menulis: [
                    @foreach($student->progress->sortBy('assessment_date')->take(5) as $p)
                        {{ $p->score_menulis / 20 }},
                    @endforeach
                ],
                berhitung: [
                    @foreach($student->progress->sortBy('assessment_date')->take(5) as $p)
                        {{ $p->score_berhitung / 20 }},
                    @endforeach
                ]
            },
            details: {
                membaca: {
                    val: "{{ $student->progress->isNotEmpty() ? $student->progress->sortByDesc('assessment_date')->first()->rating_membaca : 'MB' }}",
                    desc: "{{ $student->progress->isNotEmpty() ? $student->progress->sortByDesc('assessment_date')->first()->comment_membaca : 'Mulai berkembang.' }}"
                },
                menulis: {
                    val: "{{ $student->progress->isNotEmpty() ? $student->progress->sortByDesc('assessment_date')->first()->rating_menulis : 'MB' }}",
                    desc: "{{ $student->progress->isNotEmpty() ? $student->progress->sortByDesc('assessment_date')->first()->comment_menulis : 'Mulai berkembang.' }}"
                },
                berhitung: {
                    val: "{{ $student->progress->isNotEmpty() ? $student->progress->sortByDesc('assessment_date')->first()->rating_berhitung : 'MB' }}",
                    desc: "{{ $student->progress->isNotEmpty() ? $student->progress->sortByDesc('assessment_date')->first()->comment_berhitung : 'Mulai berkembang.' }}"
                },
                general: "{{ $student->progress->isNotEmpty() ? $student->progress->sortByDesc('assessment_date')->first()->general_comments : 'Tetap semangat belajar.' }}"
            },
            photo: "{{ $student->photo_url }}",
            dob: "{{ $student->entry_date ? \Carbon\Carbon::parse($student->entry_date)->translatedFormat('d F Y') : '' }}",
            gender: "{{ $student->gender ?? '' }}",
            studentCode: "{{ $student->student_code ?? '' }}",
            parentPhone: "{{ $student->parent ? ($student->parent->phone ?? '') : '' }}"
        },
        @endforeach
    };

    const reportHistoryTableBody = document.getElementById('reportHistoryTableBody');
    const btnPrintReport = document.getElementById('btnPrintReport');

    // Standalone score color helper
    function getScoreColorClass(score) {
        if (score === 'BSB') return 'text-indigo-600 dark:text-indigo-400';
        if (score === 'B' || score === 'BSH') return 'text-emerald-600 dark:text-emerald-400';
        if (score === 'MB') return 'text-amber-500 dark:text-amber-400';
        return 'text-red-600 dark:text-red-400';
    }

    // Standalone status badge class helper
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

   // Modal detail report functions
window.openDetailReport = function(index, studentId) {
    const baseData = reportsRepository[studentId];
    if (!baseData) return;

    currentActiveStudentId = studentId;

    document.getElementById('modalChildName').textContent = baseData.name;
    document.getElementById('modalChildClass').textContent = `Kelas ${baseData.class}`;
    document.getElementById('modalChildParent').textContent = baseData.parentName || '-';
    document.getElementById('modalChildTotalReports').textContent = `${baseData.history.length} Laporan`;

    const photoEl = document.getElementById('modalChildPhoto');
    if (photoEl) {
        photoEl.src = baseData.photo || '{{ asset('assets/images/default-avatar.svg') }}';
    }

    const tbody = document.getElementById('modalHistoryTableBody');
    tbody.innerHTML = '';

    baseData.history.forEach((r, idx) => {
        const tr = document.createElement('tr');
        tr.className = "hover:bg-gray-50/50 dark:hover:bg-slate-700/30 transition";
        const displayStatus = getStatusText(r.status);

        tr.innerHTML = `
            <td class="p-3 text-center text-gray-500 dark:text-slate-400">${idx + 1}</td>
            <td class="p-3 font-semibold text-gray-800 dark:text-slate-200">${r.date}</td>
            <td class="p-3 text-gray-600 dark:text-slate-300 font-medium">${r.teacherName || '-'}</td>
            
            <td class="p-3 text-center">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold border ${getAttendanceBadgeClass(r.attendance)}">
                    ${getAttendanceText(r.attendance)}
                </span>
            </td>
            
            <td class="p-3 text-center text-gray-700 dark:text-slate-300 font-medium">${r.arrivalTime || '-'}</td>

            <td class="p-3 text-center font-bold ${getScoreColorClass(r.read)}">${r.read}</td>
            <td class="p-3 text-center font-bold ${getScoreColorClass(r.write)}">${r.write}</td>
            <td class="p-3 text-center font-bold ${getScoreColorClass(r.count)}">${r.count}</td>
            <td class="p-3 text-gray-600 dark:text-slate-300 whitespace-normal leading-relaxed italic max-w-[200px] break-words">"${r.teacherNotes || '-'}"</td>
            <td class="p-3 text-gray-600 dark:text-slate-300 whitespace-normal leading-relaxed max-w-[200px] break-words">${r.parentNotes || '<span class="text-gray-400 italic">Belum ada catatan</span>'}</td>
            <td class="p-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold border ${getStatusBadgeClass(r.status)}">${displayStatus}</span></td>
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

    // getAttendanceBadgeClass is now unified above

    // 3. Render Student Report Data
    function renderAllReportsTable() {
        reportHistoryTableBody.innerHTML = "";
        
        let index = 1;
        Object.keys(reportsRepository).forEach(studentId => {
            const studentData = reportsRepository[studentId];
            if (!studentData || studentData.history.length === 0) return;

            const latest = studentData.history[0];
            const att = latest.attendance || "H";
            const displayStatus = getStatusText(latest.status);

            const tr = document.createElement('tr');
            const isInactive = studentData.studentStatus === 'Tidak Aktif' || studentData.studentStatus === 'Nonaktif';
            
            if (isInactive) {
                tr.className = "table-secondary opacity-60 text-gray-500 bg-gray-100/50";
            } else {
                tr.className = "hover:bg-gray-50 dark:hover:bg-slate-700/50 transition cursor-pointer";
                tr.onclick = (e) => {
                    if (e.target.closest('button')) return;
                    openDetailReport(0, studentId);
                };
            }

            const studentNameDisplay = isInactive 
                ? `${studentData.name} <span class="badge bg-danger ms-1" style="font-size: 9px; padding: 2px 6px;">Nonaktif</span>` 
                : studentData.name;

            const btnClass = isInactive 
                ? 'text-xs border border-gray-200 bg-gray-100 text-gray-400 font-semibold px-3 py-1.5 rounded-lg shadow-sm cursor-not-allowed mx-auto flex items-center justify-center gap-1.5' 
                : 'text-xs border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-600 font-semibold px-3 py-1.5 rounded-lg shadow-sm transition flex items-center justify-center gap-1.5 mx-auto';
            const btnDisabled = isInactive ? 'disabled' : '';

            tr.innerHTML = `
                <td class="p-4 text-center text-gray-500 dark:text-slate-400">${index++}</td>
                <td class="p-4">
                    <div class="flex items-center gap-3">
                        <img
                            src="${studentData.photo || '{{ asset('assets/images/default-avatar.svg') }}'}"
                            alt="${studentData.name}"
                            class="w-[50px] h-[50px] rounded-full object-cover border-2 border-emerald-100 dark:border-emerald-900 flex-shrink-0 bg-emerald-50"
                            onerror="this.src='{{ asset('assets/images/default-avatar.svg') }}'"
                            style="min-width:50px;min-height:50px;"
                        >
                        <div>
                            <p class="font-bold text-gray-800 dark:text-slate-100 leading-tight">${studentNameDisplay}</p>
                            <p class="text-[10px] text-gray-400 dark:text-slate-400 mt-0.5">${studentData.class}</p>
                        </div>
                    </div>
                </td>
                <td class="p-4 font-semibold text-gray-700 dark:text-slate-300 text-center">${studentData.class}</td>
                <td class="p-4 text-gray-600 dark:text-slate-300">${latest.teacherName || '-'}</td>
                <td class="p-4 text-center">
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold border ${getAttendanceBadgeClass(att)}">
                        ${getAttendanceText(att)}
                    </span>
                </td>
                <td class="p-4 text-center text-gray-700 dark:text-slate-300 font-medium">${latest.arrivalTime || '-'}</td>
                <td class="p-4 text-center ${getScoreColorClass(latest.read)}">${latest.read}</td>
                <td class="p-4 text-center ${getScoreColorClass(latest.write)}">${latest.write}</td>
                <td class="p-4 text-center ${getScoreColorClass(latest.count)}">${latest.count}</td>
                <td class="p-4"><span class="px-2.5 py-1 rounded-md text-[10px] font-bold border ${getStatusBadgeClass(latest.status)}">${displayStatus}</span></td>
                <td class="p-4 text-gray-600 dark:text-slate-300">${latest.date}</td>
                <td class="p-4 text-center">
                    <button type="button" onclick="${isInactive ? 'return false;' : `openDetailReport(0, '${studentId}')`}" ${btnDisabled} class="${btnClass}">
                        <i class="fa-solid fa-eye"></i> Detail
                    </button>
                </td>
            `;
            reportHistoryTableBody.appendChild(tr);
        });

        if (index === 1) {
            reportHistoryTableBody.innerHTML = `<tr><td colspan="12" class="p-8 text-center text-gray-500 dark:text-slate-400 bg-gray-50 dark:bg-slate-900/50 italic rounded-b-xl">Tidak ada data laporan perkembangan murid.</td></tr>`;
        }
    }

    async function printReportWithMeta(studentId) {
        if (!studentId) {
            alert('Tidak ada data laporan untuk dicetak.');
            return;
        }
        if (preparePrintArea(studentId)) {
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
    }

    // 5. Button and Filter Event Listeners
    btnPrintReport.addEventListener('click', async () => {
        let studentId = currentActiveStudentId;
        if (!studentId) {
            const studentIds = Object.keys(reportsRepository);
            if (studentIds.length > 0) {
                studentId = studentIds[0];
            }
        }
        if (studentId) {
            await printReportWithMeta(studentId);
        } else {
            alert('Tidak ada data laporan untuk dicetak.');
        }
    });

    // 6. Page Initialization
    window.addEventListener('DOMContentLoaded', () => {


        // Render reports table for all students
        renderAllReportsTable();

        // Sync Teacher Profile from LocalStorage
        const savedProfile = JSON.parse(localStorage.getItem('calistung_teacher_profile'));
        if (savedProfile) {
            if (savedProfile.name) {
                const greetingEl = document.querySelector('.sidebar-teacher-card h6');
                if (greetingEl) greetingEl.textContent = `Hai, ${savedProfile.name} 👋`;
                
                const profileNameEl = document.querySelector('.user-profile-dropdown .profile-name');
                if (profileNameEl) profileNameEl.textContent = savedProfile.name;
            }
        }

        // Close modal handlers
        document.getElementById('btnCloseDetailModal').addEventListener('click', closeDetailModal);
        document.getElementById('btnCloseDetailModal2').addEventListener('click', closeDetailModal);

        // Print modal handler
        const btnPrintDetailReport = document.getElementById('btnPrintDetailReport');
        if (btnPrintDetailReport) {
            btnPrintDetailReport.addEventListener('click', async () => {
                if (currentActiveStudentId) {
                    await printReportWithMeta(currentActiveStudentId);
                } else {
                    alert('Data laporan belum siap untuk dicetak.');
                }
            });
        }
    });
</script>

    <script>
        // Dark Mode - synced with calistung_theme key
        document.addEventListener('DOMContentLoaded', () => {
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