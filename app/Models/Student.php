<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_code',
        'photo',
        'parent_id',
        'name',
        'gender',
        'religion',
        'school_origin',
        'class_group',
        'entry_date',
        'schedule_package',
        'status',
    ];

    /**
     * Accessor: mendapatkan URL foto siswa.
     * Jika foto ada di storage, kembalikan URL-nya.
     * Jika tidak ada atau file hilang, kembalikan URL default avatar.
     * Ini memastikan sinkronisasi otomatis di seluruh halaman.
     */
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && Storage::disk('public')->exists($this->photo)) {
            return Storage::url($this->photo);
        }
        return asset('assets/images/default-avatar.svg');
    }

    public function parent()
    {
        return $this->belongsTo(ParentDetail::class, 'parent_id');
    }

    public function progress()
    {
        return $this->hasMany(StudentProgress::class, 'student_id');
    }

    public function activities()
    {
        return $this->hasMany(StudentActivity::class, 'student_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'student_id');
    }

    public function generateInitialBill()
    {
        $entryDate = Carbon::parse($this->entry_date);

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $billingPeriod = $months[$entryDate->month] . ' ' . $entryDate->year;

        $exists = Payment::where('student_id', $this->id)
            ->where('billing_period', $billingPeriod)
            ->exists();

        if (!$exists) {
            Payment::create([
                'student_id' => $this->id,
                'billing_period' => $billingPeriod,
                'amount' => 60000.00,
                'status' => 'Belum Bayar',
            ]);
        }
    }

    protected static function booted()
    {
        static::created(function ($student) {
            if ($student->status === 'Aktif') {
                $student->generateInitialBill();
            }
        });

        static::updated(function ($student) {
            if ($student->status === 'Aktif' && $student->isDirty('status')) {
                $student->generateInitialBill();
            }
        });
    }
}
