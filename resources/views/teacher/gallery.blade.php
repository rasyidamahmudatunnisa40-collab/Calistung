<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foto Kegiatan Siswa - Sistem Monitoring Calistung</title>
    @include('partials.pwa-head')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{ asset('assets/css/dashboard.css') . '?v=' . time() }}" rel="stylesheet">

    <style>
        /* CSS Khusus Tampilan Folder Kategori (Diadaptasi ke Bootstrap agar pas) */
        .folder-card {
            background: #ffffff;
            padding: 30px 20px;
            border-radius: 32px;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }
        .folder-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.05);
        }
        .folder-icon-wrapper {
            width: 90px;
            height: 90px;
            margin: 0 auto 15px auto;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease;
        }
        .folder-card:hover .folder-icon-wrapper {
            transform: scale(1.1);
        }
        .bg-blue-folder { background-color: #eff6ff; }
        .bg-emerald-folder { background-color: #ecfdf5; }
        .bg-amber-folder { background-color: #fffbeb; }

        /* Gallery Photo Card Styles */
        .gallery-card {
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            overflow: hidden;
            background: #ffffff;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }
        .gallery-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
            border-color: #cbd5e1;
        }
        .gallery-img-container {
            height: 190px;
            overflow: hidden;
            position: relative;
            background: #f1f5f9;
        }
        .gallery-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .gallery-card:hover .gallery-img-container img {
            transform: scale(1.06);
        }
        .gallery-card-body {
            padding: 18px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .gallery-card-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
            line-height: 1.35;
        }
        .gallery-card-date {
            font-size: 0.75rem;
            font-weight: 600;
            color: #94a3b8;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .gallery-card-desc {
            font-size: 0.82rem;
            color: #64748b;
            line-height: 1.45;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .lightbox-img {
            max-height: 400px;
            object-fit: contain;
            border-radius: 12px;
            background: #f8fafc;
            width: 100%;
        }
    </style>
</head>
<body>
@php
    $selectedStudent = $myStudents->firstWhere('id', $studentId);
    $isStudentInactive = $selectedStudent && ($selectedStudent->status === 'Tidak Aktif' || $selectedStudent->status === 'Nonaktif');
@endphp

<div class="dashboard-layout">
    
    @include('teacher.partials.sidebar')

    <main class="main-content">
        
        <!-- Header -->
        <header class="mb-4">
            @include('teacher.partials.header')

            <!-- Page Title -->
            <div class="text-start">
                <h1 class="page-title" style="font-size: 2rem; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.5px;">Foto Kegiatan Belajar</h1>
                <div class="d-flex align-items-center gap-2 text-sm font-medium mt-1" style="color: #059669;">
                    <span>Siswa:</span>
                    <form action="" method="GET" class="inline m-0" id="studentSelectForm">
                        <select name="student_id" onchange="this.form.submit()" class="bg-transparent border-0 fw-bold cursor-pointer" style="outline: none; box-shadow: none; font-size: 0.95rem; color: #059669 !important; font-weight: 800; border: none; padding: 0;">
                            @foreach($myStudents as $std)
                                <option value="{{ $std->id }}" {{ $studentId == $std->id ? 'selected' : '' }}>{{ $std->name }} {{ $std->status !== 'Aktif' ? '(Nonaktif)' : '' }}</option>
                            @endforeach
                        </select>
                    </form>
                    @if($isStudentInactive)
                        <span class="badge bg-danger ms-2">Nonaktif</span>
                    @endif
                </div>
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

        <section id="folderView" class="row g-4 mt-2">
            <!-- Upload Tombol -->
            <div class="col-12 mb-2 d-flex justify-content-between align-items-center">
                <p class="text-muted small mb-0">Pilih folder kategori atau upload foto kegiatan baru</p>
                <button class="btn btn-primary btn-sm d-flex align-items-center gap-2 {{ $isStudentInactive ? 'disabled opacity-50 cursor-not-allowed' : '' }}" onclick="{{ $isStudentInactive ? 'return false;' : 'openUploadModal()' }}" {{ $isStudentInactive ? 'disabled' : '' }} style="border-radius: 12px; padding: 8px 18px; font-weight: 700; background: linear-gradient(135deg, #6c4ef6 0%, #4f46e5 100%); border: none; box-shadow: 0 4px 12px rgba(108,78,246,0.25);">
                    <i class="bi bi-cloud-arrow-up-fill"></i> Upload Foto Kegiatan
                </button>
            </div>
            <div class="col-md-4">
                <div class="folder-card" onclick="openFolder('Membaca')">
                    <div class="folder-icon-wrapper bg-blue-folder">
                        <i class="fa-solid fa-folder-open text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">Membaca</h4>
                    <p class="text-muted small mb-0" id="count-Membaca">{{ $activities->where('category', 'Membaca')->count() }} Foto Kegiatan</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="folder-card" onclick="openFolder('Menulis')">
                    <div class="folder-icon-wrapper bg-emerald-folder">
                        <i class="fa-solid fa-folder-open text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">Menulis</h4>
                    <p class="text-muted small mb-0" id="count-Menulis">{{ $activities->where('category', 'Menulis')->count() }} Foto Kegiatan</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="folder-card" onclick="openFolder('Berhitung')">
                    <div class="folder-icon-wrapper bg-amber-folder">
                        <i class="fa-solid fa-folder-open text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">Berhitung</h4>
                    <p class="text-muted small mb-0" id="count-Berhitung">{{ $activities->where('category', 'Berhitung')->count() }} Foto Kegiatan</p>
                </div>
            </div>
        </section>

        <section id="photoView" class="d-none">
            <div class="d-flex align-items-center gap-3 mb-4">
                <button onclick="closeFolder()" class="btn btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="bi bi-arrow-left"></i>
                </button>
                <h3 id="currentCategoryTitle" class="fw-bold text-dark mb-0">Kategori</h3>
                <button class="btn btn-primary btn-sm ms-auto d-flex align-items-center gap-2 {{ $isStudentInactive ? 'disabled opacity-50 cursor-not-allowed' : '' }}" onclick="{{ $isStudentInactive ? 'return false;' : 'openUploadModal(document.getElementById(\'currentCategoryTitle\').textContent.replace(\'Kategori: \',\'\'))' }}" {{ $isStudentInactive ? 'disabled' : '' }} style="border-radius: 12px; padding: 6px 16px; font-weight: 700; background: linear-gradient(135deg, #6c4ef6 0%, #4f46e5 100%); border: none;">
                    <i class="bi bi-plus-circle-fill"></i> Tambah Foto
                </button>
            </div>

            <div id="photoGrid" class="row g-4">
                </div>
        </section>

    </main>
</div>

<!-- ══ MODAL UPLOAD FOTO KEGIATAN ══ -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 20px 45px rgba(0,0,0,0.15);">
            <div class="modal-header border-bottom-0 pb-0" style="padding: 16px 20px;">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #6c4ef6, #4f46e5); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-cloud-arrow-up-fill text-white" style="font-size: 0.85rem;"></i>
                    </div>
                    <h5 class="modal-title fw-bold text-dark mb-0">Upload Foto Kegiatan</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 20px; max-height: 75vh; overflow-y: auto;">
                <form id="uploadGalleryForm" action="{{ route('teacher.gallery.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="student_id" value="{{ $studentId }}">
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary" style="font-size: 0.85rem;">Judul Kegiatan</label>
                            <input type="text" name="title" class="form-control" placeholder="Misal: Mengeja Suku Kata" required style="border-radius: 12px; border: 1px solid #e2e8f0;">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-secondary" style="font-size: 0.85rem;">Kategori</label>
                            <select name="category" id="uploadCategorySelect" class="form-select" required style="border-radius: 12px; border: 1px solid #e2e8f0;">
                                <option value="Membaca">Membaca</option>
                                <option value="Menulis">Menulis</option>
                                <option value="Berhitung">Berhitung</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-secondary" style="font-size: 0.85rem;">Tanggal Kegiatan</label>
                            <input type="date" name="activity_date" id="uploadActivityDate" class="form-control" required style="border-radius: 12px; border: 1px solid #e2e8f0;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary" style="font-size: 0.85rem;">Deskripsi Kegiatan</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Tuliskan catatan kegiatan..." style="border-radius: 12px; border: 1px solid #e2e8f0; font-size: 0.88rem;"></textarea>
                    </div>

                    <!-- Multi-photo upload area -->
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary" style="font-size: 0.85rem;">
                            Foto Kegiatan <span class="fw-normal text-muted">(bisa upload lebih dari 1 foto, format JPG/PNG, maks 5MB per foto)</span>
                        </label>
                        <div id="galleryDropzone" style="border: 2px dashed #c7d2fe; border-radius: 16px; padding: 24px; text-align: center; cursor: pointer; background: #f8faff; transition: all 0.2s;" onclick="document.getElementById('galleryFileInputMulti').click()">
                            <i class="bi bi-images text-primary" style="font-size: 2rem;"></i>
                            <p class="fw-bold text-secondary mb-1 mt-2" style="font-size: 0.9rem;">Klik atau seret foto ke sini</p>
                            <p class="text-muted mb-0" style="font-size: 0.78rem;">Pilih satu atau lebih foto sekaligus</p>
                        </div>
                        <input type="file" name="galleryFileInput[]" id="galleryFileInputMulti" accept="image/*" multiple class="d-none" onchange="previewGalleryFiles(this)">
                    </div>

                    <!-- Preview Area -->
                    <div id="galleryPreviewContainer" class="d-flex flex-wrap gap-2 mb-3"></div>
                </form>
            </div>
            <div class="modal-footer border-top-0 pt-0" style="padding: 12px 20px;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 12px;">Batal</button>
                <button type="button" onclick="submitGalleryForm()" class="btn btn-primary fw-bold" style="border-radius: 12px; background: linear-gradient(135deg, #6c4ef6, #4f46e5); border: none; padding: 8px 24px;">
                    <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 20px 45px rgba(0,0,0,0.15);">
            <div class="modal-header border-bottom-0 pb-0" style="padding: 16px 20px;">
                <h5 class="modal-title fw-bold text-dark" id="lightboxTitle">Judul Kegiatan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 20px;">
                <img id="lightboxImage" class="lightbox-img mb-3" src="" alt="Zoom Photo">
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-primary" id="lightboxBadge">Kategori</span>
                    <span class="text-secondary fw-semibold" id="lightboxDate" style="font-size: 0.8rem;"><i class="bi bi-calendar-event me-1"></i>Tanggal</span>
                </div>
                
                <h6 class="fw-bold mb-1" style="color: #475569; font-size: 0.85rem;">Deskripsi Kegiatan:</h6>
                <p class="text-muted" id="lightboxDesc" style="font-size: 0.82rem; line-height: 1.5; margin-bottom: 0;">Deskripsi kegiatan lengkap.</p>
            </div>
            <div class="modal-footer border-top-0 pt-0" style="padding: 12px 20px;">
                <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal" style="border-radius: 12px;">Tutup</button>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const galleryData = {
        'Membaca': [
            @foreach($activities->where('category', 'Membaca') as $photo)
            {
                title: '{{ addslashes($photo->title) }}',
                category: '{{ $photo->category }}',
                date: '{{ \Carbon\Carbon::parse($photo->activity_date)->format("d/m/Y") }}',
                desc: '{{ addslashes($photo->description) }}',
                image: '{{ filter_var($photo->image_path, FILTER_VALIDATE_URL) ? $photo->image_path : asset($photo->image_path) }}'
            },
            @endforeach
        ],
        'Menulis': [
            @foreach($activities->where('category', 'Menulis') as $photo)
            {
                title: '{{ addslashes($photo->title) }}',
                category: '{{ $photo->category }}',
                date: '{{ \Carbon\Carbon::parse($photo->activity_date)->format("d/m/Y") }}',
                desc: '{{ addslashes($photo->description) }}',
                image: '{{ filter_var($photo->image_path, FILTER_VALIDATE_URL) ? $photo->image_path : asset($photo->image_path) }}'
            },
            @endforeach
        ],
        'Berhitung': [
            @foreach($activities->where('category', 'Berhitung') as $photo)
            {
                title: '{{ addslashes($photo->title) }}',
                category: '{{ $photo->category }}',
                date: '{{ \Carbon\Carbon::parse($photo->activity_date)->format("d/m/Y") }}',
                desc: '{{ addslashes($photo->description) }}',
                image: '{{ filter_var($photo->image_path, FILTER_VALIDATE_URL) ? $photo->image_path : asset($photo->image_path) }}'
            },
            @endforeach
        ]
    };

    const lightboxModal = new bootstrap.Modal(document.getElementById('lightboxModal'));
    const lightboxTitle = document.getElementById('lightboxTitle');
    const lightboxImage = document.getElementById('lightboxImage');
    const lightboxBadge = document.getElementById('lightboxBadge');
    const lightboxDate = document.getElementById('lightboxDate');
    const lightboxDesc = document.getElementById('lightboxDesc');

    function openFolder(category) {
        document.getElementById('folderView').classList.add('d-none');
        document.getElementById('photoView').classList.remove('d-none');
        document.getElementById('currentCategoryTitle').textContent = 'Kategori: ' + category;
        
        const grid = document.getElementById('photoGrid');
        grid.innerHTML = '';
        
        const photos = galleryData[category] || [];
        
        if(photos.length === 0) {
            grid.innerHTML = `
                <div class="col-12 text-center py-5">
                    <i class="bi bi-camera-video-off text-muted" style="font-size: 3rem; display: block; margin-bottom: 12px;"></i>
                    <h5 class="fw-bold text-secondary">Belum Ada Foto Kegiatan</h5>
                    <p class="text-muted small">Belum ada aktivitas foto di dalam folder ini.</p>
                </div>`;
            return;
        }

        photos.forEach((photo, index) => {
            grid.innerHTML += `
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="gallery-card" onclick="showLightboxByIndex('${category}', ${index})">
                        <div class="gallery-img-container">
                            <img src="${photo.image}" alt="${photo.title}">
                        </div>
                        <div class="gallery-card-body">
                            <div>
                                <h4 class="gallery-card-title">${photo.title}</h4>
                                <div class="gallery-card-date">
                                    <i class="bi bi-calendar-event"></i> ${photo.date}
                                </div>
                                <p class="gallery-card-desc">${photo.desc}</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
    }

    function closeFolder() {
        document.getElementById('photoView').classList.add('d-none');
        document.getElementById('folderView').classList.remove('d-none');
    }

    window.showLightboxByIndex = function(category, index) {
        const photo = galleryData[category][index];
        if (photo) {
            lightboxTitle.textContent = photo.title;
            lightboxImage.src = photo.image;
            lightboxBadge.textContent = photo.category;
            lightboxDate.innerHTML = `<i class="bi bi-calendar-event me-1"></i> ${photo.date}`;
            lightboxDesc.textContent = photo.desc;
            lightboxModal.show();
        }
    };

    // Merge localStorage activities on load
    window.addEventListener('DOMContentLoaded', () => {
        const localActivities = JSON.parse(localStorage.getItem('calistung_activities') || '[]');
        localActivities.forEach(act => {
            if (act.student_id == "{{ $studentId }}") {
                const category = act.category;
                if (galleryData[category]) {
                    // Prevent duplicate activities with same title and date
                    const exists = galleryData[category].some(photo => photo.title === act.title && photo.date === act.date);
                    if (exists) return;

                    galleryData[category].unshift({
                        title: act.title,
                        category: act.category,
                        date: act.date,
                        desc: act.desc,
                        image: act.image
                    });
                }
            }
        });

        // Update folder counts
        updateFolderCounts();
    });

    function updateFolderCounts() {
        ['Membaca', 'Menulis', 'Berhitung'].forEach(cat => {
            const el = document.getElementById(`count-${cat}`);
            if (el) {
                const count = galleryData[cat] ? galleryData[cat].length : 0;
                el.textContent = `${count} Foto Kegiatan`;
            }
        });
    }

    // ═══════════════════════════════════════════
    // Upload Modal Functions
    // ═══════════════════════════════════════════
    let uploadModalInstance = null;

    function openUploadModal(presetCategory) {
        // Set today as default date
        const dateInput = document.getElementById('uploadActivityDate');
        if (dateInput && !dateInput.value) {
            dateInput.value = new Date().toISOString().split('T')[0];
        }

        // Set preset category if passed
        if (presetCategory) {
            const catSelect = document.getElementById('uploadCategorySelect');
            if (catSelect) {
                for (let opt of catSelect.options) {
                    if (opt.value === presetCategory) {
                        opt.selected = true;
                        break;
                    }
                }
            }
        }

        if (!uploadModalInstance) {
            uploadModalInstance = new bootstrap.Modal(document.getElementById('uploadModal'));
        }
        uploadModalInstance.show();
    }

    function previewGalleryFiles(input) {
        const container = document.getElementById('galleryPreviewContainer');
        container.innerHTML = '';

        Array.from(input.files).forEach((file, idx) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const wrapper = document.createElement('div');
                wrapper.style.cssText = 'position: relative; display: inline-block;';
                wrapper.innerHTML = `
                    <img src="${e.target.result}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 12px; border: 2px solid #c7d2fe;" alt="Preview ${idx+1}">
                    <div style="position: absolute; top: -4px; right: -4px; width: 18px; height: 18px; background: #ef4444; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px; cursor: pointer; border: 2px solid white; font-weight: bold;">
                        ${idx+1}
                    </div>
                `;
                container.appendChild(wrapper);
            };
            reader.readAsDataURL(file);
        });
    }

    function submitGalleryForm() {
        const form = document.getElementById('uploadGalleryForm');
        const fileInput = document.getElementById('galleryFileInputMulti');
        
        if (!fileInput.files || fileInput.files.length === 0) {
            alert('Harap pilih minimal 1 foto kegiatan terlebih dahulu.');
            return;
        }

        form.submit();
    }

    // Drag & drop support for upload modal
    window.addEventListener('DOMContentLoaded', () => {
        const dropzone = document.getElementById('galleryDropzone');
        if (dropzone) {
            dropzone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.style.borderColor = '#6c4ef6';
                dropzone.style.background = '#f0f4ff';
            });
            dropzone.addEventListener('dragleave', () => {
                dropzone.style.borderColor = '#c7d2fe';
                dropzone.style.background = '#f8faff';
            });
            dropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.style.borderColor = '#c7d2fe';
                dropzone.style.background = '#f8faff';
                const fileInput = document.getElementById('galleryFileInputMulti');
                if (e.dataTransfer.files.length > 0) {
                    // Assign dropped files
                    const dt = new DataTransfer();
                    Array.from(e.dataTransfer.files).forEach(f => dt.items.add(f));
                    fileInput.files = dt.files;
                    previewGalleryFiles(fileInput);
                }
            });
        }

        // Dark Mode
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