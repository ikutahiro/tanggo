<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanggo</title>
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

        .home-wrapper {
            min-height: 100vh;
            position: relative;
            padding: 30px 40px;
            box-sizing: border-box;
        }

        .top-nav {
            display: flex;
            justify-content: flex-end;
            gap: 30px;
            font-size: 18px;
            font-weight: 600;
        }

        .hero {
            min-height: calc(100vh - 120px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .hero-logo {
            font-size: 88px;
            font-weight: 700;
            letter-spacing: 6px;
            margin-bottom: 20px;
        }

        .hero-subtitle {
            font-size: 18px;
            margin-bottom: 10px;
            color: #333;
        }

        .hero-description {
            font-size: 15px;
            color: #666;
            margin-bottom: 30px;
        }

        .hero-actions {
            display: flex;
            gap: 16px;
        }

        .hero-button {
            display: inline-block;
            padding: 12px 22px;
            border: 1px solid #ddd;
            border-radius: 999px;
            font-size: 14px;
            color: #222;
            background-color: #fff;
            transition: 0.2s;
        }

        .hero-button:hover {
            background-color: #222;
            color: #fff;
            border-color: #222;
        }

        .scroll-text {
            position: absolute;
            left: 50%;
            bottom: 30px;
            transform: translateX(-50%);
            font-size: 13px;
            letter-spacing: 2px;
            color: #888;
        }

        .preview-section {
            padding: 80px 40px;
            background-color: #ffffff;
        }

        .preview-title {
            font-size: 26px;
            margin-bottom: 24px;
            color: #222;
        }

        .preview-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .preview-card {
            background-color: #ffffff;
            border: 1px solid #eee;
            border-radius: 16px;
            padding: 20px;
            transition: 0.2s;
        }

        .preview-card:hover {
            border-color: #ddd;
            transform: translateY(-2px);
        }

        .preview-card h3 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 20px;
            color: #222;
        }

        .preview-card p {
            margin: 6px 0;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="home-wrapper">
        <nav class="top-nav">
            <a href="/">TOP</a>
            <a href="/words">WORDS</a>
            <a href="/words/create">ADD</a>
        </nav>

        <section class="hero">
            <div class="hero-logo">TANGGO</div>
            
            <p class="hero-subtitle">언어를 배우는 가장 작은 시작</p>
            <p class="hero-description">단어를 저장하고, 읽고, 뜻을 익히고, 예문으로 복습하세요.</p>

            <div class="hero-actions">
                <a href="/packages" class="hero-button">단어 보러가기</a>
                <a href="/words/create" class="hero-button">단어 등록하기</a>
            </div>
        </section>

        <div class="scroll-text">SCROLL</div>
    </div>

    <section class="preview-section">
        <h2 class="preview-title">Tanggo Preview</h2>

        <div class="preview-list">
            
            @foreach ($words as $word)
                <a href="{{ route('words.show', $word->id) }}" class="preview-card">
                    <h3>{{ $word->word }}</h3>
                    <p>{{ $word->reading }}</p>
                    <p>{{ $word->meaning }}</p>
                    <p>{{ $word->example}}</p>
                </a>
            @endforeach

        </div>
    </section>
</body>
</html>