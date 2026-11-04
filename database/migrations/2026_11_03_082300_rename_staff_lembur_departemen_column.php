<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            Schema::hasColumn('new_lemburstaff_details', 'departemen')
            && !Schema::hasColumn('new_lemburstaff_details', 'departement')
        ) {
            Schema::table('new_lemburstaff_details', function (Blueprint $table) {
                $table->renameColumn('departemen', 'departement');
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasColumn('new_lemburstaff_details', 'departement')
            && !Schema::hasColumn('new_lemburstaff_details', 'departemen')
        ) {
            Schema::table('new_lemburstaff_details', function (Blueprint $table) {
                $table->renameColumn('departement', 'departemen');
            });
        }
    }
};
