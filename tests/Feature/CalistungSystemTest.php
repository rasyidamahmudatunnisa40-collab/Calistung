<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Payment;
use App\Models\StudentProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CalistungSystemTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    /**
     * Test the entire E2E workflow: SPP upload, admin validation, teacher report entry, parent validation.
     */
    public function test_complete_calistung_workflow()
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        // 1. Parent SPP Payment Upload
        $parentUser = User::where('role', 'parent')->firstOrFail();
        $payment = Payment::where('student_id', 1)
            ->where('billing_period', Payment::getCurrentBillingPeriod())
            ->firstOrFail();

        // Make sure it starts as Belum Bayar
        $payment->update([
            'status' => 'Belum Bayar',
            'proof_image' => null,
            'payment_date' => null,
        ]);

        Storage::fake('public');
        $fakeProof = UploadedFile::fake()->create('dummy_proof.png', 100, 'image/png');

        $response = $this->actingAs($parentUser)
            ->post(route('parent.payments.store'), [
                'payment_id' => $payment->id,
                'proof_image' => $fakeProof,
            ]);

        $response->assertRedirect();
        
        $payment->refresh();
        $this->assertEquals('Menunggu Verifikasi', $payment->status);
        $this->assertNotNull($payment->proof_image);

        // 2. Admin Payment Validation
        $adminUser = User::where('role', 'admin')->firstOrFail();

        $response = $this->actingAs($adminUser)
            ->post(route('admin.payments.validate', $payment->id));

        $response->assertRedirect();
        
        $payment->refresh();
        $this->assertEquals('Lunas', $payment->status);

        // 3. Teacher Progress Report Input
        $teacherUser = User::where('role', 'teacher')->firstOrFail();

        $response = $this->actingAs($teacherUser)
            ->post(route('teacher.progress.store'), [
                'student_id' => 1,
                'assessment_date' => now()->toDateString(),
                'period' => 'Juni 2026 Minggu 1',
                'materi_pembahasan' => 'Mengeja kata dan menulis kalimat sederhana',
                'score_membaca' => 'BSB',
                'comment_membaca' => 'Membaca sangat lancar.',
                'score_menulis' => 'B',
                'comment_menulis' => 'Menulis dengan rapi.',
                'score_berhitung' => 'MB',
                'comment_berhitung' => 'Perlu latihan lagi.',
                'generalComments' => 'Sangat baik dan aktif di kelas.',
            ]);

        $response->assertRedirect(route('teacher.progress'));

        // Retrieve the newly created report
        $newReport = StudentProgress::where('student_id', 1)
            ->where('period', 'Juni 2026 Minggu 1')
            ->orderBy('id', 'desc')
            ->firstOrFail();

        $this->assertEquals('Belum Validasi', $newReport->parent_status);
        $this->assertEquals('BSB', $newReport->rating_membaca);
        $this->assertEquals('B', $newReport->rating_menulis);
        $this->assertEquals('MB', $newReport->rating_berhitung);

        // 4. Parent Progress Report Validation
        $response = $this->actingAs($parentUser)
            ->post(route('parent.reports.validate', $newReport->id), [
                'parent_notes' => 'Terima kasih atas bimbingannya, bu.',
            ]);

        $response->assertRedirect();

        $newReport->refresh();
        $this->assertEquals('Tervalidasi', $newReport->parent_status);
        $this->assertEquals('Terima kasih atas bimbingannya, bu.', $newReport->parent_notes);
    }

    public function test_delete_report_validation()
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $adminUser = User::where('role', 'admin')->firstOrFail();

        // Create a temporary report
        $report = StudentProgress::create([
            'student_id' => 1,
            'teacher_id' => 2,
            'assessment_date' => now()->toDateString(),
            'period' => 'Juni 2026 Minggu 1',
            'materi_pembahasan' => 'Test',
            'rating_membaca' => 'B',
            'comment_membaca' => 'Ok',
            'rating_menulis' => 'B',
            'comment_menulis' => 'Ok',
            'rating_berhitung' => 'B',
            'comment_berhitung' => 'Ok',
            'general_comments' => 'Ok',
            'parent_status' => 'Belum Validasi',
        ]);

        $response = $this->actingAs($adminUser)
            ->post(route('admin.validations.delete', $report->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('student_progress', ['id' => $report->id]);
    }
}

