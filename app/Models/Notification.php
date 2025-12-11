<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    
    // Field yang boleh diisi
    protected $fillable = [
        'schedule_id',        // Jadwal yang memicu notifikasi
        'recipient_email',    // Alamat penerima
        'subject',            // Subjek email/notifikasi
        'content',            // Isi lengkap notifikasi
        'status',             // Status pengiriman: 'Pending', 'Sent', atau 'Failed'
    ];

    // Hubungan: Notifikasi terkait dengan satu Schedule
    // Ini penting untuk melihat notifikasi mana yang terkait dengan jadwal tertentu.
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}