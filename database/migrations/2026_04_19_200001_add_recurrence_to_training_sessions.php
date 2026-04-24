<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('training_sessions', function (Blueprint $table) {
            $table->string('recurrence_pattern', 20)->default('none')->after('status');
            $table->unsignedBigInteger('parent_session_id')->nullable()->after('recurrence_pattern');

            $table->foreign('parent_session_id')
                ->references('id')
                ->on('training_sessions')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('training_sessions', function (Blueprint $table) {
            $table->dropForeign(['parent_session_id']);
            $table->dropColumn(['recurrence_pattern', 'parent_session_id']);
        });
    }
};
