@extends('layouts.app')

@section('title', 'Manajemen Komik - Admin')

@section('content')
<a href="{{ route('admin.dashboard') }}" class="admin-back-link">← Kembali ke Dashboard Admin</a>

<div class="admin-page-header">
    <div>
        <div class="text-[0.875rem] text-[var(--text-muted)] mb-1">Panel Administrasi</div>
        <h1 class="text-[2rem]">Manajemen Komik</h1>
        <p class="text-[var(--text-secondary)] mt-1">Pantau visibilitas konten tanpa menghapus karya maupun chapter kreator.</p>
    </div>
</div>

<div class="flex gap-3 mb-6 flex-wrap">
    @foreach(['all' => 'Semua', 'visible' => 'Tampil', 'hidden' => 'Disembunyikan'] as $key => $label)
        <a class="btn btn-sm {{ $visibility === $key ? 'btn-primary' : 'btn-secondary' }}" href="{{ route('admin.comics.index', ['visibility' => $key]) }}">
            {{ $label }} ({{ $counts[$key] }})
        </a>
    @endforeach
</div>

<div class="card admin-table-card">
    <div class="admin-table-title">
        <h2 class="text-[1.15rem]">Daftar Komik</h2>
        <span class="text-[0.85rem] text-[var(--text-muted)]">{{ $comics->total() }} komik</span>
    </div>
    <div class="overflow-x-auto">
        <table class="table">
            <thead><tr><th>Komik</th><th>Kreator</th><th>Chapter</th><th>Visibilitas</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($comics as $comic)
                    <tr>
                        <td class="font-bold text-white">{{ $comic->title }}</td>
                        <td>{{ $comic->user?->name ?? '-' }}</td>
                        <td>{{ $comic->chapters_count }} chapter</td>
                        <td><span class="badge {{ $comic->is_hidden ? 'badge-rejected' : 'badge-approved' }}">{{ $comic->is_hidden ? 'Disembunyikan' : 'Tampil' }}</span></td>
                        <td><a class="btn btn-secondary btn-sm" href="{{ route('admin.comics.show', $comic) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-[var(--text-muted)] !py-12 !px-5">Tidak ada komik pada kategori ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="py-4 px-6 border-t border-t-[var(--border-color)]">{{ $comics->links() }}</div>
</div>
@endsection
