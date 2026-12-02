<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('time_offs') && !Schema::hasColumn('time_offs', 'created_by')) {
            Schema::table('time_offs', function (Blueprint $table) {
                $table->unsignedBigInteger('created_by')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('time_offs') && Schema::hasColumn('time_offs', 'created_by')) {
            Schema::table('time_offs', function (Blueprint $table) {
                $table->dropColumn('created_by');
            });
        }
    }
};
