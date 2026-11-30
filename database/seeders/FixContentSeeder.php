<?php

namespace Database\Seeders;

use App\Models\Content;
use Illuminate\Database\Seeder;

class FixContentSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'address'   => 'B-4/368 Siddhartha Bungalow Sama Savali Road Vadodara',
            'hours'     => 'Mon – Sat, 9:00 AM – 7:00 PM',
            'instagram' => 'parjapti_p',   // type username here, without @
            'youtube'   => '@Kaniskaprajapati7333',   // type handle here, e.g. @kanikatailors
        ];

        foreach ($defaults as $key => $value) {
            $row = Content::firstOrCreate(['key' => $key], ['value' => $value]);

            // fill ONLY if empty, never overwrite what the admin saved
            if (blank($row->value) && ! blank($value)) {
                $row->update(['value' => $value]);
            }
        }

        foreach (Content::pluck('value', 'key') as $k => $v) {
            $this->command->line("$k = $v");
        }
    }
}