<?php

namespace Database\Seeders;

use App\Models\Content;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;

// Safe to run any time: it only adds what is MISSING and never overwrites.
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->admin();
        $this->settings();
        $this->photos();
    }

    private function admin(): void
    {
        if (User::where('email', 'kani@gmail.com')->exists()) {
            return;
        }

        User::forceCreate([
            'name'              => 'Kanika',
            'email'             => 'kani@gmail.com',
            'password'          => 'kani@nms',
            'is_admin'          => true,
            'email_verified_at' => now(),
        ]);
    }

    private function settings(): void
    {
        $defaults = [
            'top_bar'   => 'Perfect Stitching, Perfect Style',
            'phone'     => '99243 24130',
            'whatsapp'  => '919924324130',
            'address'   => 'B-4/368 Siddhartha Bungalow Sama Savali Road Vadodara',
            'hours'     => 'Mon – Sat, 9:00 AM – 7:00 PM',
            'instagram' => 'parjapti_p',
            'youtube'   => '@Kaniskaprajapati7333',
        ];      

        foreach ($defaults as $key => $value) {
            Content::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }

    private function photos(): void
    {
        if (Item::count() > 0) {
            return;
        }

        $collection = [
            ['m1', 'Sweetheart neckline', 'Silk blouse'],
            ['m2', 'Scalloped tie-up back', 'Back design'],
            ['g1', 'Sage green sweetheart', 'Blouse'],
            ['g2', 'Ruffle tassel tie', 'Back design'],
            ['d1', 'Embroidered sharara', 'Salwar set'],
            ['d2', 'Mirror-work anarkali', 'Festive'],
        ];
        foreach ($collection as $i => [$img, $title, $sub]) {
            Item::create(['section' => 'collection', 'title' => $title, 'subtitle' => $sub, 'image' => "images/$img.jpg", 'sort_order' => $i]);
        }

        $kurtis = [
            'Blue block-print square neck', 'Black halter print', 'Teal tie-strap with tassels', 'Ivory halter block print',
            'Red embroidered flare sleeve', 'Ivory floral buti', 'Indigo geometric print', 'Rust cold-shoulder',
        ];
        foreach ($kurtis as $i => $title) {
            Item::create(['section' => 'kurti', 'title' => $title, 'image' => 'images/k' . ($i + 1) . '.jpg', 'sort_order' => $i]);
        }
    }
}