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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // รหัสสินค้า เช่น P-001
            $table->string('name'); // ชื่อสินค้า เช่น สันในไก่
            $table->string('type')->default('part'); // ประเภท เช่น raw_material, part, finished_product
            $table->string('unit')->default('kg'); // หน่วย เช่น kg, birds
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
