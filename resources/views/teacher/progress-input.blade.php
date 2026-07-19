<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Perkembangan Anak - Sistem Monitoring Calistung</title>
    @include('partials.pwa-head')

    <!-- Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/dashboard.css') . '?v=' . time() }}" rel="stylesheet">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Tailwind CSS CDN (with preflight disabled to avoid breaking Bootstrap layout) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            corePlugins: {
                preflight: false,
            }
        }
    </script>
    <style>
        .rating-label-desc {
            white-space: normal !important;
            text-align: center;
            max-width: 80px;
            line-height: 1.1;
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
                <h1 class="page-title" style="font-size: 2rem; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.5px;">Input Perkembangan Anak</h1>
                <p class="welcome-subtitle" style="color: #475569; margin: 4px 0 0 0; font-size: 1rem; font-weight: 500;">Dashboard > Perkembangan > Input</p>
            </div>
        </header>

        <!-- Two Columns Grid -->
        <section class="row g-4">
            
            <!-- Left Column: Form Details -->
            <div class="col-lg-9">
                <div class="section-card">
                    <div class="section-card-header align-items-center mb-4 border-bottom pb-3">
                        <h3 class="section-card-title"><i class="bi bi-pencil-square me-2 text-primary"></i> Formulir Penilaian Harian</h3>
                    </div>

                    <form id="progressInputForm" action="{{ route('teacher.progress.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <!-- Profil Anak yang Dinilai & Tanggal -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary" style="font-size: 0.85rem;">Profil Anak</label>
                                <div class="d-flex align-items-center gap-3 p-2 border rounded" style="background: #f8fafc; min-height: 52px; border-color: #e2e8f0 !important;">
                                    <img 
                                        src="{{ $student->photo_url }}" 
                                        alt="{{ $student->name }}" 
                                        class="rounded-full object-cover ms-1" 
                                        style="width: 36px; height: 36px; min-width: 36px; min-height: 36px;" 
                                        onerror="this.src='{{ asset('assets/images/default-avatar.svg') }}'"
                                    >
                                    <div>
                                        <h6 class="m-0 fw-bold" style="color: #0f172a; font-size: 0.9rem;">{{ $student->name }}</h6>
                                        <small class="text-muted" style="font-size: 0.75rem;">{{ $student->gender }} • {{ $student->class_group }}</small>
                                    </div>
                                </div>
                                <input type="hidden" name="student_id" value="{{ $student->id }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary" style="font-size: 0.85rem;">Tanggal Penilaian</label>
                                <input type="date" class="form-control" name="assessment_date" id="assessmentDate" style="height: 52px; border-radius: 12px; border: 1px solid #e2e8f0;" required>
                            </div>
                        </div>

                        <!-- Period & Assessor -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary" style="font-size: 0.85rem;">Periode Laporan</label>
                                <select class="form-select custom-select w-100" name="period" id="assessmentPeriod" style="background-color: #ffffff;" required>
                                    <option value="Juni 2026 Minggu 1">Juni 2026 - Minggu 1</option>
                                    <option value="Juni 2026 Minggu 2">Juni 2026 - Minggu 2</option>
                                    <option value="Juni 2026 Minggu 3">Juni 2026 - Minggu 3</option>
                                    <option value="Juni 2026 Minggu 4">Juni 2026 - Minggu 4</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary" style="font-size: 0.85rem;">Guru Penilai</label>
                                <input type="text" class="form-control" value="{{ $teacher->name }}" style="height: 44px; border-radius: 12px; border: 1px solid #e2e8f0;" readonly>
                            </div>
                        </div>

                        <div class="student-summary-title mb-3 border-bottom pb-2">Penilaian Aspek Calistung</div>

                        <!-- Membaca Aspect Card -->
                        <div class="aspect-card grid grid-cols-12 gap-3 items-center w-full" style="display: grid;">
                            <div class="col-span-4 aspect-info-box w-full" style="width: 100%; flex-shrink: 1;">
                                <div class="aspect-icon read">
                                    <i class="bi bi-book-half"></i>
                                </div>
                                <div class="aspect-details">
                                    <h5>Membaca</h5>
                                    <p>Pengenalan huruf, bunyi, suku kata, dan kelancaran membaca.</p>
                                </div>
                            </div>
                            
                            <!-- Rating Option Radio buttons -->
                            <div class="col-span-5 rating-options-group w-full">
                                <label class="rating-option bb">
                                    <input type="radio" name="score_membaca" value="BB">
                                    <span class="rating-circle"></span>
                                    <span class="rating-label-abbr">BB</span>
                                    <span class="rating-label-desc">Belum Berkembang</span>
                                </label>
                                <label class="rating-option mb">
                                    <input type="radio" name="score_membaca" value="MB">
                                    <span class="rating-circle"></span>
                                    <span class="rating-label-abbr">MB</span>
                                    <span class="rating-label-desc">Mulai Berkembang</span>
                                </label>
                                <label class="rating-option b">
                                    <input type="radio" name="score_membaca" value="B">
                                    <span class="rating-circle"></span>
                                    <span class="rating-label-abbr">B</span>
                                    <span class="rating-label-desc">Berkembang</span>
                                </label>
                                <label class="rating-option bsb">
                                    <input type="radio" name="score_membaca" value="BSB">
                                    <span class="rating-circle"></span>
                                    <span class="rating-label-abbr">BSB</span>
                                    <span class="rating-label-desc">Berkembang Sangat Baik</span>
                                </label>
                            </div>

                            <div class="col-span-3 aspect-comment-box w-full" style="width: 100%; flex-shrink: 1;">
                                <textarea name="comment_membaca" id="comment_membaca" placeholder="Materi Pembahasan Membaca..."></textarea>
                            </div>
                        </div>

                        <!-- Menulis Aspect Card -->
                        <div class="aspect-card grid grid-cols-12 gap-3 items-center w-full" style="display: grid;">
                            <div class="col-span-4 aspect-info-box w-full" style="width: 100%; flex-shrink: 1;">
                                <div class="aspect-icon write">
                                    <i class="bi bi-pencil-fill"></i>
                                </div>
                                <div class="aspect-details">
                                    <h5>Menulis</h5>
                                    <p>Cara memegang pensil, menyalin huruf, menulis kata dasar.</p>
                                </div>
                            </div>
                            
                            <!-- Rating Option Radio buttons -->
                            <div class="col-span-5 rating-options-group w-full">
                                <label class="rating-option bb">
                                    <input type="radio" name="score_menulis" value="BB">
                                    <span class="rating-circle"></span>
                                    <span class="rating-label-abbr">BB</span>
                                    <span class="rating-label-desc">Belum Berkembang</span>
                                </label>
                                <label class="rating-option mb">
                                    <input type="radio" name="score_menulis" value="MB">
                                    <span class="rating-circle"></span>
                                    <span class="rating-label-abbr">MB</span>
                                    <span class="rating-label-desc">Mulai Berkembang</span>
                                </label>
                                <label class="rating-option b">
                                    <input type="radio" name="score_menulis" value="B">
                                    <span class="rating-circle"></span>
                                    <span class="rating-label-abbr">B</span>
                                    <span class="rating-label-desc">Berkembang</span>
                                </label>
                                <label class="rating-option bsb">
                                    <input type="radio" name="score_menulis" value="BSB">
                                    <span class="rating-circle"></span>
                                    <span class="rating-label-abbr">BSB</span>
                                    <span class="rating-label-desc">Berkembang Sangat Baik</span>
                                </label>
                            </div>

                            <div class="col-span-3 aspect-comment-box w-full" style="width: 100%; flex-shrink: 1;">
                                <textarea name="comment_menulis" id="comment_menulis" placeholder="Materi Pembahasan Menulis..."></textarea>
                            </div>
                        </div>

                        <!-- Berhitung Aspect Card -->
                        <div class="aspect-card grid grid-cols-12 gap-3 items-center w-full" style="display: grid;">
                            <div class="col-span-4 aspect-info-box w-full" style="width: 100%; flex-shrink: 1;">
                                <div class="aspect-icon count">
                                    <i class="bi bi-hash"></i>
                                </div>
                                <div class="aspect-details">
                                    <h5>Berhitung</h5>
                                    <p>Pengenalan angka, perhitungan dasar, logika spasial/logika sederhana.</p>
                                </div>
                            </div>
                            
                            <!-- Rating Option Radio buttons -->
                            <div class="col-span-5 rating-options-group w-full">
                                <label class="rating-option bb">
                                    <input type="radio" name="score_berhitung" value="BB">
                                    <span class="rating-circle"></span>
                                    <span class="rating-label-abbr">BB</span>
                                    <span class="rating-label-desc">Belum Berkembang</span>
                                </label>
                                <label class="rating-option mb">
                                    <input type="radio" name="score_berhitung" value="MB">
                                    <span class="rating-circle"></span>
                                    <span class="rating-label-abbr">MB</span>
                                    <span class="rating-label-desc">Mulai Berkembang</span>
                                </label>
                                <label class="rating-option b">
                                    <input type="radio" name="score_berhitung" value="B">
                                    <span class="rating-circle"></span>
                                    <span class="rating-label-abbr">B</span>
                                    <span class="rating-label-desc">Berkembang</span>
                                </label>
                                <label class="rating-option bsb">
                                    <input type="radio" name="score_berhitung" value="BSB">
                                    <span class="rating-circle"></span>
                                    <span class="rating-label-abbr">BSB</span>
                                    <span class="rating-label-desc">Berkembang Sangat Baik</span>
                                </label>
                            </div>

                            <div class="col-span-3 aspect-comment-box w-full" style="width: 100%; flex-shrink: 1;">
                                <textarea name="comment_berhitung" id="comment_berhitung" placeholder="Materi Pembahasan Berhitung..."></textarea>
                            </div>
                        </div>

                        <!-- Catatan Umum -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary" style="font-size: 0.85rem;">Catatan Perkembangan Umum (Opsional)</label>
                            <textarea class="form-control" name="generalComments" id="generalComments" rows="3" style="border-radius: 12px; font-size: 0.88rem;" placeholder="Tulis perkembangan umum anak secara menyeluruh di sini..."></textarea>
                        </div>

                        <!-- Upload Bukti Pembelajaran -->
                        <div class="mb-4 text-start">
                            <label class="form-label fw-bold text-secondary" style="font-size: 0.85rem;">Upload Bukti Dokumentasi Kegiatan</label>
                            
                            <!-- Grid 2 Kolom untuk Kategori & Deskripsi -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <!-- Kolom Kiri: Judul & Kategori -->
                                <div class="flex flex-col gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 mb-1">Judul Kegiatan</label>
                                        <input type="text" name="activity_title" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-emerald-500 bg-white" placeholder="Misal: Mengeja Suku Kata Cerita">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 mb-1">Kategori Kegiatan</label>
                                        <select name="activity_category" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-emerald-500 bg-white">
                                            <option value="Membaca">Membaca</option>
                                            <option value="Menulis">Menulis</option>
                                            <option value="Berhitung">Berhitung</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <!-- Kolom Kanan: Deskripsi -->
                                <div class="flex flex-col">
                                    <label class="block text-xs font-bold text-slate-500 mb-1">Deskripsi Singkat Kegiatan</label>
                                    <textarea name="activity_description" rows="4" class="w-full flex-1 px-3 py-2 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-emerald-500 bg-white resize-none" placeholder="Tuliskan catatan detail aktivitas anak saat pembelajaran berlangsung..."></textarea>
                                </div>
                            </div>

                            <!-- Area Dropzone File (Full Width & Compact) -->
                            <div class="photo-upload-box py-3 px-4 border-2 border-dashed border-slate-300 rounded-2xl bg-slate-50/50 hover:bg-slate-50 hover:border-emerald-500 cursor-pointer transition-all text-center flex flex-col items-center justify-center gap-1" id="dropzone" style="height: auto; min-height: 80px;">
                                <i class="fa-solid fa-cloud-arrow-up text-xl text-emerald-500"></i>
                                <span class="text-xs text-slate-600 font-semibold">Klik untuk mengunggah atau seret foto kegiatan anak di sini</span>
                                <span class="text-[10px] text-slate-400 font-medium">(Format: JPG, PNG. Maksimal file size: 5MB)</span>
                                <input type="file" name="fileUploadInput" id="fileUploadInput" accept="image/*" class="hidden">
                            </div>

                            <!-- Photo Previews list -->
                            <div class="proof-images-list mt-3 flex gap-2 flex-wrap" id="proofPreviews">
                                <!-- Prepopulated mock item -->
                                <div class="proof-image-item w-14 h-14 rounded-xl overflow-hidden border border-slate-200 relative" id="mockPreviewItem">
                                    <svg viewBox="0 0 100 100" class="w-full h-full bg-slate-200">
                                        <rect width="100%" height="100%" fill="#cbd5e1"/>
                                        <text x="50%" y="55%" dominant-baseline="middle" text-anchor="middle" font-size="12" fill="#64748b" font-weight="bold">Bukti 1</text>
                                    </svg>
                                    <button type="button" class="absolute top-1 right-1 w-4 h-4 rounded-full bg-slate-900/80 text-white border-0 text-[10px] flex items-center justify-center leading-none" onclick="document.getElementById('mockPreviewItem').remove()">&times;</button>
                                </div>
                                <div class="proof-image-item-add w-14 h-14 rounded-xl border-2 border-dashed border-slate-300 hover:border-emerald-500 hover:bg-slate-50 text-slate-400 hover:text-emerald-500 flex items-center justify-center cursor-pointer transition-all" id="addProofBtn">
                                    <i class="fa-solid fa-plus text-lg"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-3 mt-4 border-top pt-3">
                            <a href="{{ route('teacher.progress') }}" class="btn-form-custom btn-cancel d-flex align-items-center justify-content-center text-decoration-none">Batal</a>
                            <button type="submit" class="btn-form-custom btn-save">Simpan Perkembangan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Column: Support Info Panels -->
            <div class="col-lg-3 flex justify-end">
                
                <!-- Legends -->
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-3 w-full sticky top-6 text-start" style="max-width: 260px; height: fit-content;">
                    <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-100">
                        <i class="fa-solid fa-circle-info text-blue-500 text-xs"></i>
                        <h4 class="text-xs font-bold text-slate-700 m-0">Panduan Indikator</h4>
                    </div>
                    <div class="flex flex-col gap-3">
                        <div class="flex items-start gap-2.5">
                            <div class="w-6 h-6 flex-shrink-0 rounded-full flex items-center justify-center text-[10px] font-black text-white bg-red-500">BB</div>
                            <div class="text-start">
                                <h6 class="text-xs font-bold text-slate-700 m-0 leading-tight">Belum Berkembang</h6>
                                <p class="text-[11px] text-slate-500 m-0 mt-0.5 leading-snug">Anak belum menunjukkan respon sesuai indikator.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <div class="w-6 h-6 flex-shrink-0 rounded-full flex items-center justify-center text-[10px] font-black text-white bg-amber-500">MB</div>
                            <div class="text-start">
                                <h6 class="text-xs font-bold text-slate-700 m-0 leading-tight">Mulai Berkembang</h6>
                                <p class="text-[11px] text-slate-500 m-0 mt-0.5 leading-snug">Mulai bisa namun perlu dibimbing intensif.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <div class="w-6 h-6 flex-shrink-0 rounded-full flex items-center justify-center text-[10px] font-black text-white bg-emerald-500">B</div>
                            <div class="text-start">
                                <h6 class="text-xs font-bold text-slate-700 m-0 leading-tight">Berkembang</h6>
                                <p class="text-[11px] text-slate-500 m-0 mt-0.5 leading-snug">Mampu melakukan mandiri dengan baik.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <div class="w-6 h-6 flex-shrink-0 rounded-full flex items-center justify-center text-[10px] font-black text-white bg-purple-500">BSB</div>
                            <div class="text-start">
                                <h6 class="text-xs font-bold text-slate-700 m-0 leading-tight">Berk. Sangat Baik</h6>
                                <p class="text-[11px] text-slate-500 m-0 mt-0.5 leading-snug">Sangat lancar dan dapat menuntun teman.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </section>

    </main>

</div>

<!-- Bootstrap 5 Bundle JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Interactive Form & Student Sync JavaScript -->
<script>
    // 1. Sidebar Collapse
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });
    }

    // 2. Load and initialize form state
    window.addEventListener('DOMContentLoaded', () => {
        // Set today's date in input field
        const dateInput = document.getElementById('assessmentDate');
        if (dateInput) {
            const today = new Date().toISOString().split('T')[0];
            dateInput.value = today;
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
    });

    // 5. File upload interactive preview simulation
    const dropzone = document.getElementById('dropzone');
    const fileUploadInput = document.getElementById('fileUploadInput');
    const proofPreviews = document.getElementById('proofPreviews');
    const addProofBtn = document.getElementById('addProofBtn');

    dropzone.addEventListener('click', () => {
        fileUploadInput.click();
    });

    addProofBtn.addEventListener('click', () => {
        fileUploadInput.click();
    });

    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.style.borderColor = '#6c4ef6';
        dropzone.style.backgroundColor = 'rgba(108, 78, 246, 0.05)';
    });

    dropzone.addEventListener('dragleave', () => {
        dropzone.style.borderColor = '#cbd5e1';
        dropzone.style.backgroundColor = '#f8fafc';
    });

    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.style.borderColor = '#cbd5e1';
        dropzone.style.backgroundColor = '#f8fafc';

        if (e.dataTransfer.files.length > 0) {
            handleUploadedFiles(e.dataTransfer.files);
        }
    });

    fileUploadInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleUploadedFiles(e.target.files);
        }
    });

    let uploadedCount = 1;
    function handleUploadedFiles(files) {
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            if (!file.type.startsWith('image/')) continue;

            uploadedCount++;
            const reader = new FileReader();
            const previewId = `preview_uploaded_${uploadedCount}`;

            reader.onload = function(e) {
                const newPreview = document.createElement('div');
                newPreview.className = "proof-image-item w-14 h-14 rounded-xl overflow-hidden border border-slate-200 relative";
                newPreview.id = previewId;
                newPreview.innerHTML = `
                    <img src="${e.target.result}" alt="Preview Bukti" class="w-full h-full object-cover">
                    <button type="button" class="absolute top-1 right-1 w-4 h-4 rounded-full bg-slate-900/80 text-white border-0 text-[10px] flex items-center justify-center leading-none" onclick="document.getElementById('${previewId}').remove()">&times;</button>
                `;
                // Insert before the add button
                proofPreviews.insertBefore(newPreview, addProofBtn);
            }
            reader.readAsDataURL(file);
        }
    }

    // 6. Form Submission Logic with LocalStorage Sync
    const progressForm = document.getElementById('progressInputForm');
    
    if (progressForm) {
        progressForm.addEventListener('submit', function(e) {
            // Hilangkan komentar pada baris di bawah jika ingin simulasi murni tanpa hit server backend Laravel
            // e.preventDefault(); 

            // a. Tangkap ID murid dan tanggal input
            const studentId = document.querySelector('input[name="student_id"]').value;
            const rawDate = document.getElementById('assessmentDate').value;
            
            // Konversi YYYY-MM-DD ke DD/MM/YYYY agar cocok dengan halaman Laporan
            let formattedDate = '-';
            if (rawDate) {
                const parts = rawDate.split('-');
                formattedDate = `${parts[2]}/${parts[1]}/${parts[0]}`;
            }

            // b. Tangkap nilai radio button skor Calistung
            const readScore = document.querySelector('input[name="score_membaca"]:checked')?.value || 'MB';
            const writeScore = document.querySelector('input[name="score_menulis"]:checked')?.value || 'MB';
            const countScore = document.querySelector('input[name="score_berhitung"]:checked')?.value || 'MB';

            // c. Ambil deskripsi teks pembahasan materi
            const commentMembaca = document.getElementById('comment_membaca').value.trim();
            const commentMenulis = document.getElementById('comment_menulis').value.trim();
            const commentBerhitung = document.getElementById('comment_berhitung').value.trim();
            const generalComment = document.getElementById('generalComments').value.trim();

            // Satukan catatan per kategori aspek agar rapi saat tampil di log baris tabel
            const combinedNotes = `Membaca: ${commentMembaca || '-'}. Menulis: ${commentMenulis || '-'}. Berhitung: ${commentBerhitung || '-'}`;

            // d. Buat cetakan objek data baru yang seragam dengan struktur tabel Laporan
            const newProgressEntry = {
                student_id: studentId,
                date: formattedDate,
                read: readScore,
                write: writeScore,
                count: countScore,
                note: combinedNotes,
                comments: {
                    general: generalComment || 'Mengikuti bimbingan dengan baik.'
                }
            };

            // e. Ambil bundle data lama dari LocalStorage, lalu selipkan data baru ke tumpukan teratas (unshift)
            let currentLocalData = JSON.parse(localStorage.getItem('calistung_progress') || '[]');
            currentLocalData.unshift(newProgressEntry);

            // f. Simpan kembali tumpukan data terbaru ke LocalStorage browser
            localStorage.setItem('calistung_progress', JSON.stringify(currentLocalData));

            // g. Tangkap foto preview untuk disimpan ke LocalStorage jika ada
            const previewImages = document.querySelectorAll('#proofPreviews .proof-image-item img');
            let base64Image = null;
            if (previewImages.length > 0) {
                base64Image = previewImages[0].src;
            }

            if (base64Image) {
                const activityTitle = document.querySelector('input[name="activity_title"]').value.trim() || `Dokumentasi Perkembangan`;
                const activityCategory = document.querySelector('select[name="activity_category"]').value || 'Membaca';
                const activityDesc = document.querySelector('textarea[name="activity_description"]').value.trim() || generalComment || 'Bukti aktivitas pembelajaran.';

                const newActivityEntry = {
                    student_id: studentId,
                    title: activityTitle,
                    category: activityCategory,
                    date: formattedDate,
                    desc: activityDesc,
                    image: base64Image
                };

                let currentActivities = JSON.parse(localStorage.getItem('calistung_activities') || '[]');
                currentActivities.unshift(newActivityEntry);
                localStorage.setItem('calistung_activities', JSON.stringify(currentActivities));
            }

            // Notifikasi penanda data berhasil dikaitkan
            alert('Data perkembangan berhasil disimpan dan terintegrasi otomatis dengan laporan perkembangan!');
        });
    }
</script>

    <script>
        // Dark Mode Toggle Logic - consistent with dashboard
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