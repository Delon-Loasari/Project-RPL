<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 
        'description', 
        'date', 
        'start_time', 
        'end_time', 
        'location', 
        'is_published' // Status apakah jadwal sudah diterbitkan atau masih draft
    ];

    // Casts: Mengubah tipe data kolom secara otomatis
    protected $casts = [
        'date' => 'date',         // Memastikan kolom 'date' diperlakukan sebagai objek Carbon/Date
        'is_published' => 'boolean', // Memastikan kolom ini diperlakukan sebagai boolean
    ];

    /**
     * Hubungan: Jadwal memiliki banyak catatan Kehadiran (one-to-many relationship).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function attendances()
    {
        // Menghubungkan Schedule ke Model Attendance
        return $this->hasMany(Attendance::class);
    }

    /**
     * Hubungan: Jadwal memiliki banyak log Notifikasi (one-to-many relationship).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function notifications()
    {
        // Menghubungkan Schedule ke Model Notification
        return $this->hasMany(Notification::class);
    }
}