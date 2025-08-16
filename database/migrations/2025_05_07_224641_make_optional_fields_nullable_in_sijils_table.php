<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sijils', function (Blueprint $table) {
            $table->string('receiverName')->nullable()->change();
            $table->text('subjectin')->nullable()->change();
            $table->text('subjectout')->nullable()->change();
            $table->text('subjectresult')->nullable()->change();
            $table->text('notes')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('sijils', function (Blueprint $table) {
            $table->string('receiverName')->nullable(false)->change();
            $table->text('subjectin')->nullable(false)->change();
            $table->text('subjectout')->nullable(false)->change();
            $table->text('subjectresult')->nullable(false)->change();
            $table->text('notes')->nullable(false)->change();
        });
    }
};
