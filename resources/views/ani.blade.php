<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ふぉとぶうす</title>
    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --bg: #f3f3f1;
            --panel: #ffffff;
            --text: #171717;
            --muted: #7a7a7a;
            --line: #e5e5e5;
            --line-dark: #2d2d2d;
            --black: #111111;
            --white: #ffffff;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(255,255,255,0.8), transparent 30%),
                linear-gradient(180deg, #f7f7f5 0%, #efefec 100%);
            font-family: "Hiragino Maru Gothic ProN", "Yu Gothic", "Meiryo", Arial, sans-serif;
            color: var(--text);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
        }

        .booth {
            width: 100%;
            max-width: 520px;
            background: var(--panel);
            border-radius: 28px;
            box-shadow:
                0 24px 60px rgba(0,0,0,0.08),
                inset 0 1px 0 rgba(255,255,255,0.8);
            padding: 20px;
            border: 1px solid rgba(255,255,255,0.8);
        }

        .title {
            text-align: center;
            font-size: 24px;
            margin-bottom: 8px;
            letter-spacing: 0.08em;
        }

        .sub {
            text-align: center;
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 18px;
            letter-spacing: 0.02em;
        }

        .camera-stage {
            position: relative;
            width: 100%;
            aspect-ratio: 3 / 4;
            border-radius: 22px;
            overflow: hidden;
            margin-bottom: 16px;
            background: var(--black);
            border: 1px solid var(--line-dark);
            box-shadow:
                inset 0 0 0 1px rgba(255,255,255,0.04),
                0 12px 30px rgba(0,0,0,0.18);
        }

        video,
        .captured-photo {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            background: #cfcfcf;
        }

        video {
            transform: scaleX(-1);
            filter: var(--live-filter, none);
            z-index: 1;
        }

        .captured-photo {
            display: none;
            z-index: 2;
        }

        .ui-overlay {
            position: absolute;
            inset: 0;
            z-index: 3;
            pointer-events: none;
            background:
                linear-gradient(to bottom, rgba(0,0,0,0.26), transparent 24%),
                linear-gradient(to top, rgba(0,0,0,0.40), transparent 34%);
        }

        .ui-overlay::before {
            content: "";
            position: absolute;
            inset: 14px;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.12);
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.03);
        }

        .camera-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 4;
            background: rgba(255,255,255,0.90);
            color: #444;
            font-size: 12px;
            padding: 8px 10px;
            border-radius: 999px;
            letter-spacing: 0.03em;
            box-shadow: 0 8px 18px rgba(0,0,0,0.10);
        }

        .camera-meta {
            position: absolute;
            right: 14px;
            bottom: 16px;
            z-index: 4;
            color: rgba(255,255,255,0.92);
            font-size: 12px;
            letter-spacing: 0.08em;
            text-align: right;
            line-height: 1.4;
        }

        .caption {
            text-align: center;
            font-size: 16px;
            margin-bottom: 14px;
            letter-spacing: 0.02em;
        }

        .controls {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        button {
            border: none;
            border-radius: 14px;
            padding: 12px;
            font-size: 14px;
            cursor: pointer;
            background: var(--black);
            color: var(--white);
            transition: transform 0.15s ease, opacity 0.15s ease, background 0.15s ease;
            font-family: inherit;
            letter-spacing: 0.01em;
        }

        button:hover {
            transform: translateY(-1px);
            opacity: 0.94;
        }

        .secondary {
            background: #ededed;
            color: var(--text);
        }

        .filters {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-top: 12px;
        }

        .filter-btn.active {
            background: #dcdcdc;
            color: #111;
        }

        .meta {
            text-align: center;
            margin-top: 12px;
            font-size: 12px;
            color: #888;
            letter-spacing: 0.04em;
        }

        canvas {
            display: none;
        }

        @media (max-width: 480px) {
            body {
                padding: 14px;
            }

            .booth {
                padding: 16px;
                border-radius: 22px;
            }

            .title {
                font-size: 21px;
            }
        }
    </style>
</head>
<body>
    <div class="booth">
        <div class="title">ふぉとぶうす</div>
        <div class="sub">きょうの きろくを のこそう</div>

        <div class="camera-stage">
            <video id="video" autoplay playsinline muted></video>
            <img id="capturedPhoto" class="captured-photo" alt="captured">
            <div class="ui-overlay"></div>
            <div class="camera-badge" id="filterLabel">さくら ・ 1まい</div>
            <div class="camera-meta" id="cameraMeta">
                TOKYO MOOD<br>
                2026
            </div>
        </div>

        <div class="caption" id="captionText">きょうの きぶん</div>

        <div class="controls">
            <button id="startCameraBtn">かめら すたあと</button>
            <button id="captureBtn">さつえい</button>
            <button id="resetBtn" class="secondary">りせっと</button>
            <button id="downloadBtn">ほぞん</button>
            <button id="captionBtn" class="secondary">ことば へんこう</button>
            <button id="togglePreviewBtn" class="secondary">ぷれびゅう きりかえ</button>
        </div>

        <div class="filters">
            <button class="filter-btn active" data-filter="sakura">さくら</button>
            <button class="filter-btn secondary" data-filter="tokyo">とうきょう</button>
            <button class="filter-btn secondary" data-filter="retro">れとろ</button>
            <button class="filter-btn secondary" data-filter="mono">ものくろ</button>
        </div>

        <div class="meta" id="dateText"></div>
    </div>

    <canvas id="captureCanvas"></canvas>
    <canvas id="downloadCanvas"></canvas>

    <script>
        const video = document.getElementById('video');
        const capturedPhoto = document.getElementById('capturedPhoto');
        const captureCanvas = document.getElementById('captureCanvas');
        const downloadCanvas = document.getElementById('downloadCanvas');
        const startCameraBtn = document.getElementById('startCameraBtn');
        const captureBtn = document.getElementById('captureBtn');
        const resetBtn = document.getElementById('resetBtn');
        const downloadBtn = document.getElementById('downloadBtn');
        const captionBtn = document.getElementById('captionBtn');
        const togglePreviewBtn = document.getElementById('togglePreviewBtn');
        const filterButtons = document.querySelectorAll('.filter-btn');
        const filterLabel = document.getElementById('filterLabel');
        const captionText = document.getElementById('captionText');
        const dateText = document.getElementById('dateText');
        const cameraMeta = document.getElementById('cameraMeta');

        let stream = null;
        let currentFilter = 'sakura';
        let capturedImage = null;
        let showingCaptured = false;

        const captions = [
            'きょうの きぶん',
            'しずかな いちにち',
            'いまの わたし',
            'きょうの おもいで',
            'やさしい ひかり'
        ];

        const filterConfigs = {
            sakura: {
                label: 'さくら',
                css: 'brightness(1.06) contrast(0.98) saturate(1.02) sepia(0.04)',
                draw(ctx, w, h) {
                    ctx.fillStyle = 'rgba(255,255,255,0.03)';
                    ctx.fillRect(0, 0, w, h);
                }
            },
            tokyo: {
                label: 'とうきょう',
                css: 'brightness(0.92) contrast(1.08) saturate(1.05) hue-rotate(8deg)',
                draw(ctx, w, h) {
                    ctx.fillStyle = 'rgba(20, 25, 35, 0.10)';
                    ctx.fillRect(0, 0, w, h);
                }
            },
            retro: {
                label: 'れとろ',
                css: 'brightness(1.03) contrast(0.94) saturate(0.82) sepia(0.18)',
                draw(ctx, w, h) {
                    ctx.fillStyle = 'rgba(230, 220, 210, 0.08)';
                    ctx.fillRect(0, 0, w, h);
                }
            },
            mono: {
                label: 'ものくろ',
                css: 'grayscale(1) contrast(1.08) brightness(1.02)',
                draw(ctx, w, h) {
                    ctx.fillStyle = 'rgba(20,20,20,0.04)';
                    ctx.fillRect(0, 0, w, h);
                }
            }
        };

        function updateDate() {
            const now = new Date();
            const y = now.getFullYear();
            const m = String(now.getMonth() + 1).padStart(2, '0');
            const d = String(now.getDate()).padStart(2, '0');
            dateText.textContent = `${y}.${m}.${d} ・ きょうの きろく`;
            cameraMeta.innerHTML = `TOKYO MOOD<br>${y}.${m}.${d}`;
        }

        function updateLabel() {
            filterLabel.textContent = `${filterConfigs[currentFilter].label} ・ 1まい`;
        }

        function setCapturedView(show) {
            showingCaptured = show;
            capturedPhoto.style.display = show && capturedImage ? 'block' : 'none';
            video.style.visibility = show ? 'hidden' : 'visible';
        }

        updateDate();

        function setFilter(name) {
            currentFilter = name;
            video.style.setProperty('--live-filter', filterConfigs[name].css);

            filterButtons.forEach(btn => {
                btn.classList.remove('active');
                btn.classList.add('secondary');

                if (btn.dataset.filter === name) {
                    btn.classList.add('active');
                    btn.classList.remove('secondary');
                }
            });

            updateLabel();
        }

        setFilter('sakura');

        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                setFilter(btn.dataset.filter);
            });
        });

        async function startCamera() {
            if (stream) return;

            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'user',
                        width: { ideal: 1280 },
                        height: { ideal: 960 }
                    },
                    audio: false
                });

                video.srcObject = stream;
            } catch (error) {
                alert('かめらを つかえません。けんげんを かくにんしてください。');
                console.error(error);
            }
        }

        function resetPhoto() {
            capturedImage = null;
            capturedPhoto.removeAttribute('src');
            setCapturedView(false);
        }

        function drawModernOverlay(ctx, w, h) {
            const topGrad = ctx.createLinearGradient(0, 0, 0, h * 0.28);
            topGrad.addColorStop(0, 'rgba(0,0,0,0.26)');
            topGrad.addColorStop(1, 'rgba(0,0,0,0)');
            ctx.fillStyle = topGrad;
            ctx.fillRect(0, 0, w, h);

            const bottomGrad = ctx.createLinearGradient(0, h, 0, h * 0.66);
            bottomGrad.addColorStop(0, 'rgba(0,0,0,0.40)');
            bottomGrad.addColorStop(1, 'rgba(0,0,0,0)');
            ctx.fillStyle = bottomGrad;
            ctx.fillRect(0, 0, w, h);

            ctx.strokeStyle = 'rgba(255,255,255,0.12)';
            ctx.lineWidth = Math.max(2, Math.round(w * 0.004));
            roundRect(ctx, 20, 20, w - 40, h - 40, 24);
            ctx.stroke();

            ctx.fillStyle = 'rgba(255,255,255,0.90)';
            roundRect(ctx, 24, 24, w * 0.26, h * 0.07, h * 0.035);
            ctx.fill();

            ctx.fillStyle = '#444';
            ctx.font = `${Math.round(w * 0.028)}px Arial`;
            ctx.textAlign = 'left';
            ctx.fillText(`${filterConfigs[currentFilter].label} ・ 1まい`, 42, 24 + h * 0.045);

            ctx.fillStyle = 'rgba(255,255,255,0.92)';
            ctx.font = `${Math.round(w * 0.025)}px Arial`;
            ctx.textAlign = 'right';
            const metaLine1 = 'TOKYO MOOD';
            const metaLine2 = dateText.textContent.split(' ・ ')[0];
            ctx.fillText(metaLine1, w - 34, h - 58);
            ctx.fillText(metaLine2, w - 34, h - 28);

            ctx.fillStyle = 'rgba(255,255,255,0.94)';
            ctx.font = `bold ${Math.round(w * 0.038)}px Arial`;
            ctx.textAlign = 'center';
            ctx.fillText(captionText.textContent, w / 2, h - 34);
        }

        function roundRect(ctx, x, y, width, height, radius) {
            ctx.beginPath();
            ctx.moveTo(x + radius, y);
            ctx.lineTo(x + width - radius, y);
            ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
            ctx.lineTo(x + width, y + height - radius);
            ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
            ctx.lineTo(x + radius, y + height);
            ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
            ctx.lineTo(x, y + radius);
            ctx.quadraticCurveTo(x, y, x + radius, y);
            ctx.closePath();
        }

        async function captureCurrentPhoto() {
            if (!video.videoWidth) return;

            const w = video.videoWidth;
            const h = video.videoHeight;

            captureCanvas.width = w;
            captureCanvas.height = h;

            const ctx = captureCanvas.getContext('2d');
            ctx.clearRect(0, 0, w, h);

            ctx.save();
            ctx.translate(w, 0);
            ctx.scale(-1, 1);
            ctx.filter = filterConfigs[currentFilter].css;
            ctx.drawImage(video, 0, 0, w, h);
            ctx.restore();

            ctx.filter = 'none';
            filterConfigs[currentFilter].draw(ctx, w, h);
            drawModernOverlay(ctx, w, h);

            capturedImage = captureCanvas.toDataURL('image/png');
            capturedPhoto.src = capturedImage;
            setCapturedView(true);
        }

        startCameraBtn.addEventListener('click', startCamera);

        captureBtn.addEventListener('click', async () => {
            await startCamera();
            await captureCurrentPhoto();
        });

        resetBtn.addEventListener('click', resetPhoto);

        captionBtn.addEventListener('click', () => {
            captionText.textContent = captions[Math.floor(Math.random() * captions.length)];
        });

        togglePreviewBtn.addEventListener('click', () => {
            if (!capturedImage) return;
            setCapturedView(!showingCaptured);
        });

        downloadBtn.addEventListener('click', () => {
            if (!capturedImage) {
                alert('まず しゃしんを とってください。');
                return;
            }

            const img = new Image();
            img.onload = () => {
                const width = 900;
                const headerHeight = 110;
                const footerHeight = 90;
                const padding = 30;
                const photoWidth = width - padding * 2;
                const photoHeight = Math.round(photoWidth * 4 / 3);
                const height = headerHeight + photoHeight + footerHeight + padding * 2;

                downloadCanvas.width = width;
                downloadCanvas.height = height;

                const ctx = downloadCanvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, width, height);

                ctx.fillStyle = '#222';
                ctx.font = '32px Arial';
                ctx.textAlign = 'center';
                ctx.fillText('ふぉとぶうす', width / 2, 52);

                ctx.fillStyle = '#777';
                ctx.font = '18px Arial';
                ctx.fillText(dateText.textContent, width / 2, 84);

                ctx.drawImage(img, padding, 110, photoWidth, photoHeight);

                const link = document.createElement('a');
                link.download = 'single-photo-booth-modern.png';
                link.href = downloadCanvas.toDataURL('image/png');
                link.click();
            };

            img.src = capturedImage;
        });

        window.addEventListener('beforeunload', () => {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }
        });

        resetPhoto();
    </script>
</body>
</html>