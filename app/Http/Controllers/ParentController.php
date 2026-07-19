<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\ParentDetail;
use App\Models\Student;
use App\Models\StudentProgress;
use App\Models\StudentActivity;
use App\Models\Attendance;
use App\Models\Payment;

class ParentController extends Controller
{
    // Ensure parent is authenticated
    private function getParentDetail()
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'parent') {
            return null;
        }
        return ParentDetail::where('user_id', $user->id)->first();
    }

    private function getActiveStudent($parent, Request $request)
    {
        $students = $parent->students;
        if ($students->isEmpty()) {
            return null;
        }

        $studentId = $request->input('student_id');
        if ($studentId && $students->contains('id', $studentId)) {
            session(['active_student_id' => $studentId]);
        }

        $activeStudentId = session('active_student_id', $students->first()->id);
        if (!$students->contains('id', $activeStudentId)) {
            $activeStudentId = $students->first()->id;
            session(['active_student_id' => $activeStudentId]);
        }

        return Student::findOrFail($activeStudentId);
    }

    // 1. Dashboard Orang Tua
    public function dashboard(Request $request)
    {
        $parent = $this->getParentDetail();
        if (!$parent) {
            return redirect()->route('login');
        }

        $students = $parent->students;
        if ($students->isEmpty()) {
            return view('parent.dashboard', [
                'parent'         => $parent,
                'students'       => collect(),
                'activeStudent'  => null,
                'latestProgress' => null,
                'currentPayment' => null,
                'readCount'      => 0,
                'writeCount'     => 0,
                'countCount'     => 0,
                'tips'           => 'Belum ada data siswa terhubung.',
            ]);
        }

        // Active student selector
        $activeStudent = $this->getActiveStudent($parent, $request);

        // Latest Calistung progress report
        $latestProgress = StudentProgress::where('student_id', $activeStudent->id)
            ->orderBy('assessment_date', 'desc')
            ->first();

        // Calculate counts
        $readCount = StudentProgress::where('student_id', $activeStudent->id)
            ->where('rating_membaca', '!=', 'BB')
            ->count();

        $writeCount = StudentProgress::where('student_id', $activeStudent->id)
            ->where('rating_menulis', '!=', 'BB')
            ->count();

        $countCount = StudentProgress::where('student_id', $activeStudent->id)
            ->where('rating_berhitung', '!=', 'BB')
            ->count();

        // Monthly SPP Payment
        $currentPayment = Payment::where('student_id', $activeStudent->id)
            ->whereIn('status', ['Belum Bayar', 'Menunggu Verifikasi', 'Ditolak', 'Jatuh Tempo'])
            ->orderBy('id', 'desc')
            ->first();

        if (!$currentPayment) {
            $currentPayment = Payment::where('student_id', $activeStudent->id)
                ->where('billing_period', Payment::getCurrentBillingPeriod())
                ->first();
        }

        return view('parent.dashboard', compact(
            'parent', 'students', 'activeStudent', 'latestProgress',
            'readCount', 'writeCount', 'countCount', 'currentPayment'
        ));
    }

    // 2. Laporan & Grafik Perkembangan (Reports)
    public function reports(Request $request)
    {
        $parent = $this->getParentDetail();
        if (!$parent) {
            return redirect()->route('login');
        }

        $students = $parent->students;
        if ($students->isEmpty()) {
            return redirect()->route('parent.dashboard');
        }

        $activeStudent = $this->getActiveStudent($parent, $request);

        $historyList = StudentProgress::where('student_id', $activeStudent->id)
            ->orderBy('assessment_date', 'desc')
            ->get();

        // Sync attendance data based on student_id and date
        $assessmentDates = $historyList->pluck('assessment_date')->unique();
        $attendances     = Attendance::where('student_id', $activeStudent->id)
            ->whereIn('attendance_date', $assessmentDates)
            ->get()
            ->keyBy('attendance_date');

        foreach ($historyList as $progress) {
            $progress->attendance = $attendances->get($progress->assessment_date);
        }

        // Hitung persentase kehadiran
        $totalSessions = $historyList->count();

        $totalHadir = $historyList->filter(
            fn($p) => $p->attendance && strtoupper($p->attendance->status) === 'H'
        )->count();

        $totalValidated = $historyList->whereIn('parent_status', ['Tervalidasi', 'Disetujui'])->count();

        $attendancePercentage = $totalSessions > 0
            ? round(($totalHadir / $totalSessions) * 100)
            : 0;

        return view('parent.reports', compact(
            'students', 'activeStudent', 'historyList', 'attendancePercentage', 'totalValidated'
        ));
    }

    // 3. Galeri Foto Anak (Gallery)
    public function gallery(Request $request)
    {
        $parent = $this->getParentDetail();
        if (!$parent) {
            return redirect()->route('login');
        }

        $students = $parent->students;
        if ($students->isEmpty()) {
            return redirect()->route('parent.dashboard');
        }

        $activeStudent = $this->getActiveStudent($parent, $request);

        $activities = StudentActivity::where('student_id', $activeStudent->id)
            ->orderBy('activity_date', 'desc')
            ->get();

        return view('parent.gallery', compact('students', 'activeStudent', 'activities'));
    }

    // 4. Pembayaran & Konfirmasi SPP (Payments)
    public function payments(Request $request)
    {
        $parent = $this->getParentDetail();
        if (!$parent) {
            return redirect()->route('login');
        }

        $students = $parent->students;
        if ($students->isEmpty()) {
            return redirect()->route('parent.dashboard');
        }

        $activeStudent = $this->getActiveStudent($parent, $request);

        $bills = Payment::where('student_id', $activeStudent->id)
            ->orderBy('billing_period', 'desc')
            ->get();

        $currentBill = Payment::where('student_id', $activeStudent->id)
            ->whereIn('status', ['Belum Bayar', 'Menunggu Verifikasi', 'Ditolak', 'Jatuh Tempo'])
            ->orderBy('id', 'desc')
            ->first();

        if (!$currentBill) {
            $currentBill = Payment::where('student_id', $activeStudent->id)
                ->where('billing_period', Payment::getCurrentBillingPeriod())
                ->first();
        }

        return view('parent.payments', compact('students', 'activeStudent', 'bills', 'currentBill'));
    }

    // 5. Upload Bukti Transfer SPP (Store Proof)
    public function storePaymentProof(Request $request)
    {
        $request->validate([
            'payment_id'  => 'required|exists:payments,id',
            'proof_image' => 'required|image|max:3072',
        ]);

        $parent = $this->getParentDetail();
        if (!$parent) {
            return redirect()->route('login');
        }

        $payment = Payment::findOrFail($request->payment_id);

        // ── Security: ensure this payment belongs to one of the parent's students ──
        $studentIds = $parent->students->pluck('id')->toArray();
        if (!in_array($payment->student_id, $studentIds)) {
            abort(403, 'Akses ditolak: Tagihan ini bukan milik anak Anda.');
        }

        // ── Status guard: upload only allowed from 'Belum Bayar' or 'Ditolak' ──
        if (!$payment->canUploadProof()) {
            return redirect()->route('parent.payments', ['student_id' => $payment->student_id])
                ->with('error', 'Bukti tidak dapat diunggah. Status tagihan saat ini adalah: ' . $payment->status);
        }

        try {
            // Store the file BEFORE opening transaction so we don't hold a
            // DB lock while doing disk I/O.
            $file     = $request->file('proof_image');
            $filename = time() . '_proof_' . $payment->id . '.' . $file->getClientOriginalExtension();
            $uploadDir = public_path('uploads/proofs');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $file->move($uploadDir, $filename);

            \Illuminate\Support\Facades\DB::transaction(function () use ($payment, $filename) {
                $payment->update([
                    'status'         => \App\Models\Payment::STATUS_MENUNGGU,
                    'proof_image'    => 'uploads/proofs/' . $filename,
                    'payment_date'   => now()->toDateString(),
                    'payment_method' => 'Transfer Bank',
                    'rejection_reason' => null, // clear any previous rejection reason
                ]);
            });

            return redirect()->route('parent.payments', ['student_id' => $payment->student_id])
                ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi admin.');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error upload payment proof: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Gagal mengunggah bukti pembayaran. Silakan coba lagi.');
        }
    }

    // 6. Validasi Laporan Perkembangan (Validate Report)
    public function validateReport(Request $request, $id)
    {
        $request->validate([
            'parent_notes' => 'nullable|string',
        ]);

        $progress = StudentProgress::findOrFail($id);
        $progress->update([
            'parent_status' => 'Tervalidasi',
            'parent_notes'  => $request->input('parent_notes', 'Tervalidasi tanpa catatan.'),
        ]);

        return redirect()->back()->with('success', 'Laporan berhasil divalidasi.');
    }

    // 7. Profil Anak (Student Profile) — tampilkan data lengkap dari admin
    public function studentProfile(Request $request)
    {
        $parent = $this->getParentDetail();
        if (!$parent) {
            return redirect()->route('login');
        }

        $students = $parent->students;
        if ($students->isEmpty()) {
            return redirect()->route('parent.dashboard');
        }

        $activeStudent = $this->getActiveStudent($parent, $request);

        return view('parent.student_profile', compact('students', 'activeStudent'));
    }

    // 8. Update Foto Profil Anak
    public function updateStudentPhoto(Request $request, $id)
    {
        $parent = $this->getParentDetail();
        if (!$parent) {
            return redirect()->route('login');
        }

        $student = Student::findOrFail($id);
        // Pastikan siswa terhubung dengan orang tua yang sedang login
        if ($student->parent_id !== $parent->id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            if ($request->hasFile('photo')) {
                if ($student->photo) {
                    Storage::disk('public')->delete($student->photo);
                }
                $student->photo = $request->file('photo')->store('students', 'public');
                $student->save();
            }
            return redirect()->back()->with('success', 'Foto profil anak berhasil diperbarui.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error update child photo: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memperbarui foto profil anak.');
        }
    }
}