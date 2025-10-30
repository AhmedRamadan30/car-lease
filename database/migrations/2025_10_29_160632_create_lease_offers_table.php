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
        Schema::create('lease_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users');
            $table->integer('term_months');
            $table->decimal('apr', 5, 2);
            $table->decimal('down_payment', 12, 2);
            $table->decimal('acquisition_fee', 12, 2)->default(0);
            $table->decimal('residual_value', 12, 2);
            $table->unsignedInteger('mileage_limit')->default(15000);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lease_offers');
    }
};
