<?php

namespace App\Jobs;

use App\Models\Schedule;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendScheduleNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $schedule;

    /**
     * Buat instance job baru.
     * Jadwal yang baru dibuat akan dilewatkan ke konstruktor ini.
     */
    public function __construct(Schedule $schedule)
    {
        $this->schedule = $schedule;
    }

    /**
     * Jalankan job. Logika ini dieksekusi oleh Queue Worker (latar belakang).
     * Sesuai FR006: Notifikasi ke Anggota.
     */
    public function handle(): void
    {
        // Ambil semua pengguna dengan peran 'Anggota'
        // Kita menggunakan whereHas untuk memastikan hanya role 'Anggota' yang dipilih
        $members = User::whereHas('role', function ($query) {
            $query->where('name', 'Anggota');
        })->get();

        $schedule = $this->schedule;

        foreach ($members as $member) {
            // Konten notifikasi yang akan dikirim (contoh sederhana)
            $notificationContent = "Halo {$member->name},\n\nJadwal latihan baru telah diterbitkan:\nJudul: {$schedule->title}\nTanggal: {$schedule->date->format('d M Y')}\nLokasi: {$schedule->location}\n\nSilakan konfirmasi kehadiran Anda di aplikasi.";
            $subject = "Jadwal Baru: {$schedule->title}";

            try {
                // DI SINI ADALAH TEMPAT UNTUK LOGIKA PENGIRIMAN NYATA (misalnya Mail::to(...))
                // Untuk demo ini, kita hanya melakukan logging dan mencatat status 'Sent'

                // Log ke tabel notifications
                Notification::create([
                    'schedule_id' => $schedule->id,
                    'recipient_email' => $member->email,
                    'subject' => $subject,
                    'content' => $notificationContent,
                    'status' => 'Sent', // Asumsikan sukses
                ]);

            } catch (\Exception $e) {
                // Log kegagalan jika pengiriman email gagal
                Log::error("Gagal mengirim notifikasi untuk jadwal {$schedule->id} ke {$member->email}: " . $e->getMessage());

                Notification::create([
                    'schedule_id' => $schedule->id,
                    'recipient_email' => $member->email,
                    'subject' => $subject,
                    'content' => $notificationContent,
                    'status' => 'Failed', // Catat sebagai gagal
                ]);
            }
        }
    }
}