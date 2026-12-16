<?php

namespace App\Http\Controllers;

use App\Models\Flashcard;
use Illuminate\Http\Request;

class FlashcardWebController extends Controller
{
    public function index(Request $request)
    {
        $flashcards = $request->user()->flashcards()->latest()->get();
        return view('dashboard', compact('flashcards'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'deck' => 'required|string|max:100',
            'question' => 'required|string|max:500',
            'answer' => 'required|string|max:500',
        ]);

        $request->user()->flashcards()->create($validated);

        return redirect()->route('dashboard')->with('success', 'Flashcard added and synced!');
    }

    public function destroy(Request $request, Flashcard $flashcard)
    {
        if ($flashcard->user_id !== $request->user()->id) {
            abort(403);
        }

        $flashcard->delete();
        return redirect()->route('dashboard')->with('success', 'Flashcard removed.');
    }
}