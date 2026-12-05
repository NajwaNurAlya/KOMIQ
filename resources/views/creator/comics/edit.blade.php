@extends('layouts.app')

@section('title', 'Edit Komik - ' . $comic->title)

@section('content')
<div class="max-w-[900px] mx-auto my-0">
    <div class="mb-6">
        <a href="{{ route('creator.comics.index') }}" class="text-[var(--text-muted)] text-[0.875rem] inline-flex items-center gap-[0.4rem]">
            ← Kembali ke Komik Saya
        </a>
        <h1 class="text-[1.75rem] mt-2">Edit Identitas Komik</h1>
        <p class="text-[var(--text-secondary)] text-[0.95rem]">
            Perbarui informasi metadata, genre, status, atau ganti gambar sampul untuk komik <strong>"{{ $comic->title }}"</strong>.
        </p>
    </div>

    <div class="card">
        <form action="{{ route('creator.comics.update', $comic->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-5">


                <div class="form-group mb-0">
                    <label for="title" class="form-label">Judul Komik *</label>
                    <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $comic->title) }}" required autofocus>
                    @error('title')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group mb-0">
                    <label for="synopsis" class="form-label">Sinopsis / Ringkasan Cerita</label>
                    <textarea id="synopsis" name="synopsis" rows="5" class="form-control @error('synopsis') is-invalid @enderror"
                              placeholder="Tuliskan sinopsis atau deskripsi komik...">{{ old('synopsis', $comic->synopsis) }}</textarea>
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
                                   {{ old('status', $comic->status) === 'ongoing' ? 'checked' : '' }}>
                            <div>
                                <div class="font-semibold text-[0.875rem] text-white">Berjalan (Ongoing)</div>
                                <div class="text-[0.75rem] text-[var(--text-muted)]">Komik masih aktif berlanjut rilis chapter baru.</div>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 py-[0.85rem] px-4 bg-[var(--bg-primary)] border border-[var(--border-color)] rounded-lg cursor-pointer">
                            <input type="radio" name="status" value="completed"
                                   class="accent-[var(--accent-primary)] w-[1.1rem] h-[1.1rem]"
                                   {{ old('status', $comic->status) === 'completed' ? 'checked' : '' }}>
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

                {{-- Ganti Sampul / Cover Komik --}}
                <div class="form-group mb-0">
                    <label class="form-label">Gambar Sampul (Cover Image)</label>

                    <div class="flex gap-6 items-start flex-wrap">
                        {{-- Wadah Sampul Saat Ini & Pratinjau Baru --}}
                        <div class="flex flex-col items-center gap-2">
                            <div id="cover-preview-wrapper" class="w-[140px] aspect-[3/4] rounded-lg border border-[var(--border-color)] bg-[var(--bg-primary)] overflow-hidden relative">
                                @if($comic->cover_image)
                                    <img id="current-cover-image" src="{{ asset('storage/' . $comic->cover_image) }}" alt="{{ $comic->title }}"
                                         class="w-full h-full object-cover block">
                                @else
                                    <div id="no-cover-placeholder" class="w-full h-full flex flex-col items-center justify-center text-[var(--text-muted)]">
                                        <x-icon name="image" size="2rem" />
                                        <div class="text-[0.75rem] mt-1">Tanpa Sampul</div>
                                    </div>
                                @endif
                                <img id="new-cover-image" src="" alt="Pratinjau Sampul Baru"
                                     class="hidden w-full h-full object-cover">
                            </div>
                            <span id="cover-label-indicator" class="text-[0.75rem] text-[var(--text-muted)]">
                                {{ $comic->cover_image ? 'Sampul Saat Ini' : 'Belum Ada Sampul' }}
                            </span>
                        </div>

                        {{-- Area Upload Pengganti Sampul --}}
                        <div class="flex-1 min-w-[250px]">
                            <div class="border-2 border-dashed border-[var(--border-color)] rounded-xl py-7 px-4 text-center bg-[var(--bg-secondary)] cursor-pointer transition-[border-color] duration-200 hover:border-[var(--accent-text)]"
                                 onclick="document.getElementById('cover_image').click();">

                                <div class="text-[2.25rem] mb-2">
                                    <x-icon name="camera" size="2.25rem" class="text-[var(--text-muted)]" />
                                </div>
                                <p class="font-semibold text-[var(--text-primary)] mb-1 text-[0.9rem]">
                                    Klik untuk memilih gambar sampul baru
                                </p>
                                <p class="text-[0.8rem] text-[var(--text-muted)]">
                                    Format: JPEG, JPG, PNG, WEBP. Maksimum 2 MB.<br>
                                    <span class="text-[var(--accent-text)]">Kosongkan jika tidak ingin mengganti sampul.</span>
                                </p>
                                <input type="file" id="cover_image" name="cover_image" accept="image/jpeg,image/png,image/jpg,image/webp"
                                       class="hidden" onchange="previewNewCover(event)">
                            </div>

                            <div id="new-cover-note" class="hidden inline-flex mt-2 text-[0.8rem] text-emerald-400">
                                <x-icon name="circle-check" /> Gambar sampul baru telah dipilih dan siap disimpan.
                            </div>
                        </div>
                    </div>

                    @error('cover_image')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-0">
                    <span class="form-label">Banner (opsional)</span>
                    <x-upload-banner :gambar="$comic->banner_image ? asset('storage/' . $comic->banner_image) : null" />
                    @error('banner_image')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Pilihan Checkbox Genre --}}
                @php
                    $selectedGenres = old('genre_ids', $comic->genres->pluck('id')->toArray());
                @endphp
                <div class="form-group mb-0">
                    <label class="form-label">
                        Pilih Genre Komik * <span class="font-normal text-[var(--text-muted)]">(Pilih satu atau beberapa genre)</span>
                    </label>

                    <div class="grid grid-cols-[repeat(auto-fill,minmax(130px,1fr))] gap-[0.6rem] p-4 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[10px] max-h-[240px] overflow-y-auto">
                        @foreach($genres as $genre)
                            <label class="flex items-center gap-2 py-[0.45rem] px-[0.65rem] bg-[var(--bg-primary)] border border-[var(--border-color)] rounded-md cursor-pointer transition-[background,border-color] duration-150 hover:border-zinc-500">
                                <input type="checkbox" name="genre_ids[]" value="{{ $genre->id }}"
                                       class="accent-[var(--accent-primary)] w-4 h-4 cursor-pointer"
                                       {{ in_array($genre->id, $selectedGenres) ? 'checked' : '' }}>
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

            {{-- Tombol Aksi Bawah --}}
            <div class="flex justify-between items-center mt-8 pt-6 border-t border-t-[var(--border-color)]">
                <a href="{{ route('creator.comics.chapters.index', $comic->id) }}" class="btn btn-secondary btn-sm !text-[var(--text-muted)]">
                    <x-icon name="list" /> Kelola Chapter ({{ $comic->chapters()->count() }})
                </a>

                <div class="flex gap-4">
                    <a href="{{ route('creator.comics.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="save" /> Perbarui Komik
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function previewNewCover(event) {
        const file = event.target.files[0];
        const newImg = document.getElementById('new-cover-image');
        const currentImg = document.getElementById('current-cover-image');
        const placeholder = document.getElementById('no-cover-placeholder');
        const indicator = document.getElementById('cover-label-indicator');
        const note = document.getElementById('new-cover-note');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                newImg.src = e.target.result;
                newImg.classList.remove('hidden');
                if (currentImg) currentImg.classList.add('hidden');
                if (placeholder) placeholder.classList.add('hidden');
                if (indicator) indicator.textContent = 'Pratinjau Sampul Baru';
                if (note) note.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            newImg.classList.add('hidden');
            if (currentImg) currentImg.classList.remove('hidden');
            if (placeholder) placeholder.classList.remove('hidden');
            if (indicator) indicator.textContent = currentImg ? 'Sampul Saat Ini' : 'Belum Ada Sampul';
            if (note) note.classList.add('hidden');
        }
    }
</script>
@endsection
