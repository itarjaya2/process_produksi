<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call(DepartemenSeeder::class);
        $this->call(ProcessNameSeeder::class);

        if (! app()->environment('production')) {
            $this->call([
                HrisTrainingSeeder::class,
                AssetSeeder::class,
                OnboardingTaskSeeder::class,
                OffboardingTaskSeeder::class,
                NewLemburSeeder::class,
                TimeOffSeeder::class,
                LemburApprovalUserSeeder::class,
            ]);
        }

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'roles' => 'user',
            'departement' => 'IT',
        ]);
    }
}
