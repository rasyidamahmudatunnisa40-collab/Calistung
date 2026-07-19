<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrintHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'document_type',
    ];

    /**
     * Generate the next document number for a given user and type.
     */
    public static function nextDocumentNumber(int $userId, string $type): string
    {
        // Start a transaction to avoid race conditions
        \DB::transaction(function () use ($userId, $type) {
            // Create a new record to lock the row
            self::create([
                'user_id' => $userId,
                'document_type' => $type,
            ]);
        });

        $count = self::where('user_id', $userId)
            ->where('document_type', $type)
            ->count();

        $date = now()->format('Ymd');
        $seq = str_pad($count, 4, '0', STR_PAD_LEFT);
        return "RB-{$date}-{$seq}";
    }
}
?>
