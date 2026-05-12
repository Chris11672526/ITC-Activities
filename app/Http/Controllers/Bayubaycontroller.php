<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Bayubaycontroller extends Controller
{
    public function display(){
        $info = [
            'name' => 'Chris Lawrence Bayubay',
            'age' => '19 years old',
            'course' => 'BSIT'
        ];
         return view('bayubay.display', compact('info'));
    }
}
