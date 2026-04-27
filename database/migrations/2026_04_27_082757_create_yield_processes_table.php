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
        Schema::create('yield_processes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('yield_part_id')->constrained('yield_parts')->onDelete('cascade');
            $table->integer('process_number');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yield_processes');
    }
};
