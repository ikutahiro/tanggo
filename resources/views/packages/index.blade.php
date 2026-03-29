@extends('layouts.app')

@section('title', 'Packages list')

@section('page_styles')
<style>
    body {
        background-color: #fcfcfc;
        color: #222;
        margin: 0;
    }

    .packages-list-section {
        padding: 80px 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
        background-color: #fcfcfc;
    }

    .packages-list-title {
        font-size: 28px;
        margin-bottom: 40px;
    }

    .packages-list {
        list-style: none;
        padding: 0;
        margin: 0;
        width: 100%;
        max-width: 400px;
    }

    .packages-list li {
        margin-bottom: 16px;
    }

    .package-card {
        display: block;
        padding: 20px 24px;
        border: 1px solid #eee;
        border-radius: 16px;
        background-color: #ffffff;
        text-decoration: none;
        color: #222;
        transition: 0.2s;
    }

    .package-card:hover {
        border-color: #ddd;
        transform: translateY(-2px);
    }

    .package-title {
        font-size: 18px;
    }
</style>
@endsection

@section('content')
<section class="packages-list-section">

    <h1 class="packages-list-title">Packages List</h1>

    <ul class="packages-list">
        <li>
            <a href="{{ route('packages.index', ['level' => 'basic']) }}" class="package-card">
                <span class="package-title">初級の単語５０</span>
            </a>
        </li>

        <li>
            <a href="{{ route('packages.index', ['level' => 'middle']) }}" class="package-card">
                <span class="package-title">中級の単語５０</span>
            </a>
        </li>

        <li>
            <a href="{{ route('packages.index', ['level' => 'high']) }}" class="package-card">
                <span class="package-title">上級の単語５０</span>
            </a>
        </li>
    </ul>

</section>
@endsection