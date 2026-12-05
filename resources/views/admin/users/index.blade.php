@extends('layouts.app')

@section('title', 'Pengawasan Akun - Admin')

@section('content')
<a href="{{ route('admin.dashboard') }}" class="admin-back-link">← Kembali ke Dashboard Admin</a>

<div class="admin-page-header">
    <div><div class="text-[0.875rem] text-[var(--text-muted)] mb-1">Panel Administrasi</div><h1 class="text-[2rem]">Pengelolaan Akun</h1><p class="text-[var(--text-secondary)] mt-1">Kelola role dan status akun pengguna secara aman.</p></div>
</div>

<div class="flex gap-3 mb-6 flex-wrap">
    @foreach(['all'=>'Semua', 'user'=>'Pembaca', 'kreator'=>'Kreator', 'admin'=>'Admin'] as $key => $label)
        <a class="btn btn-sm {{ $role === $key ? 'btn-primary' : 'btn-secondary' }}" href="{{ route('admin.users.index', ['role'=>$key]) }}">{{ $label }} ({{ $counts[$key] }})</a>
    @endforeach
</div>

<div class="card admin-table-card">
    <div class="admin-table-title"><h2 class="text-[1.15rem]">Daftar Akun</h2><span class="text-[0.85rem] text-[var(--text-muted)]">{{ $users->total() }} akun</span></div>
    <div class="overflow-x-auto"><table class="table"><thead><tr><th>Akun</th><th>Role</th><th>Status</th><th>Aktivitas</th><th>Aksi</th></tr></thead><tbody>
        @forelse($users as $user)
            <tr>
                <td><div class="font-bold text-white">{{ $user->name }}</div><div class="text-[0.8rem] text-[var(--text-muted)]">{{ $user->email }}</div></td>
                <td><form id="account-{{ $user->id }}" method="POST" action="{{ route('admin.users.update', $user) }}" onsubmit="return confirm('Simpan perubahan role atau status untuk akun ini?');">@csrf @method('PATCH')<select name="role" class="form-control min-w-[130px] !py-2 !px-[0.7rem] text-[0.8rem]">@foreach(['user'=>'Pembaca','kreator'=>'Kreator','admin'=>'Admin'] as $value=>$label)<option value="{{ $value }}" @selected($user->role === $value)>{{ $label }}</option>@endforeach</select></form></td>
                <td><select name="is_active" class="form-control min-w-[130px] !py-2 !px-[0.7rem] text-[0.8rem]" form="account-{{ $user->id }}"><option value="1" @selected($user->is_active)>Aktif</option><option value="0" @selected(! $user->is_active)>Nonaktif</option></select></td>
                <td class="text-[0.85rem] text-[var(--text-secondary)] whitespace-nowrap">@if($user->isKreator()) {{ $user->comics_count }} komik · {{ $user->comments_count }} komentar @elseif($user->isAdmin()) Akun Administrator @else {{ $user->comments_count ? $user->comments_count.' komentar' : 'Belum ada aktivitas' }} @endif</td>
                <td class="whitespace-nowrap"><div class="inline-flex gap-2"><button class="btn btn-secondary btn-sm" form="account-{{ $user->id }}">Simpan</button><a class="btn btn-secondary btn-sm" href="{{ route('admin.users.show', $user) }}">Detail</a></div></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-[var(--text-muted)] !py-12 !px-5">Tidak ada akun pada kategori ini.</td></tr>
        @endforelse
    </tbody></table></div>
    <div class="py-4 px-6 border-t border-t-[var(--border-color)]">{{ $users->links() }}</div>
</div>
@endsection
