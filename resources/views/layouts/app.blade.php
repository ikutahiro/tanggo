<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tanggo')</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #fcfcfc;
            color: #222;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .global-nav {
            display: flex;
            justify-content: flex-end;
            gap: 30px;
            padding: 30px 40px;
            font-size: 18px;
            font-weight: 600;
            box-sizing: border-box;
        }

        .page-content {
            padding: 0 40px 40px;
            box-sizing: border-box;
        }

        @yield('page_styles')
    </style>
</head>
<body>
    <nav class="global-nav">
        <a href="{{ url('/') }}">TOP</a>
        <a href="{{ url('/words') }}">WORDS</a>
        <a href="{{ url('/words/create') }}">ADD</a>
    </nav>

    <main class="page-content">
        @yield('content')
    </main>
</body>
</html>