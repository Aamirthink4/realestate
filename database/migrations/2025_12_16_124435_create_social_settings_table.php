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
        Schema::create('social_settings', function (Blueprint $table) {
            $table->id();

            $table->string('facebook')->nullable();
            $table->boolean('facebook_status')->default(false);

            $table->string('instagram')->nullable();
            $table->boolean('instagram_status')->default(false);

            $table->string('twitter')->nullable();
            $table->boolean('twitter_status')->default(false);

            $table->string('youtube')->nullable();
            $table->boolean('youtube_status')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_settings');
    }
};
