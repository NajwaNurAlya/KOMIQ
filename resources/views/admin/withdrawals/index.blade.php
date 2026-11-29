@extends('layouts.app')

@section('title', 'Penarikan Dana - Admin')

@php($statusLabel = ['pending' => ['Menunggu Transfer', 'badge-pending'], 'approved' => ['Ditransfer', 'badge-approved'], 'rejected' => ['Ditolak', 'badge-rejected']])

@section('content')
<a href="{{ route('admin.dashboard') }}" class="admin-back-link">← Kembali ke Dashboard Admin</a>
<div class="admin-page-header"><div><div style="font-size:.875rem;color:var(--text-muted);margin-bottom:.25rem;">Panel Administrasi</div><h1 style="font-size:2rem;">Penarikan Dana Kreator</h1><p style="color:var(--text-secondary);margin-top:.25rem;">Transfer dana ke rekening kreator, lalu tandai sudah ditransfer. Pengajuan yang ditolak mengembalikan koin ke saldo pendapatan kreator.</p></div></div>

<div style="display:flex;gap:.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">@foreach(['pending'=>'Menunggu Transfer', 'approved'=>'Ditransfer', 'rejected'=>'Ditolak', 'all'=>'Semua'] as $key=>$label)<a class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-secondary' }}" href="{{ route('admin.withdrawals.index', ['status'=>$key]) }}">{{ $label }} ({{ $counts[$key] ?? 0 }})</a>@endforeach</div>

<div class="card admin-table-card"><div class="admin-table-title"><h2 style="font-size:1.15rem;margin:0;">Daftar Pengajuan Penarikan</h2><span style="font-size:.85rem;color:var(--text-muted);">{{ $withdrawals->total() }} pengajuan</span></div>
    <div style="overflow-x:auto;"><table class="table"><thead><tr><th>Kreator</th><th>Jumlah</th><th>Rekening Tujuan</th><th>Diajukan</th><th style="min-width:150px;">Status</th><th>Aksi</th></tr></thead><tbody>
        @forelse($withdrawals as $tarik)
            @php($nominal = 'Rp' . number_format($tarik->rupiah, 0, ',', '.'))
            <tr>
                <td><div style="font-weight:600;color:#fff;">{{ $tarik->user?->name ?? '-' }}</div><div style="font-size:.8rem;color:var(--text-muted);">{{ $tarik->user?->email }}</div></td>
                <td><div style="font-weight:600;color:#fff;">{{ $nominal }}</div><div style="font-size:.8rem;color:var(--text-muted);">{{ $tarik->amount }} koin</div></td>
                <td><div style="color:#fff;">{{ $tarik->bank_name }} · {{ $tarik->account_number }}</div><div style="font-size:.8rem;color:var(--text-muted);">a.n. {{ $tarik->account_name }}</div></td>
                <td style="white-space:nowrap;color:var(--text-secondary);">{{ $tarik->created_at->format('d M Y H:i') }}</td>
                <td><span class="badge {{ $statusLabel[$tarik->status][1] }}">{{ $statusLabel[$tarik->status][0] }}</span>@if($tarik->processed_at)<div style="font-size:.75rem;color:var(--text-muted);margin-top:.35rem;">{{ $tarik->processed_at->format('d M Y H:i') }}</div>@endif</td>
                <td style="white-space:nowrap;">@if($tarik->status === 'pending')<div style="display:inline-flex;gap:.5rem;"><form method="POST" action="{{ route('admin.withdrawals.approve', $tarik) }}" onsubmit="return confirm(@js("Sudah transfer {$nominal} ke {$tarik->bank_name} {$tarik->account_number} a.n. {$tarik->account_name}?"));">@csrf @method('PATCH')<button class="btn btn-success btn-sm">Sudah Ditransfer</button></form><form method="POST" action="{{ route('admin.withdrawals.reject', $tarik) }}" onsubmit="return confirm('Tolak pengajuan ini? Koin dikembalikan ke kreator.');">@csrf @method('PATCH')<button class="btn btn-danger btn-sm">Tolak</button></form></div>@else<span style="color:var(--text-muted);">-</span>@endif</td>
            </tr>
        @empty
            <tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:3rem 1.25rem;">Tidak ada pengajuan penarikan pada kategori ini.</td></tr>
        @endforelse
    </tbody></table></div>
    <div style="padding:1rem 1.5rem;border-top:1px solid var(--border-color);">{{ $withdrawals->links() }}</div>
</div>
@endsection
