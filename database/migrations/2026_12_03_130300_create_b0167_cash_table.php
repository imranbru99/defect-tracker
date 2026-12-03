<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0167_cash', function (Blueprint $table) {
            $table->id();
            $table->string('payer_name');
            $table->date('issued_on')->nullable();
            $table->date('due_on')->nullable();
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->string('reference_code');
            $table->string('currency_code');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0167_cash');
    }
};
