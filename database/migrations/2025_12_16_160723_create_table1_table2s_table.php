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
        Schema::create('table1_table2s', function (Blueprint $table) {
            $table->id();
            $table->foreignId('table1_id')->constrained('table1s')->onDelete('cascade');

            $table->foreignId('table2_id')->constrained('table2s')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table1_table2s');
    }
};
