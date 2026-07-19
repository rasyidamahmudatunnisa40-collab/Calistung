<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Rumah Belajar Fatimah Az-Zahra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #5B4FCF;
            --primary-dark: #4338a8;
            --primary-light: #7C6FDF;
            --secondary: #F59E0B;
            --accent-teal: #0D9488;
            --accent-rose: #E11D48;

            --role-admin: #5B4FCF;
            --role-guru: #0D9488;
            --role-ortu: #E11D48;

            --bg: #F0EFF9;
            --card-bg: #FFFFFF;
            --text-primary: #1E1B4B;
            --text-muted: #64748B;
            --border: #E2E0F0;
            --input-bg: #F8F7FF;

            --active-color: #5B4FCF;
            --active-shadow: rgba(91,79,207,0.1);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .bg-scene {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
        }
        .bg-scene::before {
            content: '';
            position: absolute;
            width: 700px; height: 700px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(91,79,207,0.18) 0%, transparent 70%);
            top: -200px; left: -150px;
            animation: float1 12s ease-in-out infinite;
        }
        .bg-scene::after {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245,158,11,0.12) 0%, transparent 70%);
            bottom: -100px; right: -100px;
            animation: float2 15s ease-in-out infinite;
        }
        .bg-blob3 {
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(13,148,136,0.1) 0%, transparent 70%);
            bottom: 20%; left: 60%;
            animation: float3 18s ease-in-out infinite;
        }
        @keyframes float1 { 0%,100%{transform:translate(0,0)} 50%{transform:translate(40px,30px)} }
        @keyframes float2 { 0%,100%{transform:translate(0,0)} 50%{transform:translate(-30px,-40px)} }
        @keyframes float3 { 0%,100%{transform:translate(0,0)} 50%{transform:translate(20px,-25px)} }

        .bg-grid {
            position: fixed;
            inset: 0;
            z-index: 0;
            background-image: radial-gradient(circle, rgba(91,79,207,0.08) 1px, transparent 1px);
            background-size: 32px 32px;
        }

        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1060px;
            padding: 20px;
        }

        .login-card {
            background: var(--card-bg);
            border-radius: 28px;
            box-shadow: 0 30px 80px rgba(91,79,207,0.14), 0 0 0 1px rgba(91,79,207,0.06);
            overflow: hidden;
            display: flex;
            min-height: 620px;
        }

        .left-panel {
            flex: 0 0 44%;
            background: linear-gradient(145deg, #5B4FCF 0%, #7C3AED 50%, #4338a8 100%);
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute;
            width: 360px; height: 360px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
            top: -100px; right: -100px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 220px; height: 220px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
            bottom: -60px; left: -60px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 1;
        }
        .brand-logo {
            width: 60px; height: 60px;
            background: rgba(255,255,255,0.18);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            border: 2px solid rgba(255,255,255,0.25);
            overflow: hidden;
        }
        .brand-logo img { width: 100%; height: 100%; object-fit: contain; }
        .brand-logo-fallback {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            color: white;
        }
        .brand-text h4 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 500;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.7);
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin: 0;
        }
        .brand-text h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.15rem;
            color: white;
            margin: 0;
            line-height: 1.2;
        }

        .left-headline {
            margin-top: 40px;
            position: relative;
            z-index: 1;
        }
        .left-headline h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 2rem;
            color: white;
            line-height: 1.2;
            margin-bottom: 10px;
        }
        .left-headline .tagline {
            font-size: 0.88rem;
            color: rgba(255,255,255,0.75);
            line-height: 1.6;
            margin-bottom: 0;
        }

        .role-features {
            margin-top: 32px;
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .role-feature-item {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 14px;
            padding: 13px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            backdrop-filter: blur(4px);
            transition: background 0.2s;
        }
        .role-feature-item:hover { background: rgba(255,255,255,0.16); }
        .role-icon-badge {
            width: 38px; height: 38px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }
        .role-icon-badge.admin { background: rgba(91,79,207,0.5); }
        .role-icon-badge.guru  { background: rgba(13,148,136,0.5); }
        .role-icon-badge.ortu  { background: rgba(225,29,72,0.4); }
        .role-feature-info h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.82rem;
            color: white;
            margin: 0 0 2px;
        }
        .role-feature-info p {
            font-size: 0.73rem;
            color: rgba(255,255,255,0.65);
            margin: 0;
        }

        .security-note {
            margin-top: auto;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 14px;
            padding: 14px 16px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
            position: relative;
            z-index: 1;
        }
        .security-note i { color: var(--secondary); font-size: 1.1rem; flex-shrink: 0; margin-top: 1px; }
        .security-note p {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.7);
            margin: 0;
            line-height: 1.5;
        }

        .right-panel {
            flex: 1;
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header { margin-bottom: 28px; }
        .login-header h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.9rem;
            color: var(--text-primary);
            margin-bottom: 4px;
        }
        .login-header p {
            font-size: 0.88rem;
            color: var(--text-muted);
        }

        .role-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 28px;
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 6px;
        }
        .role-tab {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            padding: 10px 8px;
            border-radius: 12px;
            cursor: pointer;
            border: 2px solid transparent;
            background: transparent;
            transition: all 0.25s cubic-bezier(0.4,0,0.2,1);
            position: relative;
        }
        .role-tab .tab-icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            transition: all 0.25s;
        }
        .role-tab .tab-label {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            font-size: 0.72rem;
            transition: color 0.25s;
            color: var(--text-muted);
        }

        .role-tab[data-role="admin"] .tab-icon { background: rgba(91,79,207,0.1); color: var(--role-admin); }
        .role-tab[data-role="admin"].active {
            background: white;
            border-color: var(--role-admin);
            box-shadow: 0 4px 14px rgba(91,79,207,0.15);
        }
        .role-tab[data-role="admin"].active .tab-icon { background: var(--role-admin); color: white; }
        .role-tab[data-role="admin"].active .tab-label { color: var(--role-admin); }

        .role-tab[data-role="guru"] .tab-icon { background: rgba(13,148,136,0.1); color: var(--role-guru); }
        .role-tab[data-role="guru"].active {
            background: white;
            border-color: var(--role-guru);
            box-shadow: 0 4px 14px rgba(13,148,136,0.15);
        }
        .role-tab[data-role="guru"].active .tab-icon { background: var(--role-guru); color: white; }
        .role-tab[data-role="guru"].active .tab-label { color: var(--role-guru); }

        .role-tab[data-role="ortu"] .tab-icon { background: rgba(225,29,72,0.1); color: var(--role-ortu); }
        .role-tab[data-role="ortu"].active {
            background: white;
            border-color: var(--role-ortu);
            box-shadow: 0 4px 14px rgba(225,29,72,0.15);
        }
        .role-tab[data-role="ortu"].active .tab-icon { background: var(--role-ortu); color: white; }
        .role-tab[data-role="ortu"].active .tab-label { color: var(--role-ortu); }

        .role-desc-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border-radius: 10px;
            font-size: 0.78rem;
            font-weight: 500;
            margin-bottom: 22px;
            transition: all 0.3s;
        }
        .role-desc-bar.admin { background: rgba(91,79,207,0.08); color: var(--role-admin); }
        .role-desc-bar.guru  { background: rgba(13,148,136,0.08); color: var(--role-guru); }
        .role-desc-bar.ortu  { background: rgba(225,29,72,0.08); color: var(--role-ortu); }

        .field-group { margin-bottom: 16px; }
        .field-label {
            display: block;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            font-size: 0.8rem;
            color: var(--text-primary);
            margin-bottom: 6px;
        }
        .field-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .field-wrap .field-icon {
            position: absolute;
            left: 14px;
            color: var(--text-muted);
            font-size: 1rem;
            z-index: 2;
            pointer-events: none;
            transition: color 0.2s;
        }
        .field-wrap input {
            width: 100%;
            padding: 11px 44px;
            background: var(--input-bg);
            border: 1.5px solid var(--border);
            border-radius: 12px;
            font-size: 0.88rem;
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
            outline: none;
        }
        .field-wrap input::placeholder { color: #b0aac8; }
        .field-wrap input:focus {
            border-color: var(--active-color);
            background: white;
            box-shadow: 0 0 0 3px var(--active-shadow);
        }
        .toggle-pass {
            position: absolute;
            right: 14px;
            cursor: pointer;
            color: var(--text-muted);
            font-size: 1rem;
            z-index: 2;
            transition: color 0.2s;
        }
        .toggle-pass:hover { color: var(--text-primary); }

        .form-extras {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            margin-top: 4px;
        }
        .remember-label {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.82rem;
            color: var(--text-muted);
            cursor: pointer;
        }
        .remember-label input[type="checkbox"] {
            width: 16px; height: 16px;
            border-radius: 5px;
            accent-color: var(--primary);
            cursor: pointer;
        }
        .forgot-link {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--primary);
            text-decoration: none;
            transition: color 0.2s;
        }
        .forgot-link:hover { color: var(--primary-dark); }

        .btn-masuk {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s cubic-bezier(0.4,0,0.2,1);
            position: relative;
            overflow: hidden;
        }
        .btn-masuk::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0);
            transition: background 0.2s;
        }
        .btn-masuk:hover::before { background: rgba(255,255,255,0.1); }
        .btn-masuk:active { transform: scale(0.985); }
        .btn-masuk:disabled {
            opacity: 0.75;
            cursor: not-allowed;
            transform: none;
        }
        .btn-masuk i { font-size: 1.1rem; }

        .btn-masuk.admin { background: linear-gradient(135deg, #5B4FCF, #7C3AED); box-shadow: 0 6px 20px rgba(91,79,207,0.35); }
        .btn-masuk.guru  { background: linear-gradient(135deg, #0D9488, #059669); box-shadow: 0 6px 20px rgba(13,148,136,0.35); }
        .btn-masuk.ortu  { background: linear-gradient(135deg, #E11D48, #be123c); box-shadow: 0 6px 20px rgba(225,29,72,0.35); }

        /* Spinner loading */
        .spinner {
            width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,0.4);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            display: none;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .alert-custom {
            background: #FFF1F2;
            border: 1px solid #FECDD3;
            border-radius: 12px;
            padding: 10px 14px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 18px;
            font-size: 0.82rem;
            color: #9F1239;
        }

        @media (max-width: 768px) {
            .login-card { flex-direction: column; }
            .left-panel { flex: none; padding: 32px 28px; }
            .role-features { display: none; }
            .right-panel { padding: 32px 28px; }
            .left-headline h1 { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

<div class="bg-grid"></div>
<div class="bg-scene"><div class="bg-blob3"></div></div>

<div class="login-wrapper">
    <div class="login-card">

        <div class="left-panel">
            <div class="brand">
                <div class="brand-logo">
                    <img src="{{ asset('assets/images/logo/logo-rb.png') }}" alt="Logo"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <span class="brand-logo-fallback" style="display:none;">RB</span>
                </div>
                <div class="brand-text">
                    <h4>Rumah Belajar</h4>
                    <h2>Fatimah Az-Zahra</h2>
                </div>
            </div>

            <div class="left-headline">
                <h1>Selamat<br>Datang! 👋</h1>
                <p class="tagline">Sistem monitoring perkembangan anak calistung yang terintegrasi — pantau, catat, dan dukung tumbuh kembang si kecil.</p>
            </div>

            <div class="role-features">
                <div class="role-feature-item">
                    <div class="role-icon-badge admin">
                        <i class="bi bi-shield-check" style="color:white;"></i>
                    </div>
                    <div class="role-feature-info">
                        <h6>Admin</h6>
                        <p>Kelola data siswa, guru, dan laporan sistem</p>
                    </div>
                </div>
                <div class="role-feature-item">
                    <div class="role-icon-badge guru">
                        <i class="bi bi-person-workspace" style="color:white;"></i>
                    </div>
                    <div class="role-feature-info">
                        <h6>Guru</h6>
                        <p>Input penilaian & pantau progress belajar anak</p>
                    </div>
                </div>
                <div class="role-feature-item">
                    <div class="role-icon-badge ortu">
                        <i class="bi bi-people-fill" style="color:white;"></i>
                    </div>
                    <div class="role-feature-info">
                        <h6>Orang Tua</h6>
                        <p>Lihat perkembangan & laporan anak secara real-time</p>
                    </div>
                </div>
            </div>

            <div class="security-note">
                <i class="bi bi-shield-lock-fill"></i>
                <p>Data perkembangan anak tersimpan aman dan hanya dapat diakses oleh pihak berwenang.</p>
            </div>
        </div>

        <div class="right-panel">
            <div class="login-header">
                <h2>Masuk ke Sistem</h2>
                <p>Pilih peran Anda dan masukkan kredensial untuk melanjutkan</p>
            </div>

            <div class="role-tabs" id="roleTabs">
                <button type="button" class="role-tab" data-role="admin" onclick="selectRole('admin')">
                    <div class="tab-icon"><i class="bi bi-shield-check-fill"></i></div>
                    <span class="tab-label">Admin</span>
                </button>
                <button type="button" class="role-tab" data-role="guru" onclick="selectRole('guru')">
                    <div class="tab-icon"><i class="bi bi-person-workspace"></i></div>
                    <span class="tab-label">Guru</span>
                </button>
                <button type="button" class="role-tab" data-role="ortu" onclick="selectRole('ortu')">
                    <div class="tab-icon"><i class="bi bi-people-fill"></i></div>
                    <span class="tab-label">Orang Tua</span>
                </button>
            </div>

            <div class="role-desc-bar admin" id="roleDesc">
                <i class="bi bi-info-circle-fill"></i>
                <span id="roleDescText">Login sebagai <strong>Admin</strong> — akses penuh ke seluruh fitur sistem</span>
            </div>

            <form action="{{ route('login.attempt') }}" method="POST" id="loginForm">
                @csrf
                <input type="hidden" name="role" id="roleInput" value="admin">

                <div id="alertContainer">
                    @if ($errors->any())
                        <div class="alert-custom">
                            <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                            <div>
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert-custom">
                            <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                            <div>{!! session('error') !!}</div>
                        </div>
                    @endif
                </div>

                <div class="field-group">
                    <label class="field-label" for="email">Email</label>
                    <div class="field-wrap">
                        <i class="bi bi-envelope field-icon"></i>
                        <input type="email" id="email" name="email"
                               placeholder="Masukkan email Anda"
                               value="{{ old('email') }}"
                               autocomplete="email"
                               required>
                    </div>
                </div>

                <div class="field-group">
                    <label class="field-label" for="password">Password</label>
                    <div class="field-wrap">
                        <i class="bi bi-lock field-icon"></i>
                        <input type="password" id="password" name="password"
                               placeholder="Masukkan password Anda"
                               autocomplete="current-password"
                               required>
                        <i class="bi bi-eye-slash toggle-pass" id="togglePass" role="button" aria-label="Tampilkan password"></i>
                    </div>
                </div>

                <div class="form-extras">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        Ingat saya
                    </label>
                    <a href="#" class="forgot-link">Lupa password?</a>
                </div>

                <button type="submit" class="btn-masuk admin" id="btnMasuk">
                    <div class="spinner" id="btnSpinner"></div>
                    <i class="bi bi-box-arrow-in-right" id="btnIcon"></i>
                    <span id="btnText">Masuk sebagai Admin</span>
                </button>
            </form>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const roleConfig = {
        admin: {
            desc: 'Login sebagai <strong>Admin</strong> — akses penuh ke seluruh fitur sistem',
            btnText: 'Masuk sebagai Admin',
            color: '#5B4FCF',
            shadow: 'rgba(91,79,207,0.1)',
        },
        guru: {
            desc: 'Login sebagai <strong>Guru</strong> — kelola penilaian dan progress siswa',
            btnText: 'Masuk sebagai Guru',
            color: '#0D9488',
            shadow: 'rgba(13,148,136,0.1)',
        },
        ortu: {
            desc: 'Login sebagai <strong>Orang Tua</strong> — pantau perkembangan buah hati Anda',
            btnText: 'Masuk sebagai Orang Tua',
            color: '#E11D48',
            shadow: 'rgba(225,29,72,0.1)',
        },
    };

    let currentRole = 'admin';
    let isSubmitting = false;

    function selectRole(role) {
        if (currentRole === role) return;
        currentRole = role;

        // Bersihkan alert lama saat ganti role
        document.getElementById('alertContainer').innerHTML = '';

        // Update tabs
        document.querySelectorAll('.role-tab').forEach(t => t.classList.remove('active'));
        document.querySelector(`.role-tab[data-role="${role}"]`).classList.add('active');

        // Update hidden input
        document.getElementById('roleInput').value = role;

        // Update desc bar
        const desc = document.getElementById('roleDesc');
        desc.className = `role-desc-bar ${role}`;
        document.getElementById('roleDescText').innerHTML = roleConfig[role].desc;

        // Update button
        const btn = document.getElementById('btnMasuk');
        btn.className = `btn-masuk ${role}`;
        document.getElementById('btnText').textContent = roleConfig[role].btnText;

        // Update CSS vars untuk focus warna input
        document.documentElement.style.setProperty('--active-color', roleConfig[role].color);
        document.documentElement.style.setProperty('--active-shadow', roleConfig[role].shadow);
    }

    // Password toggle
    document.getElementById('togglePass').addEventListener('click', function () {
        const pw = document.getElementById('password');
        const isHidden = pw.type === 'password';
        pw.type = isHidden ? 'text' : 'password';
        this.classList.toggle('bi-eye', isHidden);
        this.classList.toggle('bi-eye-slash', !isHidden);
    });

    // Submit protection: cegah double-submit
    document.getElementById('loginForm').addEventListener('submit', function (e) {
        if (isSubmitting) {
            e.preventDefault();
            return;
        }
        isSubmitting = true;

        const btn = document.getElementById('btnMasuk');
        const spinner = document.getElementById('btnSpinner');
        const icon = document.getElementById('btnIcon');
        const text = document.getElementById('btnText');

        btn.disabled = true;
        spinner.style.display = 'block';
        icon.style.display = 'none';
        text.textContent = 'Memproses...';
    });

    // Jika user menekan tombol back dari halaman lain,
    // browser bisa restore halaman dari cache (bfcache).
    // Reset state submit agar form bisa dipakai lagi.
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) {
            isSubmitting = false;
            const btn = document.getElementById('btnMasuk');
            const spinner = document.getElementById('btnSpinner');
            const icon = document.getElementById('btnIcon');
            btn.disabled = false;
            spinner.style.display = 'none';
            icon.style.display = '';
            document.getElementById('btnText').textContent = roleConfig[currentRole].btnText;
        }
    });

    // Init: set tab admin aktif tanpa trigger selectRole yang clear alert,
    // karena alert dari server (jika ada) sudah di-render Blade.
    // Gunakan fungsi terpisah untuk init agar tidak clash.
    (function initPage() {
        // Ambil role dari session lama jika ada (opsional, bisa dihapus)
        const savedRole = 'admin'; // default

        document.querySelector(`.role-tab[data-role="${savedRole}"]`).classList.add('active');
        document.getElementById('roleInput').value = savedRole;
        document.documentElement.style.setProperty('--active-color', roleConfig[savedRole].color);
        document.documentElement.style.setProperty('--active-shadow', roleConfig[savedRole].shadow);
        currentRole = savedRole;
    })();
</script>
</body>
</html>