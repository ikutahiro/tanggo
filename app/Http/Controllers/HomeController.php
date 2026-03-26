<?php

namespace App\Http\Controllers;

use App\Models\Word;
use Illuminate\Http\Request;


class HomeController extends Controller
{
    public function index() 
    {
            $words = Word::latest()->take(3)->get();
            return view('home', compact('words'));
    }
}
