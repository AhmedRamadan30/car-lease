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
        Schema::create('lease_quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lease_offer_id')->constrained('lease_offers')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('users');
            $table->decimal('monthly_payment', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lease_quotes');
    }
};
