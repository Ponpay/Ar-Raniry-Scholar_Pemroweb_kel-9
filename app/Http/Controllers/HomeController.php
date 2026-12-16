<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;

class HomeController extends Controller
{
    /** Landing publik (tanpa login): hero + shortcut + beasiswa terbuka */
    public function index()
    {
        return view('welcome', [
            'terbuka' => Beasiswa::where('status', Beasiswa::TERBIT)->orderBy('tenggat')->limit(8)->get(),
            'terbit'  => Beasiswa::where('status', Beasiswa::TERBIT)->count(),
        ]);
    }
}
