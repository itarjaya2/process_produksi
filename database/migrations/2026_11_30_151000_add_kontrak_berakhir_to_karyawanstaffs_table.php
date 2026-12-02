<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('karyawanstaffs') || Schema::hasColumn('karyawanstaffs', 'kontrak_berakhir')) {
            return;
        }

        Schema::table('karyawanstaffs', function (Blueprint $table) {
            $table->date('kontrak_berakhir')->nullable();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('karyawanstaffs') || ! Schema::hasColumn('karyawanstaffs', 'kontrak_berakhir')) {
            return;
        }

        Schema::table('karyawanstaffs', function (Blueprint $table) {
            $table->dropColumn('kontrak_berakhir');
        });
    }
};
