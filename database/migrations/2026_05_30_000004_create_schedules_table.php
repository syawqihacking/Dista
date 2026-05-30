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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ship_id')->constrained()->cascadeOnDelete();
            $table->foreignId('route_id')->constrained()->cascadeOnDelete();
            $table->date('departure_date')->index();
            $table->time('departure_time');
            $table->time('arrival_time')->nullable();
            $table->decimal('price_economy', 12, 2)->default(0);
            $table->decimal('price_business', 12, 2)->default(0);
            $table->decimal('price_vip', 12, 2)->default(0);
            $table->unsignedInteger('available_economy')->default(0);
            $table->unsignedInteger('available_business')->default(0);
            $table->unsignedInteger('available_vip')->default(0);
            $table->string('status', 20)->default('aktif')->index();
            $table->timestamps();

            $table->index(['departure_date', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
