<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Flashcard Sync</title>
    <link rel="stylesheet" href="{{ asset('css/flashcard-auth.css') }}">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">Flashcard Sync Dashboard</div>
        <div class="navbar-user">
            <span>Hello, <strong>{{ Auth::user()->name }}</strong></span>
            <form method="POST" action="{{ route('logout') }}" onsubmit="lockSubmit(this, 'Logging out...')">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="dash-container">
        <!-- Left Panel: Create Flashcard -->
        <div class="panel">
            <h2>Add New Flashcard</h2>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ url('/flashcards') }}">
                @csrf

                <div class="form-group">
                    <label for="deck">Deck Name</label>
                    <input
                        id="deck"
                        type="text"
                        name="deck"
                        class="form-control"
                        value="{{ old('deck') }}"
                        placeholder="e.g., React Native, Expo Router"
                        required
                    >
                    @error('deck')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="question">Question</label>
                    <input
                        id="question"
                        type="text"
                        name="question"
                        class="form-control"
                        value="{{ old('question') }}"
                        placeholder="Enter study question"
                        required
                    >
                    @error('question')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="answer">Answer</label>
                    <textarea
                        id="answer"
                        name="answer"
                        rows="3"
                        class="form-control"
                        placeholder="Enter answer"
                        required
                    >{{ old('answer') }}</textarea>
                    @error('answer')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-primary">Save Flashcard</button>
            </form>
        </div>

        <!-- Right Panel: Synced Flashcards -->
        <div class="panel">
            <h2>My Synced Flashcards ({{ $flashcards->count() }})</h2>

            @if ($flashcards->isEmpty())
                <p style="color: var(--text-muted); font-size: 14px;">
                    No flashcards yet. Add one on the left or via your Expo mobile app!
                </p>
            @else
                <div class="card-grid">
                    @foreach ($flashcards as $card)
                        <div class="flashcard-item">
                            <div>
                                <span class="deck-tag">{{ $card->deck }}</span>
                                <div class="flashcard-q">{{ $card->question }}</div>
                                <div class="flashcard-a">{{ $card->answer }}</div>
                            </div>

                            <div class="card-meta">
                                <span>{{ $card->is_mastered ? '✅ Mastered' : '📖 Learning' }}</span>

                                <form method="POST" action="{{ route('flashcards.destroy', $card->id) }}" onsubmit="return confirmDelete(this)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script>
        let isSubmitting = false;

        function lockSubmit(form, loadingText) {
            if (isSubmitting) return false;
            isSubmitting = true;
            const btn = form.querySelector('button[type="submit"]');
            if (btn) btn.textContent = loadingText;
            return true;
        }

        function confirmDelete(form) {
            if (!confirm('Delete this flashcard?')) return false;
            return lockSubmit(form, 'Deleting...');
        }
    </script>
</body>
</html>