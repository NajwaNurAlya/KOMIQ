@extends('layouts.app')

@section('title', 'Pendapatan - Kreator Hub')

@php
    $rupiah = fn ($angka) => 'Rp' . number_format($angka, 0, ',', '.');
    $statusLabel = [
        'pending' => ['Diproses', 'badge-pending'],
        'approved' => ['Ditransfer', 'badge-approved'],
        'rejected' => ['Ditolak', 'badge-rejected'],
    ];
    $terakhir = $penarikan->first();
@endphp

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('creator.comics.index') }}" style="color: var(--text-muted); font-size: 0.875rem;">← Kembali ke Komik Saya</a>
    <h1 style="font-size: 2rem; margin-top: 0.5rem;">Pendapatan</h1>
    <p style="color: var(--text-secondary); margin-top: 0.25rem;">
        Setiap chapter premium yang dibeli pembaca menambah saldo pendapatan Anda. Tarik saldo ke rekening bank atau e-wallet kapan saja.
    </p>
</div>

<div class="grid gap-4 sm:grid-cols-3" style="margin-bottom: 1.5rem;">
    <div class="card" style="padding: 1.25rem 1.5rem;">
        <div style="font-size: 0.8rem; color: var(--text-muted);">Saldo Pendapatan</div>
        <div style="font-size: 1.75rem; font-weight: 700; color: #fff;"><x-icon name="coins" /> {{ number_format($saldo, 0, ',', '.') }} Koin</div>
    </div>
    <div class="card" style="padding: 1.25rem 1.5rem;">
        <div style="font-size: 0.8rem; color: var(--text-muted);">Setara Uang</div>
        <div style="font-size: 1.75rem; font-weight: 700; color: #fff;">{{ $rupiah($saldo * \App\Models\Withdrawal::RUPIAH_PER_KOIN) }}</div>
    </div>
    <div class="card" style="padding: 1.25rem 1.5rem;">
        <div style="font-size: 0.8rem; color: var(--text-muted);">Sedang Diproses Admin</div>
        <div style="font-size: 1.75rem; font-weight: 700; color: #fff;">{{ number_format($penarikan->where('status', 'pending')->sum('amount'), 0, ',', '.') }} Koin</div>
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-2" style="margin-bottom: 1.5rem;">
    <div class="card">
        <h2 style="font-size: 1.15rem; margin-bottom: 0.25rem;">Tarik Pendapatan</h2>
        <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.25rem;">
            1 koin = {{ $rupiah(\App\Models\Withdrawal::RUPIAH_PER_KOIN) }} · minimal {{ \App\Models\Withdrawal::MINIMAL_KOIN }} koin. Dana ditransfer admin setelah pengajuan diverifikasi.
        </p>

        <form action="{{ route('creator.earnings.withdraw') }}" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
            @csrf
            <div class="form-group" style="margin-bottom: 0;">
                <label for="amount" class="form-label">Jumlah Koin *</label>
                <input type="number" id="amount" name="amount" class="form-control @error('amount') is-invalid @enderror"
                       min="{{ \App\Models\Withdrawal::MINIMAL_KOIN }}" max="{{ max($saldo, \App\Models\Withdrawal::MINIMAL_KOIN) }}" value="{{ old('amount', $saldo) }}" required>
                @error('amount') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="bank_name" class="form-label">Bank / E-Wallet *</label>
                    <input type="text" id="bank_name" name="bank_name" class="form-control @error('bank_name') is-invalid @enderror"
                           placeholder="BCA, BRI, Mandiri, DANA..." value="{{ old('bank_name', $terakhir?->bank_name) }}" required>
                    @error('bank_name') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="account_number" class="form-label">Nomor Rekening *</label>
                    <input type="text" id="account_number" name="account_number" inputmode="numeric" class="form-control @error('account_number') is-invalid @enderror"
                           value="{{ old('account_number', $terakhir?->account_number) }}" required>
                    @error('account_number') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label for="account_name" class="form-label">Nama Pemilik Rekening *</label>
                <input type="text" id="account_name" name="account_name" class="form-control @error('account_name') is-invalid @enderror"
                       value="{{ old('account_name', $terakhir?->account_name) }}" required>
                @error('account_name') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary" @disabled($saldo < \App\Models\Withdrawal::MINIMAL_KOIN)>
                <x-icon name="wallet" /> Ajukan Penarikan
            </button>
        </form>
    </div>

    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border-color);">
            <h2 style="font-size: 1.15rem; margin: 0;">Penjualan Chapter Terbaru</h2>
        </div>
        @forelse($penjualan as $jual)
            <div style="padding: 0.9rem 1.5rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; gap: 1rem;">
                <div>
                    <div style="font-weight: 600; color: #fff;">{{ $jual->title }} — Ch. {{ $jual->chapter_number }}</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $jual->created_at->diffForHumans() }}</div>
                </div>
                <div style="font-weight: 700; color: #4ade80; white-space: nowrap;">+{{ abs($jual->amount) }} Koin</div>
            </div>
        @empty
            <div style="padding: 3rem 1.5rem; text-align: center; color: var(--text-muted);">Belum ada chapter premium Anda yang dibeli pembaca.</div>
        @endforelse
    </div>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border-color);">
        <h2 style="font-size: 1.15rem; margin: 0;">Riwayat Penarikan</h2>
    </div>
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr><th>Tanggal</th><th>Jumlah</th><th>Rekening Tujuan</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($penarikan as $tarik)
                    <tr>
                        <td style="white-space: nowrap;">{{ $tarik->created_at->format('d M Y H:i') }}</td>
                        <td><div style="font-weight: 600; color: #fff;">{{ $rupiah($tarik->rupiah) }}</div><div style="font-size: 0.8rem; color: var(--text-muted);">{{ $tarik->amount }} koin</div></td>
                        <td><div style="color: #fff;">{{ $tarik->bank_name }} · {{ $tarik->account_number }}</div><div style="font-size: 0.8rem; color: var(--text-muted);">a.n. {{ $tarik->account_name }}</div></td>
                        <td><span class="badge {{ $statusLabel[$tarik->status][1] }}">{{ $statusLabel[$tarik->status][0] }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="text-align: center; color: var(--text-muted); padding: 3rem 1.25rem;">Belum pernah mengajukan penarikan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
