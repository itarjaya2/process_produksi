<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('karyawans') && ! Schema::hasColumn('karyawans', 'kontrak_berakhir')) {
            Schema::table('karyawans', function (Blueprint $table): void {
                $table->date('kontrak_berakhir')->nullable();
            });
        }

        $this->addEmployeeRelation('training_participants', 'training_id', 'training_participants_training_id_karyawan_id_unique');
        $this->addEmployeeRelation('onboarding_task_karyawan', 'onboarding_task_id', 'onboarding_task_karyawan_task_karyawan_unique');
        $this->addEmployeeRelation('offboarding_task_karyawan', 'offboarding_task_id', 'offboarding_task_karyawan_task_karyawan_unique');

        if (Schema::hasTable('offboarding_records') && ! Schema::hasColumn('offboarding_records', 'karyawan_id')) {
            Schema::table('offboarding_records', function (Blueprint $table): void {
                $table->dropForeign(['karyawanstaff_id']);
                $table->unsignedBigInteger('karyawanstaff_id')->nullable()->change();
                $table->foreign('karyawanstaff_id')
                    ->references('id')
                    ->on('karyawanstaffs')
                    ->cascadeOnDelete();
                $table->foreignId('karyawan_id')
                    ->nullable()
                    ->after('karyawanstaff_id')
                    ->unique()
                    ->constrained('karyawans')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach ([
            'training_participants',
            'onboarding_task_karyawan',
            'offboarding_task_karyawan',
            'offboarding_records',
        ] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'karyawan_id')
                && DB::table($tableName)->whereNotNull('karyawan_id')->exists()) {
                throw new RuntimeException("Cannot roll back {$tableName} while non-staff workflow records exist.");
            }
        }

        $this->removeEmployeeRelation('training_participants', 'training_id', 'training_participants_training_id_karyawan_id_unique');
        $this->removeEmployeeRelation('onboarding_task_karyawan', 'onboarding_task_id', 'onboarding_task_karyawan_task_karyawan_unique');
        $this->removeEmployeeRelation('offboarding_task_karyawan', 'offboarding_task_id', 'offboarding_task_karyawan_task_karyawan_unique');

        if (Schema::hasTable('offboarding_records') && Schema::hasColumn('offboarding_records', 'karyawan_id')) {
            Schema::table('offboarding_records', function (Blueprint $table): void {
                $table->dropForeign(['karyawan_id']);
                $table->dropUnique(['karyawan_id']);
                $table->dropColumn('karyawan_id');
                $table->dropForeign(['karyawanstaff_id']);
                $table->unsignedBigInteger('karyawanstaff_id')->nullable(false)->change();
                $table->foreign('karyawanstaff_id')
                    ->references('id')
                    ->on('karyawanstaffs')
                    ->cascadeOnDelete();
            });
        }

        if (Schema::hasTable('karyawans') && Schema::hasColumn('karyawans', 'kontrak_berakhir')) {
            Schema::table('karyawans', function (Blueprint $table): void {
                $table->dropColumn('kontrak_berakhir');
            });
        }
    }

    private function addEmployeeRelation(string $tableName, string $parentColumn, string $uniqueIndex): void
    {
        if (! Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'karyawan_id')) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($parentColumn, $uniqueIndex): void {
            $table->dropForeign(['karyawanstaff_id']);
            $table->unsignedBigInteger('karyawanstaff_id')->nullable()->change();
            $table->foreign('karyawanstaff_id')
                ->references('id')
                ->on('karyawanstaffs')
                ->cascadeOnDelete();
            $table->foreignId('karyawan_id')
                ->nullable()
                ->after('karyawanstaff_id')
                ->constrained('karyawans')
                ->cascadeOnDelete();
            $table->unique([$parentColumn, 'karyawan_id'], $uniqueIndex);
        });
    }

    private function removeEmployeeRelation(string $tableName, string $parentColumn, string $uniqueIndex): void
    {
        if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, 'karyawan_id')) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($uniqueIndex): void {
            $table->dropUnique($uniqueIndex);
            $table->dropForeign(['karyawan_id']);
            $table->dropColumn('karyawan_id');
            $table->dropForeign(['karyawanstaff_id']);
            $table->unsignedBigInteger('karyawanstaff_id')->nullable(false)->change();
            $table->foreign('karyawanstaff_id')
                ->references('id')
                ->on('karyawanstaffs')
                ->cascadeOnDelete();
        });
    }
};
