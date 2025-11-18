<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Tambah Level Baru</h4>
            <a href="{{ route('admin.quizmanager') }}" class="btn btn-secondary">Kembali ke Daftar Level</a>
        </div>
        <div class="card-body">
            <!-- Level Name Input dengan SAVE Button -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <label class="form-label"><strong>Nama Level</strong></label>
                    <input type="text" wire:model="levelName" class="form-control" placeholder="Contoh: Level 1">
                    @error('levelName') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button wire:click="saveLevel" class="btn btn-success w-100">
                        <i class="bi bi-save"></i> SAVE
                    </button>
                </div>
            </div>

            <hr>

            <!-- Daftar Soal -->
            <div class="mb-3">
                <h5>Soal-soal</h5>
            </div>

            @foreach ($questions as $index => $question)
                <div class="card mb-3 border-primary">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <strong>Soal {{ $index + 1 }}</strong>
                        @if (count($questions) > 1)
                            <button 
                                wire:click="removeQuestion({{ $index }})" 
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Hapus soal ini?')"
                            >
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        @endif
                    </div>
                    <div class="card-body">
                        <!-- Soal Text -->
                        <div class="mb-3">
                            <label class="form-label">Soal</label>
                            <textarea 
                                wire:model="questions.{{ $index }}.questionText" 
                                class="form-control" 
                                rows="3"
                                placeholder="Masukkan pertanyaan..."
                            ></textarea>
                            @error('questions.' . $index . '.questionText') 
                                <span class="text-danger">{{ $message }}</span> 
                            @enderror
                        </div>

                        <!-- Opsi Jawaban -->
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label class="form-label">Opsi A</label>
                                <input 
                                    type="text" 
                                    wire:model="questions.{{ $index }}.optionA" 
                                    class="form-control" 
                                    placeholder="Jawaban A"
                                >
                                @error('questions.' . $index . '.optionA') 
                                    <span class="text-danger small">{{ $message }}</span> 
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Opsi B</label>
                                <input 
                                    type="text" 
                                    wire:model="questions.{{ $index }}.optionB" 
                                    class="form-control" 
                                    placeholder="Jawaban B"
                                >
                                @error('questions.' . $index . '.optionB') 
                                    <span class="text-danger small">{{ $message }}</span> 
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Opsi C</label>
                                <input 
                                    type="text" 
                                    wire:model="questions.{{ $index }}.optionC" 
                                    class="form-control" 
                                    placeholder="Jawaban C"
                                >
                                @error('questions.' . $index . '.optionC') 
                                    <span class="text-danger small">{{ $message }}</span> 
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Opsi D</label>
                                <input 
                                    type="text" 
                                    wire:model="questions.{{ $index }}.optionD" 
                                    class="form-control" 
                                    placeholder="Jawaban D"
                                >
                                @error('questions.' . $index . '.optionD') 
                                    <span class="text-danger small">{{ $message }}</span> 
                                @enderror
                            </div>
                        </div>

                        <!-- Jawaban Benar -->
                        <div class="mb-3">
                            <label class="form-label">Jawaban Benar</label>
                            <select 
                                wire:model="questions.{{ $index }}.correctAnswer" 
                                class="form-control"
                            >
                                <option value="">Pilih...</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                            @error('questions.' . $index . '.correctAnswer') 
                                <span class="text-danger">{{ $message }}</span> 
                            @enderror
                        </div>

                        <!-- Upload Gambar -->
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Gambar Soal (Opsional)</label>
                                <input 
                                    type="file" 
                                    wire:model="questions.{{ $index }}.questionImage" 
                                    class="form-control"
                                    accept="image/*"
                                >
                                @if (isset($question['questionImage']) && $question['questionImage'])
                                    <small class="text-muted">File: {{ $question['questionImage']->getClientOriginalName() }}</small>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gambar Jawaban (Opsional)</label>
                                <input 
                                    type="file" 
                                    wire:model="questions.{{ $index }}.answerImage" 
                                    class="form-control"
                                    accept="image/*"
                                >
                                @if (isset($question['answerImage']) && $question['answerImage'])
                                    <small class="text-muted">File: {{ $question['answerImage']->getClientOriginalName() }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Button Tambah Soal -->
            <div class="mt-3">
                <button wire:click="addQuestion" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Soal
                </button>
            </div>
        </div>
    </div>
</div>

