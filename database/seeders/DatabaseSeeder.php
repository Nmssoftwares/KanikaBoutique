<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin login: created only if it doesn't exist yet,
        // so it never overwrites a password you changed later.
        User::firstOrCreate(
            ['email' => 'kani@gmail.com'],
            [
                'name'              => 'Kanika',
                'password'          => 'kani@nms',
                'is_admin'          => true,
                'email_verified_at' => now(),
            ]
        );

        // Website settings and starter photos
        $this->call(SiteSeeder::class);
        $this->call(FixContentSeeder::class);
        $this->call(ResetAdminSeeder::class);
    }
}