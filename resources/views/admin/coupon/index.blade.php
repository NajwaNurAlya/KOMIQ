@extends('layouts.app')

@section('title', 'Manajemen Coupon - Admin KOMIQ')

@section('content')
<a href="{{ route('admin.dashboard') }}" class="admin-back-link">← Kembali ke Dashboard Admin</a>

<div class="admin-page-header">
    <div>
        <div class="text-[0.875rem] text-[var(--text-muted)] mb-1">Panel Administrasi</div>
        <h1 class="text-[2rem]">Manajemen Coupon</h1>
        <p class="text-[var(--text-secondary)] mt-1">Kelola coupon yang tersedia untuk pengguna.</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary" onclick="document.getElementById('create-coupon').showModal()"><x-icon name="plus" /> Tambah coupon</button>
    </div>
</div>

<section class="card admin-table-card">
    <div class="admin-table-title">
        <div><h2 class="text-[1.15rem] m-0">Daftar coupon</h2><p class="text-[0.8rem] text-[var(--text-muted)] mx-0 mb-0 mt-1">Ubah nama langsung di tabel atau hapus melalui tindakan terpisah.</p></div>
    </div>
    <div class="overflow-x-auto">
        <table class="table">
            <colgroup><col><col><col><col><col><col class="w-[180px]"></colgroup>
            <thead><tr><th>Coupon</th><th>Deskripsi</th><th>Masa Aktif</th><th>Diskon</th><th>Terpakai / Batas</th><th class="w-[180px]">Aksi</th></tr></thead>
            <tbody>
                @forelse($coupons as $coupon)
                    <tr>
                        <td><form id="coupon-{{ $coupon->id }}" method="POST" action="{{ route('admin.coupon.update', $coupon) }}" onsubmit="return confirm('Simpan perubahan nama coupon ini?');">@csrf @method('PUT')<input class="form-control min-w-[180px]" name="code" value="{{ $coupon->code }}" maxlength="50" required></form></td>
                        <td class="text-[var(--text-muted)]">{{ $coupon->description }}</td>
                        <td class="text-[var(--text-secondary)]">{{ $coupon->expires_at && $coupon->isValid() ? $coupon->expires_at->format('d M Y') : 'Tidak Berlaku' }}</td>
                        <td class="text-[var(--text-secondary)]">{{ $coupon->discount }}</td>
                        <td class="whitespace-nowrap text-[var(--text-secondary)]"><div class="flex items-center gap-2">{{ $coupon->pemakaian_count }} / <input type="number" name="max_uses" form="coupon-{{ $coupon->id }}" value="{{ $coupon->max_uses }}" min="1" placeholder="∞" class="form-control w-[90px]"></div></td>
                        <td class="w-[180px]"><div class="flex gap-2 items-center max-[640px]:flex-wrap"><button class="btn btn-secondary btn-sm" form="coupon-{{ $coupon->id }}">Simpan</button><button type="button" class="btn btn-danger btn-sm" onclick="document.getElementById('delete-coupon-{{ $coupon->id }}').showModal()">Hapus</button></div></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="!p-12 text-center text-[var(--text-muted)]">Belum ada coupon.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
   </section>

<dialog id="create-coupon" class="w-[min(92vw,480px)] border border-[var(--border-color)] rounded-2xl p-0 bg-[var(--bg-card)] text-[var(--text-primary)] shadow-[0_24px_70px_rgba(0,0,0,.6)] backdrop:bg-black/70" @if($errors->has('name')) open @endif>
    <div class="py-5 px-6 border-b border-b-[var(--border-color)]"><h2 class="text-[1.2rem] m-0">Tambah coupon</h2></div>
    <form method="POST" action="{{ route('admin.coupon.store') }}" class="p-6" onsubmit="return confirm('Tambahkan coupon baru ini?');">
        @csrf
        <div class="form-group"><label class="form-label">Kode coupon</label><input type="text" name="code" class="form-control" value="{{ old('code') }}" maxlength="50" required></div>
        <div class="form-group"><label class="form-label">Deskripsi</label><input type="text" name="description" class="form-control" value="{{ old('description') }}" maxlength="255"></div>
        <div class="form-group"><label class="form-label">Diskon</label><input type="text" name="discount" class="form-control" value="{{ old('discount') }}" maxlength="100"></div>
        <div class="form-group"><label class="form-label">Batas Pemakaian</label><input type="number" name="max_uses" class="form-control" value="{{ old('max_uses') }}" min="1" placeholder="Kosongkan jika tanpa batas"></div>
        <div class="form-group"><label class="form-label">Masa Berlaku</label><input type="date" name="expires_at" class="form-control" value="{{ old('expires_at') }}"></div>
        <div class="flex justify-end gap-3"><button type="button" class="btn btn-secondary" onclick="document.getElementById('create-coupon').close()">Batal</button><button class="btn btn-primary">Tambah coupon</button></div>
    </form>
</dialog>

@foreach($coupons as $coupon)
    <dialog id="delete-coupon-{{ $coupon->id }}" class="w-[min(92vw,480px)] border border-[var(--border-color)] rounded-2xl p-0 bg-[var(--bg-card)] text-[var(--text-primary)] shadow-[0_24px_70px_rgba(0,0,0,.6)] backdrop:bg-black/70">
        <div class="py-5 px-6 border-b border-b-[var(--border-color)]"><h2 class="text-[1.2rem] m-0">Hapus coupon “{{ $coupon->code }}”?</h2></div>
        <form method="POST" action="{{ route('admin.coupon.destroy', $coupon) }}" class="p-6" onsubmit="return confirm('Yakin ingin menghapus coupon ini? Tindakan ini tidak dapat dibatalkan.');">
            @csrf @method('DELETE')
            @if($coupon->comics_count)
                <p class="text-[var(--text-secondary)] text-[0.9rem] mb-4">coupon ini dipakai oleh <strong class="text-white">{{ $coupon->comics_count }} komik</strong>. Pilih coupon pengganti agar seluruh komik tetap memiliki kategori.</p>
                <div class="form-group"><label class="form-label">Coupon Pengganti</label><select name="replacement_coupon_id" class="form-control" required><option value="">Pilih coupon pengganti</option>@foreach($allcoupon->where('id','!=',$coupon->id) as $replacement)<option value="{{ $replacement->id }}">{{ $replacement->code }}</option>@endforeach</select></div>
            @else
                <p class="text-[var(--text-secondary)] text-[0.9rem] mb-4">coupon ini belum dipakai komik dan dapat dihapus dengan aman.</p>
            @endif
            <div class="flex justify-end gap-3"><button type="button" class="btn btn-secondary" onclick="document.getElementById('delete-coupon-{{ $coupon->id }}').close()">Batal</button><button class="btn btn-danger">Hapus coupon</button></div>
        </form>
    </dialog>
@endforeach
@endsection
