@extends('layouts.app')

@section('title', 'Unggah Chapter Baru - ' . ($comic->title ?? 'Komik'))

@section('content')
<div class="max-w-[800px] mx-auto my-0">
    <div class="mb-6">
        <a href="{{ route('creator.comics.chapters.index', $comic->id) }}" class="text-[var(--text-muted)] text-[0.875rem]">
            ← Kembali ke Daftar Chapter
        </a>
        <h1 class="text-[1.75rem] mt-2">Unggah Chapter Baru</h1>
        <p class="text-[var(--text-secondary)] text-[0.95rem]">
            Chapter baru akan otomatis disimpan sebagai <strong>Draft</strong> sebelum Anda mengajukannya ke Admin.
        </p>
    </div>

    <div class="card">
        <form action="{{ route('creator.comics.chapters.store', $comic->id) }}" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="comic_id" value="{{ $comic->id }}">

            <div class="grid grid-cols-[140px_1fr] gap-4">
                <div class="form-group">
                    <label for="chapter_number" class="form-label">Nomor Chapter *</label>
                    <input type="number" id="chapter_number" name="chapter_number" class="form-control" 
                           value="{{ old('chapter_number', $nextChapterNumber) }}" min="1" required>
                </div>
                <div class="form-group">
                    <label for="title" class="form-label">Judul Chapter *</label>
                    <input type="text" id="title" name="title" class="form-control" 
                           placeholder="Contoh: Awal Perjalanan, Pertemuan Tak Terduga..." 
                           value="{{ old('title') }}" required>
                </div>
            </div>

            <div class="form-group mt-2">
                <span class="form-label">Gambar Halaman *</span>
                <x-upload-halaman wajib />
            </div>

            <div class="bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-xl p-5 my-6 mx-0">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-bold text-white">Jadikan Chapter Premium</div>
                        <div class="text-[0.85rem] text-[var(--text-muted)]">
                            Pembaca harus membayar koin untuk membuka chapter ini.
                        </div>
                    </div>
                    <div>
                        <input type="checkbox" id="is_premium" name="is_premium" value="1" 
                               class="w-5 h-5 accent-[var(--accent-primary)] cursor-pointer"
                               {{ old('is_premium') ? 'checked' : '' }} onchange="toggleCoinPrice()">
                    </div>
                </div>

                <div id="coin_price_wrapper" class="mt-4 {{ old('is_premium') ? '' : 'hidden' }}">
                    <label for="coin_price" class="form-label">Harga Koin *</label>
                    <div class="flex items-center gap-3">
                        <input type="number" id="coin_price" name="coin_price" class="form-control max-w-[200px]" value="{{ old('coin_price', 10) }}" min="1">
                        <span class="text-[var(--text-secondary)] text-[0.9rem]"><x-icon name="coins" /> Koin</span>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-8">
                <a href="{{ route('creator.comics.chapters.index', $comic->id) }}" class="btn btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" /> Simpan sebagai Draft
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleCoinPrice() {
        const checkbox = document.getElementById('is_premium');
        const wrapper = document.getElementById('coin_price_wrapper');
        wrapper.classList.toggle('hidden', !checkbox.checked);
    }

</script>
@endsection
