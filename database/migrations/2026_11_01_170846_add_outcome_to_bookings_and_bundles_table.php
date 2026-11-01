<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tour_bundles', function (Blueprint $table) {
            $table->double('cost_per_slot')->nullable()->after('price');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->double('outcome')->default(0)->after('custom_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tour_bundles', function (Blueprint $table) {
            $table->dropColumn(['cost_per_slot']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['outcome']);
        });
    }
};
