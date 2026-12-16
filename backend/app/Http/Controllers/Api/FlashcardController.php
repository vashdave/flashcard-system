<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Flashcard;
use Illuminate\Http\Request;

class FlashcardController extends Controller
{
    // READ: Get all flashcards for the logged-in user
    public function index(Request $request)
    {
        $cards = $request->user()->flashcards()->latest()->get();

        return response()->json(['data' => $cards]);
    }

    // CREATE: Save a new flashcard
    public function store(Request $request)
    {
        $validated = $request->validate([
            'deck' => 'required|string|max:100',
            'question' => 'required|string|max:500',
            'answer' => 'required|string|max:500',
        ]);

        $card = $request->user()->flashcards()->create($validated);

        return response()->json([
            'message' => 'Flashcard created',
            'data' => $card,
        ], 201);
    }

    // UPDATE: Toggle mastered status or edit text
    public function update(Request $request, Flashcard $flashcard)
    {
        if ($flashcard->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'deck' => 'sometimes|string|max:100',
            'question' => 'sometimes|string|max:500',
            'answer' => 'sometimes|string|max:500',
            'is_mastered' => 'sometimes|boolean',
        ]);

        $flashcard->update($validated);

        return response()->json([
            'message' => 'Flashcard updated',
            'data' => $flashcard,
        ]);
    }

    // DELETE: Remove a flashcard
    public function destroy(Request $request, Flashcard $flashcard)
    {
        if ($flashcard->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $flashcard->delete();

        return response()->json(['message' => 'Flashcard deleted']);
    }
}