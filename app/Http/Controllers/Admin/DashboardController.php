<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'collection' => Item::where('section', 'collection')->count(),
            'kurti'      => Item::where('section', 'kurti')->count(),
            'hidden'     => Item::where('is_active', false)->count(),
            'recent'     => Item::latest()->take(6)->get(),
        ]);
    }
}