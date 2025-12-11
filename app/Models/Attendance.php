<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi massal (mass assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'schedule_id',
        'attendance_status', // PERBAIKAN: Mengganti 'status' menjadi 'attendance_status'
        'is_confirmed',      // PERBAIKAN: Mengganti 'confirmation_time' menjadi 'is_confirmed' (boolean)
        'reason',            // Sudah benar
        'check_in_time',     // Kolom opsional (misalnya, untuk waktu check-in jika statusnya 'Hadir')
    ];
    
    // ==========================================================
    // RELASI
    // ==========================================================

    /**
     * Relasi ke Model User (Setiap kehadiran dimiliki oleh satu user).
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Model Schedule (Setiap kehadiran milik satu jadwal).
     *
     * @return BelongsTo
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }
}