<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    private const FIELDS = [
        'top_bar'   => 'Top banner text',
        'phone'     => 'Phone number (shown on site)',
        'whatsapp'  => 'WhatsApp number with country code, digits only (e.g. 919924324130)',
        'address'   => 'Shop address',
        'hours'     => 'Opening hours',
        'instagram' => 'Instagram username (without @)',
        'youtube'   => 'YouTube handle (e.g. @kanikatailors) or full channel link',
    ];

    public function edit()
    {
        $values = [];
        foreach (self::FIELDS as $key => $label) {
            $values[$key] = Content::get($key);
        }

        return view('admin.settings', ['fields' => self::FIELDS, 'values' => $values]);
    }

    public function update(Request $request)
    {
        $data = $request->validate(
            collect(self::FIELDS)->map(fn () => 'nullable|string|max:255')->all()
        );

        foreach (self::FIELDS as $key => $label) {
            Content::updateOrCreate(['key' => $key], ['value' => $data[$key] ?? '']);
        }

        return back()->with('status', 'Settings saved.');
    }
}