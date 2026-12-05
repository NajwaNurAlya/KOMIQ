@extends('layouts.app')

@section('title', 'Moderasi Chapter - Panel Admin KOMIQ')

@section('content')
<a href="{{ route('admin.dashboard') }}" class="admin-back-link">← Kembali ke Dashboard Admin</a>

<div class="mb-8">
    <div class="text-[0.875rem] text-[var(--text-muted)] mb-1">Panel Administrasi</div>
    <h1 class="text-[2rem]"><x-icon name="shield" /> Moderasi & Review Chapter</h1>
    <p class="text-[var(--text-secondary)] mt-1">
        Tinjau chapter komik yang dikirimkan oleh para kreator. Setujui untuk dipublikasikan atau tolak dengan catatan perbaikan.
    </p>
</div>

<div class="flex gap-3 mb-6 flex-wrap">
    <a href="{{ route('admin.chapter-reviews.index', ['status' => 'pending']) }}" 
       class="btn {{ $statusFilter === 'pending' ? 'btn-primary' : 'btn-secondary' }} btn-sm">
        <x-icon name="hourglass" /> Menunggu Review ({{ $counts['pending'] }})
    </a>
    <a href="{{ route('admin.chapter-reviews.index', ['status' => 'approved']) }}" 
       class="btn {{ $statusFilter === 'approved' ? 'btn-primary' : 'btn-secondary' }} btn-sm">
        <x-icon name="circle-check" /> Disetujui ({{ $counts['approved'] }})
    </a>
    <a href="{{ route('admin.chapter-reviews.index', ['status' => 'rejected']) }}" 
       class="btn {{ $statusFilter === 'rejected' ? 'btn-primary' : 'btn-secondary' }} btn-sm">
        <x-icon name="circle-x" /> Ditolak ({{ $counts['rejected'] }})
    </a>
    <a href="{{ route('admin.chapter-reviews.index', ['status' => 'all']) }}" 
       class="btn {{ $statusFilter === 'all' ? 'btn-primary' : 'btn-secondary' }} btn-sm">
        <x-icon name="clipboard-list" /> Semua Chapter ({{ $counts['all'] }})
    </a>
</div>

<div class="card p-0 overflow-hidden">
    @if($chapters->count() > 0)
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Komik & Kreator</th>
                        <th>Chapter</th>
                        <th>Halaman</th>
                        <th>Status</th>
                        <th>Waktu Pengajuan</th>
                        <th>Aksi Moderasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($chapters as $chapter)
                        <tr>
                            <td>
                                <div class="font-bold text-white">{{ $chapter->comic?->title ?? 'Komik #' . $chapter->comic_id }}</div>
                                <div class="text-[0.8rem] text-[var(--text-muted)] mt-[0.2rem]">
                                    Oleh: <strong>{{ $chapter->comic?->user?->name ?? 'Kreator' }}</strong>
                                </div>
                            </td>
                            <td>
                                <div class="font-semibold text-[var(--text-primary)]">
                                    Ch. {{ $chapter->chapter_number }}: {{ $chapter->title }}
                                </div>
                                <div class="text-[0.8rem] mt-1">
                                    @if($chapter->is_premium)
                                        <span class="badge badge-premium text-[0.7rem]"><x-icon name="coins" /> {{ $chapter->coin_price }} Koin</span>
                                    @else
                                        <span class="text-[var(--text-muted)] text-[0.75rem]">Gratis</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-[var(--text-secondary)]">
                                <x-icon name="image" /> {{ $chapter->page_count }} Hal
                            </td>
                            <td>
                                <x-chapter-status :chapter="$chapter" />
                            </td>
                            <td class="text-[0.85rem] text-[var(--text-muted)]">
                                {{ $chapter->updated_at?->diffForHumans() }}
                            </td>
                            <td>
                                <a href="{{ route('admin.chapter-reviews.show', $chapter->id) }}" class="btn btn-primary btn-sm whitespace-nowrap">
                                    <x-icon name="search" /> Periksa & Review
                                </a>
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
        <div class="py-14 px-6 text-center text-[var(--text-muted)]">
            <div class="text-[3rem] mb-2"><x-icon name="inbox" stroke-width="1.5" class="text-[var(--text-muted)]" /></div>
            <p class="text-[1.1rem] text-[var(--text-primary)] mb-1">Tidak ada chapter dalam kategori ini.</p>
            <p class="text-[0.875rem]">Semua chapter yang dikirimkan telah diproses atau belum ada pengajuan baru.</p>
        </div>
    @endif
</div>
@endsection
