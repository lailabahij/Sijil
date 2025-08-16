<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('films', function (Blueprint $table) {
            $table->id(); //autoincremnet ,integer,primarykey,id
            $table->string("titre");
            $table->string("pays", 20);
            $table->integer("annee")->unsigned()->default(date('Y'));
            $table->time("duree");
            $table->string("genre");
            $table->timestamps();//created_at ,updated_at

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
