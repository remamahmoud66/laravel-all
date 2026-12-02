<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
public function index()
    {
        $name = "rima";
        $colors =['red','yellow','green'];
        $product =(object)['name'=>'laptop','price'=>1000];
        return view('welcome',compact('name','colors','product'));
    }
}
