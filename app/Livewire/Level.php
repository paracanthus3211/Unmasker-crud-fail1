<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\QuizLevel;
use App\Models\QuizQuestion;
use App\Models\UserProgress;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Level extends Component
{
    public $levelId;
    public $level;
    public $questions = []; // Store as array to avoid serialization issues
    public $answers = []; // Array untuk menyimpan jawaban user [question_id => 'A'/'B'/'C'/'D']
    public $submitted = false;
    public $results = []; // Array untuk menyimpan hasil [question_id => true/false]
    public $score = 0;
    public $correctCount = 0;
    public $wrongCount = 0;

    public function mount($num)
    {
        $this->levelId = $num;
        $this->loadLevel();
    }

    public function loadLevel()
    {
        $this->level = QuizLevel::with('questions')->findOrFail($this->levelId);

        // Convert collection to array to avoid serialization issues
        $this->questions = $this->level->questions->map(function ($question) {
            return [
                'id' => $question->id,
                'question_text' => $question->question_text,
                'option_a' => $question->option_a,
                'option_b' => $question->option_b,
                'option_c' => $question->option_c,
                'option_d' => $question->option_d,
                'correct_answer' => $question->correct_answer,
                'question_image' => $question->question_image,
                'answer_image' => $question->answer_image,
            ];
        })->toArray();

        // Initialize answers array only if not already set
        foreach ($this->questions as $question) {
            if (!isset($this->answers[$question['id']])) {
                $this->answers[$question['id']] = null;
            }
        }
    }

    public function selectAnswer($questionId, $answer)
    {
        if ($this->submitted) {
            return; // Jangan biarkan ubah jawaban setelah submit
        }

        // Ensure questions are loaded
        if (empty($this->questions)) {
            $this->loadLevel();
        }

        $this->answers[$questionId] = $answer;
    }

    public function isAllAnswered()
    {
        if (empty($this->answers)) {
            return false;
        }

        foreach ($this->answers as $answer) {
            if ($answer === null || $answer === '') {
                return false;
            }
        }
        return true;
    }

    // Computed property untuk digunakan di view
    public function getAllAnsweredProperty()
    {
        return $this->isAllAnswered();
    }

    public function submitAnswers()
    {
        if (!$this->isAllAnswered()) {
            session()->flash('error', 'Harap jawab semua soal terlebih dahulu!');
            return;
        }

        if ($this->submitted) {
            return;
        }

        $this->submitted = true;
        $this->correctCount = 0;
        $this->wrongCount = 0;

        // Ensure questions are loaded
        if (empty($this->questions)) {
            $this->loadLevel();
        }

        // Check answers
        foreach ($this->questions as $question) {
            $userAnswer = $this->answers[$question['id']];
            $isCorrect = $userAnswer === $question['correct_answer'];

            $this->results[$question['id']] = $isCorrect;

            if ($isCorrect) {
                $this->correctCount++;
            } else {
                $this->wrongCount++;
            }
        }

        // Calculate score (misalnya: 100 * (correct / total))
        $totalQuestions = count($this->questions);
        $this->score = $totalQuestions > 0 ? round(($this->correctCount / $totalQuestions) * 100) : 0;

        // Save progress to database
        $user = Auth::user();
        if ($user) {
            // Check if progress already exists
            $existingProgress = DB::table('user_progress')
                ->where('user_id', $user->id)
                ->where('level_id', $this->levelId)
                ->first();

            if ($existingProgress) {
                // Update existing progress
                DB::table('user_progress')
                    ->where('user_id', $user->id)
                    ->where('level_id', $this->levelId)
                    ->update([
                        'score' => $this->score,
                        'correct_answers' => $this->correctCount,
                        'wrong_answers' => $this->wrongCount,
                        'updated_at' => now(),
                    ]);
            } else {
                // Create new progress
                DB::table('user_progress')->insert([
                    'user_id' => $user->id,
                    'level_id' => $this->levelId,
                    'score' => $this->score,
                    'correct_answers' => $this->correctCount,
                    'wrong_answers' => $this->wrongCount,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        session()->flash('success', 'Jawaban berhasil disubmit!');
    }

    public function getAnswerClass($questionId, $option)
    {
        // Ensure questions are loaded
        if (empty($this->questions)) {
            $this->loadLevel();
        }

        if (!$this->submitted) {
            // Before submit: show active border if selected
            return isset($this->answers[$questionId]) && $this->answers[$questionId] === $option ? 'answer-selected' : '';
        }

        // After submit: show feedback
        $question = collect($this->questions)->firstWhere('id', $questionId);
        if (!$question) {
            return '';
        }

        $isCorrect = $option === $question['correct_answer'];
        $isSelected = isset($this->answers[$questionId]) && $this->answers[$questionId] === $option;

        // Always show correct answer with green border
        if ($isCorrect) {
            return 'answer-correct';
        }

        // Show wrong answer with red border if user selected it
        if ($isSelected && !$isCorrect) {
            return 'answer-wrong';
        }

        return '';
    }

    public function render()
    {
        // Ensure questions are loaded before rendering
        if (empty($this->questions)) {
            $this->loadLevel();
        }

        return view('livewire.level');
    }
}
