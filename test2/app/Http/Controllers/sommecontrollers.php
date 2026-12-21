<?php 
namespace App\Http\Controllers;
use App\services\sommeservices;
use Illuminate\Contracts\View\View;
class sommecontrollers extends Controller
{
    public function index($x , $y): View
    {  
        $sommeseriveces = new sommeservices();
        $sum = $sommeseriveces->calculatesum($x,$y);
        return view ('somme', [
            'x'=> $x,
            'y'=>$y,
            'sum'=>$sum
        ]);
    }
}