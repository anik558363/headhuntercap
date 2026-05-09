<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('contacts', function (Blueprint $table) {
            if (!Schema::hasColumn('contacts', 'bekash')) {
                $table->string('bekash', 50)->nullable()->after('hotline');
            }
            if (!Schema::hasColumn('contacts', 'nogod')) {
                $table->string('nogod', 50)->nullable()->after('bekash');
            }
        });
    }

    public function down()
    {
        Schema::table('contacts', function (Blueprint $table) {
            if (Schema::hasColumn('contacts', 'nogod')) {
                $table->dropColumn('nogod');
            }
            if (Schema::hasColumn('contacts', 'bekash')) {
                $table->dropColumn('bekash');
            }
        });
    }
};
