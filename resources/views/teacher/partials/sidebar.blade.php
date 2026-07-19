<aside class="sidebar" id="sidebar">
    <!-- Tombol close sidebar (hanya terlihat di mobile) -->
    <button class="sidebar-close-btn" id="sidebarCloseBtn" aria-label="Tutup Sidebar">
        <i class="bi bi-x-lg"></i>
    </button>
    <div>
        <!-- Sidebar Brand -->
        <div class="sidebar-brand-wrapper" style="position: relative;">
            <div class="sidebar-brand" style="position: relative;">
                <img src="{{ asset('assets/images/logo/logo-rb.png') }}" alt="Logo" class="sidebar-brand-img">
                <div class="sidebar-brand-text select-none text-left">
                    <span style="font-size: 10px; display: block; font-weight: 800; letter-spacing: 0.1em; color: rgba(224, 231, 255, 0.9); line-height: 1.2;">RUMAH BELAJAR</span>
                    <span style="font-size: 14px; display: block; font-weight: 700; color: #ffffff; margin-top: 2px; line-height: 1.2;">Fatimah Az-Zahra</span>
                </div>
                <!-- Dekorasi bintang: cukup satu, kecil, di pojok agar tidak menutupi teks -->
                <i class="bi bi-star-fill sidebar-brand-star" aria-hidden="true"></i>
            </div>
        </div>
        <!-- Sidebar Menu -->
        <ul class="sidebar-menu">
            <li class="sidebar-item {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                <a href="{{ route('teacher.dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span class="sidebar-item-text">Dashboard</span>
                </a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('teacher.progress*') ? 'active' : '' }}">
                <a href="{{ route('teacher.progress') }}">
                    <i class="bi bi-bar-chart-line-fill"></i>
                    <span class="sidebar-item-text">Perkembangan</span>
                </a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('teacher.attendance') ? 'active' : '' }}">
                <a href="{{ route('teacher.attendance') }}">
                    <i class="bi bi-calendar-check-fill"></i>
                    <span class="sidebar-item-text">Absensi</span>
                </a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('teacher.gallery') ? 'active' : '' }}">
                <a href="{{ route('teacher.gallery') }}">
                    <i class="bi bi-camera-fill"></i>
                    <span class="sidebar-item-text">Foto Kegiatan</span>
                </a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('teacher.reports') ? 'active' : '' }}">
                <a href="{{ route('teacher.reports') }}">
                    <i class="bi bi-file-earmark-text-fill"></i>
                    <span class="sidebar-item-text">Laporan</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="pb-3">
        <!-- Mode Gelap Toggle -->
        <button class="sidebar-toggle-btn mb-1" id="themeToggleBtn">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-moon-fill" id="themeToggleIcon"></i>
                <span class="sidebar-item-text" id="themeToggleText">Mode Gelap</span>
            </div>
            <div id="themeToggleTrack">
                <div id="themeToggleThumb"></div>
            </div>
        </button>

        <!-- Divider -->
        <div class="sidebar-bottom-divider"></div>

        <!-- Logout -->
        <a href="{{ route('logout') }}" class="sidebar-logout-btn">
            <i class="bi bi-box-arrow-right"></i>
            <span class="sidebar-item-text">Keluar</span>
        </a>
    </div>
</aside>

<!-- CSS Responsive & Hamburger Global -->
<link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}?v={{ time() }}">

<!-- Perbaikan tampilan bintang dekoratif pada logo sidebar (warna & bentuk saja, elemen lain tidak diubah) -->
<style>
    .sidebar-brand-star {
        position: absolute;
        top: -5px;
        right: -6px;
        font-size: 10px;
        color: #fde68a;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
        opacity: 0.85;
        pointer-events: none;
        line-height: 1;
        z-index: 1;
    }

    /* Rapikan tampilan ikon menu sidebar (ukuran, jarak, keselarasan) tanpa mengubah link/route */
    .sidebar-menu .sidebar-item > a {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .sidebar-menu .sidebar-item > a > i {
        width: 20px;
        height: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
        line-height: 1;
        transition: transform .15s ease, color .15s ease;
    }
    .sidebar-menu .sidebar-item > a:hover > i {
        transform: translateY(-1px) scale(1.05);
    }
    .sidebar-menu .sidebar-item.active > a > i {
        color: #ffffff;
    }
    .sidebar-toggle-btn i,
    .sidebar-logout-btn i {
        width: 20px;
        height: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
        line-height: 1;
    }
    .sidebar-close-btn i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }
</style>

<!-- Overlay element for mobile drawer -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
    const overlay = document.getElementById('sidebarOverlay');

    function toggleMobileSidebar() {
        sidebar.classList.toggle('mobile-open');
        overlay.classList.toggle('active');
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', (e) => {
            if (window.innerWidth <= 991) {
                e.preventDefault();
                toggleMobileSidebar();
            }
        });
    }

    if (sidebarCloseBtn) {
        sidebarCloseBtn.addEventListener('click', toggleMobileSidebar);
    }

    if (overlay) {
        overlay.addEventListener('click', toggleMobileSidebar);
    }
});
</script>