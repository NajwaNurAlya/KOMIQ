@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan - KOMIQ')

@section('content')
<div class="mx-auto flex max-w-xl flex-col items-center py-16 text-center">
    <p class="font-brand text-8xl font-black leading-none tracking-wider text-white sm:text-9xl">404<span class="text-red-500">.</span></p>
    <h1 class="mt-6 text-2xl text-white">Halaman tidak ditemukan</h1>
    <p class="mt-2 text-sm text-zinc-400">
        Komik atau chapter yang kamu cari mungkin belum terbit, sudah dihapus, atau alamatnya salah ketik.
    </p>

    <div class="mt-8 flex flex-wrap justify-center gap-3">
        <a href="{{ route('home') }}" class="btn btn-primary"><x-icon name="house" /> Kembali ke Beranda</a>
        <a href="{{ route('comics.index') }}" class="btn btn-secondary"><x-icon name="search" /> Jelajah Komik</a>
    </div>
</div>
@endsection
