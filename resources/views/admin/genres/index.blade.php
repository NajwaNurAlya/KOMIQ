@extends('layouts.app')

@section('title', 'Manajemen Genre - Admin KOMIQ')

@section('content')
<a href="{{ route('admin.dashboard') }}" class="admin-back-link">← Kembali ke Dashboard Admin</a>

<div class="admin-page-header">
    <div>
        <div class="text-[0.875rem] text-[var(--text-muted)] mb-1">Panel Administrasi</div>
        <h1 class="text-[2rem]">Manajemen Genre</h1>
        <p class="text-[var(--text-secondary)] mt-1">Kelola kategori komik tanpa menghilangkan relasi genre yang sudah dipakai.</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary" onclick="document.getElementById('create-genre').showModal()"><x-icon name="plus" /> Tambah Genre</button>
    </div>
</div>

<section class="card admin-table-card">
    <div class="admin-table-title">
        <div><h2 class="text-[1.15rem] m-0">Daftar Genre</h2><p class="text-[0.8rem] text-[var(--text-muted)] mx-0 mb-0 mt-1">Ubah nama langsung di tabel atau hapus melalui tindakan terpisah.</p></div>
        <span class="text-[0.85rem] text-[var(--text-muted)]">{{ $genres->total() }} genre</span>
    </div>
    <div class="overflow-x-auto">
        <table class="table">
            <colgroup><col><col><col><col class="w-[180px]"></colgroup>
            <thead><tr><th>Nama Genre</th><th>Slug</th><th>Digunakan</th><th class="w-[180px]">Aksi</th></tr></thead>
            <tbody>
                @forelse($genres as $genre)
                    <tr>
                        <td><form id="genre-{{ $genre->id }}" method="POST" action="{{ route('admin.genres.update', $genre) }}" onsubmit="return confirm('Simpan perubahan nama genre ini?');">@csrf @method('PUT')<input class="form-control min-w-[180px]" name="name" value="{{ $genre->name }}" maxlength="50" required></form></td>
                        <td class="text-[var(--text-muted)]">{{ $genre->slug }}</td>
                        <td class="text-[var(--text-secondary)]">{{ $genre->comics_count }} komik</td>
                        <td class="w-[180px]"><div class="flex gap-2 items-center max-[640px]:flex-wrap"><button class="btn btn-secondary btn-sm" form="genre-{{ $genre->id }}">Simpan</button><button type="button" class="btn btn-danger btn-sm" onclick="document.getElementById('delete-genre-{{ $genre->id }}').showModal()">Hapus</button></div></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="!p-12 text-center text-[var(--text-muted)]">Belum ada genre.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="py-4 px-6 border-t border-t-[var(--border-color)]">{{ $genres->links() }}</div>
</section>

<dialog id="create-genre" class="w-[min(92vw,480px)] border border-[var(--border-color)] rounded-2xl p-0 bg-[var(--bg-card)] text-[var(--text-primary)] shadow-[0_24px_70px_rgba(0,0,0,.6)] backdrop:bg-black/70" @if($errors->has('name')) open @endif>
    <div class="py-5 px-6 border-b border-b-[var(--border-color)]"><h2 class="text-[1.2rem] m-0">Tambah Genre</h2></div>
    <form method="POST" action="{{ route('admin.genres.store') }}" class="p-6" onsubmit="return confirm('Tambahkan genre baru ini?');">
        @csrf
        <p class="text-[0.9rem] text-[var(--text-secondary)] mb-5">Genre baru akan tersedia saat Kreator membuat atau mengubah komik.</p>
        <div class="form-group"><label class="form-label" for="name">Nama Genre</label><input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" maxlength="50" required autofocus placeholder="Contoh: Action">@error('name')<div class="form-error">{{ $message }}</div>@enderror</div>
        <div class="flex justify-end gap-3"><button type="button" class="btn btn-secondary" onclick="document.getElementById('create-genre').close()">Batal</button><button class="btn btn-primary">Tambah Genre</button></div>
    </form>
</dialog>

@foreach($genres as $genre)
    <dialog id="delete-genre-{{ $genre->id }}" class="w-[min(92vw,480px)] border border-[var(--border-color)] rounded-2xl p-0 bg-[var(--bg-card)] text-[var(--text-primary)] shadow-[0_24px_70px_rgba(0,0,0,.6)] backdrop:bg-black/70">
        <div class="py-5 px-6 border-b border-b-[var(--border-color)]"><h2 class="text-[1.2rem] m-0">Hapus Genre “{{ $genre->name }}”?</h2></div>
        <form method="POST" action="{{ route('admin.genres.destroy', $genre) }}" class="p-6" onsubmit="return confirm('Yakin ingin menghapus genre ini? Tindakan ini tidak dapat dibatalkan.');">
            @csrf @method('DELETE')
            @if($genre->comics_count)
                <p class="text-[var(--text-secondary)] text-[0.9rem] mb-4">Genre ini dipakai oleh <strong class="text-white">{{ $genre->comics_count }} komik</strong>. Pilih genre pengganti agar seluruh komik tetap memiliki kategori.</p>
                <div class="form-group"><label class="form-label">Genre Pengganti</label><select name="replacement_genre_id" class="form-control" required><option value="">Pilih genre pengganti</option>@foreach($allGenres->where('id','!=',$genre->id) as $replacement)<option value="{{ $replacement->id }}">{{ $replacement->name }}</option>@endforeach</select></div>
            @else
                <p class="text-[var(--text-secondary)] text-[0.9rem] mb-4">Genre ini belum dipakai komik dan dapat dihapus dengan aman.</p>
            @endif
            <div class="flex justify-end gap-3"><button type="button" class="btn btn-secondary" onclick="document.getElementById('delete-genre-{{ $genre->id }}').close()">Batal</button><button class="btn btn-danger">Hapus Genre</button></div>
        </form>
    </dialog>
@endforeach
@endsection
