<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offboarding_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_task');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('offboarding_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawanstaff_id')
                ->unique()
                ->constrained('karyawanstaffs')
                ->cascadeOnDelete();
            $table->date('tanggal_pengajuan');
            $table->date('tanggal_kerja_terakhir');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('offboarding_task_karyawan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offboarding_task_id')
                ->constrained('offboarding_tasks')
                ->cascadeOnDelete();
            $table->foreignId('karyawanstaff_id')
                ->constrained('karyawanstaffs')
                ->cascadeOnDelete();
            $table->string('status')->default('belum selesai');
            $table->timestamps();

            $table->unique(
                ['offboarding_task_id', 'karyawanstaff_id'],
                'obtk_task_staff_unique'
            );
        });

        $timestamp = now();
        DB::table('offboarding_tasks')->insert(array_map(
            fn (string $namaTask) => [
                'nama_task' => $namaTask,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'Serah terima pekerjaan dan dokumen',
                'Pengembalian aset perusahaan',
                'Penutupan akses dan akun kerja',
                'Penyelesaian kasbon, pinjaman, atau klaim',
                'Exit interview',
                'Pemeriksaan administrasi dan hak akhir',
            ]
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('offboarding_task_karyawan');
        Schema::dropIfExists('offboarding_records');
        Schema::dropIfExists('offboarding_tasks');
    }
};
