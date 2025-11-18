<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $level->name ?? 'Level' }} - Quiz</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      padding: 20px;
    }

    .quiz-container {
      max-width: 900px;
      margin: 0 auto;
      background: white;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      overflow: hidden;
    }

    .quiz-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 30px;
      text-align: center;
    }

    .quiz-header h1 {
      font-size: 2rem;
      margin-bottom: 10px;
    }

    .quiz-header p {
      opacity: 0.9;
      font-size: 1.1rem;
    }

    .quiz-body {
      padding: 40px;
    }

    .question-card {
      background: #f8f9fa;
      border-radius: 15px;
      padding: 25px;
      margin-bottom: 30px;
      border: 2px solid transparent;
      transition: all 0.3s ease;
    }

    .question-card:hover {
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .question-number {
      display: inline-block;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 8px 16px;
      border-radius: 20px;
      font-weight: bold;
      margin-bottom: 15px;
      font-size: 0.9rem;
    }

    .question-text {
      font-size: 1.2rem;
      font-weight: 600;
      color: #333;
      margin-bottom: 20px;
      line-height: 1.6;
    }

    .question-image {
      max-width: 100%;
      border-radius: 10px;
      margin-bottom: 20px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .answer-options {
      display: grid;
      gap: 15px;
    }

    .answer-option {
      display: flex;
      align-items: center;
      padding: 18px 20px;
      background: white;
      border: 3px solid #e0e0e0;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.3s ease;
      font-size: 1rem;
      position: relative;
    }

    .answer-option:hover:not(.disabled) {
      border-color: #667eea;
      transform: translateX(5px);
      box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
    }

    .answer-option.disabled {
      cursor: not-allowed;
      opacity: 0.7;
    }

    /* Active border (selected answer before submit) */
    .answer-option.answer-selected {
      border-color: #667eea;
      background: #f0f4ff;
      box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
      transform: translateX(5px);
    }

    /* Correct answer (green border) */
    .answer-option.answer-correct {
      border-color: #28a745;
      background: #d4edda;
      box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }

    /* Wrong answer (red border) */
    .answer-option.answer-wrong {
      border-color: #dc3545;
      background: #f8d7da;
      box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
    }

    .option-label {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      background: #667eea;
      color: white;
      border-radius: 50%;
      font-weight: bold;
      margin-right: 15px;
      flex-shrink: 0;
    }

    .answer-selected .option-label {
      background: #667eea;
    }

    .answer-correct .option-label {
      background: #28a745;
    }

    .answer-wrong .option-label {
      background: #dc3545;
    }

    .option-text {
      flex: 1;
      color: #333;
      font-weight: 500;
    }

    .submit-section {
      position: sticky;
      bottom: 0;
      background: white;
      padding: 25px;
      border-top: 2px solid #e0e0e0;
      margin-top: 30px;
      border-radius: 0 0 20px 20px;
    }

    .submit-btn {
      width: 100%;
      padding: 18px;
      font-size: 1.2rem;
      font-weight: bold;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .submit-btn:enabled {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .submit-btn:enabled:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
    }

    .submit-btn:disabled {
      background: #e0e0e0;
      color: #999;
      cursor: not-allowed;
    }

    .results-section {
      background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
      color: white;
      padding: 30px;
      border-radius: 15px;
      margin-top: 30px;
      text-align: center;
    }

    .results-section h2 {
      margin-bottom: 20px;
      font-size: 2rem;
    }

    .score-display {
      font-size: 3rem;
      font-weight: bold;
      margin: 20px 0;
    }

    .stats {
      display: flex;
      justify-content: space-around;
      margin-top: 20px;
    }

    .stat-item {
      text-align: center;
    }

    .stat-value {
      font-size: 2rem;
      font-weight: bold;
      display: block;
    }

    .stat-label {
      font-size: 0.9rem;
      opacity: 0.9;
      margin-top: 5px;
    }

    .back-btn {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 30px;
      background: rgba(255, 255, 255, 0.2);
      color: white;
      text-decoration: none;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .back-btn:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: translateY(-2px);
    }

    .alert {
      padding: 15px 20px;
      border-radius: 10px;
      margin-bottom: 20px;
    }

    .alert-success {
      background: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .alert-error {
      background: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    .empty-state {
      text-align: center;
      padding: 60px 20px;
      color: #666;
    }

    .empty-state h2 {
      margin-bottom: 15px;
      color: #333;
    }
  </style>
</head>

<body>
  <div class="quiz-container">
    <div class="quiz-header">
      <h1>{{ $level->name ?? 'Level' }}</h1>
      <p>Jawab semua soal dengan benar untuk menyelesaikan level ini</p>
    </div>

    <div class="quiz-body">
      @if (session()->has('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
      @endif

      @if (session()->has('error'))
      <div class="alert alert-error">
        {{ session('error') }}
      </div>
      @endif

      @if(!empty($questions) && count($questions) > 0)
      @foreach($questions as $index => $question)
      <div class="question-card" wire:key="question-{{ $question['id'] }}">
        <span class="question-number">Soal {{ $index + 1 }}</span>
        <div class="question-text">{{ $question['question_text'] }}</div>

        @if(!empty($question['question_image']))
        <img src="{{ asset('storage/' . $question['question_image']) }}" alt="Question Image" class="question-image">
        @endif

        <div class="answer-options">
          @foreach(['A' => $question['option_a'], 'B' => $question['option_b'], 'C' => $question['option_c'], 'D' => $question['option_d']] as $option => $optionText)
          <div
            data-question-id="{{ $question['id'] }}"
            data-option="{{ $option }}"
            class="answer-option {{ $submitted ? 'disabled' : '' }}"
            @if(!$submitted)
            onclick="selectAnswer({{ $question['id'] }}, '{{ $option }}')"
            style="cursor: pointer;"
            @else
            style="cursor: default;"
            @endif>
            <div class="option-label">{{ $option }}</div>
            <div class="option-text">{{ $optionText }}</div>
          </div>
          @endforeach
        </div>
      </div>
      @endforeach

      <div class="submit-section">
        <button
          id="submitBtn"
          class="submit-btn"
          onclick="submitAnswers()"
          @if($submitted) disabled @endif>
          @if($submitted)
          Sudah Disubmit
          @else
          Submit Jawaban
          @endif
        </button>
      </div>

      @if($submitted)
      <div class="results-section">
        <h2>Hasil Quiz</h2>
        <div class="score-display">{{ $score }}%</div>
        <div class="stats">
          <div class="stat-item">
            <span class="stat-value">{{ $correctCount }}</span>
            <span class="stat-label">Benar</span>
          </div>
          <div class="stat-item">
            <span class="stat-value">{{ $wrongCount }}</span>
            <span class="stat-label">Salah</span>
          </div>
          <div class="stat-item">
            <span class="stat-value">{{ count($questions) }}</span>
            <span class="stat-label">Total</span>
          </div>
        </div>
        <a href="/quizz" class="back-btn">Kembali ke Daftar Level</a>
      </div>
      @endif
      @else
      <div class="empty-state">
        <h2>Belum Ada Soal</h2>
        <p>Level ini belum memiliki soal. Silakan hubungi administrator.</p>
        <a href="/quizz" class="back-btn" style="background: #667eea; color: white; margin-top: 20px;">Kembali ke Daftar Level</a>
      </div>
      @endif
    </div>
  </div>

  <script>
    // Store answers locally
    let userAnswers = {};
    const levelId = @json($levelId);
    const totalQuestions = @json(count($questions));
    let submitted = @json($submitted);

    @if(!empty($answers))
    userAnswers = @json($answers);
    @endif

    function selectAnswer(questionId, option) {
      if (submitted) return;

      // Save answer locally
      userAnswers[questionId] = option;

      // Update visual style
      updateAnswerStyles();

      // Check if all answered and enable submit button
      checkAllAnswered();
    }

    function updateAnswerStyles() {
      // Remove all selected styles first
      document.querySelectorAll('.answer-option').forEach(option => {
        option.classList.remove('answer-selected');
      });

      // Add selected style to chosen answers
      Object.keys(userAnswers).forEach(questionId => {
        const selectedOption = userAnswers[questionId];
        const optionElement = document.querySelector(
          `[data-question-id="${questionId}"][data-option="${selectedOption}"]`
        );
        if (optionElement) {
          optionElement.classList.add('answer-selected');
        }
      });
    }

    function checkAllAnswered() {
      const submitBtn = document.getElementById('submitBtn');
      const answeredCount = Object.keys(userAnswers).length;

      if (answeredCount === totalQuestions && !submitted) {
        submitBtn.disabled = false;
      } else {
        submitBtn.disabled = true;
      }
    }

    async function submitAnswers() {
      if (submitted) return;

      // Check if all answered
      if (Object.keys(userAnswers).length !== totalQuestions) {
        alert('Harap jawab semua soal terlebih dahulu!');
        return;
      }

      const submitBtn = document.getElementById('submitBtn');
      submitBtn.disabled = true;
      submitBtn.textContent = 'Mengirim...';

      try {
        // Get CSRF token
        let csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        // If not found in meta, try to get from cookie
        if (!csrfToken) {
          const cookies = document.cookie.split(';');
          for (let cookie of cookies) {
            const [name, value] = cookie.trim().split('=');
            if (name === 'XSRF-TOKEN') {
              csrfToken = decodeURIComponent(value);
              break;
            }
          }
        }

        if (!csrfToken) {
          alert('CSRF token tidak ditemukan. Silakan refresh halaman.');
          console.error('CSRF token tidak ditemukan');
          return;
        }

        const response = await fetch('/api/quiz/submit', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin',
          body: JSON.stringify({
            level_id: levelId,
            answers: userAnswers
          })
        });

        // Check if response is ok
        if (!response.ok) {
          // Try to get error message from response
          let errorMessage = 'Terjadi kesalahan saat mengirim jawaban';
          try {
            const errorData = await response.json();
            errorMessage = errorData.message || errorMessage;
          } catch (e) {
            // If response is not JSON, use status text
            errorMessage = `Error ${response.status}: ${response.statusText}`;
          }

          if (response.status === 403) {
            errorMessage = 'Akses ditolak. Silakan refresh halaman dan coba lagi.';
          } else if (response.status === 401) {
            errorMessage = 'Anda belum login. Silakan login terlebih dahulu.';
          }

          alert(errorMessage);
          submitBtn.disabled = false;
          submitBtn.textContent = 'Submit Jawaban';
          return;
        }

        const data = await response.json();

        if (data.success) {
          submitted = true;
          submitBtn.textContent = 'Sudah Disubmit';

          // Reload page to show results
          setTimeout(() => {
            window.location.reload();
          }, 1000);
        } else {
          alert(data.message || 'Terjadi kesalahan saat mengirim jawaban');
          submitBtn.disabled = false;
          submitBtn.textContent = 'Submit Jawaban';
        }
      } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengirim jawaban: ' + error.message);
        submitBtn.disabled = false;
        submitBtn.textContent = 'Submit Jawaban';
      }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
      @if(!empty($answers))
      updateAnswerStyles();
      @endif
      checkAllAnswered();
    });
  </script>
</body>

</html>