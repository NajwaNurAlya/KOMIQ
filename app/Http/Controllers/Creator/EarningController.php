<?php

namespace App\Http\Controllers\Creator;

use App\Http\Controllers\Controller;
use App\Models\ChapterAccess;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EarningController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('creator.earnings.index', [
            'saldo' => $user->earning_balance,
            'penarikan' => $user->withdrawals()->latest()->get(),
            'penjualan' => ChapterAccess::query()
                ->join('chapters', 'chapters.id', '=', 'chapter_access.chapter_id')
                ->join('comics', 'comics.id', '=', 'chapters.comic_id')
                ->join('coin_transactions', 'coin_transactions.id', '=', 'chapter_access.coin_transaction_id')
                ->where('comics.user_id', $user->id)
                ->latest('chapter_access.created_at')
                ->take(10)
                ->get(['comics.title', 'chapters.chapter_number', 'coin_transactions.amount', 'chapter_access.created_at']),
        ]);
    }

    public function withdraw(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:' . Withdrawal::MINIMAL_KOIN],
            'bank_name' => ['required', 'string', 'max:50'],
            'account_number' => ['required', 'digits_between:5,30'],
            'account_name' => ['required', 'string', 'max:100'],
        ], [
            'amount.min' => 'Minimal penarikan ' . Withdrawal::MINIMAL_KOIN . ' koin.',
            'account_number.digits_between' => 'Nomor rekening hanya berisi angka (5-30 digit).',
        ]);

        $berhasil = DB::transaction(function () use ($request, $data) {
            $user = User::whereKey($request->user()->id)->lockForUpdate()->first();

            if ($user->earning_balance < $data['amount']) {
                return false;
            }

            $user->decrement('earning_balance', $data['amount']);
            $user->withdrawals()->create($data + ['rupiah' => $data['amount'] * Withdrawal::RUPIAH_PER_KOIN]);

            return true;
        });

        return back()->with(...($berhasil
            ? ['success', 'Pengajuan penarikan terkirim. Admin akan mentransfer dana ke rekening Anda.']
            : ['error', 'Saldo pendapatan tidak mencukupi.']));
    }
}
