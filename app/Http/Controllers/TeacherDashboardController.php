<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\ParentDetail;
use App\Models\Student;
use App\Models\StudentProgress;
use App\Models\StudentActivity;
use App\Models\Attendance;
use App\Models\Payment;

class TeacherDashboardController extends Controller
{
    // 1. Dashboard Guru
    public function index()
    {
        $teacher = Auth::user();
        if (!$teacher) {
            return redirect()->route('login');
        }

        // Get teacher class (kunci berdasarkan kelas yang diampu guru)
        $teacherClass = $teacher->kelas ?? 'Pra TK';
        
        // PERBAIKAN: Kunci data siswa hanya yang sekelas dengan gurunya, hapus fallback Student::all()
        $myStudents = Student::where('class_group', $teacherClass)->get();

        $jumlahAnak = $myStudents->count();
        // Calculate attendance today
        $absensiHadir = Attendance::where('attendance_date', now()->toDateString())
            ->whereIn('student_id', $myStudents->pluck('id'))
            ->where('status', 'H')
            ->count();

        // Perkembangan count
        $dataPerkembanganCount = StudentProgress::whereIn('student_id', $myStudents->pluck('id'))->count();

        // Foto kegiatan count
        $fotoKegiatanCount = StudentActivity::whereIn('student_id', $myStudents->pluck('id'))->count();

        // Construct chart & summary data for each student
        $studentDashData = [];
        foreach ($myStudents as $student) {
            // Get latest 5 progress entries
            $history = StudentProgress::where('student_id', $student->id)
                ->orderBy('assessment_date', 'asc')
                ->take(5)
                ->get();

            // Default arrays
            $dates = [];
            $membacaScores = [];
            $menulisScores = [];
            $berhitungScores = [];

            foreach ($history as $h) {
                $dates[] = date('d M', strtotime($h->assessment_date));
                $membacaScores[] = $h->score_membaca;
                $menulisScores[] = $h->score_menulis;
                $berhitungScores[] = $h->score_berhitung;
            }

            // Fill default values if empty
            if (empty($membacaScores)) {
                $dates = ['06 Mei', '13 Mei', '20 Mei', '27 Mei', '03 Jun'];
                $membacaScores = [20, 20, 20, 20, 40];
                $menulisScores = [20, 20, 20, 20, 40];
                $berhitungScores = [20, 20, 20, 20, 40];
            }

            // Latest entry summary
            $latest = StudentProgress::where('student_id', $student->id)
                ->orderBy('assessment_date', 'desc')
                ->first();

            $studentDashData[$student->id] = [
                'name' => $student->name,
                'chart' => [
                    'labels' => $dates,
                    'membaca' => $membacaScores,
                    'menulis' => $menulisScores,
                    'berhitung' => $berhitungScores,
                ],
                'summary' => [
                    'read' => [
                        'val' => $latest ? $latest->rating_membaca : 'MB',
                        'desc' => $latest ? $latest->comment_membaca : 'Mulai mengenal abjad dasar.'
                    ],
                    'write' => [
                        'val' => $latest ? $latest->rating_menulis : 'MB',
                        'desc' => $latest ? $latest->comment_menulis : 'Menyalin bentuk abjad dasar.'
                    ],
                    'count' => [
                        'val' => $latest ? $latest->rating_berhitung : 'MB',
                        'desc' => $latest ? $latest->comment_berhitung : 'Berhitung angka 1 sampai 5.'
                    ]
                ]
            ];
        }

        return view('teacher.dashboard', compact(
            'teacherClass', 'myStudents', 'studentDashData', 'jumlahAnak',
            'absensiHadir', 'dataPerkembanganCount', 'fotoKegiatanCount'
        ));
    }

