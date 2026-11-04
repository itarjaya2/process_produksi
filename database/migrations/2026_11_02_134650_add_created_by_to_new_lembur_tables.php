<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom created_by pada tabel header lembur (non-staff & staff)
     * untuk melacak siapa pembuat pengajuan, sehingga akses pengaju bisa
     * dibatasi hanya pada pengajuan yang dibuatnya sendiri.
     */
    public function up(): void
    {
        foreach (['new_lembur', 'new_lemburstaff'] as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'created_by')) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->unsignedBigInteger('created_by')->nullable()->after('tgllembur');
                });
            }
        }
    }

    /**
     * Kembalikan kondisi awal dengan menghapus kolom created_by.
     */
    public function down(): void
    {
        foreach (['new_lembur', 'new_lemburstaff'] as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'created_by')) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->dropColumn('created_by');
                });
            }
        }
    }
};
