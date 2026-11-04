<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder akun uji untuk mengecek alur approval lembur:
 *
 *   1. Pengaju (role "user")        -> submit (Waiting).
 *   2. Kadept  (role "kadept")      -> teruskankan ke HRD (Waiting List).
 *   3. HRD     (departemen HRGA)    -> setujui (Approve).
 *
 * Akun "dept" ikut dibuat sebagai akun tambahan departemen Produksi.
 * Semua akun memakai password: "password".
 */
class LemburApprovalUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            // name, email, roles, departement
            ['Pengaju Test', 'pengaju.test@arjayaprint.com', 'user', 'Produksi'],
            ['Dept Test', 'dept.test@arjayaprint.com', 'dept', 'Produksi'],
            ['Kadept Test', 'kadept.test@arjayaprint.com', 'kadept', 'Produksi'],
            ['HRD Test', 'hrd.test@arjayaprint.com', 'dept', 'HRGA'],
        ];

        foreach ($users as [$name, $email, $roles, $departement]) {
            // updateOrCreate supaya seeder idempotent (tidak menduplikasi bila dijalankan ulang).
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'roles' => $roles,
                    'departement' => $departement,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );

            $this->command->info("LemburApprovalUserSeeder: {$name} ({$roles} / {$departement}) siap.");
        }
    }
}
