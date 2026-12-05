@extends('layouts.app')

@section('title', 'KOMIQ - Platform Membaca & Publikasi Komik Berbasis Web')

@section('content')
@if($terbaru->isEmpty())
    <div class="card py-16 text-center text-zinc-400">Belum ada komik yang terbit.</div>
@else
<div class="space-y-12">
    <section>
        <h2 class="mb-4 text-lg">Update Terbaru</h2>
        <div class="relative" data-carousel>
            <div class="flex snap-x snap-mandatory gap-2 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" data-baris>
                @foreach($terbaru as $comic)
                    <div class="w-[calc((100%-1rem)/3)] shrink-0 snap-start md:w-[calc((100%-2rem)/5)]">
                        <x-comic-card :comic="$comic" :info="'Ch. ' . $comic->chapters->last()->chapter_number" />
                    </div>
                @endforeach
            </div>
            <button type="button" class="absolute -left-4 top-[38%] grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-white text-[1.25rem] text-[#18181b] shadow-[0_4px_14px_rgba(0,0,0,0.45)]" data-geser="-1" aria-label="Sebelumnya"><x-icon name="chevron-left" /></button>
            <button type="button" class="absolute -right-4 top-[38%] grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-white text-[1.25rem] text-[#18181b] shadow-[0_4px_14px_rgba(0,0,0,0.45)]" data-geser="1" aria-label="Berikutnya"><x-icon name="chevron-right" /></button>
        </div>
    </section>

    <section>
        <h2 class="mb-4 text-lg">Komik berdasarkan Genre</h2>
        <div class="mb-4 flex gap-2 overflow-x-auto pb-1">
            @foreach($genres as $genre)
                <button type="button" class="whitespace-nowrap rounded-full border border-[var(--border-color)] bg-[var(--bg-card)] px-4 py-[0.4rem] text-[0.75rem] font-semibold text-[var(--text-secondary)] hover:text-[var(--text-primary)] [&.aktif]:border-white [&.aktif]:bg-white [&.aktif]:text-[#18181b] {{ $loop->first ? 'aktif' : '' }}" data-tab="genre:{{ $genre->id }}">{{ $genre->name }}</button>
            @endforeach
        </div>
        @foreach($genres as $genre)
            <div data-panel="genre:{{ $genre->id }}" @unless($loop->first) hidden @endunless>
                <div class="grid grid-cols-3 gap-x-2 gap-y-6 md:grid-cols-6">
                    @foreach($perGenre[$genre->id] as $comic)
                        <x-comic-card :comic="$comic" :info="$comic->chapters->count() . ' chapter'" />
                    @endforeach
                </div>
            </div>
        @endforeach
    </section>

    <section>
        <h2 class="mb-4 text-lg">Komik Baru di KOMIQ</h2>
        <div class="grid grid-cols-3 gap-x-2 gap-y-6 md:grid-cols-5">
            @foreach($baru as $comic)
                <x-comic-card :comic="$comic" :info="$comic->status === 'completed' ? 'Tamat' : 'Berjalan'" />
            @endforeach
        </div>
    </section>
</div>
@endif
@endsection

@section('scripts')
<script>
    document.querySelectorAll('[data-tab]').forEach(tombol => tombol.addEventListener('click', () => {
        const grup = tombol.dataset.tab.split(':')[0] + ':';
        document.querySelectorAll(`[data-tab^="${grup}"]`).forEach(t => t.classList.toggle('aktif', t === tombol));
        document.querySelectorAll(`[data-panel^="${grup}"]`).forEach(p => p.hidden = p.dataset.panel !== tombol.dataset.tab);
    }));

    document.querySelectorAll('[data-carousel]').forEach(wadah => {
        const baris = wadah.querySelector('[data-baris]');
        const [kiri, kanan] = wadah.querySelectorAll('[data-geser]');
        const cek = () => {
            kiri.classList.toggle('invisible', baris.scrollLeft <= 0);
            kanan.classList.toggle('invisible', baris.scrollLeft + baris.clientWidth >= baris.scrollWidth - 1);
        };
        [kiri, kanan].forEach(t => t.addEventListener('click', () =>
            baris.scrollBy({ left: t.dataset.geser * baris.clientWidth, behavior: 'smooth' })));
        baris.addEventListener('scroll', cek);
        cek();
    });
</script>
@endsection
