<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Siswa - Sistem Monitoring Calistung</title>
    @include('partials.pwa-head')

    <!-- Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/dashboard.css') . '?v=' . time() }}" rel="stylesheet">

    <style>
        /* Custom styling for attendance page */
        .class-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 15px;
        }

        .class-tab-btn {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .class-tab-btn:hover {
            background: #f8fafc;
            color: #334155;
            border-color: #cbd5e1;
        }

        .class-tab-btn.active {
            background: #6c4ef6;
            color: #ffffff;
            border-color: #6c4ef6;
            box-shadow: 0 4px 10px rgba(108, 78, 246, 0.25);
        }

        /* Stats Row */
        .attendance-stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card-custom {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
            display: flex;
            align-items: center;
            position: relative;
            gap: 15px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.01);
        }

        .stat-card-percent {
            position: absolute;
            bottom: 16px;
            right: 16px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #64748b;
        }

        .stat-card-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            font-weight: 800;
        }

        .stat-card-icon.h { background: rgba(16, 185, 129, 0.08); color: #10b981; }
        .stat-card-icon.i { background: rgba(245, 158, 11, 0.08); color: #f59e0b; }
        .stat-card-icon.s { background: rgba(59, 130, 246, 0.08); color: #3b82f6; }
        .stat-card-icon.a { background: rgba(239, 68, 68, 0.08); color: #ef4444; }

        .stat-card-val {
            font-size: 1.4rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
        }

        .stat-card-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
        }

        /* Attendance Options in Table */
        .status-cell {
            text-align: center;
            vertical-align: middle;
            cursor: pointer;
            transition: background 0.2s;
            border-left: 1px solid #e2e8f0;
            width: 70px;
        }
        .status-cell:hover {
            background-color: #f8fafc;
        }
        .status-cell.status-end {
            border-right: 1px solid #e2e8f0;
        }
        .status-icon {
            font-size: 1.3rem;
            display: none;
        }
        .status-cell.selected-h .status-icon.icon-h { display: inline-block; color: #10b981; }
        .status-cell.selected-i .status-icon.icon-i { display: inline-block; color: #f59e0b; }
        .status-cell.selected-s .status-icon.icon-s { display: inline-block; color: #3b82f6; }
        .status-cell.selected-a .status-icon.icon-a { display: inline-block; color: #ef4444; }

        /* Dark mode compatibility */
        body.dark-theme .status-cell {
            border-color: #334155;
        }
        body.dark-theme .status-cell:hover {
            background-color: #1e293b;
        }

        /* Custom colored radio buttons */
        .attendance-radio {
            width: 1.6em;
            height: 1.6em;
            cursor: pointer;
            margin: 0;
            transition: all 0.2s;
            border-width: 2px;
        }
        .attendance-radio.radio-h:checked {
            background-color: #10b981;
            border-color: #10b981;
            box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.25);
        }
        .attendance-radio.radio-i:checked {
            background-color: #f59e0b;
            border-color: #f59e0b;
            box-shadow: 0 0 0 0.25rem rgba(245, 158, 11, 0.25);
        }
        .attendance-radio.radio-s:checked {
            background-color: #3b82f6;
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
        }
        .attendance-radio.radio-a:checked {
            background-color: #ef4444;
            border-color: #ef4444;
            box-shadow: 0 0 0 0.25rem rgba(239, 68, 68, 0.25);
        }

        .btn-save-attendance {
            background: linear-gradient(135deg, #6c4ef6 0%, #4f46e5 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            height: 42px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 12px rgba(108, 78, 246, 0.2);
        }

        .btn-save-attendance:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(108, 78, 246, 0.3);
        }

        .btn-cancel {
            background: #ffffff;
            color: #475569;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-weight: 700;
            height: 42px;
            padding: 0 20px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-cancel:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        body.dark-theme .btn-cancel {
            background: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
        }
        
        body.dark-theme .btn-cancel:hover {
            background: #334155;
        }

        .note-input-container input {
            width: 100%;
            height: 38px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0 12px;
            font-size: 0.8rem;
            transition: all 0.2s ease;
        }

        .note-input-container input:focus {
            outline: none;
            border-color: #6c4ef6;
        }

        @media (max-width: 767px) {
            .attendance-stats-row {
                grid-template-columns: repeat(2, 1fr);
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
    
    <!-- SIDEBAR -->
    @include('teacher.partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="main-content">
        
        <!-- Header -->
        <header class="mb-4">
            @include('teacher.partials.header')

            <!-- Page Title -->
            <div class="text-start">
                <h1 class="page-title" style="font-size: 2rem; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.5px;">Absensi Siswa</h1>
                <p class="welcome-subtitle" style="color: #475569; margin: 4px 0 0 0; font-size: 1rem; font-weight: 500;">Dashboard > Absensi Kelas</p>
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

        <!-- Main Section Container -->
        <section class="row g-4">
            
            <div class="col-lg-12">
                <div class="section-card">
                    


                    <!-- Attendance Real-Time Stats Row -->
                    <div class="attendance-stats-row">
                        <div class="stat-card-custom">
                            <div class="stat-card-icon h"><i class="bi bi-people-fill"></i></div>
                            <div>
                                <div class="stat-card-val" id="statHadir">0</div>
                                <div class="stat-card-label">Hadir</div>
                            </div>
                            <div class="stat-card-percent" id="pctHadir">0%</div>
                        </div>
                        <div class="stat-card-custom">
                            <div class="stat-card-icon i"><i class="bi bi-person-fill-exclamation"></i></div>
                            <div>
                                <div class="stat-card-val" id="statIzin">0</div>
                                <div class="stat-card-label">Izin</div>
                            </div>
                            <div class="stat-card-percent" id="pctIzin">0%</div>
                        </div>
                        <div class="stat-card-custom">
                            <div class="stat-card-icon s"><i class="bi bi-person-fill-add"></i></div>
                            <div>
                                <div class="stat-card-val" id="statSakit">0</div>
                                <div class="stat-card-label">Sakit</div>
                            </div>
                            <div class="stat-card-percent" id="pctSakit">0%</div>
                        </div>
                        <div class="stat-card-custom">
                            <div class="stat-card-icon a"><i class="bi bi-person-fill-x"></i></div>
                            <div>
                                <div class="stat-card-val" id="statAlpa">0</div>
                                <div class="stat-card-label">Alpha</div>
                            </div>
                            <div class="stat-card-percent" id="pctAlpa">0%</div>
                        </div>
                    </div>

                    <!-- Filter Controls & Date picker -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="section-card-title text-primary"><i class="bi bi-check2-square me-2"></i>Daftar Kehadiran Siswa</h4>
                        
                        <div class="d-flex gap-2 align-items-center">
                            <label class="fw-bold text-secondary mb-0" style="font-size: 0.85rem;">Tanggal:</label>
                            <input type="date" class="form-control" id="attendanceDatePicker" style="height: 40px; width: 170px; border-radius: 10px; border: 1px solid #e2e8f0;">
                        </div>
                    </div>

                    <!-- Students Attendance Table -->
                    <div class="table-custom-container">
                        <table class="table-custom" id="attendanceTable">
                            <thead>
                                <tr>
                                    <th rowspan="2" style="width: 50px; text-align: center; vertical-align: middle;">NO</th>
                                    <th rowspan="2" style="width: 70px; text-align: center; vertical-align: middle;">FOTO</th>
                                    <th rowspan="2" style="vertical-align: middle; font-size: 0.8rem;">NAMA SISWA</th>
                                    <th colspan="4" style="text-align: center; border-bottom: 1px solid #e2e8f0; font-size: 0.8rem;">STATUS KEHADIRAN</th>
                                    <th rowspan="2" style="text-align: center; vertical-align: middle; font-size: 0.8rem; width: 120px;">JAM MASUK</th>
                                    <th rowspan="2" style="text-align: center; vertical-align: middle; font-size: 0.8rem;">KETERANGAN</th>
                                </tr>
                                <tr>
                                    <th style="text-align: center; color: #10b981; width: 70px; font-size: 0.75rem; border-left: 1px solid #e2e8f0;"><i class="bi bi-check-lg"></i> HADIR</th>
                                    <th style="text-align: center; color: #f59e0b; width: 70px; font-size: 0.75rem;"><i class="bi bi-person-fill-exclamation"></i> IZIN</th>
                                    <th style="text-align: center; color: #3b82f6; width: 70px; font-size: 0.75rem;"><i class="bi bi-plus-circle-fill"></i> SAKIT</th>
                                    <th style="text-align: center; color: #ef4444; width: 70px; font-size: 0.75rem; border-right: 1px solid #e2e8f0;"><i class="bi bi-person-fill-x"></i> ALPHA</th>
                                </tr>
                            </thead>
                            <tbody id="attendanceTableBody">
                                <!-- Filled by JS based on selected class -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Save action buttons -->
                    <div class="d-flex justify-content-between align-items-center mt-4 border-top pt-3">
                        <span class="text-muted" style="font-size: 0.8rem;" id="totalClassSummary">Siswa terdaftar: 0 anak</span>
                        <div class="d-flex gap-2">
                            <a href="{{ route('teacher.dashboard') }}" class="btn-form-custom btn-cancel d-flex align-items-center justify-content-center text-decoration-none">Kembali</a>
                            <button type="button" class="btn-save-attendance" id="btnSaveClassAttendance" style="width: auto; padding: 0 30px;">Simpan Absensi</button>
                        </div>
                    </div>

                </div>
            </div>

        </section>

    </main>

</div>

<!-- Bootstrap 5 Bundle JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Attendance Page Logic -->
<script>
    // 1. Sidebar Collapse
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });
    }

    // 2. Student Data Repository mapped by class
    const studentRepository = [
        // Pra-TK
        @foreach($praTkStudents as $s)
        { 
            id: {{ $s->id }}, 
            name: "{{ $s->name }}", 
            gender: "{{ $s->gender }}", 
            genderClass: "{{ $s->gender == 'Laki-laki' ? 'laki-laki' : 'perempuan' }}", 
            class: "pra-tk", 
            avatarBg: "{{ $s->gender == 'Laki-laki' ? '#e0f2fe' : '#fee2e2' }}", 
            avatarFill: "{{ $s->gender == 'Laki-laki' ? '#0284c7' : '#f43f5e' }}", 
            photo: "{{ $s->photo_url }}",
            studentStatus: "{{ $s->status }}",
            status: "H", 
            note: "" 
        },
        @endforeach
        // TK
        @foreach($tkStudents as $s)
        { 
            id: {{ $s->id }}, 
            name: "{{ $s->name }}", 
            gender: "{{ $s->gender }}", 
            genderClass: "{{ $s->gender == 'Laki-laki' ? 'laki-laki' : 'perempuan' }}", 
            class: "tk", 
            avatarBg: "{{ $s->gender == 'Laki-laki' ? '#e0f2fe' : '#fee2e2' }}", 
            avatarFill: "{{ $s->gender == 'Laki-laki' ? '#0284c7' : '#f43f5e' }}", 
            photo: "{{ $s->photo_url }}",
            studentStatus: "{{ $s->status }}",
            status: "H", 
            note: "" 
        },
        @endforeach
        // Pra-SD
        @foreach($praSdStudents as $s)
        { 
            id: {{ $s->id }}, 
            name: "{{ $s->name }}", 
            gender: "{{ $s->gender }}", 
            genderClass: "{{ $s->gender == 'Laki-laki' ? 'laki-laki' : 'perempuan' }}", 
            class: "pra-sd", 
            avatarBg: "{{ $s->gender == 'Laki-laki' ? '#e0f2fe' : '#fee2e2' }}", 
            avatarFill: "{{ $s->gender == 'Laki-laki' ? '#0284c7' : '#f43f5e' }}", 
            photo: "{{ $s->photo_url }}",
            studentStatus: "{{ $s->status }}",
            status: "H", 
            note: "" 
        },
        @endforeach
    ];

    // DOM Elements
    const attendanceTableBody = document.getElementById('attendanceTableBody');
    const totalClassSummary = document.getElementById('totalClassSummary');
    const classTabButtons = document.querySelectorAll('.class-tab-btn');
    const attendanceDatePicker = document.getElementById('attendanceDatePicker');
    const statHadir = document.getElementById('statHadir');
    const statIzin = document.getElementById('statIzin');
    const statSakit = document.getElementById('statSakit');
    const statAlpa = document.getElementById('statAlpa');
    const btnSaveClassAttendance = document.getElementById('btnSaveClassAttendance');

    let currentActiveClass = '{{ $teacherClass == "TK" ? "tk" : ($teacherClass == "Pra SD" ? "pra-sd" : "pra-tk") }}';

    // 3. Render student row elements
    function renderAttendanceList() {
        attendanceTableBody.innerHTML = "";
        
        // Filter student list by active class
        const filteredStudents = studentRepository.filter(s => s.class === currentActiveClass);
        totalClassSummary.textContent = `Siswa terdaftar: ${filteredStudents.length} anak`;

        if (filteredStudents.length === 0) {
            attendanceTableBody.innerHTML = `<tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data siswa di kelas ini.</td></tr>`;
            updateStatCounts();
            return;
        }

        filteredStudents.forEach((student, index) => {
            const tr = document.createElement('tr');
            tr.setAttribute('data-student-id', student.id);

            const isInactive = student.studentStatus === 'Tidak Aktif' || student.studentStatus === 'Nonaktif';
            const disabledAttr = isInactive ? 'disabled' : '';
            if (isInactive) {
                tr.className = "table-secondary opacity-60 text-gray-500 bg-gray-100/50";
            }

            // Gender badge class
            const genderBadge = `<span class="gender-badge ${student.genderClass}">${student.gender}</span>`;

            // Jam masuk default value
            let jamMasuk = student.arrival_time || "07:45";
            if (student.status !== 'H') {
                jamMasuk = "";
            }
            
            const studentNameDisplay = isInactive 
                ? `${student.name} <span class="badge bg-danger ms-1" style="font-size: 9px; padding: 2px 6px;">Nonaktif</span>` 
                : student.name;

            tr.innerHTML = `
                <td style="text-align: center; vertical-align: middle;">${index + 1}</td>
                <td style="text-align: center; vertical-align: middle;">
                    <img 
                        src="${student.photo}" 
                        alt="${student.name}" 
                        class="rounded-full object-cover mx-auto" 
                        style="width: 32px; height: 32px; min-width: 32px; min-height: 32px;" 
                        onerror="this.src='{{ asset('assets/images/default-avatar.svg') }}'"
                    >
                </td>
                <td class="fw-bold text-dark" style="vertical-align: middle; font-size: 0.9rem;">${studentNameDisplay}</td>
                
                <td style="text-align: center; vertical-align: middle;">
                    <input class="form-check-input attendance-radio radio-h mx-auto" type="radio" name="status_${student.id}" value="H" data-status="H" ${student.status === 'H' ? 'checked' : ''} ${disabledAttr}>
                </td>
                <td style="text-align: center; vertical-align: middle;">
                    <input class="form-check-input attendance-radio radio-i mx-auto" type="radio" name="status_${student.id}" value="I" data-status="I" ${student.status === 'I' ? 'checked' : ''} ${disabledAttr}>
                </td>
                <td style="text-align: center; vertical-align: middle;">
                    <input class="form-check-input attendance-radio radio-s mx-auto" type="radio" name="status_${student.id}" value="S" data-status="S" ${student.status === 'S' ? 'checked' : ''} ${disabledAttr}>
                </td>
                <td style="text-align: center; vertical-align: middle; border-right: 1px solid #e2e8f0;">
                    <input class="form-check-input attendance-radio radio-a mx-auto" type="radio" name="status_${student.id}" value="A" data-status="A" ${student.status === 'A' ? 'checked' : ''} ${disabledAttr}>
                </td>
                
                <td style="vertical-align: middle;">
                    <input type="time" class="arrival-time-input form-control form-control-sm text-center mx-auto" style="width: 90px; color: #10b981; font-weight: bold;" value="${jamMasuk}" ${student.status !== 'H' || isInactive ? 'disabled' : ''}>
                </td>
                <td style="vertical-align: middle;">
                    <div class="note-input-container">
                        <input type="text" class="attendance-note form-control form-control-sm" placeholder="Tulis keterangan absen..." value="${student.note}" ${disabledAttr}>
                    </div>
                </td>
            `;

            attendanceTableBody.appendChild(tr);
        });

        bindOptionButtonEvents();
        updateStatCounts();
    }

    // 4. Update dynamic top card statistics counts
    function updateStatCounts() {
        const activeStudents = studentRepository.filter(s => s.class === currentActiveClass);
        const total = activeStudents.length;
        let h = 0, i = 0, s = 0, a = 0;

        activeStudents.forEach(student => {
            if (student.status === 'H') h++;
            else if (student.status === 'I') i++;
            else if (student.status === 'S') s++;
            else if (student.status === 'A') a++;
        });

        statHadir.textContent = h;
        statIzin.textContent = i;
        statSakit.textContent = s;
        statAlpa.textContent = a;
        
        // Update percentages
        const getPct = (val) => total > 0 ? Math.round((val/total)*100) + '%' : '0%';
        document.getElementById('pctHadir').textContent = getPct(h);
        document.getElementById('pctIzin').textContent = getPct(i);
        document.getElementById('pctSakit').textContent = getPct(s);
        document.getElementById('pctAlpa').textContent = getPct(a);
    }

    // 5. Click handler binding for Kehadiran buttons
    function bindOptionButtonEvents() {
        const rows = attendanceTableBody.querySelectorAll('tr');

        rows.forEach(row => {
            const studentId = parseInt(row.getAttribute('data-student-id'));
            const student = studentRepository.find(s => s.id === studentId);
            if (!student) return;

            // Target radio buttons and text input
            const radios = row.querySelectorAll('.attendance-radio');
            const noteInput = row.querySelector('.attendance-note');
            const timeInput = row.querySelector('.arrival-time-input');

            radios.forEach(radio => {
                radio.addEventListener('change', (e) => {
                    if(e.target.checked) {
                        const selectedStatus = e.target.value;
                        
                        // Save selected state in repository
                        student.status = selectedStatus;

                        // Enable/disable and change default value for check-in time
                        if (timeInput) {
                            if (selectedStatus === 'H') {
                                timeInput.value = student.arrival_time || '07:45';
                                timeInput.disabled = false;
                            } else {
                                timeInput.value = '';
                                timeInput.disabled = true;
                            }
                        }

                        updateStatCounts();
                    }
                });
            });

            // Input change handler for notes
            noteInput.addEventListener('input', (e) => {
                student.note = e.target.value;
            });

            // Input change handler for time
            if (timeInput) {
                timeInput.addEventListener('change', (e) => {
                    student.arrival_time = e.target.value;
                });
            }
        });
    }


    // Load attendance from database for the chosen date
    function loadAttendanceForSelectedDate() {
        const dateVal = attendanceDatePicker.value;
        if (!dateVal) return;

        fetch(`{{ route('teacher.attendance.get') }}?date=${dateVal}`)
            .then(res => res.json())
            .then(data => {
                if (data.success && data.attendances && data.attendances.length > 0) {
                    studentRepository.forEach(student => {
                        const saved = data.attendances.find(a => a.student_id === student.id);
                        if (saved) {
                            student.status = saved.status;
                            student.note = saved.notes || "";
                            student.arrival_time = saved.arrival_time || "";
                        } else {
                            student.status = "H";
                            student.note = "";
                            student.arrival_time = "07:45";
                        }
                    });
                } else {
                    // Default to Hadir for everyone if no entry exists yet
                    studentRepository.forEach(student => {
                        student.status = "H";
                        student.note = "";
                        student.arrival_time = "07:45";
                    });
                }
                renderAttendanceList();
            })
            .catch(err => {
                console.error(err);
                // Fallback
                studentRepository.forEach(student => {
                    student.status = "H";
                    student.note = "";
                    student.arrival_time = "07:45";
                });
                renderAttendanceList();
            });
    }

    attendanceDatePicker.addEventListener('change', loadAttendanceForSelectedDate);

    // 7. Save Daily Attendance via AJAX
    btnSaveClassAttendance.addEventListener('click', () => {
        const classLabel = currentActiveClass === 'pra-tk' ? 'Pra-TK' : currentActiveClass === 'tk' ? 'TK' : 'Pra-SD';
        const activeDatePickerVal = attendanceDatePicker.value;

        // Compile counts for confirmation
        const activeStudents = studentRepository.filter(s => s.class === currentActiveClass);
        let h = 0, i = 0, s = 0, a = 0;
        activeStudents.forEach(st => {
            if (st.status === 'H') h++;
            else if (st.status === 'I') i++;
            else if (st.status === 'S') s++;
            else if (st.status === 'A') a++;
        });

        // Compile payload
        const payload = {
            attendance_date: activeDatePickerVal,
            attendances: {}
        };

        studentRepository.forEach(s => {
            const row = attendanceTableBody.querySelector(`tr[data-student-id="${s.id}"]`);
            const timeInput = row ? row.querySelector('.arrival-time-input') : null;
            const finalTime = (s.status === 'H') ? (timeInput ? timeInput.value : (s.arrival_time || '07:45')) : null;

            payload.attendances[s.id] = {
                status: s.status,
                arrival_time: finalTime,
                notes: s.note
            };
        });

        fetch("{{ route('teacher.attendance.store') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(`Absensi berhasil disimpan untuk tanggal: ${activeDatePickerVal}\n\nRingkasan:\n- Hadir: ${h} anak\n- Izin: ${i} anak\n- Sakit: ${s} anak\n- Alpa: ${a} anak`);
                window.location.href = "{{ route('teacher.dashboard') }}";
            } else {
                alert("Gagal menyimpan absensi: " + (data.message || "Terjadi kesalahan."));
            }
        })
        .catch(err => {
            console.error(err);
            alert("Kesalahan koneksi saat menyimpan absensi.");
        });
    });

    // 8. Initialization
    window.addEventListener('DOMContentLoaded', () => {
        // Set date to today
        const today = new Date().toISOString().split('T')[0];
        attendanceDatePicker.value = today;

        // Render first class list, reading from localStorage if present
        loadAttendanceForSelectedDate();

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
                themeToggleIcon.className = 'bi bi-sun-fill';
                themeToggleText.textContent = 'Mode Terang';
                if(themeToggleTrack) themeToggleTrack.style.background = '#3b82f6';
                if(themeToggleThumb) themeToggleThumb.style.left = '18px';
            } else {
                document.body.classList.remove('dark-theme');
                themeToggleIcon.className = 'bi bi-moon-fill';
                themeToggleText.textContent = 'Mode Gelap';
                if(themeToggleTrack) themeToggleTrack.style.background = '#cbd5e1';
                if(themeToggleThumb) themeToggleThumb.style.left = '2px';
            }
        }

        themeToggleBtn.addEventListener('click', () => {
            const isDark = document.body.classList.contains('dark-theme');
            const nextTheme = isDark ? 'light' : 'dark';
            localStorage.setItem('calistung_theme', nextTheme);
            applyTheme(nextTheme);
        });

        applyTheme(localStorage.getItem('calistung_theme') || 'light');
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
</body>
</html>





