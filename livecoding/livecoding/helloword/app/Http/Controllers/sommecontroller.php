<?php

namespace App\Http\Controllers;
use App\Services\SommeServices;
use Illuminate\Contracts\View\View;

class sommecontroller extends Controller
{
    public function index($x, $y): View
    {
        $sommeService = new SommeServices();
        $sum = $sommeService->calculateSum($x, $y);

        return view('somme', [
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version(),
            'x' => $x,
            'y' => $y,
            'sum' => $sum
        ]);
    }
}
