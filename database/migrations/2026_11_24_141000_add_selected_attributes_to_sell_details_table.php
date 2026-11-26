<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('sell_details') && !Schema::hasColumn('sell_details', 'selected_attributes')) {
            Schema::table('sell_details', function (Blueprint $table) {
                $table->text('selected_attributes')->nullable()->after('brand_id');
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
        if (Schema::hasTable('sell_details') && Schema::hasColumn('sell_details', 'selected_attributes')) {
            Schema::table('sell_details', function (Blueprint $table) {
                $table->dropColumn('selected_attributes');
            });
        }
    }
};
