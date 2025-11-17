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
        Schema::create('so_counters', function (Blueprint $table) {
            $table->id();
            $table->string('prefix', 50)->default('MDC/SO');
            $table->integer('year');
            $table->integer('month');
            $table->integer('last_number')->default(0);
            $table->timestamps();
            $table->softDeletes();

            // Tambahan: agar tidak duplikat per-bulan & per-tahun
            $table->unique(['year', 'month'], 'unique_year_month');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('so_counters');
    }
};
