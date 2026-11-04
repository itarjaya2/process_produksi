<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('new_lembur', function (Blueprint $table) {
            $table->boolean('is_hari_besar')->default(false)->after('tgllembur');
        });

        Schema::table('new_lemburstaff', function (Blueprint $table) {
            $table->boolean('is_hari_besar')->default(false)->after('tgllembur');
        });
    }

    public function down(): void
    {
        Schema::table('new_lemburstaff', function (Blueprint $table) {
            $table->dropColumn('is_hari_besar');
        });

        Schema::table('new_lembur', function (Blueprint $table) {
            $table->dropColumn('is_hari_besar');
        });
    }
};
