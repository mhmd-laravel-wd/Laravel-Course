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
        Schema::create('commints', function (Blueprint $table) {
            $table->id();
            $table->longText('text');
            $table->foreignId('post_id')->constrained('posts')->onDelete('cascade');
            // $table->unsignedBigInteger('post_id');
            // one-many
            // one commint
            //many post
            /**
             *
             *       ->commint 1
             * post  ->commint 2
             *       ->commint 3
             */
            $table->timestamps();
            // $table->foreign('post_id')->references('id')->on('posts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commints');
    }
};
