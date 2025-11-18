<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tombol Animasi Level Zigzag</title>
  <style>
    body {
      margin: 0;
      background-color: #111;
      overflow-x: hidden;
      font-family: sans-serif;
    }

    .quiz-page {
      position: relative;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      overflow-y: auto;
      /* aktifkan scroll */
      padding-top: 50px;
    }

    .level-container {
      position: relative;
      width: 320px;
      /* area zigzag */
      min-height: 1600px;
      /* cukup tinggi untuk scroll */
      height: auto;
      padding-bottom: 200px;
    }

    .level-btn {
      position: absolute;
      width: 130px;
      height: 130px;
      background-image: url('/assets/img/level-button.jpeg');
      background-size: cover;
      background-position: center;
      border: none;
      border-radius: 50%;
      outline: none;
      cursor: pointer;
      box-shadow: 0 8px 0 #555, 0 12px 20px rgba(0, 0, 0, 0.5);
      transition: all 0.15s ease;
    }

    .level-btn:hover:not(.disabled) {
      transform: scale(1.05);
      filter: brightness(1.1);
    }

    .level-btn:active:not(.disabled) {
      transform: translateY(6px) scale(0.95);
      box-shadow: 0 2px 0 #333, 0 6px 10px rgba(0, 0, 0, 0.5);
      filter: brightness(0.9);
    }

    .level-btn.disabled {
      cursor: not-allowed;
      filter: brightness(0.4) grayscale(0.8);
      opacity: 0.6;
      box-shadow: 0 4px 0 #222, 0 6px 10px rgba(0, 0, 0, 0.3);
    }

    .level-btn.disabled:hover {
      transform: none;
      filter: brightness(0.4) grayscale(0.8);
    }

    /* Zigzag: kiri-kanan bergantian, dengan jarak antar tombol */
    .level-position-0 {
      top: 0%;
      left: 0;
    }

    .level-position-1 {
      top: 10%;
      right: 0;
    }

    .level-position-2 {
      top: 20%;
      left: 0;
    }

    .level-position-3 {
      top: 30%;
      right: 0;
    }

    .level-position-4 {
      top: 40%;
      left: 0;
    }

    .level-position-5 {
      top: 50%;
      right: 0;
    }

    .level-position-6 {
      top: 60%;
      left: 0;
    }

    .level-position-7 {
      top: 70%;
      right: 0;
    }

    .level-position-8 {
      top: 80%;
      left: 0;
    }

    .level-position-9 {
      top: 90%;
      right: 0;
    }

    .level-position-10 {
      top: 100%;
      left: 0;
    }

    .level-position-11 {
      top: 110%;
      right: 0;
    }

    .level-position-12 {
      top: 120%;
      left: 0;
    }

    .level-position-13 {
      top: 130%;
      right: 0;
    }

    .level-position-14 {
      top: 140%;
      left: 0;
    }
  </style>
</head>

<body>
  <div class="quiz-page">
    <div style="position: absolute; right: 50px; top: 80px;">
      <button style="background-color: #4CAF50; border: none; color: white; padding: 15px 32px; text-align: center; text-decoration: none; display: inline-block; font-size: 16px; border-radius: 8px; box-shadow: 0 4px #999;">
        <a href="/admin/quizmanager" style="text-decoration: none; color: white; font-size: 20px;">Input soal</a>
      </button>
    </div>
    <div class="level-container">
      @forelse ($levels as $index => $level)
      @php
      $isUnlocked = $this->isLevelUnlocked($level->id, $index);
      $isCompleted = $this->isLevelCompleted($level->id);
      $positionClass = 'level-position-' . ($index % 15);
      @endphp
      <button
        class="level-btn {{ $positionClass }} {{ !$isUnlocked ? 'disabled' : '' }}"
        @if($isUnlocked)
        onclick="goToLevel({{ $level->id }})"
        @else
        onclick="alert('Level ini belum bisa dibuka. Selesaikan level sebelumnya terlebih dahulu!')"
        @endif
        title="{{ $isUnlocked ? $level->name : 'Level terkunci - Selesaikan level sebelumnya' }}">
        @if($isCompleted)
        <span style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 24px;">✓</span>
        @endif
      </button>
      @empty
      <div style="text-align: center; color: white; padding: 50px;">
        <p>Belum ada level yang tersedia.</p>
        <a href="/admin/quizmanager-create" style="color: #4CAF50;">Buat level baru</a>
      </div>
      @endforelse
    </div>
  </div>

  <script>
    function goToLevel(levelId) {
      window.location.href = `/quizz/level/${levelId}`;
    }
  </script>
</body>

</html>