<?php 
namespace App\Http\Controllers;
use app\services\sommeservices;
use Illuminate\contracts\View\View;
class sommecontrollers extends Controller
{
    public function index($x , $y): view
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