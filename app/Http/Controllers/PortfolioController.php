<?php

namespace App\Http\Controllers;

class PortfolioController extends Controller
{
    public function home(){
        return view('home');
    }

    public function projects(){
        return view('projects');
    }

    public function contact(){
        return view('contact');
    }
}
