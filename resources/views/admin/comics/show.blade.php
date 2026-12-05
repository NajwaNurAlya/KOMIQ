@extends('layouts.app')

@section('title', 'Detail Komik - Admin')

@section('content')
<a href="{{ route('admin.comics.index') }}" class="admin-back-link">← Kembali ke Manajemen Komik</a>

<div class="admin-page-header">
    <div>
        <div class="text-[0.875rem] text-[var(--text-muted)] mb-1">Karya oleh {{ $comic->user?->name ?? 'Kreator' }}</div>
        <h1 class="text-[2rem]">{{ $comic->title }}</h1>
        <p class="text-[var(--text-secondary)] mt-1">Status publikasi: {{ $comic->status }}</p>
    </div>
    <span class="badge {{ $comic->is_hidden ? 'badge-rejected' : 'badge-approved' }}">{{ $comic->is_hidden ? 'Disembunyikan' : 'Tampil untuk publik' }}</span>
</div>

<div class="admin-stat-grid">
    <div class="card admin-stat-card"><div class="admin-stat-label">Kreator</div><div class="mt-[0.4rem] font-bold text-white">{{ $comic->user?->name ?? '-' }}</div></div>
    <div class="card admin-stat-card"><div class="admin-stat-label">Genre</div><div class="mt-[0.4rem] font-bold text-white">{{ $comic->genres->count() }} genre</div></div>
    <div class="card admin-stat-card"><div class="admin-stat-label">Chapter</div><div class="admin-stat-value">{{ $comic->chapters->count() }}</div></div>
</div>

<div class="card">
    <h2 class="text-[1.15rem] mb-3">Sinopsis</h2>
    <p class="whitespace-pre-line text-[var(--text-secondary)]">{{ $comic->synopsis ?: 'Tidak ada sinopsis.' }}</p>
    <div class="mt-4 pt-4 border-t border-t-[var(--border-color)] text-[var(--text-secondary)]"><span class="text-[var(--text-muted)]">Genre:</span> {{ $comic->genres->pluck('name')->join(', ') ?: '-' }}</div>
</div>

<div class="card">
    <h2 class="text-[1.15rem] mb-[0.4rem]">Tindakan Moderasi</h2>
    <p class="text-[0.875rem] text-[var(--text-muted)] mb-4">Tindakan ini tidak menghapus komik ataupun chapter milik kreator.</p>
    <form method="POST" action="{{ $comic->is_hidden ? route('admin.comics.unhide', $comic) : route('admin.comics.hide', $comic) }}" onsubmit="return confirm('{{ $comic->is_hidden ? 'Tampilkan kembali komik ini untuk publik?' : 'Sembunyikan komik ini dari pembaca publik?' }}');">
        @csrf
        @method('PATCH')
        <button class="btn {{ $comic->is_hidden ? 'btn-success' : 'btn-danger' }}">{{ $comic->is_hidden ? 'Tampilkan kembali' : 'Sembunyikan dari publik' }}</button>
    </form>
</div>
@endsection
