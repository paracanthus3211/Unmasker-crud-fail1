<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Form Level -->
    <div class="card mb-4">
        <div class="card-header">
            <h4>{{ $editingLevelId ? 'Edit Level' : 'Tambah Level' }}</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <label>Nama Level</label>
                    <input type="text" wire:model="levelName" class="form-control">
                    @error('levelName') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="mt-3">
                @if ($editingLevelId)
                    <button wire:click="updateLevel" class="btn btn-primary">Update Level</button>
                    <button wire:click="resetLevelForm" class="btn btn-secondary">Batal</button>
                @else
                    <button wire:click="addLevel" class="btn btn-success">Tambah Level</button>
                @endif
            </div>
        </div>
    </div>

    <!-- Daftar Level -->
    @foreach ($levels as $level)
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Level: {{ $level->name }}</strong>
                <div>
                    <button wire:click="editLevel({{ $level->id }})" class="btn btn-sm btn-warning">Edit</button>
                    <button 
                        wire:click="deleteLevel({{ $level->id }})"
                        onclick="return confirm('Hapus level ini? Semua soal di dalamnya akan terhapus!')"
                        class="btn btn-sm btn-danger"
                    >
                        Hapus
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Form Soal -->
                <div class="border p-3 mb-3">
                    <h5>{{ $editingQuestionId && $selectedLevelId == $level->id ? 'Edit Soal' : 'Tambah Soal' }} (Level: {{ $level->name }})</h5>
                    
                    <div class="mb-2">
                        <label>Soal</label>
                        <textarea wire:model="questionText" class="form-control"></textarea>
                        @error('questionText') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-3"><input wire:model="optionA" class="form-control" placeholder="A"></div>
                        <div class="col-md-3"><input wire:model="optionB" class="form-control" placeholder="B"></div>
                        <div class="col-md-3"><input wire:model="optionC" class="form-control" placeholder="C"></div>
                        <div class="col-md-3"><input wire:model="optionD" class="form-control" placeholder="D"></div>
                    </div>
                    @error('optionA') <div class="text-danger">{{ $message }}</div> @enderror
                    @error('optionB') <div class="text-danger">{{ $message }}</div> @enderror
                    @error('optionC') <div class="text-danger">{{ $message }}</div> @enderror
                    @error('optionD') <div class="text-danger">{{ $message }}</div> @enderror

                    <div class="mt-2">
                        <label>Jawaban Benar</label>
                        <select wire:model="correctAnswer" class="form-control">
                            <option value="">Pilih...</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                        @error('correctAnswer') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-2">
                        <label>Gambar Soal (Opsional)</label>
                        <input type="file" wire:model="questionImage" class="form-control">
                    </div>
                    <div class="mt-2">
                        <label>Gambar Jawaban (Opsional)</label>
                        <input type="file" wire:model="answerImage" class="form-control">
                    </div>

                    <div class="mt-3">
                        @if ($editingQuestionId && $selectedLevelId == $level->id)
                            <button wire:click="updateQuestion" class="btn btn-primary">Update Soal</button>
                            <button wire:click="resetQuestionForm" class="btn btn-secondary">Batal</button>
                        @else
                            <!-- ✅ KIRIM LEVEL ID SEBAGAI PARAMETER -->
                            <button 
                                wire:click="addQuestion({{ $level->id }})"
                                class="btn btn-success"
                            >
                                Tambah Soal
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Daftar Soal -->
                @if ($level->questions->count())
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
                                        class="btn btn-sm btn-danger"
                                    >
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
    @endforeach
</div>