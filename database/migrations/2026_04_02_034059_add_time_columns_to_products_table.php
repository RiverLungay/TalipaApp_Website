<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 
   public function up()
{
    Schema::table('products', function (Blueprint $table) {
        $table->time('time_start')->nullable()->after('product_price'); // choose column after which you want
        $table->time('time_stop')->nullable()->after('time_start');
    });
}

public function down()
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn(['time_start', 'time_stop']);
    });
}

};
