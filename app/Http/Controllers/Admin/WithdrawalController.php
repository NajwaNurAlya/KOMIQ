<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WithdrawalController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');
        if (! in_array($status, ['all', 'pending', 'approved', 'rejected'], true)) $status = 'pending';

        return view('admin.withdrawals.index', [
            'withdrawals' => Withdrawal::with('user')
                ->when($status !== 'all', fn ($query) => $query->where('status', $status))
                ->latest()
                ->paginate(20)
                ->withQueryString(),
            'status' => $status,
            'counts' => Withdrawal::selectRaw('status, COUNT(*) AS total')->groupBy('status')->pluck('total', 'status')
                ->put('all', Withdrawal::count()),
        ]);
    }

    public function approve(Withdrawal $withdrawal): RedirectResponse
    {
        return $this->proses($withdrawal, 'approved')
            ? back()->with('success', 'Penarikan ditandai sudah ditransfer.')
            : back()->with('warning', 'Penarikan ini sudah diproses sebelumnya.');
    }

    public function reject(Withdrawal $withdrawal): RedirectResponse
    {
        return $this->proses($withdrawal, 'rejected')
            ? back()->with('success', 'Penarikan ditolak, koin dikembalikan ke saldo pendapatan kreator.')
            : back()->with('warning', 'Penarikan ini sudah diproses sebelumnya.');
    }

    private function proses(Withdrawal $withdrawal, string $status): bool
    {
        return DB::transaction(function () use ($withdrawal, $status) {
            $terkunci = Withdrawal::whereKey($withdrawal->id)->lockForUpdate()->first();

            if ($terkunci->status !== 'pending') {
                return false;
            }

            if ($status === 'rejected') {
                User::whereKey($terkunci->user_id)->increment('earning_balance', $terkunci->amount);
            }

            $terkunci->update(['status' => $status, 'processed_by' => auth()->id(), 'processed_at' => now()]);

            return true;
        });
    }
}
