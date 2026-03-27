<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Word;

class PackageController extends Controller
{
    public function package ()
    {
        return view('packages.index');
    }

    public function index($level)
    {
          $words = Word::where('level', $level)->get();

        return view('words.index', compact('words') );
    }
        


}
