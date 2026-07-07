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
        Schema::table('products', function (Blueprint $table) {

            //  Add new columns
            $table->string('type')->nullable()->after('slug');
            $table->decimal('discount', 10, 2)->default(0)->after('price');

            // Rename stock → quantity
            $table->renameColumn('stock', 'quantity');

            // Drop unused columns
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
            $table->dropColumn('sale_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

            //  Remove added columns
            $table->dropColumn('type');
            $table->dropColumn('discount');

            //  Rename quantity → stock
            $table->renameColumn('quantity', 'stock');

            // Restore dropped columns
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->decimal('sale_price', 10, 2)->nullable();
        });
    }
};
