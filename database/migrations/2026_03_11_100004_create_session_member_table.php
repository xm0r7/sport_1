<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_member', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_session_id')->constrained('training_sessions')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->enum('attended', ['yes', 'no', 'pending'])->default('pending');
            $table->timestamps();

            $table->unique(['training_session_id', 'member_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_member');
    }
};
