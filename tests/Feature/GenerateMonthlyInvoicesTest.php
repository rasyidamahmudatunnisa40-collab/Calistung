<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Student;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class GenerateMonthlyInvoicesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that creating an active student automatically creates the initial bill for the current month.
     */
    public function test_creating_active_student_generates_initial_bill()
    {
        Carbon::setTestNow('2026-06-21 10:00:00');

        $student = Student::create([
            'student_code' => 'TEST_AUTO_001',
            'name' => 'Automated Student Test',
            'gender' => 'Laki-laki',
            'religion' => 'Islam',
            'school_origin' => 'TK Test',
            'class_group' => 'TK',
            'entry_date' => '2026-06-21',
            'schedule_package' => '3x1 minggu',
            'status' => 'Aktif',
        ]);

        $this->assertDatabaseHas('payments', [
            'student_id' => $student->id,
            'billing_period' => 'Juni 2026',
            'amount' => 60000.00,
            'status' => 'Belum Bayar',
        ]);

        Carbon::setTestNow(); // Reset
    }

    /**
     * Test that updating student status to active creates the initial bill.
     */
    public function test_updating_student_status_to_active_generates_bill()
    {
        Carbon::setTestNow('2026-06-21 10:00:00');

        // Create as inactive first
        $student = Student::create([
            'student_code' => 'TEST_AUTO_002',
            'name' => 'Automated Student Test 2',
            'gender' => 'Laki-laki',
            'religion' => 'Islam',
            'school_origin' => 'TK Test',
            'class_group' => 'TK',
            'entry_date' => '2026-06-21',
            'schedule_package' => '3x1 minggu',
            'status' => 'Tidak Aktif',
        ]);

        // Verify no bill was created
        $this->assertDatabaseMissing('payments', [
            'student_id' => $student->id,
            'billing_period' => 'Juni 2026',
        ]);

        // Update to Active
        $student->update(['status' => 'Aktif']);

        // Verify bill is now created
        $this->assertDatabaseHas('payments', [
            'student_id' => $student->id,
            'billing_period' => 'Juni 2026',
            'amount' => 60000.00,
            'status' => 'Belum Bayar',
        ]);

        Carbon::setTestNow(); // Reset
    }

    /**
     * Test the command filters by entry date day and is idempotent.
     */
    public function test_command_generates_bills_by_entry_day_and_prevents_duplications()
    {
        Carbon::setTestNow('2026-06-21 00:01:00');

        // Student A: Entry day 21 (should be billed)
        $studentA = Student::create([
            'student_code' => 'TEST_CMD_A',
            'name' => 'Student A',
            'gender' => 'Laki-laki',
            'class_group' => 'TK',
            'entry_date' => '2026-05-21',
            'schedule_package' => '3x1 minggu',
            'status' => 'Aktif',
        ]);

        // Student B: Entry day 22 (should not be billed today)
        $studentB = Student::create([
            'student_code' => 'TEST_CMD_B',
            'name' => 'Student B',
            'gender' => 'Laki-laki',
            'class_group' => 'TK',
            'entry_date' => '2026-05-22',
            'schedule_package' => '3x1 minggu',
            'status' => 'Aktif',
        ]);

        // Clean up any auto-generated initial bills during creation (because they joined in May, but test now is June,
        // so no initial bill is created since entry_date is in past, but to be sure we clear any billing for June 2026).
        Payment::whereIn('student_id', [$studentA->id, $studentB->id])->delete();

        // Run the command
        $this->artisan('app:generate-monthly-invoices', ['date' => '2026-06-21'])
            ->expectsOutput("Running invoice generator for period: Juni 2026 (using date: 2026-06-21)")
            ->expectsOutput("Generated Rp 60,000 bill for student: Student A (ID: {$studentA->id})")
            ->assertExitCode(0);

        // Verify Student A has a bill, Student B does not
        $this->assertDatabaseHas('payments', [
            'student_id' => $studentA->id,
            'billing_period' => 'Juni 2026',
            'amount' => 60000.00,
        ]);

        $this->assertDatabaseMissing('payments', [
            'student_id' => $studentB->id,
            'billing_period' => 'Juni 2026',
        ]);

        // Run the command again to verify idempotency (no duplicate bill)
        $this->artisan('app:generate-monthly-invoices', ['date' => '2026-06-21'])
            ->expectsOutput("Running invoice generator for period: Juni 2026 (using date: 2026-06-21)")
            ->expectsOutput("Bill already exists for student: Student A (ID: {$studentA->id})")
            ->assertExitCode(0);

        // Verify there is only exactly one bill for Student A in Juni 2026
        $billCount = Payment::where('student_id', $studentA->id)
            ->where('billing_period', 'Juni 2026')
            ->count();
        $this->assertEquals(1, $billCount);

        Carbon::setTestNow(); // Reset
    }

    /**
     * Test that students registered on day 31 are billed on day 30 if the month only has 30 days.
     */
    public function test_boundary_days_billed_on_last_day_of_shorter_month()
    {
        Carbon::setTestNow('2026-06-30 00:01:00'); // June 30th (June has only 30 days)

        // Student C: Entry day 31 (e.g. 2026-05-31)
        $studentC = Student::create([
            'student_code' => 'TEST_CMD_C',
            'name' => 'Student C',
            'gender' => 'Laki-laki',
            'class_group' => 'TK',
            'entry_date' => '2026-05-31',
            'schedule_package' => '3x1 minggu',
            'status' => 'Aktif',
        ]);

        Payment::where('student_id', $studentC->id)->delete();

        // Run the command for June 30th
        $this->artisan('app:generate-monthly-invoices', ['date' => '2026-06-30'])
            ->expectsOutput("Generated Rp 60,000 bill for student: Student C (ID: {$studentC->id})")
            ->assertExitCode(0);

        // Verify Student C gets billed
        $this->assertDatabaseHas('payments', [
            'student_id' => $studentC->id,
            'billing_period' => 'Juni 2026',
            'amount' => 60000.00,
        ]);

        Carbon::setTestNow(); // Reset
    }
}
