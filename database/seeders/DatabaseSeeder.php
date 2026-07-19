<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ParentDetail;
use App\Models\Student;
use App\Models\StudentProgress;
use App\Models\StudentActivity;
use App\Models\Attendance;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Disable foreign key checks to truncate
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();

        // Truncate existing tables
        Payment::truncate();
        Attendance::truncate();
        StudentActivity::truncate();
        StudentProgress::truncate();
        Student::truncate();
        ParentDetail::truncate();
        User::truncate();

        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // 1. Seed Users
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'admin',
        ]);

        $teacher1 = User::create([
            'name' => 'Fatimah Az-Zahra',
            'email' => 'guru@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'teacher',
            'kelas' => 'Pra TK',
        ]);

        $teacher2 = User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'guru2@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'teacher',
            'kelas' => 'TK',
        ]);

        $teacher3 = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'guru3@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'teacher',
            'kelas' => 'Pra SD',
        ]);

        $parentUser1 = User::create([
            'name' => 'Ayah Budi',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'parent',
        ]);

        $parentUser2 = User::create([
            'name' => 'Ayah Andi',
            'email' => 'andi@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'parent',
        ]);

        $parentUser3 = User::create([
            'name' => 'Ayah Rudi',
            'email' => 'rudi@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'parent',
        ]);

        $parentUser4 = User::create([
            'name' => 'Ayah Hasan',
            'email' => 'hasan@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'parent',
        ]);

        // 2. Seed Parents
        $parent1 = ParentDetail::create([
            'parent_code' => 'P001',
            'user_id' => $parentUser1->id,
            'father_name' => 'Budi',
            'mother_name' => 'Sari',
            'father_job' => 'PNS',
            'mother_job' => 'Ibu Rumah Tangga',
            'phone' => '0812-3456-7890',
            'address' => 'Jl. Melati No. 10',
            'status' => 'Aktif',
        ]);

        $parent2 = ParentDetail::create([
            'parent_code' => 'P002',
            'user_id' => $parentUser2->id,
            'father_name' => 'Andi',
            'mother_name' => 'Sari',
            'father_job' => 'Wiraswasta',
            'mother_job' => 'Guru',
            'phone' => '0813-2468-1357',
            'address' => 'Jl. Mawar No. 5',
            'status' => 'Aktif',
        ]);

        $parent3 = ParentDetail::create([
            'parent_code' => 'P003',
            'user_id' => $parentUser3->id,
            'father_name' => 'Rudi',
            'mother_name' => 'Ani',
            'father_job' => 'Karyawan Swasta',
            'mother_job' => 'Perawat',
            'phone' => '0812-9987-1122',
            'address' => 'Jl. Anggrek No. 12',
            'status' => 'Aktif',
        ]);

        $parent4 = ParentDetail::create([
            'parent_code' => 'P004',
            'user_id' => $parentUser4->id,
            'father_name' => 'Hasan',
            'mother_name' => 'Dewi',
            'father_job' => 'Polisi',
            'mother_job' => 'Ibu Rumah Tangga',
            'phone' => '0813-6677-8899',
            'address' => 'Jl. Kenanga No. 8',
            'status' => 'Aktif',
        ]);

        $parent5 = ParentDetail::create([
            'parent_code' => 'P005',
            'user_id' => null,
            'father_name' => 'Joko',
            'mother_name' => 'Rina',
            'father_job' => 'TNI',
            'mother_job' => 'Bidan',
            'phone' => '0812-5566-7788',
            'address' => 'Jl. Dahlia No. 3',
            'status' => 'Tidak Aktif',
        ]);

        // 3. Seed Students
        $student1 = Student::create([
            'student_code' => 'A001',
            'parent_id' => $parent1->id,
            'name' => 'Aisyah Putri',
            'gender' => 'Perempuan',
            'religion' => 'Islam',
            'school_origin' => 'TK Pertiwi',
            'class_group' => 'TK',
            'entry_date' => '2026-06-01',
            'schedule_package' => '3x1 minggu',
            'status' => 'Aktif',
        ]);

        $student2 = Student::create([
            'student_code' => 'A002',
            'parent_id' => $parent2->id,
            'name' => 'Budi Santoso',
            'gender' => 'Laki-laki',
            'religion' => 'Islam',
            'school_origin' => 'TK Aisyiyah',
            'class_group' => 'TK',
            'entry_date' => '2026-06-15',
            'schedule_package' => '6x1 minggu',
            'status' => 'Aktif',
        ]);

        $student3 = Student::create([
            'student_code' => 'A003',
            'parent_id' => $parent3->id,
            'name' => 'Citra Lestari',
            'gender' => 'Perempuan',
            'religion' => 'Kristen',
            'school_origin' => 'SD Harapan',
            'class_group' => 'Pra SD',
            'entry_date' => '2026-06-20',
            'schedule_package' => '3x1 minggu',
            'status' => 'Aktif',
        ]);

        $student4 = Student::create([
            'student_code' => 'A004',
            'parent_id' => $parent4->id,
            'name' => 'Daffa Maulana',
            'gender' => 'Laki-laki',
            'religion' => 'Islam',
            'school_origin' => 'TK Bintang',
            'class_group' => 'TK',
            'entry_date' => '2026-06-10',
            'schedule_package' => '6x1 minggu',
            'status' => 'Aktif',
        ]);

        $student5 = Student::create([
            'student_code' => 'A005',
            'parent_id' => $parent5->id,
            'name' => 'Eka Prasetyo',
            'gender' => 'Laki-laki',
            'religion' => 'Hindu',
            'school_origin' => 'TK Saraswati',
            'class_group' => 'Pra TK',
            'entry_date' => '2026-06-25',
            'schedule_package' => '3x1 minggu',
            'status' => 'Tidak Aktif',
        ]);

        $student6 = Student::create([
            'student_code' => 'A006',
            'parent_id' => $parent1->id,
            'name' => 'Zahra Aulia',
            'gender' => 'Perempuan',
            'religion' => 'Islam',
            'school_origin' => 'TK Pertiwi',
            'class_group' => 'Pra TK',
            'entry_date' => '2026-06-01',
            'schedule_package' => '3x1 minggu',
            'status' => 'Aktif',
        ]);

        $student7 = Student::create([
            'student_code' => 'A007',
            'parent_id' => $parent2->id,
            'name' => 'Safira Azzahra',
            'gender' => 'Perempuan',
            'religion' => 'Islam',
            'school_origin' => 'TK Aisyiyah',
            'class_group' => 'Pra TK',
            'entry_date' => '2026-06-01',
            'schedule_package' => '3x1 minggu',
            'status' => 'Aktif',
        ]);

        $student8 = Student::create([
            'student_code' => 'A008',
            'parent_id' => $parent3->id,
            'name' => 'Muhammad Zaki',
            'gender' => 'Laki-laki',
            'religion' => 'Islam',
            'school_origin' => 'TK Pertiwi',
            'class_group' => 'TK',
            'entry_date' => '2026-06-01',
            'schedule_package' => '6x1 minggu',
            'status' => 'Aktif',
        ]);

        $student9 = Student::create([
            'student_code' => 'A009',
            'parent_id' => $parent4->id,
            'name' => 'Nayla Khairunnisa',
            'gender' => 'Perempuan',
            'religion' => 'Islam',
            'school_origin' => 'TK Bintang',
            'class_group' => 'TK',
            'entry_date' => '2026-06-01',
            'schedule_package' => '3x1 minggu',
            'status' => 'Aktif',
        ]);

        $student10 = Student::create([
            'student_code' => 'A010',
            'parent_id' => $parent1->id,
            'name' => 'Rania Camila',
            'gender' => 'Perempuan',
            'religion' => 'Islam',
            'school_origin' => 'TK Pertiwi',
            'class_group' => 'TK',
            'entry_date' => '2026-06-01',
            'schedule_package' => '3x1 minggu',
            'status' => 'Aktif',
        ]);

        $student11 = Student::create([
            'student_code' => 'A011',
            'parent_id' => $parent2->id,
            'name' => 'Arkan Pratama',
            'gender' => 'Laki-laki',
            'religion' => 'Islam',
            'school_origin' => 'TK Pertiwi',
            'class_group' => 'Pra SD',
            'entry_date' => '2026-06-01',
            'schedule_package' => '3x1 minggu',
            'status' => 'Aktif',
        ]);

        $student12 = Student::create([
            'student_code' => 'A012',
            'parent_id' => $parent3->id,
            'name' => 'Rafif Alfarezi',
            'gender' => 'Laki-laki',
            'religion' => 'Islam',
            'school_origin' => 'TK Bintang',
            'class_group' => 'Pra SD',
            'entry_date' => '2026-06-01',
            'schedule_package' => '3x1 minggu',
            'status' => 'Aktif',
        ]);

        $student13 = Student::create([
            'student_code' => 'A013',
            'parent_id' => $parent4->id,
            'name' => 'Muhammad Fathir',
            'gender' => 'Laki-laki',
            'religion' => 'Islam',
            'school_origin' => 'TK Pertiwi',
            'class_group' => 'Pra SD',
            'entry_date' => '2026-06-01',
            'schedule_package' => '3x1 minggu',
            'status' => 'Aktif',
        ]);

        $student14 = Student::create([
            'student_code' => 'A014',
            'parent_id' => $parent1->id,
            'name' => 'Zidan Al-Farizi',
            'gender' => 'Laki-laki',
            'religion' => 'Islam',
            'school_origin' => 'TK Aisyiyah',
            'class_group' => 'Pra SD',
            'entry_date' => '2026-06-01',
            'schedule_package' => '3x1 minggu',
            'status' => 'Aktif',
        ]);

        // 4. Seed Progress Reports
        $aisyahProgress = [
            [
                'date' => '2026-05-06', 'period' => 'Mei 2026 Minggu 1', 'materi' => 'Membaca abjad, menulis nama, berhitung 1-5',
                'read' => [58, 'B', 'Mengeja kata pendek lancar'], 'write' => [35, 'MB', 'Garis tebal masih goyang'], 'count' => [15, 'BB', 'Perlu bantuan hitung 1-5'],
                'gen' => 'Perkembangan awal cukup stabil.'
            ],
            [
                'date' => '2026-05-13', 'period' => 'Mei 2026 Minggu 2', 'materi' => 'Mengeja suku kata, menulis huruf vokal, hitung 1-10',
                'read' => [73, 'B', 'Mulai lancar membaca suku kata'], 'write' => [50, 'MB', 'Menyalin bentuk abjad lancar'], 'count' => [29, 'MB', 'Mulai mengenal hitungan 1-5'],
                'gen' => 'Perlu stimulasi dalam berhitung.'
            ],
            [
                'date' => '2026-05-20', 'period' => 'Mei 2026 Minggu 3', 'materi' => 'Membaca kalimat 2 kata, menulis garis dekoratif, matematika balok',
                'read' => [73, 'B', 'Mulai lancar membaca suku kata'], 'write' => [52, 'MB', 'Menulis huruf rapi dengan spasi'], 'count' => [30, 'MB', 'Berhitung 1-5 cukup lancar'],
                'gen' => 'Meningkat di penulisan motorik.'
            ],
            [
                'date' => '2026-05-27', 'period' => 'Mei 2026 Minggu 4', 'materi' => 'Membaca buku cerita, menulis nama lengkap, matematika kelereng',
                'read' => [85, 'BSH', 'Membaca nyaring dengan lantang'], 'write' => [62, 'B', 'Mulai menulis huruf dengan baik'], 'count' => [42, 'MB', 'Mulai memahami berhitung 1-10'],
                'gen' => 'Kemajuan sangat baik, teruskan latihan rumah.'
            ],
            [
                'date' => '2026-06-03', 'period' => 'Juni 2026 Minggu 1', 'materi' => 'Membaca lancar kalimat 3 kata, menulis di buku garis, penjumlahan konkret',
                'read' => [78, 'B', 'Mulai lancar membaca suku kata'], 'write' => [58, 'B', 'Mulai menulis huruf dengan baik'], 'count' => [35, 'MB', 'Mulai memahami berhitung 1-10'],
                'gen' => 'Kemajuan stabil di pertengahan semester.'
            ]
        ];

        foreach ($aisyahProgress as $ap) {
            StudentProgress::create([
                'student_id' => $student1->id,
                'teacher_id' => $teacher1->id,
                'assessment_date' => $ap['date'],
                'period' => $ap['period'],
                'materi_pembahasan' => $ap['materi'],
                'score_membaca' => $ap['read'][0],
                'rating_membaca' => $ap['read'][1],
                'comment_membaca' => $ap['read'][2],
                'score_menulis' => $ap['write'][0],
                'rating_menulis' => $ap['write'][1],
                'comment_menulis' => $ap['write'][2],
                'score_berhitung' => $ap['count'][0],
                'rating_berhitung' => $ap['count'][1],
                'comment_berhitung' => $ap['count'][2],
                'general_comments' => $ap['gen'],
            ]);
        }

        // Add dummy progress for other students
        $otherStudents = [$student2, $student3, $student4, $student6, $student7, $student8];
        foreach ($otherStudents as $os) {
            StudentProgress::create([
                'student_id' => $os->id,
                'teacher_id' => $teacher1->id,
                'assessment_date' => '2026-05-27',
                'period' => 'Mei 2026 Minggu 4',
                'materi_pembahasan' => 'Materi pengenalan dasar Calistung',
                'score_membaca' => 60,
                'rating_membaca' => 'B',
                'comment_membaca' => 'Mengenal huruf vokal dasar.',
                'score_menulis' => 55,
                'rating_menulis' => 'MB',
                'comment_menulis' => 'Menyalin abjad dengan baik.',
                'score_berhitung' => 45,
                'rating_berhitung' => 'MB',
                'comment_berhitung' => 'Berhitung 1 s/d 10.',
                'general_comments' => 'Anak aktif berinteraksi dengan guru dan teman.',
            ]);
        }

        // 5. Seed Daily Attendances (for today and yesterday)
        $dates = [now()->toDateString(), now()->subDay()->toDateString()];
        $students = Student::all();
        foreach ($dates as $d) {
            foreach ($students as $st) {
                $status = 'H';
                $note = null;
                if ($st->id == 9) {
                    $status = 'I';
                    $note = 'Acara Keluarga';
                } elseif ($st->id == 13) {
                    $status = 'S';
                    $note = 'Demam dan flu';
                }

                Attendance::create([
                    'student_id' => $st->id,
                    'teacher_id' => $teacher1->id,
                    'attendance_date' => $d,
                    'status' => $status,
                    'arrival_time' => $status == 'H' ? '07:45:00' : null,
                    'notes' => $note,
                ]);
            }
        }

        // 6. Seed Galleries (Activities)
        StudentActivity::create([
            'student_id' => $student1->id,
            'teacher_id' => $teacher1->id,
            'title' => 'Membaca Buku Cerita Bergambar',
            'category' => 'Membaca',
            'activity_date' => '2026-05-22',
            'description' => 'Aisyah sangat ceria saat membaca nyaring buku cerita bergambar bersama teman sebangkunya, melatih kelancaran ejaan.',
            'image_path' => 'https://ui-avatars.com/api/?name=Bukti+Membaca&background=3b82f6&color=fff',
        ]);

        StudentActivity::create([
            'student_id' => $student1->id,
            'teacher_id' => $teacher1->id,
            'title' => 'Latihan Menulis Huruf Abjad',
            'category' => 'Menulis',
            'activity_date' => '2026-05-16',
            'description' => 'Latihan menulis huruf vokal A-Z dengan menggunakan pensil tebal agar motorik tangan Aisyah semakin terlatih rapi.',
            'image_path' => 'https://ui-avatars.com/api/?name=Bukti+Menulis&background=10b981&color=fff',
        ]);

        StudentActivity::create([
            'student_id' => $student1->id,
            'teacher_id' => $teacher1->id,
            'title' => 'Berhitung Angka 1-10',
            'category' => 'Berhitung',
            'activity_date' => '2026-05-09',
            'description' => 'Belajar berhitung sederhana menggunakan kelereng warna-warni untuk melatih ketangkasan berhitung anak.',
            'image_path' => 'https://ui-avatars.com/api/?name=Bukti+Berhitung&background=f97316&color=fff',
        ]);

        // 7. Seed Payments
        Payment::updateOrCreate(
            ['student_id' => $student1->id, 'billing_period' => Payment::getCurrentBillingPeriod()],
            [
                'amount' => 250000.00,
                'payment_date' => null,
                'payment_method' => null,
                'status' => 'Belum Bayar',
                'proof_image' => null,
            ]
        );

        Payment::updateOrCreate(
            ['student_id' => $student1->id, 'billing_period' => Payment::getPreviousBillingPeriod()],
            [
                'amount' => 250000.00,
                'payment_date' => '2026-05-02',
                'payment_method' => 'Transfer Bank',
                'status' => 'Lunas',
                'proof_image' => 'proof_mei_aisyah.png',
            ]
        );

        Payment::updateOrCreate(
            ['student_id' => $student2->id, 'billing_period' => Payment::getCurrentBillingPeriod()],
            [
                'amount' => 250000.00,
                'payment_date' => '2026-06-03',
                'payment_method' => 'Transfer Bank',
                'status' => 'Menunggu Verifikasi',
                'proof_image' => 'proof_juni_budi.png',
            ]
        );

        Payment::updateOrCreate(
            ['student_id' => $student2->id, 'billing_period' => Payment::getPreviousBillingPeriod()],
            [
                'amount' => 250000.00,
                'payment_date' => '2026-05-03',
                'payment_method' => 'Transfer Bank',
                'status' => 'Lunas',
                'proof_image' => 'proof_mei_budi.png',
            ]
        );

        Payment::updateOrCreate(
            ['student_id' => $student3->id, 'billing_period' => Payment::getCurrentBillingPeriod()],
            [
                'amount' => 250000.00,
                'payment_date' => null,
                'payment_method' => null,
                'status' => 'Belum Bayar',
                'proof_image' => null,
            ]
        );
    }
}