<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['karyawans', 'karyawanstaffs'] as $tableName) {
            if (! Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'dokumen_kontrak')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table): void {
                $table->string('dokumen_kontrak')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['karyawans', 'karyawanstaffs'] as $tableName) {
            if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, 'dokumen_kontrak')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropColumn('dokumen_kontrak');
            });
        }
    }
};
