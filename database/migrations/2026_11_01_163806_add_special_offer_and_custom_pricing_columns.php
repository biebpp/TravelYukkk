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
            $table->integer('discount_min_slots')->nullable()->after('slot');
            $table->double('discount_rate')->nullable()->after('discount_min_slots');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->date('date')->nullable()->after('name');
            $table->integer('slots_count')->default(1)->after('date');
            $table->double('discount_amount')->default(0)->after('slots_count');
            $table->double('custom_price')->nullable()->after('discount_amount');
            $table->string('phone')->nullable()->after('custom_price');
            $table->text('notes')->nullable()->after('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tour_bundles', function (Blueprint $table) {
            $table->dropColumn(['discount_min_slots', 'discount_rate']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['date', 'slots_count', 'discount_amount', 'custom_price', 'phone', 'notes']);
        });
    }
};
