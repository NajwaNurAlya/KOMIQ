@extends('layouts.app')

@section('title', 'Periksa Chapter: ' . $chapter->title . ' - Moderasi Admin')

@section('content')
<a href="{{ route('admin.chapter-reviews.index') }}" class="admin-back-link">← Kembali ke Antrean Moderasi</a>

<div class="mb-6">
    <div class="flex justify-between items-start mt-2 flex-wrap gap-4">
        <div>
            <div class="text-[0.875rem] text-[var(--accent-text)] font-semibold">
                {{ $chapter->comic?->title ?? 'Komik' }} • Oleh {{ $chapter->comic?->user?->name ?? 'Kreator' }}
            </div>
            <h1 class="text-[1.85rem] mt-1">
                Chapter {{ $chapter->chapter_number }}: {{ $chapter->title }}
            </h1>
        </div>
        <div class="flex items-center gap-2">
            <x-chapter-status :chapter="$chapter" />

            @if($chapter->is_premium)
                <span class="badge badge-premium"><x-icon name="coins" /> {{ $chapter->coin_price }} Koin</span>
            @endif
        </div>
    </div>
</div>

<div class="grid grid-cols-[1fr_340px] gap-8 items-start">
    <div>
        <div class="card p-5 mb-4 flex justify-between items-center">
            <div class="font-semibold text-white">
                <x-icon name="image" /> Halaman Komik (Total: {{ $chapter->page_count }} Halaman)
            </div>
            <div class="text-[0.85rem] text-[var(--text-muted)]">
                Urutan tampilan dari atas ke bawah
            </div>
        </div>

        @if(is_array($chapter->pages) && count($chapter->pages) > 0)
            <div class="bg-black border border-[var(--border-color)] rounded-xl overflow-hidden flex flex-col items-center py-4 px-0">
                @foreach($chapter->pages as $index => $pagePath)
                    <div class="w-full max-w-[760px] text-center mb-3 relative">
                        <img src="{{ asset('storage/' . $pagePath) }}" alt="Halaman {{ $index + 1 }}" 
                             class="w-full h-auto block shadow-[0_4px_12px_rgba(0,0,0,0.5)]">
                        <div class="bg-black/60 text-slate-400 text-[0.75rem] p-1 rounded mt-1 inline-block">
                            Halaman {{ $index + 1 }} dari {{ count($chapter->pages) }}
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card text-center py-12 px-6 text-[var(--text-muted)]">
                <div class="text-[2.5rem] mb-2"><x-icon name="triangle-alert" stroke-width="1.5" class="text-[var(--text-muted)]" /></div>
                <p>Tidak ada berkas halaman gambar yang tersimpan untuk chapter ini.</p>
            </div>
        @endif
    </div>

    <div class="sticky top-20">
        <div class="card">
            <h3 class="text-[1.15rem] mb-4 border-b border-b-[var(--border-color)] pb-3">
                <x-icon name="scale" /> Keputusan Moderasi
            </h3>

            @if($chapter->isApproved())
                <div class="alert alert-success mb-4 text-[0.875rem]">
                    <div>
                        <strong><x-icon name="circle-check" /> Telah Disetujui</strong>
                        <div class="text-[0.8rem] mt-1">
                            Disetujui pada: {{ $chapter->reviewed_at?->format('d M Y, H:i') }}<br>
                            Pemeriksa: {{ $chapter->reviewer?->name ?? 'Admin' }}
                        </div>
                    </div>
                </div>
            @elseif($chapter->isRejected())
                <div class="alert alert-error mb-4 text-[0.875rem]">
                    <div>
                        <strong><x-icon name="circle-x" /> Telah Ditolak</strong>
                        <div class="text-[0.8rem] mt-1">
                            Catatan: "{{ $chapter->review_note }}"<br>
                            Ditolak pada: {{ $chapter->reviewed_at?->format('d M Y, H:i') }}
                        </div>
                    </div>
                </div>
            @endif

            @if($chapter->isPending())
            <form action="{{ route('admin.chapter-reviews.approve', $chapter->id) }}" method="POST" class="mb-4"
                  onsubmit="return confirm('Apakah Anda yakin ingin MENYETUJUI chapter ini? Chapter akan langsung dipublikasikan untuk pembaca.');">
                @csrf
                <button type="submit" class="btn btn-success w-full justify-center p-3">
                    <x-icon name="circle-check" /> Setujui Chapter (Approve)
                </button>
            </form>

            <button type="button" class="btn btn-danger w-full justify-center p-3"
                    onclick="toggleRejectForm()">
                <x-icon name="circle-x" /> Tolak Chapter (Reject)
            </button>

            <div id="reject-form-wrapper" class="mt-5 border-t border-t-[var(--border-color)] border-dashed pt-4 {{ $errors->has('review_note') ? '' : 'hidden' }}">
                <form action="{{ route('admin.chapter-reviews.reject', $chapter->id) }}" method="POST" onsubmit="return confirm('Kirim penolakan dan catatan evaluasi kepada Kreator?');">
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <div class="form-group">
                        <label for="review_note" class="form-label text-red-400">
                            Catatan Evaluasi / Alasan Penolakan *
                        </label>
                        <textarea id="review_note" name="review_note" class="form-control" rows="4" 
                                  placeholder="Tuliskan catatan perbaikan untuk kreator (contoh: Kualitas gambar buram pada halaman 3, terdapat konten tidak layak, dll)..." required>{{ old('review_note', $chapter->review_note) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-full justify-center">
                        Kirim Penolakan & Catatan
                    </button>
                </form>
            </div>
            @endif
        </div>

        <div class="card text-[0.875rem]">
            <h4 class="text-[0.95rem] mb-3 text-[var(--text-muted)] uppercase">
                Informasi Pengajuan
            </h4>
            <div class="flex flex-col gap-[0.6rem]">
                <div class="flex justify-between">
                    <span class="text-[var(--text-muted)]">ID Chapter:</span>
                    <span>#{{ $chapter->id }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[var(--text-muted)]">Nomor Urut:</span>
                    <span>Chapter {{ $chapter->chapter_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[var(--text-muted)]">Tipe Akses:</span>
                    <span>{{ $chapter->is_premium ? 'Premium (' . $chapter->coin_price . ' Koin)' : 'Gratis' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[var(--text-muted)]">Diunggah:</span>
                    <span>{{ $chapter->created_at?->format('d M Y, H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleRejectForm() {
        const form = document.getElementById('reject-form-wrapper');
        if (form.classList.contains('hidden')) {
            form.classList.remove('hidden');
            document.getElementById('review_note').focus();
        } else {
            form.classList.add('hidden');
        }
    }
</script>
@endsection
