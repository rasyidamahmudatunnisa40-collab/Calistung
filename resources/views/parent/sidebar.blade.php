<aside id="parentSidebar" class="fixed w-64 h-screen bg-white border-r border-gray-200 flex flex-col shadow-2xl z-50 overflow-y-auto overflow-x-hidden text-gray-800" style="transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);">
    <!-- Tombol close (hanya terlihat di mobile) -->
    <button class="sidebar-close-btn" id="parentSidebarCloseBtn" aria-label="Tutup Sidebar">
        <i class="fa-solid fa-xmark"></i>
    </button>
    <div class="relative p-6 pt-8 pb-10 overflow-hidden sidebar-brand-wrapper">
        <!-- Background Wavy Shape & Stars -->
        <div class="absolute inset-0 bg-gradient-to-br from-[#4f46e5] to-[#3730a3]"></div>
        <i class="fa-solid fa-sparkles absolute top-4 right-10 text-purple-300/40 text-sm"></i>
        <i class="fa-solid fa-star absolute top-8 right-4 text-purple-300/30 text-lg"></i>
        <i class="fa-regular fa-star absolute top-2 right-16 text-purple-300/20 text-xs"></i>
        
        <!-- Wavy Bottom Border -->
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none translate-y-[1px]">
            <svg class="relative block w-[calc(100%+1.3px)] h-[20px]" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="fill-white"></path>
            </svg>
        </div>

        <div class="flex items-center gap-3 relative z-10 w-full">
            <div class="bg-white p-1 rounded-xl flex items-center justify-center flex-shrink-0" style="width: 48px; height: 48px; border: 1.5px solid rgba(255,255,255,0.25);">
                <img src="{{ asset('assets/images/logo/logo-rb.png') }}" alt="Logo" class="w-full h-full object-contain">
            </div>
            <div class="leading-tight text-left select-none sidebar-brand-text">
                <span class="block text-[10px] font-extrabold tracking-widest text-purple-200 uppercase leading-none">RUMAH BELAJAR</span>
                <span class="block text-sm font-bold text-white leading-tight mt-1">Fatimah Az-Zahra</span>
            </div>
        </div>
    </div>
    
    <nav class="flex-1 px-4 space-y-1 mt-6">
        <a href="{{ route('parent.dashboard') }}" class="flex items-center gap-3 p-3 rounded-xl text-sm transition {{ request()->routeIs('parent.dashboard') ? 'bg-[#4f46e5] text-white font-medium shadow-md shadow-indigo-900/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fa-solid fa-house text-sm {{ request()->routeIs('parent.dashboard') ? 'text-white' : 'text-gray-400' }}"></i> Beranda
        </a>
        <a href="{{ route('parent.student_profile') }}" class="flex items-center gap-3 p-3 rounded-xl text-sm transition {{ request()->routeIs('parent.student_profile') ? 'bg-[#4f46e5] text-white font-medium shadow-md shadow-indigo-900/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fa-solid fa-user-graduate text-sm {{ request()->routeIs('parent.student_profile') ? 'text-white' : 'text-gray-400' }}"></i> Profil Anak
        </a>
        <a href="{{ route('parent.reports') }}" class="flex items-center gap-3 p-3 rounded-xl text-sm transition {{ request()->routeIs('parent.reports') ? 'bg-[#4f46e5] text-white font-medium shadow-md shadow-indigo-900/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fa-solid fa-clock-rotate-left text-sm {{ request()->routeIs('parent.reports') ? 'text-white' : 'text-gray-400' }}"></i> Laporan Perkembangan
        </a>
        <a href="{{ route('parent.gallery') }}" class="flex items-center gap-3 p-3 rounded-xl text-sm transition {{ request()->routeIs('parent.gallery') ? 'bg-[#4f46e5] text-white font-medium shadow-md shadow-indigo-900/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fa-solid fa-images text-sm {{ request()->routeIs('parent.gallery') ? 'text-white' : 'text-gray-400' }}"></i> Foto Kegiatan
        </a>
        <a href="{{ route('parent.payments') }}" class="flex items-center gap-3 p-3 rounded-xl text-sm transition {{ request()->routeIs('parent.payments') ? 'bg-[#4f46e5] text-white font-medium shadow-md shadow-indigo-900/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fa-solid fa-money-bill-wave text-sm {{ request()->routeIs('parent.payments') ? 'text-white' : 'text-gray-400' }}"></i> Pembayaran
        </a>
        <a href="{{ route('logout') }}" class="flex items-center gap-3 p-3 text-red-500 hover:bg-red-50 rounded-xl text-sm transition pt-4">
            <i class="fa-solid fa-right-from-bracket text-sm"></i> Logout
        </a>
    </nav>

    @php
        $sidebarTeacher = null;
        $waUrl = '#';
        if (isset($activeStudent) && $activeStudent) {
            $sidebarTeacher = \App\Models\User::where('role', 'teacher')
                ->where('kelas', $activeStudent->class_group)
                ->first();
            
            if ($sidebarTeacher && $sidebarTeacher->no_wa) {
                $phoneNum = preg_replace('/[^0-9]/', '', $sidebarTeacher->no_wa);
                if (strpos($phoneNum, '0') === 0) {
                    $phoneNum = '62' . substr($phoneNum, 1);
                }
                $waUrl = "https://wa.me/" . $phoneNum . "?text=" . rawurlencode("Halo Guru " . $sidebarTeacher->name . ", saya orang tua dari " . $activeStudent->name . " ingin bertanya...");
            }
        }
    @endphp

    <div class="p-4 m-4 bg-indigo-50 border border-indigo-100 rounded-2xl text-center">
        <p class="text-xs text-indigo-800 mb-2 font-medium">Butuh bantuan?</p>
        @if($sidebarTeacher)
            <p class="text-[11px] text-indigo-600/80 mb-3">Guru Kelas: <strong>{{ $sidebarTeacher->name }}</strong></p>
            @if($sidebarTeacher->no_wa)
                <a href="{{ $waUrl }}" target="_blank" class="block w-full py-2 bg-[#4f46e5] hover:bg-[#4338ca] text-white text-xs font-semibold rounded-xl shadow transition">
                    <i class="fa-brands fa-whatsapp mr-1 text-sm"></i> Hubungi Sekarang
                </a>
            @else
                <button disabled class="block w-full py-2 bg-gray-300 text-gray-500 text-xs font-semibold rounded-xl cursor-not-allowed">
                    No. WA Belum Ada
                </button>
            @endif
        @else
            <p class="text-[11px] text-red-500 mb-3">Guru kelas belum terdaftar</p>
            <button disabled class="block w-full py-2 bg-gray-300 text-gray-500 text-xs font-semibold rounded-xl cursor-not-allowed">
                Tidak Tersedia
            </button>
        @endif
    </div>
