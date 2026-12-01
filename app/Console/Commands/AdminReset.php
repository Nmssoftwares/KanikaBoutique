<?php

namespace App\Console\Commands;

use App\Models\Content;
use App\Models\Item;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AdminReset extends Command
{
    protected $signature = 'admin:reset {email=kani@gmail.com} {password=kani@nms}';

    protected $description = 'Create or reset the admin login';

    public function handle(): int
    {
        $user = User::firstOrNew(['email' => $this->argument('email')]);

        $user->forceFill([
            'name'              => $user->name ?: 'Kanika',
            'password'          => $this->argument('password'),
            'is_admin'          => true,
            'email_verified_at' => now(),
        ])->save();

        $this->info('Database : ' . DB::connection()->getDatabaseName());
        $this->info('Admin    : ' . $user->email . ' (password set)');
        $this->info('Users: ' . User::count() . ' | Photos: ' . Item::count() . ' | Settings: ' . Content::count());

        return self::SUCCESS;
    }
}