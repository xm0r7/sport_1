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
        Schema::create('coaches', function (Blueprint $table) {
            $table->id();
    
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();
    
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('specialty');
    
            $table->enum('status', ['active', 'inactive'])->default('active');
    
            $table->timestamps();
        });
    }
    

};
