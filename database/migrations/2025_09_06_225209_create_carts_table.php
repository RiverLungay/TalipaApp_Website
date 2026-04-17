<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            // Drop snapshot columns that are no longer needed
            $table->dropColumn([
                'product_name',
                'product_price',
                'product_unit',
                'product_description',
                'latitude',
                'longitude'
            ]);

            // Make sure foreign keys exist
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('store_id')->references('id')->on('stores')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            // Add back the dropped columns in case of rollback
            $table->string('product_name');
            $table->decimal('product_price', 10, 2);
            $table->string('product_unit')->nullable();
            $table->text('product_description')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Drop foreign key constraints if needed
            $table->dropForeign(['user_id']);
            $table->dropForeign(['product_id']);
            $table->dropForeign(['store_id']);
        });
    }
};
