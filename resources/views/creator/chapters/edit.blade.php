@extends('layouts.app')

@section('title', 'Edit Chapter ' . $chapter->chapter_number . ' - ' . ($comic->title ?? 'Komik'))

@section('content')
<div class="max-w-[800px] mx-auto my-0">
    <div class="mb-6">
        <a href="{{ route('creator.comics.chapters.index', $comic->id) }}" class="text-[var(--text-muted)] text-[0.875rem]">
            ← Kembali ke Daftar Chapter
        </a>
        <div class="flex items-center gap-3 mt-2">
            <h1 class="text-[1.75rem]">Edit Chapter {{ $chapter->chapter_number }}</h1>
            <x-chapter-status :chapter="$chapter" />
        </div>
    </div>

    @if($chapter->isRejected() && $chapter->review_note)
        <div class="alert alert-error mb-6 block">
            <div class="flex items-center gap-2 mb-2 font-bold text-red-400">
                <span><x-icon name="triangle-alert" /> Catatan Evaluasi dari Admin:</span>
            </div>
            <div class="bg-[rgba(0,0,0,0.25)] p-[0.85rem] rounded-lg text-red-200 text-[0.95rem] leading-[1.5]">
                "{{ $chapter->review_note }}"
            </div>
            <div class="mt-[0.6rem] text-[0.85rem] text-red-400">
                Silakan lakukan revisi pada form di bawah, lalu simpan perubahan dan ajukan kembali chapter ini untuk ditinjau.
            </div>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('creator.comics.chapters.update', [$comic->id, $chapter->id]) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')

            <div class="grid grid-cols-[140px_1fr] gap-4">
                <div class="form-group">
                    <label for="chapter_number" class="form-label">Nomor Chapter *</label>
                    <input type="number" id="chapter_number" name="chapter_number" class="form-control" 
                           value="{{ old('chapter_number', $chapter->chapter_number) }}" min="1" required>
                </div>
                <div class="form-group">
                    <label for="title" class="form-label">Judul Chapter *</label>
                    <input type="text" id="title" name="title" class="form-control" 
                           value="{{ old('title', $chapter->title) }}" required>
                </div>
            </div>

            @if(is_array($chapter->pages) && count($chapter->pages) > 0)
                <div class="form-group mt-4">
                    <span class="form-label">Halaman Saat Ini ({{ count($chapter->pages) }})</span>
                    <p class="mb-3 text-xs text-zinc-500">Klik gambar untuk menghapus, klik lagi untuk membatalkan.</p>
                    <div class="grid grid-cols-4 gap-2 sm:grid-cols-6">
                        @foreach($chapter->pages as $index => $pagePath)
                            <label class="relative aspect-[3/4] cursor-pointer overflow-hidden rounded-md border border-red-500 bg-black has-[:checked]:border-[var(--border-color)]">
                                <input type="checkbox" name="existing_pages[]" value="{{ $pagePath }}" checked class="peer sr-only">
                                <img src="{{ asset('storage/' . $pagePath) }}" alt="Halaman {{ $index + 1 }}" class="h-full w-full object-cover opacity-30 peer-checked:opacity-100">
                                <span class="absolute inset-x-0 bottom-0 hidden bg-black/75 py-0.5 text-center text-[10px] text-white peer-checked:block">Hal {{ $index + 1 }}</span>
                                <span class="absolute inset-x-0 bottom-0 bg-red-600 py-0.5 text-center text-[10px] font-semibold text-white peer-checked:hidden">Dihapus</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="form-group mt-6">
                <span class="form-label">Tambah Halaman Baru (opsional)</span>
                <x-upload-halaman awalan="Baru" />
                <p class="mt-2 text-xs text-zinc-500">Halaman baru ditambahkan di bagian akhir chapter.</p>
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
                               {{ old('is_premium', $chapter->is_premium) ? 'checked' : '' }} onchange="toggleCoinPrice()">
                    </div>
                </div>

                <div id="coin_price_wrapper" class="mt-4 {{ old('is_premium', $chapter->is_premium) ? '' : 'hidden' }}">
                    <label for="coin_price" class="form-label">Harga Koin *</label>
                    <div class="flex items-center gap-3">
                        <input type="number" id="coin_price" name="coin_price" class="form-control max-w-[200px]" value="{{ old('coin_price', $chapter->coin_price ?: 10) }}" min="1">
                        <span class="text-[var(--text-secondary)] text-[0.9rem]"><x-icon name="coins" /> Koin</span>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-8">
                <a href="{{ route('creator.comics.chapters.index', $comic->id) }}" class="btn btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" /> Simpan Perubahan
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
