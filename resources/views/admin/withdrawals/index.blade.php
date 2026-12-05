@extends('layouts.app')

@section('title', 'Penarikan Dana - Admin')

@php($statusLabel = ['pending' => ['Menunggu Transfer', 'badge-pending'], 'approved' => ['Ditransfer', 'badge-approved'], 'rejected' => ['Ditolak', 'badge-rejected']])

@section('content')
<a href="{{ route('admin.dashboard') }}" class="admin-back-link">← Kembali ke Dashboard Admin</a>
<div class="admin-page-header"><div><div class="text-[0.875rem] text-[var(--text-muted)] mb-1">Panel Administrasi</div><h1 class="text-[2rem]">Penarikan Dana Kreator</h1><p class="text-[var(--text-secondary)] mt-1">Transfer dana ke rekening kreator, lalu tandai sudah ditransfer. Pengajuan yang ditolak mengembalikan koin ke saldo pendapatan kreator.</p></div></div>

<div class="flex gap-3 mb-6 flex-wrap">@foreach(['pending'=>'Menunggu Transfer', 'approved'=>'Ditransfer', 'rejected'=>'Ditolak', 'all'=>'Semua'] as $key=>$label)<a class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-secondary' }}" href="{{ route('admin.withdrawals.index', ['status'=>$key]) }}">{{ $label }} ({{ $counts[$key] ?? 0 }})</a>@endforeach</div>

<div class="card admin-table-card"><div class="admin-table-title"><h2 class="text-[1.15rem] m-0">Daftar Pengajuan Penarikan</h2><span class="text-[0.85rem] text-[var(--text-muted)]">{{ $withdrawals->total() }} pengajuan</span></div>
    <div class="overflow-x-auto"><table class="table"><thead><tr><th>Kreator</th><th>Jumlah</th><th>Rekening Tujuan</th><th>Diajukan</th><th class="min-w-[150px]">Status</th><th>Aksi</th></tr></thead><tbody>
        @forelse($withdrawals as $tarik)
            @php($nominal = 'Rp' . number_format($tarik->rupiah, 0, ',', '.'))
            <tr>
                <td><div class="font-semibold text-white">{{ $tarik->user?->name ?? '-' }}</div><div class="text-[0.8rem] text-[var(--text-muted)]">{{ $tarik->user?->email }}</div></td>
                <td><div class="font-semibold text-white">{{ $nominal }}</div><div class="text-[0.8rem] text-[var(--text-muted)]">{{ $tarik->amount }} koin</div></td>
                <td><div class="text-white">{{ $tarik->bank_name }} · {{ $tarik->account_number }}</div><div class="text-[0.8rem] text-[var(--text-muted)]">a.n. {{ $tarik->account_name }}</div></td>
                <td class="whitespace-nowrap text-[var(--text-secondary)]">{{ $tarik->created_at->format('d M Y H:i') }}</td>
                <td><span class="badge {{ $statusLabel[$tarik->status][1] }}">{{ $statusLabel[$tarik->status][0] }}</span>@if($tarik->processed_at)<div class="text-[0.75rem] text-[var(--text-muted)] mt-[0.35rem]">{{ $tarik->processed_at->format('d M Y H:i') }}</div>@endif</td>
                <td class="whitespace-nowrap">@if($tarik->status === 'pending')<div class="inline-flex gap-2"><form method="POST" action="{{ route('admin.withdrawals.approve', $tarik) }}" onsubmit="return confirm(@js("Sudah transfer {$nominal} ke {$tarik->bank_name} {$tarik->account_number} a.n. {$tarik->account_name}?"));">@csrf @method('PATCH')<button class="btn btn-success btn-sm">Sudah Ditransfer</button></form><form method="POST" action="{{ route('admin.withdrawals.reject', $tarik) }}" onsubmit="return confirm('Tolak pengajuan ini? Koin dikembalikan ke kreator.');">@csrf @method('PATCH')<button class="btn btn-danger btn-sm">Tolak</button></form></div>@else<span class="text-[var(--text-muted)]">-</span>@endif</td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-[var(--text-muted)] !py-12 !px-5">Tidak ada pengajuan penarikan pada kategori ini.</td></tr>
        @endforelse
    </tbody></table></div>
    <div class="py-4 px-6 border-t border-t-[var(--border-color)]">{{ $withdrawals->links() }}</div>
</div>
@endsection
