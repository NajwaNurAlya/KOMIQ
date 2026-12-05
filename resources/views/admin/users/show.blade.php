@extends('layouts.app')

@section('title', 'Detail Akun - Admin KOMIQ')

@section('content')
<div class="admin-page-header">
    <div>
        <a href="{{ route('admin.users.index') }}" class="admin-back-link">← Kembali ke Pengelolaan Akun</a>
        <div class="flex items-center gap-4 flex-wrap"><img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-[76px] h-[76px] rounded-full border-2 border-[var(--accent-primary)]"><div><div class="text-[0.8rem] text-[var(--text-muted)] uppercase">Detail Akun</div><h1 class="text-[2rem] mt-[0.15rem]">{{ $user->name }}</h1><p class="text-[var(--text-secondary)] mt-[0.15rem]">{{ $user->email }}</p></div></div>
    </div>
    <div class="flex gap-2 items-center"><span class="badge badge-draft">{{ $user->role }}</span><span class="badge {{ $user->is_active ? 'badge-approved' : 'badge-rejected' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></div>
</div>

<div class="admin-stat-grid">
    <div class="card admin-stat-card"><div class="admin-stat-label">Role Akun</div><div class="admin-stat-value text-[1.4rem]">{{ ucfirst($user->role) }}</div></div>
    <div class="card admin-stat-card border-l-4 {{ $user->is_active ? 'border-l-emerald-500' : 'border-l-red-500' }}"><div class="admin-stat-label {{ $user->is_active ? 'text-[var(--status-approved-text)]' : 'text-[var(--status-rejected-text)]' }}">Status Akun</div><div class="admin-stat-value text-[1.4rem]">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</div></div>
    <div class="card admin-stat-card"><div class="admin-stat-label">{{ $user->isKreator() ? 'Komik Dikelola' : 'Komentar Dibuat' }}</div><div class="admin-stat-value">{{ $user->isKreator() ? $user->comics->count() : $user->comments->count() }}</div></div>
    <div class="card admin-stat-card"><div class="admin-stat-label">Terdaftar Sejak</div><div class="admin-stat-value text-[1.15rem]">{{ $user->created_at?->format('d M Y') }}</div></div>
</div>

@if($user->isKreator())
    <div class="card admin-table-card"><div class="admin-table-title"><h2 class="text-[1.15rem] m-0">Komik Milik Kreator</h2><span class="text-[0.85rem] text-[var(--text-muted)]">{{ $user->comics->count() }} komik</span></div>@forelse($user->comics as $comic)<div class="py-4 px-6 border-b border-b-[var(--border-color)] flex justify-between gap-4"><div><div class="font-semibold text-[var(--text-primary)]">{{ $comic->title }}</div><div class="text-[0.8rem] text-[var(--text-muted)] mt-[0.2rem]">{{ $comic->chapters->count() }} chapter · {{ ucfirst($comic->status) }}</div></div><a class="btn btn-secondary btn-sm" href="{{ route('admin.comics.show',$comic) }}">Detail Moderasi</a></div>@empty<div class="py-12 px-6 text-center text-[var(--text-muted)]">Kreator ini belum memiliki komik.</div>@endforelse</div>
@else
    <div class="card"><h2 class="text-[1.15rem] mx-0 mt-0 mb-2">Ringkasan Aktivitas</h2><p class="text-[var(--text-secondary)] m-0">@if($user->isAdmin()) Akun ini berperan sebagai Administrator dan memiliki akses pengelolaan platform. @elseif($user->comments->isEmpty()) Pembaca ini belum memberikan komentar. @else Pembaca ini telah memberikan {{ $user->comments->count() }} komentar. @endif</p></div>
@endif

<div class="card admin-table-card"><div class="admin-table-title"><h2 class="text-[1.15rem] m-0">Komentar Terbaru</h2><span class="text-[0.85rem] text-[var(--text-muted)]">{{ $user->comments->count() }} komentar</span></div>@forelse($user->comments->take(10) as $comment)<div class="py-4 px-6 border-b border-b-[var(--border-color)]"><div class="text-[var(--text-primary)]">{{ $comment->content }}</div><div class="text-[0.8rem] text-[var(--text-muted)] mt-1">{{ $comment->chapter?->comic?->title ?? 'Komik tidak tersedia' }} · {{ $comment->created_at?->format('d M Y, H:i') }}</div></div>@empty<div class="py-12 px-6 text-center text-[var(--text-muted)]">Belum ada komentar dari akun ini.</div>@endforelse</div>
@endsection
