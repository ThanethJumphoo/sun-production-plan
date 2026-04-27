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
        Schema::create('yield_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('yield_process_id')->constrained('yield_processes')->onDelete('cascade');
            $table->string('name');
            $table->decimal('yield_percent', 5, 2)->default(0);
            $table->string('type')->default('main'); // 'main' or 'by-product'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yield_items');
    }
};
