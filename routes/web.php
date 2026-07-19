<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\AutoLoginMiddleware;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

// Tampilkan halaman login (GET) — sebelumnya tidak ada route ini,
// sehingga akses langsung/refresh ke /login menghasilkan 405.
Route::get('/login', function () {
    if (Auth::check()) {
        return redirect()->route('login.redirect');
    }
    return view('auth.login');
})->name('login');

// Proses login (POST)
Route::post('/login', function (Request $request) {
    // 1. Validasi input dasar
    $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
        'role'     => ['required', 'in:admin,guru,ortu'],
    ]);

    // Mapping role form ke database
    $roleMap = [
        'admin' => 'admin',
        'guru'  => 'teacher',
        'ortu'  => 'parent',
    ];

    // Untuk pesan error yang enak dibaca pengguna
    $roleLabel = [
        'admin'   => 'Admin',
        'guru'    => 'Guru',
        'ortu'    => 'Orang Tua',
        'teacher' => 'Guru',
        'parent'  => 'Orang Tua',
    ];

    $inputRole       = $request->input('role', 'admin');
    $expectedDbRole  = $roleMap[$inputRole] ?? null;    

    //Cari user berdasarkan email
   $user = \App\Models\User::query()->where('email', $request->input('email'))->first();
    // JIKA EMAIL TIDAK TERDAFTAR
    if (!$user) {
        return back()->withErrors([
            'email' => 'Akun dengan email ini tidak terdaftar di sistem kami.',
        ])->onlyInput('email');
    }

    // JIKA EMAIL ADA, TAPI ROLE TIDAK COCOK DENGAN YANG DIPILIH DI TAB UI
    if ($user->role !== $expectedDbRole) {
        $selectedRoleName = $roleLabel[$inputRole] ?? ucfirst($inputRole);
        $actualRoleName   = $roleLabel[$user->role] ?? ucfirst($user->role);

        return back()
            ->with('error', "Gagal masuk sebagai {$selectedRoleName}. Akun dengan email tersebut terdaftar dengan peran sebagai: {$actualRoleName}.")
            ->onlyInput('email');
    }

    // JIKA AKUN GURU TIDAK AKTIF
    if ($user->role === 'teacher' && $user->status !== 'Aktif') {
        return back()->withErrors([
            'email' => 'Akun Anda telah dinonaktifkan. Silakan hubungi Administrator.',
        ])->onlyInput('email');
    }

    //Redirect berdasarkan role setelah login berhasil
    if (Auth::attempt($request->only('email', 'password'), 
        $request->filled('remember'))) {
        $request->session()->regenerate();

        return match ($user->role) {
            'admin'  => redirect()->route('admin.dashboard'),
            'parent' => redirect()->route('parent.dashboard'),
            default  => redirect()->route('teacher.dashboard'),
        };
    }

    // JIKA PASSWORD SALAH
    return back()->withErrors([
        'email' => 'Kombinasi email dan password tidak sesuai.',
    ])->onlyInput('email');
})->name('login.attempt');

// Redirect helper sesuai role, dipakai saat user yang sudah login mengakses /login
        Route::get('/redirect', function () {
    $role = Auth::user()->role ?? null;

    return match ($role) {
        'admin'  => redirect()->route('admin.dashboard'),
        'parent' => redirect()->route('parent.dashboard'),
        'teacher' => redirect()->route('teacher.dashboard'),
        default  => redirect()->route('login'),
    };
})->middleware('auth')->name('login.redirect');

Route::get('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');


