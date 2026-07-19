<aside id="adminSidebar" class="fixed w-64 h-screen bg-white border-r border-gray-200 flex flex-col shadow-2xl z-50 overflow-y-auto overflow-x-hidden text-gray-800" style="transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);">
    <!-- Tombol close (hanya terlihat di mobile) -->
    <button class="sidebar-close-btn" id="adminSidebarCloseBtn" aria-label="Tutup Sidebar">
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
    
    <nav class="flex-1 px-4 space-y-1 mt-6 overflow-y-auto">
        <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Utama</p>
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 p-3 rounded-xl text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#4f46e5] text-white font-medium shadow-md shadow-indigo-900/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fa-solid fa-chart-pie text-sm {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-gray-400' }}"></i> Dashboard
            
        </a>
        
        <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider pt-4 mb-2">Kelola Data</p>
        <a href="{{ route('admin.students') }}" class="flex items-center gap-3 p-3 rounded-xl text-sm transition {{ request()->routeIs('admin.students') ? 'bg-[#4f46e5] text-white font-medium shadow-md shadow-indigo-900/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fa-solid fa-children text-sm {{ request()->routeIs('admin.students') ? 'text-white' : 'text-gray-400' }}"></i> Data Anak / Siswa
        </a>
        <a href="{{ route('admin.teachers') }}" class="flex items-center gap-3 p-3 rounded-xl text-sm transition {{ request()->routeIs('admin.teachers') ? 'bg-[#4f46e5] text-white font-medium shadow-md shadow-indigo-900/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fa-solid fa-chalkboard-user text-sm {{ request()->routeIs('admin.teachers') ? 'text-white' : 'text-gray-400' }}"></i> Data Guru Pengajar
        </a>
        <a href="{{ route('admin.parents') }}" class="flex items-center gap-3 p-3 rounded-xl text-sm transition {{ request()->routeIs('admin.parents') ? 'bg-[#4f46e5] text-white font-medium shadow-md shadow-indigo-900/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fa-solid fa-users text-sm {{ request()->routeIs('admin.parents') ? 'text-white' : 'text-gray-400' }}"></i> Data Orang Tua
        </a>

        <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider pt-4 mb-2">Monitoring</p>
        <!-- Status Pembayaran (With Submenu) -->
        <div class="space-y-1">
            <a href="javascript:void(0)" onclick="togglePaymentSubmenu(event)" class="w-full flex items-center justify-between p-3 rounded-xl text-sm transition {{ (request()->routeIs('admin.payments') || request()->routeIs('admin.payment_history')) ? 'bg-[#4f46e5] text-white font-medium shadow-md shadow-indigo-900/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <span class="flex items-center gap-3">
                    <i class="fa-solid fa-wallet text-sm {{ (request()->routeIs('admin.payments') || request()->routeIs('admin.payment_history')) ? 'text-white' : 'text-gray-400' }}"></i>
                    <span>Status Pembayaran</span>
                </span>
                <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200 {{ (request()->routeIs('admin.payments') || request()->routeIs('admin.payment_history')) ? 'rotate-180' : '' }}" id="paymentSubmenuArrow"></i>
            </a>
            
            <div id="paymentSubmenu" class="pl-6 pr-2 py-1 space-y-1 transition-all duration-300 {{ (request()->routeIs('admin.payments') || request()->routeIs('admin.payment_history')) ? '' : 'hidden' }}">
                <a href="{{ route('admin.payments') }}" class="flex items-center gap-2.5 p-2 rounded-lg text-xs transition {{ request()->routeIs('admin.payments') ? 'text-[#4f46e5] font-semibold dark:text-indigo-400' : 'text-gray-500 hover:text-gray-800' }}">
                    <i class="fa-solid fa-circle text-[5px] {{ request()->routeIs('admin.payments') ? 'text-[#4f46e5]' : 'text-gray-300' }}"></i>
                    <span>Status Pembayaran</span>
                </a>
                <a href="{{ route('admin.payment_history') }}" class="flex items-center gap-2.5 p-2 rounded-lg text-xs transition {{ request()->routeIs('admin.payment_history') ? 'text-[#4f46e5] font-semibold dark:text-indigo-400' : 'text-gray-500 hover:text-gray-800' }}">
                    <i class="fa-solid fa-circle text-[5px] {{ request()->routeIs('admin.payment_history') ? 'text-[#4f46e5]' : 'text-gray-300' }}"></i>
                    <span>Riwayat Pembayaran</span>
                </a>
            </div>
        </div>
        <a href="{{ route('admin.validations') }}" class="flex items-center gap-3 p-3 rounded-xl text-sm transition {{ request()->routeIs('admin.validations') ? 'bg-[#4f46e5] text-white font-medium shadow-md shadow-indigo-900/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} flex justify-between items-center">
            <span class="flex items-center gap-3">
                <i class="fa-solid fa-file-signature text-sm {{ request()->routeIs('admin.validations') ? 'text-white' : 'text-gray-400' }}"></i> Validasi Laporan
            </span>
            <span class="bg-amber-500 text-[10px] font-bold px-2 py-0.5 rounded-full text-slate-900">
                {{ \App\Models\StudentProgress::where('parent_status', 'Belum Validasi')->count() }}
            </span>
        </a>
        <a href="{{ route('admin.reports') }}" class="flex items-center gap-3 p-3 rounded-xl text-sm transition {{ request()->routeIs('admin.reports') ? 'bg-[#4f46e5] text-white font-medium shadow-md shadow-indigo-900/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fa-solid fa-chart-line text-sm {{ request()->routeIs('admin.reports') ? 'text-white' : 'text-gray-400' }}"></i> Laporan Perkembangan
        </a>
    </nav>

    <div class="p-4 border-t border-gray-100">
        <a href="{{ route('logout') }}" class="w-full flex items-center gap-3 p-3 text-red-500 hover:bg-red-50 rounded-xl text-sm transition font-semibold">
            <i class="fa-solid fa-right-from-bracket text-sm"></i> Keluar
        </a>
    </div>
