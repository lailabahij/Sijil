<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    /**
     * Reverse the migrations.
     */
    public function up()
{
    Schema::table('sijils', function (Blueprint $table) {
        $table->string('custom_id')->nullable()->change();
    });
}

public function down()
{
    Schema::table('sijils', function (Blueprint $table) {
        $table->string('custom_id')->nullable(false)->change();
    });
}

};
