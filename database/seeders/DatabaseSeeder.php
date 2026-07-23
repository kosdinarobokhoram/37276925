<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Advertisements\Database\Seeders\AdvertisementSeeder;
use Modules\Banks\Database\Seeders\BanksModuleSeeder;
use Modules\UserManagement\Database\Seeders\RolePermissionSeeder;
use Database\Seeders\BankPlansSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );

        $this->call(RolePermissionSeeder::class);
        $this->call(ProvinceSeeder::class);
        $this->call(BankFallbackSeeder::class);
        $this->call(BanksModuleSeeder::class);
        $this->call(BankPlansSeeder::class);
        $this->call(AdvertisementSeeder::class);
        $this->call(RatingsSeeder::class);
        $this->call(\Modules\Chat\Database\Seeders\ChatModuleSeeder::class);
    }
}
