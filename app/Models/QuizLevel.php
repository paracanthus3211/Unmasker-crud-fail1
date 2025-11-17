<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizLevel extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'user_timestamp',
    ];

    /**
     * Relasi: satu level bisa memiliki banyak soal (QuizQuestion)
     */
    public function questions()
    {
        return $this->hasMany(QuizQuestion::class, 'quiz_level_id');
    }
}