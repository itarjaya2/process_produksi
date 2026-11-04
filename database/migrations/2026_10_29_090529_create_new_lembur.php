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

        // Tabel Header new lembur nonstaff
        Schema::create('new_lembur', function (Blueprint $table) {
            $table->id();
            $table->date('tgllembur')->nullable();
            $table->timestamps();
        });

        // Tabel Header new lembur staff
        Schema::create('new_lemburstaff', function (Blueprint $table) {
            $table->id();
            $table->date('tgllembur')->nullable();
            $table->timestamps();
        });



        // nonstaff lembur details
        Schema::create('new_lembur_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('new_lembur_id')->constrained('new_lembur')->onDelete('cascade');

            
            $table->string('npk', 255)->nullable();
            $table->string('departement', 255)->nullable();
            $table->string('namakaryawan', 255)->nullable();
            $table->string('jabatan', 255)->nullable();

            $table->string('mulai', 255)->nullable();
            $table->string('istirahat', 255)->nullable();
            $table->string('berakhir', 255)->nullable();
            
            $table->string('pekerjaan', 255)->nullable();
            $table->string('keteranganpekerjaan', 255)->nullable();
            $table->string('hasillembur', 255)->nullable();
            $table->string('estimasi', 255)->nullable();

            $table->string('unit', 255)->nullable();
            $table->string('status', 255)->nullable();

            $table->string('note', 255)->nullable();
            $table->timestamps();
        });

        // staff lemburdetails
        Schema::create('new_lemburstaff_details', function (Blueprint $table) {
            $table->id();

           $table->foreignId('new_lemburstaff_id')->constrained('new_lemburstaff')->onDelete('cascade');

           
            $table->string('npk', 255)->nullable();
            $table->string('departement', 255)->nullable();
            $table->string('namakaryawan', 255)->nullable();
            $table->string('jabatan', 255)->nullable();

            $table->string('mulai', 255)->nullable();
            $table->string('istirahat', 255)->nullable();
            $table->string('berakhir', 255)->nullable();
            
           
            $table->string('pekerjaan', 255)->nullable();
            $table->string('keteranganpekerjaan', 255)->nullable();
            $table->string('hasillembur', 255)->nullable();
            $table->string('estimasi', 255)->nullable();

            $table->string('unit', 255)->nullable();
            $table->string('status', 255)->nullable();

            $table->string('note', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('new_lemburstaff_details');
        Schema::dropIfExists('new_lembur_details');
        Schema::dropIfExists('new_lemburstaff');
        Schema::dropIfExists('new_lembur');
    }
};
