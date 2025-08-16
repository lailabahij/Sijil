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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->date('datemessage')->nullable();
            $table->date('daterecieve')->nullable();
            $table->string('messagenumber', 50)->nullable();
            $table->string('sendrName', 255)->nullable();
            $table->text('subjectin')->nullable();
            $table->date('datesent')->nullable();
            $table->string('receiverName', 255)->nullable();
            $table->text('subjectout')->nullable();
            $table->text('subjectresult')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'completed'])->default('pending');
            $table->timestamps();

            // Indexes
            $table->index('messagenumber');
            $table->index('sendrName');
            $table->index('status');
            $table->index(['datemessage', 'daterecieve', 'datesent']);
        });
    }

    /**
     * Annule la migration.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('messages');
    }

};
