<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lembur_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('module', 20);
            $table->unsignedBigInteger('header_id');
            $table->string('department')->nullable();
            $table->string('employee_name')->nullable();
            $table->string('event_type', 20);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->json('changes')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['module', 'header_id']);
            $table->index(['department', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lembur_activity_logs');
    }
};
