<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('login_attempts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('email');
            $table->string('ip_address', 45);
            $table->enum('status', ['success', 'failed', 'locked'])->default('failed');
            $table->string('user_agent')->nullable();
            $table->timestamp('attempted_at');

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['email', 'attempted_at']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('login_attempts');
    }
};
