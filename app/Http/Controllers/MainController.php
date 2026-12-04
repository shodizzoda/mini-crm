<?php

namespace App\Http\Controllers;

class MainController extends Controller
{
    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}
