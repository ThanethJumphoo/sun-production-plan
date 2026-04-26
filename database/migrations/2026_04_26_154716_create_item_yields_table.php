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
        Schema::create('item_yields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_item_id')->constrained('items')->onDelete('cascade'); // สินค้าต้นทาง เช่น ไก่เป็น หรือ อกล้วน
            $table->foreignId('child_item_id')->constrained('items')->onDelete('cascade'); // สินค้าปลายทาง (Part) เช่น สันใน
            $table->foreignId('process_id')->nullable()->constrained('processes')->onDelete('set null'); // กระบวนการที่ทำ
            $table->decimal('percentage', 5, 2); // เปอร์เซ็นต์ Yield เช่น 4.50
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_yields');
    }
};