</aside>

<!-- CSS Responsive & Hamburger Global -->
<link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}?v={{ time() }}">

<!-- Overlay element for mobile drawer -->
<div class="sidebar-overlay" id="adminOverlay"></div>

<script>
function togglePaymentSubmenu(event) {
    event.preventDefault();
    const submenu = document.getElementById('paymentSubmenu');
    const arrow = document.getElementById('paymentSubmenuArrow');
    if (submenu && arrow) {
        submenu.classList.toggle('hidden');
        arrow.classList.toggle('rotate-180');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // 1. Assign ID #adminMain to <main>
    const main = document.querySelector('main');
    if (main) {
        main.id = 'adminMain';
    }

    // 2. Insert Hamburger Button dynamically into the <header> inside <main>
    const header = document.querySelector('main header');
    if (header) {
        // Check if hamburger button already exists to prevent duplicate insertion
        if (!document.getElementById('adminSidebarToggle')) {
            const btn = document.createElement('button');
            btn.className = 'hamburger-btn mr-3';
            btn.id = 'adminSidebarToggle';
            btn.type = 'button';
            btn.innerHTML = '<i class="fa-solid fa-bars"></i>';
            
            // Insert as the first child of header
            header.insertBefore(btn, header.firstChild);

            // Open/Toggle sidebar event (mobile and desktop)
            btn.addEventListener('click', () => {
                const sidebar = document.getElementById('adminSidebar');
                const overlay = document.getElementById('adminOverlay');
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
    const closeBtn = document.getElementById('adminSidebarCloseBtn');
    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('adminOverlay');
            if (sidebar && overlay) {
                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('active');
            }
        });
    }

    // 4. Click overlay to close event
    const overlay = document.getElementById('adminOverlay');
    if (overlay) {
        overlay.addEventListener('click', () => {
            const sidebar = document.getElementById('adminSidebar');
            if (sidebar) {
                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('active');
            }
        });
    }
});
</script>
