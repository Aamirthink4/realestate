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
        Schema::create('customers', function (Blueprint $table) {
           $table->id();

            // Basic info
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();

            // Optional profile image
            $table->string('image')->nullable();

            // Status
            $table->boolean('status')->default(1); // 1=active, 0=inactive

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
