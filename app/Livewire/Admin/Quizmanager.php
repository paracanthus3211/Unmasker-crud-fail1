<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\QuizLevel;
use App\Models\QuizQuestion;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Storage;

#[Layout('components.layouts.admin')]
class Quizmanager extends Component
{
    use WithFileUploads;

    public $levels = [];
    public $editingLevelId = null;
    public $levelName;

    public $editingQuestionId = null;
    public $questionText;
    public $optionA;
    public $optionB;
    public $optionC;
    public $optionD;
    public $correctAnswer;
    public $questionImage;
    public $answerImage;
    // ❌ HAPUS $selectedLevelId — tidak perlu!

    // Validasi hanya untuk form yang dipakai
    protected $rules = [
        'levelName' => 'required|string|max:255',
        'questionText' => 'required|string',
        'optionA' => 'required|string',
        'optionB' => 'required|string',
        'optionC' => 'required|string',
        'optionD' => 'required|string',
        'correctAnswer' => 'required|in:A,B,C,D',
    ];

    public function mount()
    {
        $this->loadLevels();
    }

    public function loadLevels()
    {
        $this->levels = QuizLevel::with('questions')->get();
    }

    // ========== LEVEL ==========
    public function addLevel()
    {
        $this->validate(['levelName' => 'required|string|max:255']);

        // ✅ HAPUS 'user_timestamp' — tidak ada di migrasi!
        QuizLevel::create(['name' => $this->levelName]);

        $this->resetLevelForm();
        $this->loadLevels();
        session()->flash('message', 'Level berhasil ditambahkan.');
    }

    public function editLevel($id)
    {
        $level = QuizLevel::findOrFail($id);
        $this->editingLevelId = $id;
        $this->levelName = $level->name;
    }

    public function updateLevel()
    {
        $this->validate(['levelName' => 'required|string|max:255']);

        $level = QuizLevel::findOrFail($this->editingLevelId);
        $level->update(['name' => $this->levelName]);

        $this->resetLevelForm();
        $this->loadLevels();
        session()->flash('message', 'Level berhasil diperbarui.');
    }

    public function deleteLevel($id)
    {
        QuizLevel::destroy($id);
        $this->loadLevels();
        session()->flash('message', 'Level berhasil dihapus.');
    }

    public function resetLevelForm()
    {
        $this->levelName = '';
        $this->editingLevelId = null;
        $this->resetValidation();
    }

    // ========== QUESTION ==========
    // ✅ GUNAKAN HANYA SATU METHOD: terima $levelId sebagai parameter
    public function addQuestion($levelId)
    {
        $this->validate();

        $questionData = [
            'quiz_level_id' => $levelId, // ✅ langsung dari parameter
            'question_text' => $this->questionText,
            'option_a' => $this->optionA,
            'option_b' => $this->optionB,
            'option_c' => $this->optionC,
            'option_d' => $this->optionD,
            'correct_answer' => $this->correctAnswer,
        ];

        if ($this->questionImage) {
            $questionData['question_image'] = $this->questionImage->store('quiz-images', 'public');
        }
        if ($this->answerImage) {
            $questionData['answer_image'] = $this->answerImage->store('quiz-images', 'public');
        }

        QuizQuestion::create($questionData);

        $this->resetQuestionForm();
        $this->loadLevels();
        session()->flash('message', 'Soal berhasil ditambahkan.');
    }

    public function editQuestion($id)
    {
        $question = QuizQuestion::findOrFail($id);
        $this->editingQuestionId = $id;
        $this->questionText = $question->question_text;
        $this->optionA = $question->option_a;
        $this->optionB = $question->option_b;
        $this->optionC = $question->option_c;
        $this->optionD = $question->option_d;
        $this->correctAnswer = $question->correct_answer;
    }

    public function updateQuestion()
    {
        $this->validate();

        $question = QuizQuestion::findOrFail($this->editingQuestionId);
        $question->update([
            'question_text' => $this->questionText,
            'option_a' => $this->optionA,
            'option_b' => $this->optionB,
            'option_c' => $this->optionC,
            'option_d' => $this->optionD,
            'correct_answer' => $this->correctAnswer,
        ]);

        if ($this->questionImage) {
            if ($question->question_image) {
                Storage::disk('public')->delete($question->question_image);
            }
            $question->question_image = $this->questionImage->store('quiz-images', 'public');
        }
        if ($this->answerImage) {
            if ($question->answer_image) {
                Storage::disk('public')->delete($question->answer_image);
            }
            $question->answer_image = $this->answerImage->store('quiz-images', 'public');
        }

        $question->save();
        $this->resetQuestionForm();
        $this->loadLevels();
        session()->flash('message', 'Soal berhasil diperbarui.');
    }

    public function deleteQuestion($id)
    {
        $question = QuizQuestion::findOrFail($id);
        if ($question->question_image) Storage::disk('public')->delete($question->question_image);
        if ($question->answer_image) Storage::disk('public')->delete($question->answer_image);
        $question->delete();

        $this->loadLevels();
        session()->flash('message', 'Soal berhasil dihapus.');
    }

    public function resetQuestionForm()
    {
        $this->questionText = '';
        $this->optionA = '';
        $this->optionB = '';
        $this->optionC = '';
        $this->optionD = '';
        $this->correctAnswer = '';
        $this->questionImage = null;
        $this->answerImage = null;
        $this->editingQuestionId = null;
        // ❌ Tidak perlu reset $selectedLevelId karena sudah dihapus
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.quizmanager');
    }
}