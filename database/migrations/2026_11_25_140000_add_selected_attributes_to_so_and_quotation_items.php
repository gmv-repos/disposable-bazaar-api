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
        if (Schema::hasTable('sales_order_items') && !Schema::hasColumn('sales_order_items', 'selected_attributes')) {
            Schema::table('sales_order_items', function (Blueprint $table) {
                $table->text('selected_attributes')->nullable()->after('quantity');
            });
        }

        if (Schema::hasTable('quotation_items') && !Schema::hasColumn('quotation_items', 'selected_attributes')) {
            Schema::table('quotation_items', function (Blueprint $table) {
                $table->text('selected_attributes')->nullable()->after('total');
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
        if (Schema::hasTable('sales_order_items') && Schema::hasColumn('sales_order_items', 'selected_attributes')) {
            Schema::table('sales_order_items', function (Blueprint $table) {
                $table->dropColumn('selected_attributes');
            });
        }

        if (Schema::hasTable('quotation_items') && Schema::hasColumn('quotation_items', 'selected_attributes')) {
            Schema::table('quotation_items', function (Blueprint $table) {
                $table->dropColumn('selected_attributes');
            });
        }
    }
};
