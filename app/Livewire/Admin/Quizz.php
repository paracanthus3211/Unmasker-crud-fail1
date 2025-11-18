<?php

namespace App\Livewire\Admin;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\QuizLevel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

#[Layout('components.layouts.admin')]
class Quizz extends Component
{
    public $levels = [];
    public $userProgress = [];

    public function mount()
    {
        $this->loadLevels();
    }

    public function loadLevels()
    {
        $user = Auth::user();
        
        // Ambil semua level dari database, diurutkan berdasarkan ID
        $this->levels = QuizLevel::orderBy('id')->get();
        
        // Ambil progress user untuk semua level
        if ($user) {
            $progress = DB::table('user_progress')
                ->where('user_id', $user->id)
                ->get()
                ->keyBy('level_id');
            
            $this->userProgress = $progress->toArray();
        }
    }

    public function isLevelCompleted($levelId)
    {
        if (!Auth::user()) {
            return false;
        }
        
        return isset($this->userProgress[$levelId]);
    }

    public function isLevelUnlocked($levelId, $index)
    {
        // Level pertama selalu unlocked
        if ($index === 0) {
            return true;
        }
        
        // Level berikutnya unlocked jika level sebelumnya sudah selesai
        $previousLevel = $this->levels[$index - 1] ?? null;
        if ($previousLevel) {
            return $this->isLevelCompleted($previousLevel->id);
        }
        
        return false;
    }

    public function render()
    {
        return view('livewire.admin.quizz');
    }
}
