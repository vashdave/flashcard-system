<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flashcard extends Model
{
    protected $fillable = [
        'user_id',
        'deck',
        'question',
        'answer',
        'is_mastered',
    ];
}