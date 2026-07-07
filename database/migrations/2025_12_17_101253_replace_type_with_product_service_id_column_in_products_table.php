<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {

            // Drop type column
            if (Schema::hasColumn('products', 'type')) {
                $table->dropColumn('type');
            }

            // Add product_service_id (no FK)
            $table->unsignedBigInteger('product_service_id')
                  ->nullable()
                  ->after('slug');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

            // Remove product_service_id
            $table->dropColumn('product_service_id');

            // Restore type column
            $table->string('type')->nullable()->after('slug');
        });
    }
};