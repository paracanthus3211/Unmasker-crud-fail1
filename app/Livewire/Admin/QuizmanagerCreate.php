<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\QuizLevel;
use App\Models\QuizQuestion;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Storage;

#[Layout('components.layouts.admin')]
class QuizmanagerCreate extends Component
{
    use WithFileUploads;

    public $levelName = '';
    public $questions = []; // Array untuk menyimpan multiple questions

    protected $rules = [
        'levelName' => 'required|string|max:255',
        'questions.*.questionText' => 'required|string',
        'questions.*.optionA' => 'required|string',
        'questions.*.optionB' => 'required|string',
        'questions.*.optionC' => 'required|string',
        'questions.*.optionD' => 'required|string',
        'questions.*.correctAnswer' => 'required|in:A,B,C,D',
        'questions.*.questionImage' => 'nullable|image|max:2048',
        'questions.*.answerImage' => 'nullable|image|max:2048',
    ];

    protected $messages = [
        'levelName.required' => 'Nama level harus diisi.',
        'questions.*.questionText.required' => 'Soal harus diisi.',
        'questions.*.optionA.required' => 'Opsi A harus diisi.',
        'questions.*.optionB.required' => 'Opsi B harus diisi.',
        'questions.*.optionC.required' => 'Opsi C harus diisi.',
        'questions.*.optionD.required' => 'Opsi D harus diisi.',
        'questions.*.correctAnswer.required' => 'Jawaban benar harus dipilih.',
    ];

    public function mount()
    {
        // Initialize dengan 1 soal kosong
        $this->addQuestion();
    }

    public function addQuestion()
    {
        $this->questions[] = [
            'questionText' => '',
            'optionA' => '',
            'optionB' => '',
            'optionC' => '',
            'optionD' => '',
            'correctAnswer' => '',
            'questionImage' => null,
            'answerImage' => null,
        ];
    }

    public function removeQuestion($index)
    {
        unset($this->questions[$index]);
        $this->questions = array_values($this->questions); // Re-index array
    }

    public function saveLevel()
    {
        // Validasi level name
        $this->validate([
            'levelName' => 'required|string|max:255',
        ]);

        // Validasi semua soal
        $this->validate([
            'questions.*.questionText' => 'required|string',
            'questions.*.optionA' => 'required|string',
            'questions.*.optionB' => 'required|string',
            'questions.*.optionC' => 'required|string',
            'questions.*.optionD' => 'required|string',
            'questions.*.correctAnswer' => 'required|in:A,B,C,D',
        ]);

        // Cek apakah ada minimal 1 soal
        if (empty($this->questions) || count($this->questions) < 1) {
            session()->flash('error', 'Minimal harus ada 1 soal.');
            return;
        }

        // Buat level baru
        $level = QuizLevel::create([
            'name' => $this->levelName,
            'user_timestamp' => time(),
        ]);

        // Simpan semua soal
        foreach ($this->questions as $index => $question) {
            $questionData = [
                'quiz_level_id' => $level->id,
                'question_text' => $question['questionText'],
                'option_a' => $question['optionA'],
                'option_b' => $question['optionB'],
                'option_c' => $question['optionC'],
                'option_d' => $question['optionD'],
                'correct_answer' => $question['correctAnswer'],
            ];

            // Handle upload gambar soal
            if (isset($question['questionImage']) && $question['questionImage']) {
                // Check if it's a file upload object
                if (is_object($question['questionImage']) && method_exists($question['questionImage'], 'store')) {
                    $questionData['question_image'] = $question['questionImage']->store('quiz-images', 'public');
                }
            }

            // Handle upload gambar jawaban
            if (isset($question['answerImage']) && $question['answerImage']) {
                // Check if it's a file upload object
                if (is_object($question['answerImage']) && method_exists($question['answerImage'], 'store')) {
                    $questionData['answer_image'] = $question['answerImage']->store('quiz-images', 'public');
                }
            }

            QuizQuestion::create($questionData);
        }

        session()->flash('message', 'Level dan soal berhasil disimpan.');
        
        // Redirect ke quizmanager setelah berhasil
        return redirect()->route('admin.quizmanager');
    }

    public function render()
    {
        return view('livewire.admin.quizmanager-create');
    }
}

