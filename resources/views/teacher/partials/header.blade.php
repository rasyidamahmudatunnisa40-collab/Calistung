<!-- Top Header Bar (Hamburger, Kelas Diampu, and Profile Dropdown) -->
<div class="d-flex justify-content-between align-items-center w-100 pb-3 mb-4 flex-wrap gap-3" style="border-bottom: 1px solid rgba(0,0,0,0.05);">
    <!-- Hamburger menu button -->
    <button id="sidebarToggle" class="btn p-0 border-0" style="background: none; font-size: 1.5rem; color: #1e293b;">
        <i class="bi bi-list"></i>
    </button>

    <!-- Right cluster: Kelas Diampu + Profile Dropdown, aligned on the same row -->
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <!-- Emerald "Kelas yang diampu" pill card -->
        <div class="kelas-info-card d-flex align-items-center gap-2 text-start shadow-sm" style="border: 1.5px solid #059669; background-color: #ecfdf5; border-radius: 14px; padding: 8px 16px 8px 10px;">
            <div class="d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; border-radius: 10px; background: rgba(5, 150, 105, 0.12); color: #059669; font-size: 1.2rem; flex-shrink: 0;">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div class="d-flex flex-column">
                <span class="kelas-info-label" style="font-size: 0.68rem; color: #475569; font-weight: 600; line-height: 1.1;">Kelas yang diampu</span>
                <span class="kelas-info-title fw-bold" style="font-size: 0.95rem; color: #0f172a; line-height: 1.2;">{{ $teacherClass ?? Auth::user()->kelas }}</span>
            </div>
        </div>

        <!-- Profile Dropdown -->
        <div class="user-profile-dropdown" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 6px 16px; display: flex; align-items: center; gap: 10px; cursor: pointer;">
            <!-- SVG Avatar matching the hijab teacher icon -->
            @if(Auth::user()->foto)
                <img
                    src="{{ asset('storage/' . Auth::user()->foto) }}"
                    alt="{{ Auth::user()->name }}"
                    class="avatar-img"
                    style="
                        width:42px;
                        height:42px;
                        border-radius:50%;
                        object-fit:cover;
                        border:2px solid #f1f5f9;
                        box-shadow:0 2px 8px rgba(0,0,0,.08);
                    ">
            @else
                <img
                    src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=a855f7&color=fff"
                    alt="{{ Auth::user()->name }}"
                    class="avatar-img"
                    style="
                        width:42px;
                        height:42px;
                        border-radius:50%;
                        object-fit:cover;
                        border:2px solid #f1f5f9;
                        box-shadow:0 2px 8px rgba(0,0,0,.08);
                    ">
            @endif
            <div class="d-flex flex-column align-items-start text-start">
                <span class="profile-name fw-bold" style="font-size: 0.88rem; color: #334155; line-height: 1.2;">{{ Auth::user()->name }}</span>
                <span class="profile-role d-flex align-items-center gap-1" style="font-size: 0.75rem; line-height: 1.2; color: #059669; font-weight: 600;">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e; display: inline-block;"></span>
                    Sedang Aktif
                </span>
            </div>
            <i class="bi bi-chevron-down ms-1" style="font-size: 0.75rem; color: #64748b;"></i>
        </div>
    </div>
</div>
