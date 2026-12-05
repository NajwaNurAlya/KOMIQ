@extends('layouts.app')

@section('title', 'Tambah Komik Baru - Kreator Hub')

@section('content')
<div class="max-w-[900px] mx-auto my-0">
    <div class="mb-6">
        <a href="{{ route('creator.comics.index') }}" class="text-[var(--text-muted)] text-[0.875rem] inline-flex items-center gap-[0.4rem]">
            ← Kembali ke Komik Saya
        </a>
        <h1 class="text-[1.75rem] mt-2">Buat Komik Baru</h1>
        <p class="text-[var(--text-secondary)] text-[0.95rem]">
            Isi rincian informasi dan sampul karya komik baru Anda sebelum mulai menerbitkan chapter.
        </p>
    </div>

    <div class="card">
        <form action="{{ route('creator.comics.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-[1fr] gap-8">


                <div class="flex flex-col gap-5">


                    <div class="form-group mb-0">
                        <label for="title" class="form-label">Judul Komik *</label>
                        <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror"
                               placeholder="Contoh: The Beginning After The End, Omniscient Reader..."
                               value="{{ old('title') }}" required autofocus>
                        @error('title')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Sinopsis Komik --}}
                    <div class="form-group mb-0">
                        <label for="synopsis" class="form-label">Sinopsis / Ringkasan Cerita</label>
                        <textarea id="synopsis" name="synopsis" rows="5" class="form-control @error('synopsis') is-invalid @enderror"
                                  placeholder="Tuliskan latar belakang dunia, karakter utama, atau konflik awal cerita untuk menarik perhatian pembaca...">{{ old('synopsis') }}</textarea>
                        @error('synopsis')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status Serial Komik --}}
                    <div class="form-group mb-0">
                        <label class="form-label">Status Serial Komik *</label>
                        <div class="grid grid-cols-[1fr_1fr] gap-4">
                            <label class="flex items-center gap-3 py-[0.85rem] px-4 bg-[var(--bg-primary)] border border-[var(--border-color)] rounded-lg cursor-pointer">
                                <input type="radio" name="status" value="ongoing"
                                       class="accent-[var(--accent-primary)] w-[1.1rem] h-[1.1rem]"
                                       {{ old('status', 'ongoing') === 'ongoing' ? 'checked' : '' }}>
                                <div>
                                    <div class="font-semibold text-[0.875rem] text-white">Berjalan (Ongoing)</div>
                                    <div class="text-[0.75rem] text-[var(--text-muted)]">Komik masih aktif berlanjut rilis chapter baru.</div>
                                </div>
                            </label>

                            <label class="flex items-center gap-3 py-[0.85rem] px-4 bg-[var(--bg-primary)] border border-[var(--border-color)] rounded-lg cursor-pointer">
                                <input type="radio" name="status" value="completed"
                                       class="accent-[var(--accent-primary)] w-[1.1rem] h-[1.1rem]"
                                       {{ old('status') === 'completed' ? 'checked' : '' }}>
                                <div>
                                    <div class="font-semibold text-[0.875rem] text-white">Tamat (Completed)</div>
                                    <div class="text-[0.75rem] text-[var(--text-muted)]">Cerita komik telah tamat secara keseluruhan.</div>
                                </div>
                            </label>
                        </div>
                        @error('status')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Upload Sampul / Cover Komik --}}
                    <div class="form-group mb-0">
                        <label class="form-label">Gambar Sampul (Cover Image)</label>

                        <div class="flex gap-6 items-start flex-wrap">
                            {{-- Area Drag & Drop / Klik --}}
                            <div class="flex-1 min-w-[250px] border-2 border-dashed border-[var(--border-color)] rounded-xl py-7 px-4 text-center bg-[var(--bg-secondary)] cursor-pointer transition-[border-color] duration-200 hover:border-[var(--accent-text)]"
                                 onclick="document.getElementById('cover_image').click();">

                                <div class="text-[2.25rem] mb-2">
                                    <x-icon name="camera" size="2.25rem" class="text-[var(--text-muted)]" />
                                </div>
                                <p class="font-semibold text-[var(--text-primary)] mb-1 text-[0.9rem]">
                                    Pilih atau jatuhkan file gambar sampul
                                </p>
                                <p class="text-[0.8rem] text-[var(--text-muted)]">
                                    Format: JPEG, JPG, PNG, WEBP. Maksimum 2 MB. Disarankan rasio vertikal (3:4 atau 16:10).
                                </p>
                                <input type="file" id="cover_image" name="cover_image" accept="image/jpeg,image/png,image/jpg,image/webp"
                                       class="hidden" onchange="previewCover(event)">
                            </div>

                            {{-- Wadah Pratinjau Gambar --}}
                            <div id="cover-preview-wrapper" class="w-[140px] aspect-[3/4] rounded-lg border border-[var(--border-color)] bg-[var(--bg-primary)] flex flex-col items-center justify-center overflow-hidden relative">
                                <div id="cover-preview-placeholder" class="text-center text-[var(--text-muted)] p-2">
                                    <x-icon name="image" size="2rem" />
                                    <div class="text-[0.75rem] mt-1">Preview Sampul</div>
                                </div>
                                <img id="cover-preview-image" src="" alt="Pratinjau Sampul" class="hidden w-full h-full object-cover">
                            </div>
                        </div>

                        @error('cover_image')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-0">
                        <span class="form-label">Banner (opsional)</span>
                        <x-upload-banner />
                        @error('banner_image')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Pilihan Checkbox Genre --}}
                    <div class="form-group mb-0">
                        <label class="form-label">
                            Pilih Genre Komik * <span class="font-normal text-[var(--text-muted)]">(Pilih satu atau beberapa genre)</span>
                        </label>

                        <div class="grid grid-cols-[repeat(auto-fill,minmax(130px,1fr))] gap-[0.6rem] p-4 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[10px] max-h-[240px] overflow-y-auto">
                            @foreach($genres as $genre)
                                <label class="flex items-center gap-2 py-[0.45rem] px-[0.65rem] bg-[var(--bg-primary)] border border-[var(--border-color)] rounded-md cursor-pointer transition-[background,border-color] duration-150 hover:border-zinc-500">
                                    <input type="checkbox" name="genre_ids[]" value="{{ $genre->id }}"
                                           class="accent-[var(--accent-primary)] w-4 h-4 cursor-pointer"
                                           {{ is_array(old('genre_ids')) && in_array($genre->id, old('genre_ids')) ? 'checked' : '' }}>
                                    <span class="text-[0.8rem] font-medium text-[var(--text-primary)] truncate">
                                        {{ $genre->name }}
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        @error('genre_ids')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

            </div>

            {{-- Tombol Aksi Bawah --}}
            <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-t-[var(--border-color)]">
                <a href="{{ route('creator.comics.index') }}" class="btn btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" /> Simpan & Buat Komik
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function previewCover(event) {
        const file = event.target.files[0];
        const placeholder = document.getElementById('cover-preview-placeholder');
        const img = document.getElementById('cover-preview-image');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            img.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }
    }
</script>
@endsection
