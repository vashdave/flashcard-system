<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Flashcard Sync</title>
    <link rel="stylesheet" href="{{ asset('css/flashcard-auth.css') }}">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <span class="brand-badge">ITM 112 • FLASHCARD SYNC</span>
            <h1>Welcome Back</h1>
            <p class="auth-subtitle">Sign in to manage and sync your study decks.</p>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->has('email'))
                <div class="alert alert-danger" id="loginAlert">
                    {{ $errors->first('email') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" onsubmit="lockSubmit(this, 'Signing in...')">
                @csrf

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter your password"
                            required
                        >
                        <button type="button" class="toggle-pass" onclick="togglePassword('password', this)">Show</button>
                    </div>
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" id="loginBtn" class="btn-primary">Sign In</button>
            </form>

            <div class="auth-footer">
                Don't have an account? <a href="{{ route('register') }}">Create one</a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.textContent = isHidden ? 'Hide' : 'Show';
        }

        function lockSubmit(form, loadingText) {
            const btn = form.querySelector('button[type="submit"]');
            if (btn.disabled) return false;
            btn.disabled = true;
            btn.textContent = loadingText;
            return true;
        }

        // Live countdown timer when RateLimiter locks the account after 5 failed attempts
        document.addEventListener('DOMContentLoaded', () => {
            const alertBox = document.getElementById('loginAlert');
            const loginBtn = document.getElementById('loginBtn');
            if (!alertBox || !loginBtn) return;

            const match = alertBox.textContent.match(/(\d+)\s+seconds/);
            if (match) {
                let remaining = parseInt(match[1], 10);
                loginBtn.disabled = true;
                loginBtn.textContent = `Locked (${remaining}s)`;

                const timer = setInterval(() => {
                    remaining--;
                    if (remaining <= 0) {
                        clearInterval(timer);
                        loginBtn.disabled = false;
                        loginBtn.textContent = 'Sign In';
                        alertBox.textContent = 'Lockout expired. You may try logging in again.';
                    } else {
                        loginBtn.textContent = `Locked (${remaining}s)`;
                        alertBox.textContent = `Too many login attempts. Please try again in ${remaining} seconds.`;
                    }
                }, 1000);
            }
        });
    </script>
</body>
</html>