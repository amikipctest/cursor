<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fx_rates', function (Blueprint $table) {
            $table->id();
            $table->date('rate_date');
            $table->string('base', 3);
            $table->string('quote', 3)->default('JPY');
            $table->decimal('rate', 12, 6);
            $table->timestamps();

            $table->unique(['rate_date', 'base', 'quote']);
            $table->index(['base', 'quote', 'rate_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fx_rates');
    }
};
