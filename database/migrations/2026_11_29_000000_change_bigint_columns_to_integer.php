<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $kolom = [
        'users' => ['id'],
        'genres' => ['id'],
        'comics' => ['id', 'user_id'],
        'comic_genre' => ['comic_id', 'genre_id'],
        'chapters' => ['id', 'comic_id', 'reviewed_by'],
        'comments' => ['id', 'user_id', 'chapter_id', 'reviewed_by'],
        'coin_transactions' => ['id', 'user_id'],
        'chapter_access' => ['id', 'user_id', 'chapter_id', 'coin_transaction_id'],
        'comment_reports' => ['id', 'comment_id', 'reporter_id', 'reviewed_by'],
    ];

    public function up(): void
    {
        $this->ubahTipe('integer');
    }

    public function down(): void
    {
        $this->ubahTipe('bigint');
    }

    private function ubahTipe(string $tipe): void
    {
        foreach ($this->kolom as $tabel => $daftarKolom) {
            foreach ($daftarKolom as $kolom) {
                DB::statement("ALTER TABLE {$tabel} ALTER COLUMN {$kolom} TYPE {$tipe}");
            }

            if (in_array('id', $daftarKolom, true)) {
                DB::statement("ALTER SEQUENCE {$tabel}_id_seq AS {$tipe}");
            }
        }
    }
};
