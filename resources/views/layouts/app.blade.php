<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>For My Special Someone 💕</title>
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
            position: relative;
            overflow-x: hidden;
        }

        /* Floating Butterflies */
        .butterfly {
            position: fixed;
            font-size: 2em;
            z-index: -1;
            opacity: 0.7;
            animation: float 8s ease-in-out infinite;
        }

        .butterfly-1 { top: 10%; left: 5%; animation-delay: 0s; }
        .butterfly-2 { top: 15%; right: 8%; animation-delay: 2s; }
        .butterfly-3 { bottom: 20%; left: 7%; animation-delay: 4s; }
        .butterfly-4 { bottom: 15%; right: 5%; animation-delay: 6s; }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        /* Sparkles */
        .sparkle {
            position: fixed;
            font-size: 1.5em;
            z-index: -1;
            opacity: 0.6;
            animation: sparkle 3s ease-in-out infinite;
        }

        @keyframes sparkle {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.2); }
        }

        /* Heart Animation */
        .heart {
            color: var(--pink-dark);
            animation: heartbeat 2s ease-in-out infinite;
            display: inline-block;
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Envelope Styles */
        .envelope {
            background: linear-gradient(135deg, var(--white), var(--pink-light));
            border: 3px solid var(--pink);
            border-radius: 20px;
            padding: 2rem;
            margin: 1rem;
            cursor: pointer;
            transition: all 0.4s ease;
            position: relative;
            box-shadow: 0 8px 25px rgba(199, 158, 255, 0.3);
            text-align: center;
        }

        .envelope:hover {
            transform: translateY(-10px) rotate(-2deg);
            box-shadow: 0 15px 35px rgba(199, 158, 255, 0.5);
            border-color: var(--purple);
        }

        .envelope::before {
            content: '💌';
            position: absolute;
            top: -15px;
            right: -10px;
            font-size: 1.8em;
            background: var(--white);
            border-radius: 50%;
            padding: 8px;
            border: 2px solid var(--pink);
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        /* Letter Content */
        .letter-content {
            background: var(--white);
            border: 2px dashed var(--purple);
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem auto;
            max-width: 600px;
            box-shadow: 0 10px 30px rgba(255, 158, 192, 0.2);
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
            padding: 5px;
        }

        .letter-content::after {
            content: '🦋';
            position: absolute;
            bottom: -15px;
            right: -15px;
            font-size: 1.5em;
            background: var(--white);
            border-radius: 50%;
            padding: 5px;
        }

        /* Cute Button */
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
        }

        .cute-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 158, 192, 0.6);
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            text-align: center;
        }

        /* Header */
        .header {
            margin-bottom: 3rem;
        }

        .main-title {
            font-size: 3em;
            color: var(--text);
            margin-bottom: 1rem;
            text-shadow: 2px 2px 0px rgba(255, 255, 255, 0.8);
        }

        .subtitle {
            font-size: 1.3em;
            color: var(--text-light);
            margin-bottom: 2rem;
        }

        /* Letters Grid */
        .letters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        /* Secret Message */
        .secret-message {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem 0;
            border: 2px solid var(--pink);
            box-shadow: 0 8px 25px rgba(255, 158, 192, 0.3);
        }

        /* Password Form */
        .password-form {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem auto;
            max-width: 400px;
            border: 2px solid var(--purple);
        }

        .password-input {
            width: 100%;
            padding: 12px;
            border: 2px solid var(--pink);
            border-radius: 10px;
            font-family: inherit;
            font-size: 1em;
            margin-bottom: 1rem;
            text-align: center;
        }

        /* Image in Letter */
        .letter-image {
            max-width: 100%;
            border-radius: 10px;
            border: 3px solid var(--pink);
            margin: 1rem 0;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Floating Elements -->
    <div class="butterfly butterfly-1">🦋</div>
    <div class="butterfly butterfly-2">🦋</div>
    <div class="butterfly butterfly-3">🦋</div>
    <div class="butterfly butterfly-4">🦋</div>
    
    <div class="sparkle" style="top: 20%; right: 10%;">✨</div>
    <div class="sparkle" style="top: 60%; left: 8%;">⭐</div>
    <div class="sparkle" style="bottom: 30%; right: 15%;">💫</div>

    <div class="container">
        @yield('content')
    </div>

    @if(session('error'))
    <div style="position: fixed; top: 20px; right: 20px; background: #ff6b6b; color: white; padding: 1rem 1.5rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); z-index: 1000;">
        {{ session('error') }}
    </div>
    @endif

    <script>
        // Auto-hide alerts
        setTimeout(() => {
            const alerts = document.querySelectorAll('[style*="position: fixed"]');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 4000);
    </script>
</body>
</html>