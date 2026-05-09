<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('order_details', function (Blueprint $table) {
            if (!Schema::hasColumn('order_details', 'product_size_id')) {
                $table->unsignedInteger('product_size_id')->nullable()->after('product_id');
            }
            if (!Schema::hasColumn('order_details', 'product_color_id')) {
                $table->unsignedInteger('product_color_id')->nullable()->after('product_size_id');
            }
        });
    }

    public function down()
    {
        Schema::table('order_details', function (Blueprint $table) {
            if (Schema::hasColumn('order_details', 'product_size_id')) {
                $table->dropColumn('product_size_id');
            }
            if (Schema::hasColumn('order_details', 'product_color_id')) {
                $table->dropColumn('product_color_id');
            }
        });
    }
};
