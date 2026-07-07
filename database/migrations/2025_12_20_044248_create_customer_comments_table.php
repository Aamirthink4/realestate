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
        Schema::create('customer_comments', function (Blueprint $table) {
            $table->id();

            // Blog reference 
            $table->unsignedBigInteger('blog_id');

            $table->string('name');
            $table->string('email')->nullable();
            $table->text('comment');

            $table->unsignedBigInteger('parent_id')->nullable();

            // Admin approval
            $table->boolean('status')->default(0); // 0=pending, 1=approved

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_comments');
    }
};
