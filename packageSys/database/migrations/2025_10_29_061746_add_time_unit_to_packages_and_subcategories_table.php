<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::table('packages', function (Blueprint $table) {
        $table->string('time_unit')->default('days');
    });

    Schema::table('subcategories', function (Blueprint $table) {
        $table->string('time_unit')->default('days');
    });
}

public function down()
{
    Schema::table('packages', function (Blueprint $table) {
        $table->dropColumn('time_unit');
    });

    Schema::table('subcategories', function (Blueprint $table) {
        $table->dropColumn('time_unit');
    });
}

};
