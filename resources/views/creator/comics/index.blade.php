@extends('layouts.app')

@section('title', 'Komik Saya - Kreator Hub')

@section('content')
<div class="flex justify-between items-start mb-8 flex-wrap gap-4">
    <div>
        <div class="text-[0.875rem] text-[var(--text-muted)] mb-1">Kreator Hub</div>
        <h1 class="text-[2rem]">Komik Saya</h1>
        <p class="text-[var(--text-secondary)] mt-1">
            Kelola seluruh karya komik serial Anda, pantau jumlah chapter, dan perbarui identitas komik.
        </p>
    </div>
    <div class="flex gap-3 items-center flex-wrap">
        <a href="{{ route('creator.earnings.index') }}" class="btn btn-secondary">
            <x-icon name="wallet" /> Pendapatan · {{ number_format(auth()->user()->earning_balance, 0, ',', '.') }} Koin
        </a>
        <a href="{{ route('creator.comics.create') }}" class="btn btn-primary">
            <x-icon name="plus" /> Buat Komik Baru
        </a>
    </div>
</div>

{{-- Filter & Pencarian --}}
<div class="card py-4 px-5 mb-6">
    <form action="{{ route('creator.comics.index') }}" method="GET" class="flex gap-4 items-center flex-wrap">
        <div class="flex-1 min-w-[200px] relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul komik atau sinopsis..." class="form-control pl-9">
            <span class="absolute left-[0.85rem] top-1/2 -translate-y-1/2 text-[var(--text-muted)]">
                <x-icon name="search" />
            </span>
        </div>
        <div class="min-w-[150px]">
            <select name="status" class="form-control" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="ongoing" {{ request('status') === 'ongoing' ? 'selected' : '' }}>Berjalan (Ongoing)</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Tamat (Completed)</option>
            </select>
        </div>
        <button type="submit" class="btn btn-secondary self-stretch">
            Filter
        </button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('creator.comics.index') }}" class="btn btn-secondary self-stretch" title="Reset Filter">
                Reset
            </a>
        @endif
    </form>
</div>

@if($comics->isEmpty())
    <div class="card text-center py-16 px-6">
        <div class="text-[3rem] text-[var(--text-muted)] mb-4">
            <x-icon name="book-open" size="3rem" />
        </div>
        <h3 class="text-[1.25rem] mb-2 text-white">
            @if(request()->hasAny(['search', 'status']))
                Tidak ada komik yang cocok dengan kriteria pencarian
            @else
                Belum Ada Komik yang Dibuat
            @endif
        </h3>
        <p class="text-[var(--text-muted)] max-w-[450px] mt-0 mx-auto mb-6 text-[0.9rem]">
            @if(request()->hasAny(['search', 'status']))
                Coba gunakan kata kunci pencarian lain atau hilangkan filter status komik.
            @else
                Mulailah mempublikasikan karya komik pertama Anda untuk menjangkau para pembaca di KOMIQ!
            @endif
        </p>
        <div>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('creator.comics.index') }}" class="btn btn-secondary">
                    Reset Filter
                </a>
            @else
                <a href="{{ route('creator.comics.create') }}" class="btn btn-primary">
                    <x-icon name="plus" /> Buat Komik Sekarang
                </a>
            @endif
        </div>
    </div>
@else
    {{-- Grid Kartu Komik --}}
    <div class="grid grid-cols-[repeat(auto-fill,minmax(280px,1fr))] gap-6 mb-8">
        @foreach($comics as $comic)
            <div class="card mb-0 p-0 flex flex-col overflow-hidden rounded-[14px] transition-[transform,border-color] duration-200 relative hover:border-zinc-600">

                {{-- Bagian Cover Sampul --}}
                <div class="relative w-full aspect-[16/10] bg-[var(--bg-secondary)] overflow-hidden">
                    @if($comic->cover_image)
                        <img src="{{ asset('storage/' . $comic->cover_image) }}" alt="{{ $comic->title }}"
                             class="w-full h-full object-cover block" loading="lazy">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-[var(--text-muted)] bg-[linear-gradient(135deg,#181920_0%,#27272a_100%)]">
                            <x-icon name="image" size="2.5rem" />
                            <span class="text-[0.75rem] mt-2 font-medium">Tanpa Sampul</span>
                        </div>
                    @endif

                    {{-- Badge Status di pojok kanan atas sampul --}}
                    <div class="absolute top-3 right-3">
                        @if($comic->status === 'completed')
                            <span class="badge badge-approved shadow-[0_2px_6px_rgba(0,0,0,0.4)]">
                                <x-icon name="circle-check" /> Tamat
                            </span>
                        @else
                            <span class="badge badge-pending shadow-[0_2px_6px_rgba(0,0,0,0.4)]">
                                <x-icon name="hourglass" /> Berjalan
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Konten Informasi Komik --}}
                <div class="p-5 flex-1 flex flex-col">
                    {{-- Daftar Genre --}}
                    <div class="flex flex-wrap gap-[0.35rem] mb-[0.65rem]">
                        @forelse($comic->genres as $genre)
                            <span class="text-[0.7rem] py-[0.15rem] px-2 bg-[rgba(220,38,38,0.12)] text-[var(--accent-text)] border border-[rgba(220,38,38,0.3)] rounded font-semibold">
                                {{ $genre->name }}
                            </span>
                        @empty
                            <span class="text-[0.7rem] text-[var(--text-muted)]">Tanpa Genre</span>
                        @endforelse
                    </div>

                    {{-- Judul Komik --}}
                    <h3 class="text-[1.15rem] font-bold text-white mb-[0.4rem] leading-[1.35] line-clamp-2" title="{{ $comic->title }}">
                        {{ $comic->title }}
                    </h3>

                    {{-- Sinopsis Komik --}}
                    <p class="text-[0.825rem] text-[var(--text-secondary)] mb-4 leading-[1.5] line-clamp-2 flex-1">
                        {{ $comic->synopsis ?: 'Belum ada sinopsis untuk serial ini.' }}
                    </p>

                    {{-- Statistik Chapter --}}
                    <div class="flex justify-between items-center pt-3 border-t border-t-[var(--border-color)] text-[0.8rem] text-[var(--text-muted)] mb-4">
                        <span class="inline-flex items-center gap-[0.4rem] text-[var(--text-primary)] font-semibold">
                            <x-icon name="book-open" /> {{ $comic->chapters_count ?? 0 }} Chapter
                        </span>
                        <span>
                            Diperbarui: {{ $comic->updated_at?->diffForHumans() }}
                        </span>
                    </div>

                    {{-- Tombol Aksi: Kelola Chapter, Edit, Hapus --}}
                    <div class="flex gap-2 items-center mt-auto">
                        <a href="{{ route('creator.comics.chapters.index', $comic->id) }}" class="btn btn-primary btn-sm flex-1" title="Buka manajemen chapter komik ini">
                            <x-icon name="list" /> Kelola Chapter
                        </a>
                        <a href="{{ route('creator.comics.edit', $comic->id) }}" class="btn btn-secondary btn-sm" title="Edit identitas & sampul komik">
                            <x-icon name="pencil" /> Edit
                        </a>
                        <form action="{{ route('creator.comics.destroy', $comic->id) }}" method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus komik \'{{ addslashes($comic->title) }}\'? Seluruh data chapter di dalamnya akan terhapus secara permanen.');"
                              class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus komik">
                                <x-icon name="trash-2" />
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Navigasi Paginasi --}}
    @if($comics->hasPages())
        <div class="mt-6 flex justify-center">
            {{ $comics->links() }}
        </div>
    @endif
@endif
@endsection
