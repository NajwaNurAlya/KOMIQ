<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('earning_balance')->default(0)->after('coin_balance');
        });

        // Pembelian chapter yang terjadi sebelum fitur ini ada ikut dihitung sebagai pendapatan kreator.
        DB::statement('
            UPDATE users SET earning_balance = penjualan.total
            FROM (
                SELECT comics.user_id, SUM(-coin_transactions.amount) AS total
                FROM chapter_access
                JOIN chapters ON chapters.id = chapter_access.chapter_id
                JOIN comics ON comics.id = chapters.comic_id
                JOIN coin_transactions ON coin_transactions.id = chapter_access.coin_transaction_id
                GROUP BY comics.user_id
            ) AS penjualan
            WHERE users.id = penjualan.user_id
        ');
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('earning_balance');
        });
    }
};
