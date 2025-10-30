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
        Schema::table('lease_contracts', function (Blueprint $table) {

            // Add user_id (admin/sales) and total_amount
            $table->foreignId('user_id')->after('lease_quote_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('total_amount', 12, 2)->after('end_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lease_contracts', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'total_amount']);
        });
    }
};
