<?php

namespace App\Http\Controllers;

use App\Models\Word;
use Illuminate\Http\Request;

class WordController extends Controller
{
    public function index()
    {
        $words = Word::all();
        
        return view('words.index', compact('words'));
    }

    public function create()
    {
        return view('words.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'word' => 'required|unique:words,word',
            // 'example' => 'required',
        ]);

        Word::create([
            'word' => $request->word,
            'reading' => $request->reading,
            'meaning' => $request->meaning,
            'example' => $request->example,
            'review_count' => 0,
        ]);
        
        return redirect('/words');
    }

    public function show($id) 
    {
        $word = Word::findOrFail($id);
        
        return view('words.show', compact('word'));


    }

    public function edit($id)
    {
        $word = Word::findOrFail($id);

        return view('words.edit', compact('word'));
    }

    public function update(Request $request, $id)
    {
        $request ->validate([
            'word' => 'required|unique:words,word,'. $id,
            'reading' => 'required',
            'meaning' => 'required',
            'example' => 'required',

        ]);

        $word = Word::findOrFail($id);

        $word->update([
            'word' => $request->word,
            'reading' => $request->reading,
            'meaning' => $request->meaning,
            'example' => $request->example,
            'review_count' => 0,
        ]);

        return redirect('/words');
    }

    public function destroy($id)
    {
        $word = Word::findOrFail($id);
        $word->delete();

        return redirect('/words');
    }

}