</aside>

<!-- CSS Responsive & Hamburger Global -->
<link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}?v={{ time() }}">

<!-- Overlay element for mobile drawer -->
<div class="sidebar-overlay" id="parentOverlay"></div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Assign ID #parentMain to <main>
    const main = document.querySelector('main');
    if (main) {
        main.id = 'parentMain';
    }

    // 2. Insert Hamburger Button dynamically into the <header> inside <main>
    const header = document.querySelector('main header');
    if (header) {
        // Check if hamburger button already exists to prevent duplicate insertion
        if (!document.getElementById('parentSidebarToggle')) {
            const btn = document.createElement('button');
            btn.className = 'hamburger-btn mr-3';
            btn.id = 'parentSidebarToggle';
            btn.type = 'button';
            btn.innerHTML = '<i class="fa-solid fa-bars"></i>';
            
            // Insert as the first child of header
            header.insertBefore(btn, header.firstChild);

            // Open/Toggle sidebar event (mobile and desktop)
            btn.addEventListener('click', () => {
                const sidebar = document.getElementById('parentSidebar');
                const overlay = document.getElementById('parentOverlay');
                if (window.innerWidth <= 991) {
                    if (sidebar && overlay) {
                        sidebar.classList.toggle('mobile-open');
                        overlay.classList.toggle('active');
                    }
                } else {
                    if (sidebar && main) {
                        sidebar.classList.toggle('collapsed-desktop');
                        main.classList.toggle('collapsed-desktop');
                    }
                }
            });
        }
    }

    // 3. Close button inside sidebar event
    const closeBtn = document.getElementById('parentSidebarCloseBtn');
    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            const sidebar = document.getElementById('parentSidebar');
            const overlay = document.getElementById('parentOverlay');
            if (sidebar && overlay) {
                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('active');
            }
        });
    }

    // 4. Click overlay to close event
    const overlay = document.getElementById('parentOverlay');
    if (overlay) {
        overlay.addEventListener('click', () => {
            const sidebar = document.getElementById('parentSidebar');
            if (sidebar) {
                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('active');
            }
        });
    }
});
</script>
