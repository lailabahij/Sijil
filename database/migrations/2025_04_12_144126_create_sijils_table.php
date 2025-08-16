<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Sijil;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        Schema::create('sijils', function (Blueprint $table) {
            $table->id();
            $table->string('custom_id');
            $table->date('datemessage');
            $table->date('daterecieve');
            $table->string('messagenumber');
            $table->string('sendrName');
            $table->string('subjectin');
            $table->date('datesent');
            $table->string('receiverName');
            $table->string('subjectout');
            $table->string('subjectresult');
            $table->text('notes');
            $table->string('status');
            $table->timestamps();
        });
        Sijil::truncate();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sijils');

    }
};
