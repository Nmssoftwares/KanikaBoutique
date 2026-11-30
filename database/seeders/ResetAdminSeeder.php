<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ResetAdminSeeder extends Seeder
{
    public function run(): void
    {
        $u = User::firstOrNew(['email' => 'kani@gmail.com']);

        $u->forceFill([
            'name'              => 'Kanika',
            'password'          => 'kani@nms',
            'is_admin'          => true,
            'email_verified_at' => now(),
        ])->save();

        $fresh = User::where('email', 'kani@gmail.com')->first();

        $this->command->info('Database : ' . DB::connection()->getDatabaseName());
        $this->command->info('Admin    : ' . $fresh->email . ' (is_admin=' . (int) $fresh->is_admin . ')');
        $this->command->info('Password : ' . (Hash::check('kani@nms', $fresh->password) ? 'MATCHES kani@nms' : 'DOES NOT MATCH'));
        $this->command->info('All users: ' . User::pluck('email')->implode(', '));
    }
}