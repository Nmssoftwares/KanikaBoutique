<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Visit;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        Visit::record($request);

        return view('home', [
            'collection' => Item::live()->where('section', 'collection')->get(),
            'kurtis'     => Item::live()->where('section', 'kurti')->get(),
        ]);
    }

    public function track(Request $request, string $label)
    {
        Visit::record($request, 'click', $label);

        return response()->noContent();
    }
}