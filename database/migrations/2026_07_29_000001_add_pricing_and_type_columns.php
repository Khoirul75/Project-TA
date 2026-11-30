<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('cost_price', 12, 0)->default(0)->after('price');
        });

        Schema::table('stock_ins', function (Blueprint $table) {
            $table->decimal('unit_cost', 12, 0)->default(0)->after('quantity');
            $table->decimal('total_cost', 12, 0)->default(0)->after('unit_cost');
        });

        Schema::table('stock_outs', function (Blueprint $table) {
            $table->string('type', 20)->default('sale')->after('product_id'); // sale, damage, gift, adjustment
            $table->decimal('unit_price', 12, 0)->default(0)->after('quantity');
            $table->decimal('unit_cost', 12, 0)->default(0)->after('unit_price');
            $table->decimal('total_price', 12, 0)->default(0)->after('unit_cost');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('cost_price');
        });

        Schema::table('stock_ins', function (Blueprint $table) {
            $table->dropColumn(['unit_cost', 'total_cost']);
        });

        Schema::table('stock_outs', function (Blueprint $table) {
            $table->dropColumn(['type', 'unit_price', 'unit_cost', 'total_price']);
        });
    }
};
