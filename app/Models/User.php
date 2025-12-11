<?php

namespace App\Models;

// Perubahan: Menambahkan BelongsTo untuk Relasi
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Diperlukan untuk mendefinisikan relasi

// Perubahan: Menghapus MustVerifyEmail karena Trait-nya dihapus di code Anda sebelumnya
// use Illuminate\Contracts\Auth\MustVerifyEmail; 

// Perubahan: Menghapus HasApiTokens karena Trait-nya dihapus di code Anda sebelumnya
// use Laravel\Sanctum\HasApiTokens; 

// Perubahan: Menghapus implements MustVerifyEmail

class User extends Authenticatable
{
    use HasFactory, Notifiable; 
    // use HasApiTokens, HasFactory, Notifiable; // HasApiTokens dihapus

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'is_approved',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            // PENTING: Mengkonversi nilai 1/0 dari DB menjadi boolean (true/false)
            'is_approved' => 'boolean', 
        ];
    }
    
    // ==========================================================
    // RELASI
    // ==========================================================
    
    /**
     * Definisi Relasi: User memiliki satu Role (many-to-one).
     * Ini memungkinkan penggunaan $user->role dan User::with('role').
     *
     * @return BelongsTo
     */
    public function role(): BelongsTo
    {
        // Relasi mengacu pada Model Role dan menggunakan foreign key 'role_id'
        return $this->belongsTo(Role::class);
    }

    // ==========================================================
    // ROLE HELPER METHODS
    // ==========================================================

    // Mengasumsikan role_id: 1 = Admin, 2 = Member
    public function isAdmin(): bool
    {
        return $this->role_id === 1;
    }

    public function isMember(): bool
    {
        return $this->role_id === 2;
    }
}