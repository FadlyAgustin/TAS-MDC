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
        Schema::create('sales_order_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_order_id')->constrained('sales_order')->onDelete('cascade');
            $table->foreignId('container_id')->constrained('container')->onDelete('cascade');
            $table->enum('kategori', ['FNB', 'NON-FNB']);
            $table->string('satuan')->nullable();
            $table->string('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_order_item');
    }
};
