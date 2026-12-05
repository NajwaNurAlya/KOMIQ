@extends('layouts.app')

@section('title', 'Kelola Chapter - ' . ($comic->title ?? 'Komik'))

@section('content')
<div class="flex justify-between items-start mb-8 flex-wrap gap-4">
    <div>
        <div class="text-[0.875rem] text-[var(--text-muted)] mb-1">
            <a href="{{ route('creator.comics.index') }}" class="text-[var(--text-muted)] no-underline">← Kembali ke Komik Saya</a>
        </div>
        <h1 class="text-[2rem]">{{ $comic->title ?? 'Komik #' . $comic->id }}</h1>
        <p class="text-[var(--text-secondary)] mt-1">Kelola seluruh chapter, pantau status peninjauan admin, dan publikasikan karya Anda.</p>
    </div>
    <div>
        <a href="{{ route('creator.comics.chapters.create', $comic->id) }}" class="btn btn-primary">
            <x-icon name="plus" /> Tambah Chapter Baru
        </a>
    </div>
</div>

<div class="grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-4 mb-8">
    <div class="card mb-0 p-5">
        <div class="text-[0.8rem] text-[var(--text-muted)] uppercase">Total Chapter</div>
        <div class="text-[2rem] font-bold text-white mt-1">{{ $counts['all'] }}</div>
    </div>
    <div class="card mb-0 p-5 border-l-4 border-l-slate-500">
        <div class="text-[0.8rem] text-[var(--status-draft-text)] uppercase">Draft</div>
        <div class="text-[2rem] font-bold text-white mt-1">{{ $counts['draft'] }}</div>
    </div>
    <div class="card mb-0 p-5 border-l-4 border-l-amber-500">
        <div class="text-[0.8rem] text-[var(--status-pending-text)] uppercase">Menunggu Review</div>
        <div class="text-[2rem] font-bold text-white mt-1">{{ $counts['pending'] }}</div>
    </div>
    <div class="card mb-0 p-5 border-l-4 border-l-emerald-500">
        <div class="text-[0.8rem] text-[var(--status-approved-text)] uppercase">Disetujui (Publik)</div>
        <div class="text-[2rem] font-bold text-white mt-1">{{ $counts['approved'] }}</div>
    </div>
    <div class="card mb-0 p-5 border-l-4 border-l-red-500">
        <div class="text-[0.8rem] text-[var(--status-rejected-text)] uppercase">Ditolak</div>
        <div class="text-[2rem] font-bold text-white mt-1">{{ $counts['rejected'] }}</div>
    </div>
</div>

<div class="card p-0 overflow-hidden">
    <div class="py-5 px-6 border-b border-b-[var(--border-color)] flex justify-between items-center">
        <h3 class="text-[1.15rem] m-0">Daftar Chapter Komik</h3>
    </div>

    @if($chapters->count() > 0)
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul Chapter</th>
                        <th>Halaman</th>
                        <th>Tipe & Harga</th>
                        <th>Status</th>
                        <th class="!text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($chapters as $chapter)
                        <tr>
                            <td class="font-bold text-white">
                                Ch. {{ $chapter->chapter_number }}
                            </td>
                            <td>
                                <div class="font-semibold text-[var(--text-primary)]">{{ $chapter->title }}</div>
                                <div class="text-[0.8rem] text-[var(--text-muted)] mt-[0.2rem]">
                                    Dibuat: {{ $chapter->created_at?->format('d M Y, H:i') }}
                                </div>

                                @if($chapter->isRejected() && $chapter->review_note)
                                    <div class="mt-3 py-[0.6rem] px-[0.9rem] bg-[rgba(239,68,68,0.1)] border-l-[3px] border-l-red-500 rounded-md text-[0.825rem] text-red-300">
                                        <strong><x-icon name="triangle-alert" /> Catatan Penolakan Admin:</strong> {{ $chapter->review_note }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-[var(--text-secondary)]">
                                <x-icon name="file-text" /> {{ $chapter->page_count }} Hal
                            </td>
                            <td>
                                @if($chapter->is_premium)
                                    <span class="badge badge-premium"><x-icon name="coins" /> {{ $chapter->coin_price }} Koin</span>
                                @else
                                    <span class="text-[var(--text-muted)] text-[0.85rem]">Gratis</span>
                                @endif
                            </td>
                            <td>
                                <x-chapter-status :chapter="$chapter" />
                            </td>
                            <td class="text-right">
                                <div class="inline-flex gap-2 items-center justify-end">
                                    @if($chapter->canBeSubmitted())
                                        <form action="{{ route('creator.comics.chapters.submit', [$comic->id, $chapter->id]) }}" method="POST" onsubmit="return confirm('Kirim chapter ini ke Admin untuk ditinjau?');">
                                            <button type="submit" class="btn btn-success btn-sm" title="Kirim untuk ditinjau Admin">
                                                <x-icon name="send" /> Ajukan
                                            </button>
                                        </form>
                                    @endif

                                    @if($chapter->canBeEdited())
                                        <a href="{{ route('creator.comics.chapters.edit', [$comic->id, $chapter->id]) }}" class="btn btn-secondary btn-sm">
                                            <x-icon name="pencil" /> Edit
                                        </a>
                                        <form action="{{ route('creator.comics.chapters.destroy', [$comic->id, $chapter->id]) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus chapter ini? Tindakan tidak dapat dibatalkan.');">
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <x-icon name="trash-2" />
                                            </button>
                                        </form>
                                    @endif

                                    @if($chapter->isApproved())
                                        <a href="{{ route('comics.chapters.show', [$comic->id, $chapter->chapter_number]) }}" target="_blank" class="btn btn-secondary btn-sm" title="Baca di Webtoon Reader">
                                            <x-icon name="book-open" /> Baca Publik
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="py-4 px-6 border-t border-t-[var(--border-color)]">
            {{ $chapters->links() }}
        </div>
    @else
        <div class="py-12 px-6 text-center text-[var(--text-muted)]">
            <div class="text-[3rem] mb-2"><x-icon name="book-open" stroke-width="1.5" class="text-[var(--text-muted)]" /></div>
            <p class="text-[1.1rem] text-[var(--text-primary)] mb-2">Belum ada chapter pada komik ini.</p>
            <p class="text-[0.9rem] mb-6">Mulai dengan mengunggah chapter perdana untuk komik Anda.</p>
            <a href="{{ route('creator.comics.chapters.create', $comic->id) }}" class="btn btn-primary">
                <x-icon name="plus" /> Unggah Chapter Perdana
            </a>
        </div>
    @endif
</div>
@endsection
