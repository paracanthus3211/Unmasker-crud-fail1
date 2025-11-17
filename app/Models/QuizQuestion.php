<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizQuestion extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'quiz_level_id',
        'question_text',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer',
        'question_image',
        'answer_image',
    ];

    /**
     * Cast attributes.
     */
    protected $casts = [
        'correct_answer' => 'string',
    ];

    /**
     * Relasi: soal milik satu level.
     */
    public function level()
    {
        return $this->belongsTo(QuizLevel::class, 'quiz_level_id');
    }

    /**
     * Accessor: dapatkan opsi jawaban sebagai array.
     */
    public function getOptionsAttribute()
    {
        return [
            'A' => $this->option_a,
            'B' => $this->option_b,
            'C' => $this->option_c,
            'D' => $this->option_d,
        ];
    }

    /**
     * Accessor: dapatkan URL gambar soal (jika ada).
     */
    public function getQuestionImageUrlAttribute()
    {
        return $this->question_image ? asset('storage/' . $this->question_image) : null;
    }

    /**
     * Accessor: dapatkan URL gambar jawaban (jika ada).
     */
    public function getAnswerImageUrlAttribute()
    {
        return $this->answer_image ? asset('storage/' . $this->answer_image) : null;
    }
}