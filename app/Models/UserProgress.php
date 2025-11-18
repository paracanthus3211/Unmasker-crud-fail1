<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProgress extends Model
{
    use HasFactory;

    protected $table = 'user_progress';

    protected $fillable = [
        'user_id',
        'level_id',
        'score',
        'correct_answers',
        'wrong_answers',
    ];

    /**
     * Relasi: progress milik satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: progress untuk satu level
     */
    public function level()
    {
        return $this->belongsTo(QuizLevel::class, 'level_id');
    }
}

