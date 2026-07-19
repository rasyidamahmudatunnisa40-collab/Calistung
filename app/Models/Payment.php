<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    // ─── Status Constants ────────────────────────────────────────────────────
    // Use these constants everywhere (controllers, views) to avoid typos and
    // ensure a single source of truth for all status string values.
    const STATUS_BELUM_BAYAR = 'Belum Bayar';
    const STATUS_MENUNGGU    = 'Menunggu Verifikasi';
    const STATUS_LUNAS       = 'Lunas';
    const STATUS_DITOLAK     = 'Ditolak';

    protected $fillable = [
        'student_id',
        'billing_period',
        'amount',
        'payment_date',
        'payment_method',
        'status',
        'proof_image',
        'rejection_reason',
    ];

    // ─── Relationships ───────────────────────────────────────────────────────

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    // ─── Query Scopes ────────────────────────────────────────────────────────
    // Use these scopes in all controllers to guarantee every panel queries
    // from the exact same logic — no risk of different filter producing
    // different results between Admin and Parent panels.

    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    public function scopeForPeriod($query, $period)
    {
        return $query->where('billing_period', $period);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_MENUNGGU);
    }

    public function scopeLunas($query)
    {
        return $query->where('status', self::STATUS_LUNAS);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    public static function getCurrentBillingPeriod(): string
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return $months[now()->month] . ' ' . now()->year;
    }

    public static function getPreviousBillingPeriod(): string
    {
        $prev   = now()->subMonth();
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return $months[$prev->month] . ' ' . $prev->year;
    }

    /**
     * Returns true if the payment can still accept a proof upload.
     * Only 'Belum Bayar' and 'Ditolak' are valid states for upload.
     */
    public function canUploadProof(): bool
    {
        return in_array($this->status, [self::STATUS_BELUM_BAYAR, self::STATUS_DITOLAK, 'Jatuh Tempo']);
    }

    /**
     * Returns true if the payment is awaiting admin verification.
     */
    public function isWaitingVerification(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }
}

