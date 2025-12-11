<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // ----------------------------------------------------------
        // GATE OTORISASI (DIPERBAIKI DENGAN ==)
        // Menggunakan '==' agar "2" (string dari DB) dianggap sama dengan 2 (integer)
        // ----------------------------------------------------------

        // 1. Gate untuk Admin (Role ID 1)
        Gate::define('access-admin-panel', function (User $user) {
            return $user->role_id == 1;
        });
        
        Gate::define('manage-schedules', function (User $user) {
            return $user->role_id == 1;
        });

        // 2. Gate untuk Anggota (Role ID 2)
        // Ini kunci perbaikan untuk tombol "Saya Hadir"
        Gate::define('access-member-panel', function (User $user) {
            return $user->role_id == 2;
        });

        Gate::define('confirm-attendance', function (User $user) {
            return $user->role_id == 2;
        });

        // 3. Super Admin Gate (Bypass)
        Gate::before(function (User $user, string $ability) {
            if ($user->role_id == 1) {
                return true;
            }
        });
    }
}