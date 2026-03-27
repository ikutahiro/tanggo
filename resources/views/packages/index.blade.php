@extends('layouts.app')

@section('title', 'Packages list')

@section('page_styles')
    <style>
        .packages-list-section {
            display: flex;
            background-color: #ffffff; 
            justify-content: center;
        }

        .packages-list-title {
            font-size: 28px;
            margin-bottom: 24px;
        }

    </style>
@endsection

@section('content')
<section class="packages-list-section">
    <h1 class="packages-list-title">Packages List</h1>
    <ul>
        <a href="{{ route('packages.index', ['level' => 'basic']) }}">初級の単語５０</a>
    </ul>
</section>

@endsection