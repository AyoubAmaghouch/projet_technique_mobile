<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class sommecontroller extends Controller
{
    public function index($x, $y): View
    {
        return view('somme', [
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version(),
            'x' => $x,
            'y' => $y
        ]);
    }
}
