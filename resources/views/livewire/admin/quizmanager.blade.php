<div>
    @if (session()->has('message'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Header dengan Button Tambah Level -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Daftar Level Soal</h4>
            <a href="{{ route('admin.quizmanager-create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Tambah Level Baru
            </a>
        </div>
    </div>

    <!-- Daftar Level -->
    @forelse ($levels as $level)
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Level: {{ $level->name }}</strong>
            <div>
                <button wire:click="editLevel({{ $level->id }})" class="btn btn-sm btn-warning">Edit</button>
                <button
                    wire:click="deleteLevel({{ $level->id }})"
                    onclick="return confirm('Hapus level ini? Semua soal di dalamnya akan terhapus!')"
                    class="btn btn-sm btn-danger">
                    Hapus
                </button>
            </div>
        </div>
        <div class="card-body">
            <!-- Daftar Soal -->
            @if ($level->questions->count())
            <div class="mb-3">
                <strong>Total Soal: {{ $level->questions->count() }}</strong>
            </div>
            <ul class="list-group">
                @foreach ($level->questions as $question)
                <li class="list-group-item">
                    <div><strong>Soal:</strong> {{ Str::limit($question->question_text, 50) }}</div>
                    <div>A: {{ $question->option_a }} | B: {{ $question->option_b }} | C: {{ $question->option_c }} | D: {{ $question->option_d }}</div>
                    <div><strong>Jawaban:</strong> {{ $question->correct_answer }}</div>
                    @if ($question->question_image)
                    <img src="{{ Storage::url($question->question_image) }}" width="100" class="mt-2">
                    @endif
                    @if ($question->answer_image)
                    <img src="{{ Storage::url($question->answer_image) }}" width="100" class="mt-2">
                    @endif
                    <div class="mt-2">
                        <button wire:click="editQuestion({{ $question->id }})" class="btn btn-sm btn-warning">Edit</button>
                        <button
                            wire:click="deleteQuestion({{ $question->id }})"
                            onclick="return confirm('Hapus soal ini?')"
                            class="btn btn-sm btn-danger">
                            Hapus
                        </button>
                    </div>
                </li>
                @endforeach
            </ul>
            @else
            <p class="text-muted">Belum ada soal di level ini.</p>
            @endif
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center">
            <p class="text-muted">Belum ada level. <a href="{{ route('admin.quizmanager-create') }}">Tambah level baru</a></p>
        </div>
    </div>
    @endforelse
</div>