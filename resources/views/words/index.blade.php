@extends('layouts.app')

@section('title', 'Words List')

@section('page_styles')
    <style>
        .word-list-section {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 20px;
        }

        .word-list-title {
            font-size: 28px;
            margin-bottom: 24px;
            color: #222;
        }

        .word-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .word-list-card {
            display: block;
            background-color: #ffffff;
            border: 1px solid #eee;
            border-radius: 16px;
            padding: 20px;
            transition: 0.2s;
        }

        .word-list-card:hover {
            border-color: #ddd;
            transform: translateY(-2px);
        }

        .word-list-card h3 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 20px;
            color: #222;
        }

        .word-list-card p {
            margin: 6px 0;
            color: #666;
        }

        .word-list-actions {
            margin-top: 16px;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .word-list-actions a {
            font-size: 14px;
            color: #222;
        }

        .word-list-actions button {
            border: 1px solid #ddd;
            background-color: #fff;
            color: #222;
            border-radius: 999px;
            padding: 8px 14px;
            cursor: pointer;
        }

        .word-list-actions button:hover {
            background-color: #222;
            color: #fff;
            border-color: #222;
        }

        .word-delete-form {
            margin: 0;
        }
    </style>
@endsection

@section('content')
    <section class="word-list-section">
        <h1 class="word-list-title">Words List</h1>

        <div class="word-list">
            @foreach ($words as $word)
                <div class="word-list-card">
                    <a href="{{ route('words.show', $word->id) }}">
                        <h3>{{ $word->word }}</h3>
                        <p>{{ $word->reading }}</p>
                        <p>{{ $word->meaning }}</p>
                        <p>{{ $word->example }}</p>
                    </a>

                    <div class="word-list-actions">
                        <a href="{{ route('words.edit', $word->id) }}">Edit</a>

                        <form method="POST" action="{{ route('words.destroy', $word->id) }}" class="word-delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection