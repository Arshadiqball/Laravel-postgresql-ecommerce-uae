<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomerFieldsToOrderAndTempOrderProductsTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('order_products', 'customer_notes')) {
            Schema::table('order_products', function (Blueprint $table) {
                $table->text('customer_notes')->nullable()->after('product_id');
            });
        }

        if (!Schema::hasColumn('order_products', 'customer_file')) {
            Schema::table('order_products', function (Blueprint $table) {
                $table->string('customer_file')->nullable()->after('customer_notes');
            });
        }

        // temp_order_products table
        if (!Schema::hasColumn('temp_order_products', 'customer_notes')) {
            Schema::table('temp_order_products', function (Blueprint $table) {
                $table->text('customer_notes')->nullable()->after('product_id');
            });
        }

        if (!Schema::hasColumn('temp_order_products', 'customer_file')) {
            Schema::table('temp_order_products', function (Blueprint $table) {
                $table->string('customer_file')->nullable()->after('customer_notes');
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
         Schema::table('order_products', function (Blueprint $table) {
            $table->dropColumn(['customer_notes', 'customer_file']);
        });

        Schema::table('temp_order_products', function (Blueprint $table) {
            $table->dropColumn(['customer_notes', 'customer_file']);
        });
    }
}