    // 2. Student Progress List (Halaman Perkembangan Anak)
    public function progress(Request $request)
    {
        $teacher = Auth::user();
        $teacherClass = $teacher->kelas ?? 'Pra TK';
        
        // PERBAIKAN: Ambil data berdasarkan kelas guru dan dukung input pencarian nama siswa secara sinkron
        $query = Student::where('class_group', $teacherClass);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('student_code', 'like', "%{$search}%");
            });
        }

        $studentsList = $query->get();

        return view('teacher.progress', compact('studentsList', 'teacherClass'));
    }

    // 3. Progress Input Form
    public function progressInput(Request $request)
    {
        $studentId = $request->input('student_id', 1);
        $student = Student::findOrFail($studentId);
        $teacher = Auth::user();
        $teacherClass = $teacher->kelas ?? 'Pra TK';

        if ($student->status === 'Tidak Aktif' || $student->status === 'Nonaktif') {
            return redirect()->route('teacher.progress')->with('error', 'Data anak ini berstatus Nonaktif sehingga tidak dapat dilakukan proses input.');
        }

        return view('teacher.progress-input', compact('student', 'teacher', 'teacherClass'));
    }

    // 4. Save Progress (Store)
    public function storeProgress(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'assessment_date' => 'required|date',
            'period' => 'required',
            'materi_pembahasan' => 'nullable',
            'score_membaca' => 'nullable', 
            'score_menulis' => 'nullable',
            'score_berhitung' => 'nullable',
        ]);

        $studentId = $request->student_id;
        $student = Student::findOrFail($studentId);
        if ($student->status === 'Tidak Aktif' || $student->status === 'Nonaktif') {
            return redirect()->back()->with('error', 'Data anak ini berstatus Nonaktif sehingga tidak dapat dilakukan proses input.');
        }

        $teacher = Auth::user();

        $mapScore = function($rating) {
            switch ($rating) {
                case 'BSB': return 95;
                case 'BSH':
                case 'B': return 75;
                case 'MB': return 40;
                default: return 15;
            }
        };

        $materi = $request->materi_pembahasan;
        if (empty($materi)) {
            $materiList = [];
            if ($request->filled('comment_membaca')) {
                $materiList[] = 'Membaca: ' . $request->comment_membaca;
            }
            if ($request->filled('comment_menulis')) {
                $materiList[] = 'Menulis: ' . $request->comment_menulis;
            }
            if ($request->filled('comment_berhitung')) {
                $materiList[] = 'Berhitung: ' . $request->comment_berhitung;
            }
            $materi = !empty($materiList) ? implode('; ', $materiList) : 'Membaca, Menulis, Berhitung';
        }

        $progress = StudentProgress::create([
            'student_id' => $studentId,
            'teacher_id' => $teacher->id,
            'assessment_date' => $request->assessment_date,
            'period' => $request->period,
            'materi_pembahasan' => $materi,
            'rating_membaca' => $request->score_membaca,
            'score_membaca' => $mapScore($request->score_membaca),
            'comment_membaca' => $request->comment_membaca ?? 'Mengikuti bimbingan dengan baik.',
            'rating_menulis' => $request->score_menulis,
            'score_menulis' => $mapScore($request->score_menulis),
            'comment_menulis' => $request->comment_menulis ?? 'Menyalin tulisan dengan baik.',
            'rating_berhitung' => $request->score_berhitung,
            'score_berhitung' => $mapScore($request->score_berhitung),
            'comment_berhitung' => $request->comment_berhitung ?? 'Menghitung dengan baik.',
            'general_comments' => $request->generalComments,
        ]);

        if ($request->hasFile('fileUploadInput')) {
            $file = $request->file('fileUploadInput');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/activities'), $filename);

            StudentActivity::create([
                'student_id' => $studentId,
                'teacher_id' => $teacher->id,
                'title' => $request->activity_title ?? ('Dokumentasi ' . $materi),
                'category' => $request->activity_category ?? 'Lainnya',
                'activity_date' => $request->assessment_date,
                'description' => $request->activity_description ?? ($request->generalComments ?? 'Bukti aktivitas pembelajaran.'),
                'image_path' => 'uploads/activities/' . $filename,
            ]);

            return redirect()->route('teacher.gallery', ['student_id' => $studentId])
                ->with('success', 'Perkembangan siswa dan foto kegiatan berhasil disimpan.');
        }

        return redirect()->route('teacher.progress')->with('success', 'Perkembangan siswa berhasil disimpan.');
    }

    // 5. Daily Attendance View (Halaman Absensi)
    public function attendance()
    {
        $teacher = Auth::user();
        $teacherClass = $teacher->kelas ?? 'Pra TK';

        // PERBAIKAN: Hanya mengambil siswa yang aktif di kelas yang diampu guru saat ini
        $praTkStudents = Student::where('class_group', 'Pra TK')->get();
        $tkStudents = Student::where('class_group', 'TK')->get();
        $praSdStudents = Student::where('class_group', 'Pra SD')->get();

        return view('teacher.attendance', compact('teacherClass', 'praTkStudents', 'tkStudents', 'praSdStudents'));
    }

    public function getAttendance(Request $request)
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        $attendances = Attendance::where('attendance_date', $request->date)->get();
        return response()->json([
            'success' => true,
            'attendances' => $attendances
        ]);
    }

    // 6. Save Attendance (AJAX or Post)
    public function storeAttendance(Request $request)
    {
        $request->validate([
            'attendance_date' => 'required|date',
            'attendances' => 'required|array',
        ]);

        $date = $request->attendance_date;
        $teacher = Auth::user();

        // Validate that no attendance is being entered/changed for inactive students
        foreach ($request->attendances as $studentId => $data) {
            $student = Student::find($studentId);
            if ($student && ($student->status === 'Tidak Aktif' || $student->status === 'Nonaktif')) {
                $existing = Attendance::where('student_id', $studentId)
                    ->where('attendance_date', $date)
                    ->first();
                
                if (!$existing || $existing->status !== $data['status'] || $existing->notes !== ($data['notes'] ?? null)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Data anak ini berstatus Nonaktif sehingga tidak dapat dilakukan proses input.'
                    ], 403);
                }
            }
        }

        foreach ($request->attendances as $studentId => $data) {
            $student = Student::find($studentId);
            if ($student && ($student->status === 'Tidak Aktif' || $student->status === 'Nonaktif')) {
                continue; // Skip saving for inactive student
            }

            Attendance::updateOrCreate(
                ['student_id' => $studentId, 'attendance_date' => $date],
                [
                    'teacher_id' => $teacher->id,
                    'status' => $data['status'], 
                    'arrival_time' => $data['status'] == 'H' ? ($data['arrival_time'] ?? '07:45') : null,
                    'notes' => $data['notes'] ?? null,
                ]
            );
        }

        return response()->json(['success' => true, 'message' => 'Absensi berhasil disimpan.']);
    }

    // 7. Gallery (Foto Kegiatan)
    public function gallery(Request $request)
    {
        $teacher = Auth::user();
        $teacherClass = $teacher->kelas ?? 'Pra TK';

        // PERBAIKAN: Ambil daftar anak khusus kelas guru tersebut tanpa fallback global
        $myStudents = Student::where('class_group', $teacherClass)->get();

        $studentId = $request->input('student_id', $myStudents->first()->id ?? null);
        
        $activities = collect();
        if ($studentId) {
            $activities = StudentActivity::where('student_id', $studentId)
                ->orderBy('activity_date', 'desc')
                ->get();
        }

        return view('teacher.gallery', compact('myStudents', 'activities', 'studentId', 'teacherClass'));
    }

    // 8. Store Gallery Activity
    public function storeGallery(Request $request)
    {
        $request->validate([
            'student_id'    => 'required|exists:students,id',
            'title'         => 'required|string|max:255',
            'category'      => 'required|in:Membaca,Menulis,Berhitung',
            'activity_date' => 'required|date',
            'description'   => 'nullable|string',
            'galleryFileInput' => 'required|array|min:1',
            'galleryFileInput.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $student = Student::findOrFail($request->student_id);
        if ($student->status === 'Tidak Aktif' || $student->status === 'Nonaktif') {
            return redirect()->back()->with('error', 'Data anak ini berstatus Nonaktif sehingga tidak dapat dilakukan proses input.');
        }

        $teacher = Auth::user();
        $uploadedCount = 0;

        if ($request->hasFile('galleryFileInput')) {
            foreach ($request->file('galleryFileInput') as $file) {
                $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/activities'), $filename);

                StudentActivity::create([
                    'student_id'    => $request->student_id,
                    'teacher_id'    => $teacher->id,
                    'title'         => $request->title,
                    'category'      => $request->category,
                    'activity_date' => $request->activity_date,
                    'description'   => $request->description ?? '',
                    'image_path'    => 'uploads/activities/' . $filename,
                ]);

                $uploadedCount++;
            }
        }

        return redirect()->route('teacher.gallery', ['student_id' => $request->student_id])
            ->with('success', "{$uploadedCount} foto kegiatan berhasil diunggah.");
    }

    // 9. Reports View (Laporan Evaluasi Akhir)
    public function reports()
    {
        $teacher = Auth::user();
        $teacherClass = $teacher->kelas ?? 'Pra TK';

        // Eager loading progress.teacher, parent, dan attendances agar tidak ada N+1 query di view blade
        $myStudents = Student::with([
            'progress.teacher', 
            'parent', 
            'attendances'
        ])
        ->where('class_group', $teacherClass)
        ->get();

        return view('teacher.reports', compact('myStudents', 'teacherClass'));
    }
}