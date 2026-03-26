@extends('layouts.app')

@section('title', 'Word Detail')

@section('page_styles')
    <style>
        .word-detail-section {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 20px;
            max-width: 720px;
            margin: 0 auto;
        }

        .word-detail-title {
            font-size: 32px;
            margin-bottom: 24px;
        }

        .word-detail-item {
            margin-bottom: 12px;
            color: #555;
        }

        .word-detail-actions {
            margin-top: 24px;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .word-detail-actions a,
        .word-detail-actions button {
            border: 1px solid #ddd;
            background-color: #fff;
            color: #222;
            border-radius: 999px;
            padding: 10px 18px;
            cursor: pointer;
            text-decoration: none;
        }

        .word-detail-actions button:hover,
        .word-detail-actions a:hover {
            background-color: #222;
            color: #fff;
            border-color: #222;
        }
    </style>
@endsection

@section('content')
    <section class="word-detail-section">
        <h1 class="word-detail-title">{{ $word->word }}</h1>

        <p class="word-detail-item">Reading: {{ $word->reading }}</p>
        <p class="word-detail-item">Meaning: {{ $word->meaning }}</p>
        <p class="word-detail-item">Example: {{ $word->example }}</p>

        <div class="word-detail-actions">
            <a href="{{ route('words.edit', $word->id) }}">Edit</a>

            <form method="POST" action="{{ route('words.destroy', $word->id) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
    </section>
@endsection