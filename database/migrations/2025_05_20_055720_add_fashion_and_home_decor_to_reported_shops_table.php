<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFashionAndHomeDecorToReportedShopsTable extends Migration
{
    
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('reported_shops', function (Blueprint $table) {
            $table->bigInteger('shop_id')->nullable()->change();
            $table->bigInteger('product_id')->nullable();
            
        });
        Schema::table('report_reasons', function (Blueprint $table) {
            $table->text('reason_type')->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product', function (Blueprint $table) {
            $table->bigInteger('shop_id')->nullable(false)->change();
            $table->bigInteger('product_id')->nullable();
        });
    }
}
