<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('time_offs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('karyawan_id')
                ->nullable()
                ->constrained('karyawans')
                ->cascadeOnDelete();

            $table->foreignId('karyawanstaff_id')
                ->nullable()
                ->constrained('karyawanstaffs')
                ->cascadeOnDelete();

            $table->string('status', 255)->nullable();
            $table->string('jenis', 255);
            $table->string('half_day_type', 255)->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_berakhir');
            $table->string('file_bukti')->nullable();
            $table->text('keterangan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('time_offs');
    }
};
