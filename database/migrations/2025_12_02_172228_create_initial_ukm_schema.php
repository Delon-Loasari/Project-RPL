<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        // 1. Tabel roles (untuk RBAC)
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Contoh: 'admin', 'member'
            $table->string('display_name')->nullable();
            $table->timestamps();
        });

        // Modifikasi tabel users bawaan Laravel
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan foreign key role_id
            $table->foreignId('role_id')->nullable()->after('email')->constrained();
            
            // Kolom is_approved
            $table->boolean('is_approved')->default(false)->after('role_id'); 
        });

        // 2. Tabel schedules (Jadwal Latihan)
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('location');
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        // 3. Tabel attendances (Kehadiran) - TELAH DIKOREKSI
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            // Foreign key ke tabel users
            $table->foreignId('user_id')->constrained(); 
            // Foreign key ke tabel schedules, onDelete('cascade') menghapus kehadiran jika jadwal dihapus
            $table->foreignId('schedule_id')->constrained()->onDelete('cascade'); 
            
            // KOREKSI: Menggunakan nama kolom yang sesuai dengan Controller
            $table->string('attendance_status', 50)->default('Belum Konfirmasi'); 
            $table->boolean('is_confirmed')->default(false); // Kolom boolean untuk konfirmasi
            $table->string('reason', 500)->nullable(); // Kolom alasan (opsional)

            // Anda juga mungkin ingin menambahkan check_in_time jika statusnya 'Hadir'
            // $table->timestamp('check_in_time')->nullable();
            
            $table->timestamps();

            // Memastikan satu pengguna hanya punya satu status per jadwal
            $table->unique(['user_id', 'schedule_id']);
        });

        // 4. Tabel notifications (Log Notifikasi Asinkron)
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->nullable()->constrained()->onDelete('set null');
            $table->string('recipient_email');
            $table->string('subject');
            $table->text('content');
            $table->string('status')->default('Pending'); // 'Sent', 'Failed'
            $table->timestamps();
        });
    }

    /**
     * Revers migrasi.
     */
    public function down(): void
    {
        // Urutan drop harus terbalik dari urutan create, dimulai dari tabel yang memiliki foreign key
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('schedules');

        // Hapus foreign key dan kolom role_id dari users
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_approved'); 
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });

        Schema::dropIfExists('roles');
    }
};