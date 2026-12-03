<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0167_diary', function (Blueprint $table) {
            $table->id();
            $table->string('witness_name');
            $table->string('attachment_ref');
            $table->text('diary_note')->nullable();
            $table->date('happened_on')->nullable();
            $table->dateTime('happened_at')->nullable();
            $table->date('follow_up_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0167_diary');
    }
};
