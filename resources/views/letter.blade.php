<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secret Message 💕</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --pink-light: #ffd6e7;
            --pink: #ff9ec0;
            --pink-dark: #ff7ba9;
            --purple-light: #e2c3ff;
            --purple: #c79eff;
            --purple-dark: #ad7bff;
            --white: #fffafc;
            --text: #5a3d5c;
            --text-light: #8a6b8c;
        }

        body {
            font-family: 'Comic Neue', cursive, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, var(--pink-light) 0%, var(--purple-light) 100%);
            color: var(--text);
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .cute-btn {
            background: linear-gradient(135deg, var(--pink), var(--purple));
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            font-family: inherit;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 5px 15px rgba(255, 158, 192, 0.4);
            margin-bottom: 2rem;
        }

        .cute-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 158, 192, 0.6);
        }

        .letter-content {
            background: var(--white);
            border: 3px solid var(--pink);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 10px 30px rgba(255, 158, 192, 0.3);
            position: relative;
        }

        .letter-content::before {
            content: '🌸';
            position: absolute;
            top: -15px;
            left: -15px;
            font-size: 1.5em;
            background: var(--white);
            border-radius: 50%;
            padding: 8px;
            border: 2px solid var(--pink);
        }

        .letter-content::after {
            content: '🦋';
            position: absolute;
            bottom: -15px;
            right: -15px;
            font-size: 1.5em;
            background: var(--white);
            border-radius: 50%;
            padding: 8px;
            border: 2px solid var(--pink);
        }

        .letter-title {
            font-size: 2.5em;
            color: var(--text);
            margin-bottom: 1rem;
            text-align: center;
        }

        .letter-date {
            color: var(--text-light);
            text-align: center;
            margin-bottom: 2rem;
            font-style: italic;
        }

        .letter-image-container {
            text-align: center;
            margin: 2rem 0;
        }

        .letter-image {
            max-width: 100%;
            max-height: 400px;
            border-radius: 15px;
            border: 3px solid var(--purple);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .image-placeholder {
            background: linear-gradient(135deg, var(--pink-light), var(--purple-light));
            padding: 4rem 2rem;
            border-radius: 15px;
            border: 3px dashed var(--pink);
            color: var(--text);
            text-align: center;
            font-size: 1.2em;
        }

        .letter-message {
            background: rgba(255, 214, 231, 0.3);
            border-radius: 15px;
            padding: 2rem;
            font-size: 1.1em;
            line-height: 1.8;
            color: var(--text);
            white-space: pre-wrap;
            border-left: 4px solid var(--pink);
            margin: 2rem 0;
        }

        .signature {
            text-align: right;
            color: var(--text-light);
            font-style: italic;
            font-size: 1.1em;
            margin-top: 2rem;
        }

        .heart {
            animation: heartbeat 2s ease-in-out infinite;
            display: inline-block;
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <a href="/" class="cute-btn">← Back to Letters</a>

        <div class="letter-content">
            <h1 class="letter-title">{{ $letter->title }}</h1>
            <div class="letter-date">
                {{ $letter->date->format('F j, Y') }} • For you always 💕
            </div>

            @if($letter->title == 'Last but not least')
            <div class="letter-image-container">
                <h3 style="color: var(--pink-dark); margin-bottom: 1rem;">💕 SELAMAT ANDA DI PRENG 💕</h3>
                
                <!-- Try to display actual image, fallback to placeholder -->
                <img src="{{ asset('images/first_meeting.jpeg') }}" 
                     alt="Last but not least" 
                     class="letter-image"
                     onerror="this.style.display='none'; document.getElementById('image-placeholder').style.display='block';">
                
                <div id="image-placeholder" class="image-placeholder" style="display: none;">
                    🖼️ Your Special Photo Here<br>
                    <small>Add your image as: public/images/first_meeting.jpeg</small>
                </div>
                
                <script>
                    // Show placeholder if image fails to load
                    window.addEventListener('load', function() {
                        var img = document.querySelector('.letter-image');
                        if (img && img.naturalWidth === 0) {
                            img.style.display = 'none';
                            document.getElementById('image-placeholder').style.display = 'block';
                        }
                    });
                </script>
                
                <p style="margin-top: 1rem; color: var(--text-light); font-style: italic;">
                    HAHAHAHA LOOK AT THE CAMERA 🌸
                </p>
            </div>
            @endif

            <div class="letter-message">
                {!! nl2br(e($letter->message)) !!}
            </div>

            <div class="signature">
                Dari seekor ribbit <span class="heart">💖</span>
            </div>
        </div>

        <div style="text-align: center; margin-top: 3rem;">
            <div style="font-size: 1.5em; letter-spacing: 10px; color: var(--pink-dark); margin-bottom: 1rem;">
                💖 🌸 🦋 💫 ✨
            </div>
            <p style="color: var(--text-light);">
                This message was created with love just for you
            </p>
        </div>
    </div>
</body>
</html>