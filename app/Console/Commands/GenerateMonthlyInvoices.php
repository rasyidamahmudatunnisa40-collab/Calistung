<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\Payment;
use Carbon\Carbon;

class GenerateMonthlyInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-monthly-invoices {date? : The date to check for billing (YYYY-MM-DD)} {--all : Bill all active students for the current month}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate monthly Rp 60,000 bills for active students on their entry date day.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dateInput = $this->argument('date');
        $today = $dateInput ? Carbon::parse($dateInput) : now();
        $todayDay = $today->day;
        $isLastDayOfMonth = $today->isLastOfMonth();
        $allOption = $this->option('all');

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $billingPeriod = $months[$today->month] . ' ' . $today->year;

        $this->info("Running invoice generator for period: {$billingPeriod} (using date: {$today->toDateString()})");

        $students = Student::where('status', 'Aktif')->get();
        $generatedCount = 0;

        foreach ($students as $student) {
            $entryDate = Carbon::parse($student->entry_date);
            $entryDay = $entryDate->day;

            // Determine if student should be billed today
            $shouldBill = false;

            if ($allOption) {
                $shouldBill = true;
            } else {
                if ($todayDay === $entryDay) {
                    $shouldBill = true;
                } elseif ($isLastDayOfMonth && $entryDay > $today->daysInMonth) {
                    $shouldBill = true;
                }
            }

            // We must not generate a bill for the future entry_date
            if ($entryDate->greaterThan($today)) {
                $shouldBill = false;
            }

            if ($shouldBill) {
                // Check if bill already exists
                $exists = Payment::where('student_id', $student->id)
                    ->where('billing_period', $billingPeriod)
                    ->exists();

                if (!$exists) {
                    Payment::create([
                        'student_id' => $student->id,
                        'billing_period' => $billingPeriod,
                        'amount' => 60000.00,
                        'status' => 'Belum Bayar',
                    ]);
                    $this->info("Generated Rp 60,000 bill for student: {$student->name} (ID: {$student->id})");
                    $generatedCount++;
                } else {
                    $this->line("Bill already exists for student: {$student->name} (ID: {$student->id})");
                }
            }
        }

        $this->info("Done! Generated {$generatedCount} bills.");
        return Command::SUCCESS;
    }
}
