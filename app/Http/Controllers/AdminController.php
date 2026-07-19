<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ParentDetail;
use App\Models\Student;
use App\Models\StudentProgress;
use App\Models\Payment;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;               // ← TAMBAHKAN INI

class AdminController extends Controller
{
    // 1. Dashboard Admin
    public function dashboard()
    {
        $totalSiswa = Student::count();

        $totalGuru = User::query()
            ->where('role', 'teacher')
            ->count();

        $totalWali = ParentDetail::query()->count();

        // Count per class
        $praTkCount = Student::query()
            ->where('class_group', 'Pra TK')
            ->count();

        $tkCount = Student::query()
            ->where('class_group', 'TK')
            ->count();

        $praSdCount = Student::query()
            ->where('class_group', 'Pra SD')
            ->count();

        $siswaAktif = Student::query()->where('status', 'Aktif')->count();

        // SPP Statistics
        $currentPeriod = Payment::getCurrentBillingPeriod();

        $totalTagihan = Payment::query()
            ->whereHas('student', function ($q) {
                $q->where('status', 'Aktif');
            })
            ->where('billing_period', $currentPeriod)
            ->where('status', 'Belum Bayar')
            ->sum('amount');

        $lunasCount = Payment::query()
            ->whereHas('student', function ($q) {
                $q->where('status', 'Aktif');
            })
            ->where('billing_period', $currentPeriod)
            ->where('status', 'Lunas')
            ->count();

        $waitingVerifCount = Payment::query()
            ->whereHas('student', function ($q) {
                $q->where('status', 'Aktif');
            })
            ->where('billing_period', $currentPeriod)
            ->where('status', 'Menunggu Verifikasi')
            ->count();

        $belumBayarCount = Payment::query()
            ->whereHas('student', function ($q) {
                $q->where('status', 'Aktif');
            })
            ->where('billing_period', $currentPeriod)
            ->where('status', 'Belum Bayar')
            ->count();

        // Pending validations
        $pendingValidations = StudentProgress::with(['student', 'teacher'])
            ->where('parent_status', 'Belum Validasi')
            ->orderBy('assessment_date', 'desc')
            ->take(5)
            ->get();

        // Pending payments (waiting verification)
        $pendingPayments = Payment::with('student.parent')
            ->whereHas('student', function ($q) {
                $q->where('status', 'Aktif');
            })
            ->where('status', 'Menunggu Verifikasi')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        // Global reports rekap
        $globalReports = StudentProgress::with('student')
            ->orderBy('assessment_date', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalSiswa', 'totalGuru', 'totalWali', 'praTkCount', 'tkCount', 'praSdCount',
            'siswaAktif', 'totalTagihan', 'lunasCount', 'waitingVerifCount', 'belumBayarCount',
            'pendingValidations', 'pendingPayments', 'globalReports'
        ));
    }

    // 2. Manage Students (Siswa)
    public function students(Request $request)
    {
        $query = Student::with('parent');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('student_code', 'like', "%{$search}%");
            });
        }



        $studentsList = $query->get();
        $parents = ParentDetail::all();

        $lastStudent = Student::query()->orderBy('id', 'desc')->first();
        if ($lastStudent) {
            $lastNumber = (int) substr($lastStudent->student_code, 1);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        $nextStudentCode = 'A' . sprintf('%03d', $nextNumber);

        $siswaAktifCount = Student::query()->where('status', 'Aktif')->count();
        $praTkCount      = Student::query()->where('status', 'Aktif')->where('class_group', 'Pra TK')->count();
        $tkCount         = Student::query()->where('status', 'Aktif')->where('class_group', 'TK')->count();
        $praSdCount      = Student::query()->where('status', 'Aktif')->where('class_group', 'Pra SD')->count();
        $siswaTidakAktif = Student::query()->where('status', 'Tidak Aktif')->count();

        return view('admin.students', compact(
            'studentsList', 'parents', 'siswaAktifCount', 'praTkCount', 'tkCount', 'praSdCount', 'siswaTidakAktif', 'nextStudentCode'
        ));
    }

    public function storeStudent(Request $request)
    {
        $request->validate([
            'student_code'     => 'required|unique:students,student_code',
            'name'             => 'required',
            'gender'           => 'required',
            'religion'         => 'required',
            'school_origin'    => 'required',
            'class_group'      => 'required',
            'entry_date'       => 'required|date',
            'schedule_package' => 'required',
            'status'           => 'required',
            'parent_id'        => 'nullable|exists:parents,id',
            'photo'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->except(['_token', 'photo']);

            if ($request->hasFile('photo')) {
                $data['photo'] = $request->file('photo')->store('students', 'public');
            }

            Student::create($data);
            DB::commit();

            return redirect()->route('admin.students')->with('success', 'Data siswa berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Error store student: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data siswa.');
        }
    }

    public function updateStudent(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'student_code'     => 'required|unique:students,student_code,' . $id,
            'name'             => 'required',
            'gender'           => 'required',
            'religion'         => 'required',
            'school_origin'    => 'required',
            'class_group'      => 'required',
            'entry_date'       => 'required|date',
            'schedule_package' => 'required',
            'status'           => 'required',
            'parent_id'        => 'nullable|exists:parents,id',
            'photo'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->except(['_token', 'photo']);

            if ($request->hasFile('photo')) {
                if ($student->photo) {
                    Storage::disk('public')->delete($student->photo);
                }
                $data['photo'] = $request->file('photo')->store('students', 'public');
            }

            $student->update($data);
            DB::commit();

            return redirect()->route('admin.students')->with('success', 'Data siswa berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Error update student: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data siswa. Silakan coba lagi.');
        }
    }

    public function deleteStudent($id)
    {
        $student = Student::findOrFail($id);

        try {
            DB::beginTransaction();
            $student->delete();
            DB::commit();

            return redirect()->route('admin.students')->with('success', 'Data siswa berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Error delete student: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus data siswa. Silakan coba lagi.');
        }
    }

    public function toggleStudentStatus($id)
    {
        $student = Student::findOrFail($id);
        $newStatus = $student->status === 'Aktif' ? 'Tidak Aktif' : 'Aktif';
        $student->update(['status' => $newStatus]);

        return redirect()->route('admin.students')
                         ->with('success', "Status siswa {$student->name} berhasil diubah menjadi {$newStatus}.");
    }

    // ═══════════════════════════════════════════════════════════
    // 3. Manage Teachers (Guru) — DIPERBARUI dengan fitur foto
    // ═══════════════════════════════════════════════════════════
       public function teachers(Request $request)
{
    $query = User::query()->where('role', 'teacher');

    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        });
    }

    $teachersList = $query->get();

    $totalGuru    = User::query()->where('role', 'teacher')->count();
    $guruAktif    = User::query()->where('role', 'teacher')->where('status', 'Aktif')->count();
    $guruNonaktif = User::query()->where('role', 'teacher')->where('status', 'Tidak Aktif')->count();

    // ── Generate next teacher_code ──────────────────────────
    $lastTeacher = User::where('role', 'teacher')
                       ->whereNotNull('teacher_code')
                       ->orderBy('id', 'desc')
                       ->first();

    if ($lastTeacher && $lastTeacher->teacher_code) {
        $next = (int) substr($lastTeacher->teacher_code, 1) + 1;
    } else {
        $next = 1;
    }
    $nextTeacherCode = 'G' . sprintf('%03d', $next);
    // ────────────────────────────────────────────────────────

    return view('admin.teachers', compact(
        'teachersList',
        'totalGuru',
        'guruAktif',
        'guruNonaktif',
        'nextTeacherCode'   // ← tambahan
    ));
}
   
    /**
     * STORE – simpan guru baru + upload foto opsional
     */
    public function storeTeacher(Request $request)
{
    $request->validate([
        'teacher_code'  => 'required|string|unique:users,teacher_code',  // ← BARU
        'name'          => 'required|string|max:255',
        'email'         => 'required|email|unique:users,email',
        'password'      => 'required|string|min:6',
        'kelas'         => 'required|in:Pra TK,TK,Pra SD',
        'no_wa'         => 'nullable|string|max:20',
        'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        'alamat'        => 'nullable|string|max:500',
        'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status'        => 'required|in:Aktif,Tidak Aktif',
    ], [
        'teacher_code.unique' => 'ID Guru sudah digunakan, silakan refresh halaman.',
        'password.min'        => 'Password minimal 6 karakter.',
        'email.unique'        => 'Email sudah terdaftar.',
        'foto.max'            => 'Ukuran foto maksimal 2MB.',
    ]);

    $fotoPath = null;
    if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
        $fotoPath = $this->uploadFotoGuru($request->file('foto'));
    }

    User::create([
        'teacher_code'  => $request->teacher_code,   // ← BARU
        'name'          => $request->name,
        'email'         => $request->email,
        'password'      => Hash::make($request->password),
        'role'          => 'teacher',
        'kelas'         => $request->kelas,
        'no_wa'         => $request->no_wa,
        'jenis_kelamin' => $request->jenis_kelamin,
        'alamat'        => $request->alamat,
        'foto'          => $fotoPath,
        'status'        => $request->status,
    ]);

    return redirect()->route('admin.teachers')
                     ->with('success', 'Data guru berhasil ditambahkan.');
}

     // UPDATE – perbarui data guru + ganti foto jika ada upload baru
    public function updateTeacher(Request $request, $id)
{
    $teacher = User::findOrFail($id);

    $request->validate([
        'name'          => 'required|string|max:255',
        'email'         => 'required|email|unique:users,email,' . $id,
        'password'      => 'nullable|string|min:6',   // ← ubah: tambah nullable & string
        'kelas'         => 'required|in:Pra TK,TK,Pra SD',
        'no_wa'         => 'nullable|string|max:20',
        'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        'alamat'        => 'nullable|string|max:500',
        'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status'        => 'required|in:Aktif,Tidak Aktif',
    ], [
        'password.min' => 'Password minimal 6 karakter.',
        'email.unique' => 'Email sudah digunakan guru lain.',
        'foto.max'     => 'Ukuran foto maksimal 2MB.',
    ]);

    $data = [
        'name'          => $request->name,
        'email'         => $request->email,
        'kelas'         => $request->kelas,
        'no_wa'         => $request->no_wa,
        'jenis_kelamin' => $request->jenis_kelamin,
        'alamat'        => $request->alamat,
        'status'        => $request->status,
    ];

    if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
    }

    if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
        if ($teacher->foto) {
            Storage::disk('public')->delete($teacher->foto);
        }
        $data['foto'] = $this->uploadFotoGuru($request->file('foto'));
    }

    $teacher->update($data);

    return redirect()->route('admin.teachers')
                     ->with('success', 'Data guru berhasil diperbarui.');
}
    /**
     * DELETE – hapus guru + hapus file foto dari storage
     */
    public function deleteTeacher($id)
    {
        $teacher = User::findOrFail($id);

        // Hapus foto dari storage jika ada
        if ($teacher->foto) {
            Storage::disk('public')->delete($teacher->foto);
        }

        $teacher->delete();

        return redirect()->route('admin.teachers')->with('success', 'Data guru berhasil dihapus.');
    }

    /**
     * TOGGLE STATUS – Mengubah status aktif/nonaktif guru
     */
    public function toggleTeacherStatus($id)
    {
        $teacher = User::findOrFail($id);
        $newStatus = $teacher->status === 'Aktif' ? 'Tidak Aktif' : 'Aktif';
        $teacher->update(['status' => $newStatus]);

        return redirect()->route('admin.teachers')
                         ->with('success', "Status guru {$teacher->name} berhasil diubah menjadi {$newStatus}.");
    }

    /**
     * HELPER – upload foto guru ke storage/app/public/guru
     * Menghasilkan nama file unik agar tidak overwrite file lama.
     */
    private function uploadFotoGuru($file): string
    {
        $ekstensi = $file->getClientOriginalExtension();
        $namaFile = 'guru_' . time() . '_' . Str::random(8) . '.' . $ekstensi;

        // Simpan ke storage/app/public/guru/
        // Path yang tersimpan di DB: "guru/guru_xxx.jpg"
        return $file->storeAs('guru', $namaFile, 'public');
    }

    // ═══════════════════════════════════════════════════════════
    // 4. Manage Parents (Orang Tua)
    // ═══════════════════════════════════════════════════════════

    public function parents(Request $request)
    {
        $query = ParentDetail::with(['students', 'user']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('father_name', 'like', "%{$search}%")
                    ->orWhere('mother_name', 'like', "%{$search}%")
                    ->orWhere('parent_code', 'like', "%{$search}%");
            });
        }

        $parentsList = $query->get();

        $lastParent = ParentDetail::query()->orderBy('id', 'desc')->first();
        if ($lastParent) {
            $lastNumber = (int) substr($lastParent->parent_code, 1);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        } 
        $nextParentCode = 'P' . sprintf('%03d', $nextNumber);

        $totalWali      = ParentDetail::query()->count();
        $waliAktif      = ParentDetail::query()->where('status', 'Aktif')->count();
        $waliTidakAktif = ParentDetail::query()->where('status', 'Tidak Aktif')->count();

        return view('admin.parents', compact('parentsList', 'totalWali', 'waliAktif', 'waliTidakAktif', 'nextParentCode'));
    }

    public function storeParent(Request $request)
    {
        $request->validate([
            'parent_code' => 'required|unique:parents,parent_code',
            'father_name' => 'required',
            'mother_name' => 'required',
            'father_job'  => 'required',
            'mother_job'  => 'required',
            'phone'       => 'required',
            'address'     => 'required',
            'status'      => 'required',
            'email'       => 'required|email|unique:users,email',
            'password'    => 'required',
        ]);

        try {
            DB::beginTransaction();

            $user = User::create([
                'name'     => 'Ayah ' . $request->father_name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'parent',
            ]);

            ParentDetail::create([
                'parent_code' => $request->parent_code,
                'user_id'     => $user->id,
                'father_name' => $request->father_name,
                'mother_name' => $request->mother_name,
                'father_job'  => $request->father_job,
                'mother_job'  => $request->mother_job,
                'phone'       => $request->phone,
                'address'     => $request->address,
                'status'      => $request->status,
            ]);

            DB::commit();
            return redirect()->route('admin.parents')->with('success', 'Data orang tua berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data.');
        }
    }

    public function updateParent(Request $request, $id)
    {
        $parent = ParentDetail::findOrFail($id);
        $userId = $parent->user_id;

        $request->validate([
            'parent_code' => 'required|unique:parents,parent_code,' . $id,
            'father_name' => 'required',
            'mother_name' => 'required',
            'father_job'  => 'required',
            'mother_job'  => 'required',
            'phone'       => 'required',
            'address'     => 'required',
            'status'      => 'required',
            'email'       => 'required|email|unique:users,email' . ($userId ? ',' . $userId : ''),
            'password'    => 'nullable',
        ]);

        try {
            DB::beginTransaction();

            if ($userId) {
                $user     = User::findOrFail($userId);
                $userData = [
                    'name'  => 'Ayah ' . $request->father_name,
                    'email' => $request->email,
                ];
                if ($request->filled('password')) {
                    $userData['password'] = Hash::make($request->password);
                }
                $user->update($userData);
            } else {
                $user = User::create([
                    'name'     => 'Ayah ' . $request->father_name,
                    'email'    => $request->email,
                    'password' => Hash::make($request->password ?? 'password123'),
                    'role'     => 'parent',
                ]);
                $parent->user_id = $user->id;
            }

            $parent->update([
                'parent_code' => $request->parent_code,
                'father_name' => $request->father_name,
                'mother_name' => $request->mother_name,
                'father_job'  => $request->father_job,
                'mother_job'  => $request->mother_job,
                'phone'       => $request->phone,
                'address'     => $request->address,
                'status'      => $request->status,
            ]);

            DB::commit();
            return redirect()->route('admin.parents')->with('success', 'Data orang tua berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data.');
        }
    }

    public function deleteParent($id)
    {
        $parent = ParentDetail::findOrFail($id);
        try {
            DB::beginTransaction();
            if ($parent->user_id) {
                $user = User::find($parent->user_id);
                if ($user) {
                    $user->delete();
                }
            }
            $parent->delete();
            DB::commit();

            return redirect()->route('admin.parents')->with('success', 'Data orang tua berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus data.');
        }
    }

    public function toggleParentStatus($id)
    {
        $parent = ParentDetail::findOrFail($id);
        $newStatus = $parent->status === 'Aktif' ? 'Tidak Aktif' : 'Aktif';
        $parent->update(['status' => $newStatus]);

        return redirect()->route('admin.parents')
                         ->with('success', "Status orang tua {$parent->father_name} berhasil diubah menjadi {$newStatus}.");
    }

    // 5. Monitoring & Verifikasi Pembayaran (Payments)
    public function payments(Request $request)
    {
        $defaultPeriod = Payment::getCurrentBillingPeriod();
        $defaultParts  = explode(' ', $defaultPeriod);
        $defaultMonth  = $defaultParts[0] ?? 'Januari';
        $defaultYear   = $defaultParts[1] ?? now()->year;

        $selectedMonth = $request->input('bulan', $defaultMonth);
        $selectedYear  = $request->input('tahun', $defaultYear);

        $period = $selectedMonth . ' ' . $selectedYear;
        $status = $request->input('status', 'Semua Status');
        $search = $request->input('search', '');

        $allPeriods = Payment::query()
            ->select('billing_period')
            ->distinct()
            ->get()
            ->pluck('billing_period');

        $years = collect([now()->year, now()->year - 1, now()->year + 1]);
        foreach ($allPeriods as $p) {
            $parts = explode(' ', $p);
            if (count($parts) === 2) {
                $years->push((int) $parts[1]);
            }
        }
        $years = $years->unique()->sort()->values();

        $months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        $query = Payment::with('student.parent')
            ->whereHas('student', function ($q) {
                $q->where('status', 'Aktif');
            })
            ->where('billing_period', $period);

        if ($status != 'Semua Status') {
            $query->where('status', $status);
        }

        if ($search != '') {
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $paymentsList = $query->get();

        $totalTagihan = Payment::query()
            ->whereHas('student', function ($q) {
                $q->where('status', 'Aktif');
            })
            ->where('billing_period', $period)
            ->where('status', 'Belum Bayar')
            ->sum('amount');

        $lunasCount = Payment::query()
            ->whereHas('student', function ($q) {
                $q->where('status', 'Aktif');
            })
            ->where('billing_period', $period)
            ->where('status', 'Lunas')
            ->count();

        $waitingVerifCount = Payment::query()
            ->whereHas('student', function ($q) {
                $q->where('status', 'Aktif');
            })
            ->where('billing_period', $period)
            ->where('status', 'Menunggu Verifikasi')
            ->count();

        $belumBayarCount = Payment::query()
            ->whereHas('student', function ($q) {
                $q->where('status', 'Aktif');
            })
            ->where('billing_period', $period)
            ->where('status', 'Belum Bayar')
            ->count();

        return view('admin.payments', compact(
            'paymentsList', 'totalTagihan', 'lunasCount', 'waitingVerifCount', 'belumBayarCount',
            'period', 'status', 'search', 'allPeriods',
            'selectedMonth', 'selectedYear', 'months', 'years'
        ));
    }

    public function paymentHistory(Request $request)
    {
        $defaultPeriod = Payment::getCurrentBillingPeriod();
        $defaultParts  = explode(' ', $defaultPeriod);
        $defaultMonth  = $defaultParts[0] ?? 'Januari';
        $defaultYear   = $defaultParts[1] ?? now()->year;

        $selectedMonth = $request->input('bulan', $defaultMonth);
        $selectedYear  = $request->input('tahun', $defaultYear);

        $period = $selectedMonth . ' ' . $selectedYear;
        $search = $request->input('search', '');

        $allPeriods = Payment::query()
            ->select('billing_period')
            ->distinct()
            ->get()
            ->pluck('billing_period');

        $years = collect([now()->year, now()->year - 1, now()->year + 1]);
        foreach ($allPeriods as $p) {
            $parts = explode(' ', $p);
            if (count($parts) === 2) {
                $years->push((int) $parts[1]);
            }
        }
        $years = $years->unique()->sort()->values();

        $months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        $query = Payment::with('student.parent')
            ->whereHas('student', function ($q) {
                $q->where('status', 'Aktif');
            })
            ->where('status', 'Lunas')
            ->where('billing_period', $period);

        if ($search != '') {
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $paymentHistory = $query->orderBy('payment_date', 'desc')->get();

        return view('admin.payment_history', compact(
            'paymentHistory', 'period', 'search', 'selectedMonth', 'selectedYear', 'months', 'years'
        ));
    }

    public function validatePayment($id)
    {
        $payment = Payment::findOrFail($id);

        // ── Status guard: can only validate a payment that is waiting for verification ──
        if ($payment->status !== Payment::STATUS_MENUNGGU) {
            return redirect()->route('admin.payments')
                ->with('error', 'Pembayaran tidak dapat divalidasi. Status saat ini: ' . $payment->status);
        }

        try {
            DB::transaction(function () use ($payment) {
                $payment->update([
                    'status'           => Payment::STATUS_LUNAS,
                    'payment_date'     => now()->toDateString(),
                    // Do NOT overwrite payment_method here — it was already set
                    // correctly during proof upload (e.g. 'Transfer Bank').
                    'rejection_reason' => null,
                ]);
            });

            return redirect()->route('admin.payments')
                ->with('success', 'Pembayaran SPP berhasil divalidasi dan status diubah menjadi Lunas.');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error validating payment: ' . $e->getMessage());
            return redirect()->route('admin.payments')
                ->with('error', 'Gagal memvalidasi pembayaran. Silakan coba lagi.');
        }
    }

    public function rejectPayment(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $payment = Payment::findOrFail($id);

        // ── Status guard: can only reject a payment that is waiting for verification ──
        if ($payment->status !== Payment::STATUS_MENUNGGU) {
            return redirect()->route('admin.payments')
                ->with('error', 'Pembayaran tidak dapat ditolak. Status saat ini: ' . $payment->status);
        }

        try {
            DB::transaction(function () use ($payment, $request) {
                $payment->update([
                    'status'           => Payment::STATUS_DITOLAK,
                    'rejection_reason' => $request->input('rejection_reason', 'Bukti pembayaran tidak valid.'),
                ]);
            });

            return redirect()->route('admin.payments')
                ->with('success', 'Pembayaran SPP telah ditolak. Orang tua dapat mengunggah ulang bukti.');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error rejecting payment: ' . $e->getMessage());
            return redirect()->route('admin.payments')
                ->with('error', 'Gagal menolak pembayaran. Silakan coba lagi.');
        }
    }

    // 6. Validasi Laporan Perkembangan (Validations)
    public function validations()
    {
        $reports = StudentProgress::with('student.parent', 'teacher')
            ->orderBy('assessment_date', 'desc')
            ->get();

        $waitingCount     = StudentProgress::query()->where('parent_status', 'Tervalidasi')->count();
        $unvalidatedCount = StudentProgress::query()->where('parent_status', 'Belum Validasi')->count();
        $approvedCount    = StudentProgress::query()->where('parent_status', 'Disetujui')->count();
        $rejectedCount    = StudentProgress::query()->where('parent_status', 'Ditolak')->count();

        return view('admin.validations', compact('reports', 'waitingCount', 'unvalidatedCount', 'approvedCount', 'rejectedCount'));
    }

    public function deleteReport(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $progress = StudentProgress::findOrFail($id);
            $progress->delete();
            DB::commit();

            if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Laporan perkembangan berhasil dihapus.',
                ], 200);
            }

            return redirect()->back()->with('success', 'Laporan perkembangan berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('AJAX Delete Error: ' . $e->getMessage());

            if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus laporan dari sistem server.',
                ], 500);
            }

            return redirect()->back()->with('error', 'Gagal menghapus data.');
        }
    }

    public function updateReportStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Disetujui,Ditolak,Menunggu,Belum Validasi,Tervalidasi',
        ]);

        try {
            DB::beginTransaction();
            $progress = StudentProgress::findOrFail($id);

            $status = $request->status;
            if ($status === 'Menunggu') {
                $status = 'Belum Validasi';
            }

            $progress->update(['parent_status' => $status]);
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Status laporan berhasil diperbarui menjadi ' . $status . '.',
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('AJAX Update Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status data di server.',
            ], 500);
        }
    }

    // 7. Laporan Perkembangan (Reports Overview)
    public function reports()
    {
        // Eager loading untuk menghindari N+1 query
        // Foto siswa diambil dari relasi student, tidak perlu kolom foto di laporan
        $students = Student::with([
            'progress.teacher',   // relasi progress dengan guru
            'parent',             // relasi student dengan orang tua
        ])->get();

        return view('admin.reports', compact('students'));
    }
}