<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = [
        'training_participants',
        'onboarding_task_karyawan',
        'offboarding_task_karyawan',
        'offboarding_records',
    ];

    public function up(): void
    {
        $this->moveKaryawanIdColumns('karyawanstaff_id');
    }

    public function down(): void
    {
        $this->moveKaryawanIdColumns('updated_at');
    }

    private function moveKaryawanIdColumns(string $afterColumn): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach (self::TABLES as $tableName) {
            if (! Schema::hasTable($tableName)
                || ! Schema::hasColumn($tableName, 'karyawan_id')
                || ! Schema::hasColumn($tableName, $afterColumn)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($afterColumn): void {
                $table->unsignedBigInteger('karyawan_id')
                    ->nullable()
                    ->after($afterColumn)
                    ->change();
            });
        }
    }
};
