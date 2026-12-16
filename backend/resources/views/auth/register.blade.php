<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Flashcard Sync</title>
    <link rel="stylesheet" href="{{ asset('css/flashcard-auth.css') }}">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <span class="brand-badge">ITM 112 • FLASHCARD SYNC</span>
            <h1>Create Account</h1>
            <p class="auth-subtitle">Register once to access both Web and Expo Mobile.</p>

            <form method="POST" action="{{ route('register') }}" onsubmit="lockSubmit(this, 'Creating Account...')">
                @csrf

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Juan Dela Cruz"
                        required
                        autofocus
                    >
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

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
                    >
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password (minimum 6 characters)</label>
                    <div class="input-wrap">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Create a strong password"
                            required
                        >
                        <button type="button" class="toggle-pass" onclick="togglePassword('password', this)">Show</button>
                    </div>
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <div class="input-wrap">
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Re-enter your password"
                            required
                        >
                        <button type="button" class="toggle-pass" onclick="togglePassword('password_confirmation', this)">Show</button>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Create Account</button>
            </form>

            <div class="auth-footer">
                Already have an account? <a href="{{ route('login') }}">Sign in</a>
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
    </script>
</body>
</html>