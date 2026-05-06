<?php

namespace App\Http\Controllers;

use App\Models\Haircut;
use Illuminate\Http\Request;

class HaircutController extends Controller
{
    public function index(){
        $haircuts=Haircut::all();
        return view('index',compact('haircuts'));
    }
}
