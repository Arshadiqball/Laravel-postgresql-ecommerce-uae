<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCouponCodeToTempOrdersTable extends Migration
{
      
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('temp_orders', 'coupon_code')) {
            Schema::table('temp_orders', function (Blueprint $table) {
                $table->boolean('coupon_code')->default(0)->after('order_status');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temp_orders', function (Blueprint $table) {
            $table->dropColumn('coupon_code');
        });
    }
}
