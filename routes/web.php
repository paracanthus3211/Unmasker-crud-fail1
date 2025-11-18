<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;
use App\Livewire\Leaderboard;
use App\Livewire\Quizz;
use App\Livewire\Literacy;
use App\Livewire\Login;
use App\Livewire\Register;
use App\Livewire\Level;
use App\Livewire\About;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\Literacy as AdminLiteracy;
use App\Livewire\Admin\Quizz as AdminQuizz;
use App\Livewire\Admin\Leaderboard as AdminLeaderboard;
use App\Livewire\Admin\About as AdminAbout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Livewire\Admin\Quizmanager;
use App\Livewire\Admin\QuizmanagerCreate;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');

// Logout route
Route::get('/logout', function () {
    Auth::logout();
    return redirect('/login')->with('success', 'Kamu sudah logout.');
})->name('logout');

// Route untuk halaman fisiognomi (non-Livewire)
Route::get('/fisiognomi', function () {
    return view('Literacy.fisiognomi');
})->name('fisiognomi');

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/dashboard', AdminDashboard::class)->name('admin.dashboard');
});

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/literacy', AdminLiteracy::class)->name('admin.literacy');
});

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/quizz', AdminQuizz::class)->name('admin.quizz');
});

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/leaderboard', AdminLeaderboard::class)->name('admin.leaderboard');
});

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/about', AdminAbout::class)->name('admin.about');
    Route::get('/admin/quizmanager', Quizmanager::class)->name('admin.quizmanager');
    Route::get('/admin/quizmanager-create', QuizmanagerCreate::class)->name('admin.quizmanager-create');

    // API route untuk mendapatkan levels dengan progress
    Route::get('/api/levels', function () {
        $user = Auth::user();
        $levels = \App\Models\QuizLevel::orderBy('id')->get();

        $userProgress = [];
        if ($user) {
            $progress = DB::table('user_progress')
                ->where('user_id', $user->id)
                ->get()
                ->keyBy('level_id');

            $userProgress = $progress->toArray();
        }

        $levelsData = $levels->map(function ($level, $index) use ($userProgress, $levels) {
            $isCompleted = isset($userProgress[$level->id]);
            $previousLevel = $index > 0 ? $levels[$index - 1] : null;
            $isUnlocked = $index === 0 || ($previousLevel && isset($userProgress[$previousLevel->id]));

            return [
                'id' => $level->id,
                'name' => $level->name,
                'is_completed' => $isCompleted,
                'is_unlocked' => $isUnlocked,
            ];
        });

        return response()->json($levelsData);
    })->name('api.levels');
});

// Halaman yang butuh login
Route::middleware(['auth', 'isUser'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/leaderboard', Leaderboard::class)->name('leaderboard');
    Route::get('/literacy', Literacy::class)->name('literacy');
    Route::get('/quizz/level/{num}', Level::class)->whereNumber('num')->name('level');
    Route::get('/about', About::class)->name('about');
});

Route::get('/quizz', Quizz::class)->name('quizz');

// API route untuk submit jawaban quiz
Route::post('/api/quiz/submit', function (\Illuminate\Http\Request $request) {
    try {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - Anda belum login'
            ], 401);
        }

        // TODO: Sementara dihapus untuk testing - nanti bisa ditambahkan kembali validasi role
        // if ($user->role !== 'user') {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Forbidden - Hanya user yang bisa mengakses'
        //     ], 403);
        // }

        $request->validate([
            'level_id' => 'required|integer|exists:quiz_levels,id',
            'answers' => 'required|array',
        ]);

        $levelId = (int) $request->level_id;
        $answers = $request->answers;

        // Get questions for this level
        $level = \App\Models\QuizLevel::with('questions')->findOrFail($levelId);
        $questions = $level->questions;

        if ($questions->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Level ini belum memiliki soal',
            ], 400);
        }

        // Check answers and calculate score
        $correctCount = 0;
        $wrongCount = 0;
        $results = [];

        foreach ($questions as $question) {
            // Convert question ID to string for array key matching (answers from JS might be strings)
            $questionIdKey = (string) $question->id;
            $userAnswer = $answers[$questionIdKey] ?? $answers[$question->id] ?? null;

            if ($userAnswer === null) {
                $wrongCount++;
                $results[$question->id] = false;
                continue;
            }

            $isCorrect = $userAnswer === $question->correct_answer;
            $results[$question->id] = $isCorrect;

            if ($isCorrect) {
                $correctCount++;
            } else {
                $wrongCount++;
            }
        }

        // Calculate score
        $totalQuestions = count($questions);
        $score = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100) : 0;

        // Save or update progress
        $existingProgress = DB::table('user_progress')
            ->where('user_id', $user->id)
            ->where('level_id', $levelId)
            ->first();

        if ($existingProgress) {
            DB::table('user_progress')
                ->where('user_id', $user->id)
                ->where('level_id', $levelId)
                ->update([
                    'score' => $score,
                    'correct_answers' => $correctCount,
                    'wrong_answers' => $wrongCount,
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('user_progress')->insert([
                'user_id' => $user->id,
                'level_id' => $levelId,
                'score' => $score,
                'correct_answers' => $correctCount,
                'wrong_answers' => $wrongCount,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Jawaban berhasil disubmit!',
            'score' => $score,
            'correct_count' => $correctCount,
            'wrong_count' => $wrongCount,
            'total_questions' => $totalQuestions,
            'results' => $results,
        ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $e->errors(),
        ], 422);
    } catch (\Exception $e) {
        Log::error('Quiz submit error: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
        ], 500);
    }
})->name('api.quiz.submit');

Route::get('/quizz/level/{num}', Level::class)->whereNumber('num')->name('level');
