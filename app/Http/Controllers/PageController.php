<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function sunglasses()
    {
        return view('sunglasses');
    }

    public function optical()
    {
        return view('optical');
    }

    public function accessories()
    {
        return view('accessories');
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}
