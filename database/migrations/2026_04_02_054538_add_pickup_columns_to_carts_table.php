<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->date('pickup_date')->nullable()->after('updated_at');
            $table->time('pickup_time_estimated')->nullable()->after('pickup_date');
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn('pickup_date');
            $table->dropColumn('pickup_time_estimated');
        });
    }
};
