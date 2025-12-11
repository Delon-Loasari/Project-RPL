<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Attendance;
use Illuminate\Auth\Access\Response;

class AttendancePolicy
{
    /**
     * Tentukan apakah pengguna dapat melakukan Check-In (membuat entri kehadiran).
     * Logika: Hanya Anggota (Member) yang sudah disetujui (is_approved=1) yang boleh Check-In.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user): Response
    {
        // ASUMSI: Method isMember() dan isAdmin() tersedia di User Model.
        
        // 1. Cek Peran (Role)
        if (!$user->isMember()) {
            return Response::deny('Aksi ditolak: Hanya Anggota (Member) yang dapat melakukan Check-In.');
        }

        // 2. Cek Status Persetujuan
        // Nilai $user->is_approved adalah boolean karena di-cast di User Model.
        if (!$user->is_approved) {
            return Response::deny('Aksi ditolak: Akun Anggota Anda belum disetujui oleh Admin.');
        }
        
        // Lolos semua pemeriksaan, izinkan aksi
        return Response::allow();
    }

    /**
     * Tentukan apakah pengguna dapat mengkonfirmasi/mengubah status kehadiran (Aksi Konfirmasi Kehadiran).
     * Ini mengacu pada logika otorisasi Anggota vs Admin.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Attendance  $attendance
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function confirm(User $user, Attendance $attendance)
    {
        // Aturan 1: Jika pengguna adalah Admin/Pengurus, izinkan semua tindakan.
        if ($user->isAdmin()) {
            return Response::allow();
        }

        // Aturan 2: Jika pengguna adalah Anggota, mereka hanya boleh mengkonfirmasi
        // data kehadiran yang berhubungan dengan ID pengguna mereka sendiri.
        if ($user->isMember()) {
            return $user->id === $attendance->user_id
                ? Response::allow()
                : Response::deny('Anda tidak diizinkan mengkonfirmasi kehadiran anggota lain.');
        }

        // Aturan default: Tolak.
        return Response::deny('Anda tidak memiliki izin untuk melakukan tindakan ini.');
    }


    /**
     * Tentukan apakah pengguna dapat melihat daftar (index) data kehadiran.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        // Semua user terautentikasi dapat melihat daftar kehadiran (seperti yang Anda definisikan)
        return true; 
    }

    /**
     * Tentukan apakah pengguna dapat melihat satu entri kehadiran.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Attendance  $attendance
     * @return bool
     */
    public function view(User $user, Attendance $attendance): bool
    {
        // Admin dapat melihat semua, Member hanya dapat melihat milik sendiri
        return $user->isAdmin() || $user->id === $attendance->user_id;
    }
    
    /**
     * Tentukan apakah pengguna dapat memperbarui entri kehadiran (selain konfirmasi).
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Attendance  $attendance
     * @return bool
     */
    public function update(User $user, Attendance $attendance): bool
    {
        // Hanya Admin yang dapat memperbarui data kehadiran (seperti yang Anda definisikan)
        return $user->isAdmin();
    }

    /**
     * Tentukan apakah pengguna dapat menghapus entri kehadiran.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Attendance  $attendance
     * @return bool
     */
    public function delete(User $user, Attendance $attendance): bool
    {
        // Hanya Admin yang dapat menghapus data kehadiran (seperti yang Anda definisikan)
        return $user->isAdmin();
    }

    /**
     * Tentukan apakah pengguna dapat memulihkan entri kehadiran yang dihapus.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Attendance  $attendance
     * @return bool
     */
    public function restore(User $user, Attendance $attendance): bool
    {
        return $user->isAdmin();
    }

    /**
     * Tentukan apakah pengguna dapat menghapus paksa entri kehadiran.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Attendance  $attendance
     * @return bool
     */
    public function forceDelete(User $user, Attendance $attendance): bool
    {
        return $user->isAdmin();
    }
}