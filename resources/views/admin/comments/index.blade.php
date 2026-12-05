@extends('layouts.app')

@section('title', 'Moderasi Komentar - Admin')

@section('content')
<a href="{{ route('admin.dashboard') }}" class="admin-back-link">← Kembali ke Dashboard Admin</a>
<div class="admin-page-header"><div><div class="text-[0.875rem] text-[var(--text-muted)] mb-1">Panel Administrasi</div><h1 class="text-[2rem]">Moderasi Komentar</h1><p class="text-[var(--text-secondary)] mt-1">Tinjau hanya komentar yang dilaporkan Pembaca, lalu pertahankan atau sembunyikan tanpa menghapus data.</p></div></div>

<div class="flex gap-3 mb-6 flex-wrap">@foreach(['pending'=>'Perlu Ditinjau', 'visible'=>'Sudah Ditinjau', 'hidden'=>'Disembunyikan', 'all'=>'Semua'] as $key=>$label)<a class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-secondary' }}" href="{{ route('admin.comments.index', ['status'=>$key]) }}">{{ $label }} ({{ $counts[$key] }})</a>@endforeach</div>

<div class="card admin-table-card"><div class="admin-table-title"><div><h2 class="text-[1.15rem] m-0">{{ $status === 'pending' ? 'Antrean Laporan Komentar' : 'Daftar Komentar' }}</h2><p class="text-[0.8rem] text-[var(--text-muted)] mx-0 mb-0 mt-1">{{ $status === 'pending' ? 'Hanya komentar dengan laporan aktif yang tampil di antrean ini.' : 'Gunakan filter untuk melihat status moderasi komentar.' }}</p></div><span class="text-[0.85rem] text-[var(--text-muted)]">{{ $comments->total() }} komentar</span></div>
    <div class="overflow-x-auto"><table class="table"><thead><tr><th>Komentar</th><th>Pengirim</th><th>Komik / Chapter</th><th class="min-w-[150px]">Status</th><th>Aksi</th></tr></thead><tbody>
        @forelse($comments as $comment)
            <tr>
                <td class="min-w-[260px] text-[var(--text-secondary)]">{{ $comment->content }}@if($comment->reports->isNotEmpty())<div class="text-[0.78rem] text-[var(--status-pending-text)] mt-2">{{ $comment->reports->count() }} laporan · {{ $comment->reports->pluck('reason')->unique()->join(', ') }}</div>@endif</td>
                <td><div class="font-semibold text-white">{{ $comment->user?->name ?? '-' }}</div><div class="text-[0.8rem] text-[var(--text-muted)]">{{ $comment->user?->email }}</div></td>
                <td><div class="font-semibold text-white">{{ $comment->chapter?->comic?->title ?? '-' }}</div><div class="text-[0.8rem] text-[var(--text-muted)]">Ch. {{ $comment->chapter?->chapter_number ?? '-' }}</div></td>
                <td class="min-w-[150px]">@if($comment->is_hidden)<span class="badge badge-rejected">Disembunyikan</span>@elseif($comment->reports->isNotEmpty())<span class="badge badge-pending">{{ $comment->reports->count() }} Laporan</span>@else<span class="badge badge-approved">Tampil</span>@endif</td>
                <td class="whitespace-nowrap"><div class="inline-flex gap-2">@if(! $comment->is_hidden && $comment->reports->isNotEmpty())<form method="POST" action="{{ route('admin.comments.review', $comment) }}" onsubmit="return confirm('Tutup laporan dan pertahankan komentar ini?');">@csrf @method('PATCH')<button class="btn btn-secondary btn-sm">Pertahankan</button></form>@endif<form method="POST" action="{{ $comment->is_hidden ? route('admin.comments.unhide', $comment) : route('admin.comments.hide', $comment) }}" onsubmit="return confirm('{{ $comment->is_hidden ? 'Pulihkan komentar ini agar tampil kembali?' : 'Sembunyikan komentar ini dari publik?' }}');">@csrf @method('PATCH')<button class="btn btn-sm {{ $comment->is_hidden ? 'btn-success' : 'btn-danger' }}">{{ $comment->is_hidden ? 'Pulihkan' : 'Sembunyikan' }}</button></form></div></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-[var(--text-muted)] !py-12 !px-5">Tidak ada komentar pada kategori ini.</td></tr>
        @endforelse
    </tbody></table></div>
    <div class="py-4 px-6 border-t border-t-[var(--border-color)]">{{ $comments->links() }}</div>
</div>
@endsection
