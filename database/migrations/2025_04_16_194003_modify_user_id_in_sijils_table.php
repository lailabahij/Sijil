<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        if (!Schema::hasColumn('sijils', 'user_id')) {
            Schema::table('sijils', function (Blueprint $table) {
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
            });
        }
    }
public function down()
{
    Schema::table('sijils', function (Blueprint $table) {
        // Revertir les modifications si nécessaire
        $table->unsignedBigInteger('user_id')->nullable(false)->change();
    });
}
};
