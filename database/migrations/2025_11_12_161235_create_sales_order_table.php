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
        Schema::create('sales_order', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenant')->onDelete('cascade');
            $table->string('so_number')->unique();
            $table->date('date');
            $table->string('lokasi')->nullable();
            $table->string('brand');
            $table->string('pic_name');
            $table->string('phone')->nullable();
            $table->time('delivery_time')->nullable();
            $table->integer('total_container');
            $table->decimal('total_harga', 12, 2);
            $table->string('status')->default('Draft');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_order');
    }
};
