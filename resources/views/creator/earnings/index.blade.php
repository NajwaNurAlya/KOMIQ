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
<div class="mb-8">
    <a href="{{ route('creator.comics.index') }}" class="text-[var(--text-muted)] text-[0.875rem]">← Kembali ke Komik Saya</a>
    <h1 class="text-[2rem] mt-2">Pendapatan</h1>
    <p class="text-[var(--text-secondary)] mt-1">
        Setiap chapter premium yang dibeli pembaca menambah saldo pendapatan Anda. Tarik saldo ke rekening bank atau e-wallet kapan saja.
    </p>
</div>

<div class="grid gap-4 sm:grid-cols-3 mb-6">
    <div class="card py-5 px-6">
        <div class="text-[0.8rem] text-[var(--text-muted)]">Saldo Pendapatan</div>
        <div class="text-[1.75rem] font-bold text-white"><x-icon name="coins" /> {{ number_format($saldo, 0, ',', '.') }} Koin</div>
    </div>
    <div class="card py-5 px-6">
        <div class="text-[0.8rem] text-[var(--text-muted)]">Setara Uang</div>
        <div class="text-[1.75rem] font-bold text-white">{{ $rupiah($saldo * \App\Models\Withdrawal::RUPIAH_PER_KOIN) }}</div>
    </div>
    <div class="card py-5 px-6">
        <div class="text-[0.8rem] text-[var(--text-muted)]">Sedang Diproses Admin</div>
        <div class="text-[1.75rem] font-bold text-white">{{ number_format($penarikan->where('status', 'pending')->sum('amount'), 0, ',', '.') }} Koin</div>
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-2 mb-6">
    <div class="card">
        <h2 class="text-[1.15rem] mb-1">Tarik Pendapatan</h2>
        <p class="text-[0.85rem] text-[var(--text-muted)] mb-5">
            1 koin = {{ $rupiah(\App\Models\Withdrawal::RUPIAH_PER_KOIN) }} · minimal {{ \App\Models\Withdrawal::MINIMAL_KOIN }} koin. Dana ditransfer admin setelah pengajuan diverifikasi.
        </p>

        <form action="{{ route('creator.earnings.withdraw') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <div class="form-group mb-0">
                <label for="amount" class="form-label">Jumlah Koin *</label>
                <input type="number" id="amount" name="amount" class="form-control @error('amount') is-invalid @enderror"
                       min="{{ \App\Models\Withdrawal::MINIMAL_KOIN }}" max="{{ max($saldo, \App\Models\Withdrawal::MINIMAL_KOIN) }}" value="{{ old('amount', $saldo) }}" required>
                @error('amount') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="form-group mb-0">
                    <label for="bank_name" class="form-label">Bank / E-Wallet *</label>
                    <input type="text" id="bank_name" name="bank_name" class="form-control @error('bank_name') is-invalid @enderror"
                           placeholder="BCA, BRI, Mandiri, DANA..." value="{{ old('bank_name', $terakhir?->bank_name) }}" required>
                    @error('bank_name') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group mb-0">
                    <label for="account_number" class="form-label">Nomor Rekening *</label>
                    <input type="text" id="account_number" name="account_number" inputmode="numeric" class="form-control @error('account_number') is-invalid @enderror"
                           value="{{ old('account_number', $terakhir?->account_number) }}" required>
                    @error('account_number') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-group mb-0">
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

    <div class="card p-0 overflow-hidden">
        <div class="py-5 px-6 border-b border-b-[var(--border-color)]">
            <h2 class="text-[1.15rem] m-0">Penjualan Chapter Terbaru</h2>
        </div>
        @forelse($penjualan as $jual)
            <div class="py-[0.9rem] px-6 border-b border-b-[var(--border-color)] flex justify-between gap-4">
                <div>
                    <div class="font-semibold text-white">{{ $jual->title }} — Ch. {{ $jual->chapter_number }}</div>
                    <div class="text-[0.8rem] text-[var(--text-muted)]">{{ $jual->created_at->diffForHumans() }}</div>
                </div>
                <div class="font-bold text-green-400 whitespace-nowrap">+{{ abs($jual->amount) }} Koin</div>
            </div>
        @empty
            <div class="py-12 px-6 text-center text-[var(--text-muted)]">Belum ada chapter premium Anda yang dibeli pembaca.</div>
        @endforelse
    </div>
</div>

<div class="card p-0 overflow-hidden">
    <div class="py-5 px-6 border-b border-b-[var(--border-color)]">
        <h2 class="text-[1.15rem] m-0">Riwayat Penarikan</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="table">
            <thead>
                <tr><th>Tanggal</th><th>Jumlah</th><th>Rekening Tujuan</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($penarikan as $tarik)
                    <tr>
                        <td class="whitespace-nowrap">{{ $tarik->created_at->format('d M Y H:i') }}</td>
                        <td><div class="font-semibold text-white">{{ $rupiah($tarik->rupiah) }}</div><div class="text-[0.8rem] text-[var(--text-muted)]">{{ $tarik->amount }} koin</div></td>
                        <td><div class="text-white">{{ $tarik->bank_name }} · {{ $tarik->account_number }}</div><div class="text-[0.8rem] text-[var(--text-muted)]">a.n. {{ $tarik->account_name }}</div></td>
                        <td><span class="badge {{ $statusLabel[$tarik->status][1] }}">{{ $statusLabel[$tarik->status][0] }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-[var(--text-muted)] !py-12 !px-5">Belum pernah mengajukan penarikan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