// Proteksi Fitur Dashboard Utama
Route::middleware(['auth', AutoLoginMiddleware::class])->group(function () {

    // Teacher Routes (Dashboard Guru)
    Route::prefix('dashboard/guru')->name('teacher.')->group(function () {
        Route::get('/', [TeacherDashboardController::class, 'index'])->name('dashboard');
        Route::get('/perkembangan', [TeacherDashboardController::class, 'progress'])->name('progress');
        Route::get('/perkembangan/input', [TeacherDashboardController::class, 'progressInput'])->name('progress.input');
        Route::post('/perkembangan/store', [TeacherDashboardController::class, 'storeProgress'])->name('progress.store');
        Route::get('/absensi', [TeacherDashboardController::class, 'attendance'])->name('attendance');
        Route::get('/absensi/get', [TeacherDashboardController::class, 'getAttendance'])->name('attendance.get');
        Route::post('/absensi/store', [TeacherDashboardController::class, 'storeAttendance'])->name('attendance.store');
        Route::get('/laporan', [TeacherDashboardController::class, 'reports'])->name('reports');
        Route::get('/foto', [TeacherDashboardController::class, 'gallery'])->name('gallery');
        Route::post('/foto/store', [TeacherDashboardController::class, 'storeGallery'])->name('gallery.store');
    });

    // Parent Routes (Dashboard Orang Tua)
    Route::prefix('dashboard/orang-tua')->name('parent.')->group(function () {
        Route::get('/', [ParentController::class, 'dashboard'])->name('dashboard');
        Route::get('/laporan', [ParentController::class, 'reports'])->name('reports');
        Route::get('/profil-anak', [ParentController::class, 'studentProfile'])
    ->name('student_profile');
        Route::post('/profil-anak/update-photo/{id}', [ParentController::class, 'updateStudentPhoto'])
    ->name('student_profile.update_photo');
        Route::get('/riwayat', function () {
            return redirect()->route('parent.reports');
        })->name('history');
        Route::get('/foto', [ParentController::class, 'gallery'])->name('gallery');
        Route::get('/pembayaran', [ParentController::class, 'payments'])->name('payments');
        Route::post('/pembayaran/store', [ParentController::class, 'storePaymentProof'])->name('payments.store');
        Route::post('/laporan/validate/{id}', [ParentController::class, 'validateReport'])->name('reports.validate');
    });

    // Admin Routes (Panel Management Control)
    Route::prefix('dashboard/admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        // Kelola Data Siswa
        Route::get('/siswa', [AdminController::class, 'students'])->name('students');
        Route::post('/siswa/store', [AdminController::class, 'storeStudent'])->name('students.store');
        Route::post('/siswa/update/{id}', [AdminController::class, 'updateStudent'])->name('students.update');
        Route::post('/siswa/delete/{id}', [AdminController::class, 'deleteStudent'])->name('students.delete');
        Route::post('/siswa/toggle-status/{id}', [AdminController::class, 'toggleStudentStatus'])->name('students.toggle-status');

        // Kelola Data Guru
        Route::get('/guru', [AdminController::class, 'teachers'])->name('teachers');
        Route::post('/guru/store', [AdminController::class, 'storeTeacher'])->name('teachers.store');
        Route::post('/guru/update/{id}', [AdminController::class, 'updateTeacher'])->name('teachers.update');
        Route::post('/guru/delete/{id}', [AdminController::class, 'deleteTeacher'])->name('teachers.delete');
        Route::post('/guru/toggle-status/{id}', [AdminController::class, 'toggleTeacherStatus'])->name('teachers.toggle-status');

        // Kelola Data Orang Tua / Wali
        Route::get('/orang-tua', [AdminController::class, 'parents'])->name('parents');
        Route::post('/orang-tua/store', [AdminController::class, 'storeParent'])->name('parents.store');
        Route::post('/orang-tua/update/{id}', [AdminController::class, 'updateParent'])->name('parents.update');
        Route::post('/orang-tua/delete/{id}', [AdminController::class, 'deleteParent'])->name('parents.delete');
        Route::post('/orang-tua/toggle-status/{id}', [AdminController::class, 'toggleParentStatus'])->name('parents.toggle-status');

        // Monitoring Kas & Validasi SPP
        Route::get('/pembayaran', [AdminController::class, 'payments'])->name('payments');
        Route::get('/riwayat-pembayaran', [AdminController::class, 'paymentHistory'])->name('payment_history');
        Route::post('/pembayaran/validate/{id}', [AdminController::class, 'validatePayment'])->name('payments.validate');
        Route::post('/pembayaran/reject/{id}', [AdminController::class, 'rejectPayment'])->name('payments.reject');

        // Validasi Evaluasi Laporan Calistung Anak
        Route::get('/validasi', [AdminController::class, 'validations'])->name('validations');
        Route::post('/validasi/update/{id}', [AdminController::class, 'updateReportStatus'])->name('validations.update');
        Route::post('/validasi/delete/{id}', [AdminController::class, 'deleteReport'])->name('validations.delete');

        // Rekap Progress Kelulusan Akademik Global
        Route::get('/laporan-perkembangan', [AdminController::class, 'reports'])->name('reports');
    });

    // Print Document Number Generation Route
    Route::post('/print/generate-number', [\App\Http\Controllers\PrintController::class, 'generateNumber'])->name('print.generate');
});