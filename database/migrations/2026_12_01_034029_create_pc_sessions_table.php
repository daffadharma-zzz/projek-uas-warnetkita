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
    Schema::create('pc_sessions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')
              ->constrained('users')
              ->cascadeOnDelete();
        $table->foreignId('pc_id')
              ->constrained('pcs')
              ->cascadeOnDelete();
        $table->timestamp('started_at');
        $table->timestamp('paused_at')->nullable();
        $table->timestamp('ended_at')->nullable();
        $table->unsignedBigInteger('remaining_seconds');
        $table->string('status')->default('active');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('pc_sessions');
}
};
