<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secret Letter 🔒</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 500px;
            text-align: center;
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
            margin: 1rem 0;
        }

        .cute-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 158, 192, 0.6);
        }

        .locked-content {
            background: var(--white);
            border: 3px solid var(--purple);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 10px 30px rgba(199, 158, 255, 0.3);
        }

        .lock-icon {
            font-size: 4em;
            margin-bottom: 1rem;
        }

        .password-form {
            margin: 2rem 0;
        }

        .password-input {
            width: 100%;
            padding: 15px;
            border: 2px solid var(--pink);
            border-radius: 15px;
            font-family: inherit;
            font-size: 1.1em;
            margin-bottom: 1rem;
            text-align: center;
            background: var(--white);
        }

        .hint {
            color: var(--text-light);
            font-size: 0.9em;
            margin-top: 1rem;
            font-style: italic;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="locked-content">
            <div class="lock-icon">🔒</div>
            <h1 style="color: var(--text); margin-bottom: 1rem;">Secret Letter</h1>
            <p style="color: var(--text-light); margin-bottom: 2rem;">
                This letter is sealed with extra special love 💝<br>
                Enter our secret code to unlock it
            </p>
            
            <form action="{{ route('letter.unlock', $letter->id) }}" method="POST" class="password-form">
                @csrf
                <input type="password" name="password" required 
                       class="password-input"
                       placeholder="💖 Enter our special code 💖">
                <button type="submit" class="cute-btn" style="width: 100%;">
                    🗝️ Unlock Our Memory 🗝️
                </button>
            </form>

            <div class="hint">
                💫 Hint: The password is "oyen"
            </div>

            <a href="/" class="cute-btn" style="margin-top: 2rem;">← Back to Letters</a>
        </div>
    </div>

    @if(session('error'))
    <div style="position: fixed; top: 20px; right: 20px; background: #ff6b6b; color: white; padding: 1rem 1.5rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); z-index: 1000;">
        {{ session('error') }}
    </div>
    @endif
</body>
</html>