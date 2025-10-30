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
        Schema::table('lease_offers', function (Blueprint $table) {
            $table->enum('status', ['available', 'unavailable', 'expired'])
                ->default('available')
                ->after('mileage_limit');
        });

        Schema::table('lease_quotes', function (Blueprint $table) {
            $table->enum('status', ['pending', 'accepted', 'rejected'])
                ->default('pending')
                ->after('monthly_payment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lease_offers', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('lease_quotes', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
