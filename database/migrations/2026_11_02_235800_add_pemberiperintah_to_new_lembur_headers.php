<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['new_lembur', 'new_lemburstaff'] as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'pemberiperintah')) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->string('pemberiperintah')->nullable()->after('created_by');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['new_lembur', 'new_lemburstaff'] as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'pemberiperintah')) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->dropColumn('pemberiperintah');
                });
            }
        }
    }
};
