@extends('layouts.app')

@section('title', 'Edit Word')

@section('page_styles')
    <style>
        .word-form-section {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 20px;
            max-width: 720px;
            margin: 0 auto;
        }

        .word-form-title {
            font-size: 28px;
            margin-bottom: 24px;
        }

        .word-form-group {
            margin-bottom: 20px;
        }

        .word-form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
        }

        .word-form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ddd;
            border-radius: 12px;
            box-sizing: border-box;
        }

        .word-form-button {
            border: 1px solid #ddd;
            background-color: #fff;
            color: #222;
            border-radius: 999px;
            padding: 10px 18px;
            cursor: pointer;
        }

        .word-form-button:hover {
            background-color: #222;
            color: #fff;
            border-color: #222;
        }
    </style>
@endsection

@section('content')
    <section class="word-form-section">
        <h1 class="word-form-title">Edit Word</h1>

        <form method="POST" action="{{ route('words.update', $word->id) }}">
            @csrf
            @method('PUT')

            <div class="word-form-group">
                <label for="word">Word</label>
                <input type="text" id="word" name="word" value="{{ old('word', $word->word) }}">

                @error('word')
                <p style="color:red;">{{ $message }}</p>
                @enderror
            </div>

            <div class="word-form-group">
                <label for="reading">Reading</label>
                <input type="text" id="reading" name="reading" value="{{ old('reading', $word->reading) }}">

                @error('reading')
                <p style="color:red;">{{ $message }}</p>
                @enderror
            </div>

            <div class="word-form-group">
                <label for="meaning">Meaning</label>
                <input type="text" id="meaning" name="meaning" value="{{ old('meaning', $word->meaning) }}">

                @error('meaning')
                <p style="color:red;">{{ $message }}</p>
                @enderror
            </div>

            <div class="word-form-group">
                <label for="example">Example</label>
                <input type="text" id="example" name="example" value="{{ old('word', $word->example) }}">

                @error('example')
                <p style="color:red;">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="word-form-button">Update</button>
        </form>
    </section>
@endsection