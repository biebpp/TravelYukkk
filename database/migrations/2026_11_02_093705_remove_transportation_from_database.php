<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('tour_bundles', 'transportation_id')) {
            Schema::table('tour_bundles', function (Blueprint $table) {
                $table->dropForeign(['transportation_id']);
                $table->dropColumn('transportation_id');
            });
        }

        Schema::dropIfExists('transportations');
    }

    public function down(): void
    {
        if (!Schema::hasTable('transportations')) {
            Schema::create('transportations', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('type');
                $table->string('serial_number');
                $table->string('brand');
                $table->string('variant');
                $table->timestamps();
            });
        }

        if (!Schema::hasColumn('tour_bundles', 'transportation_id')) {
            Schema::table('tour_bundles', function (Blueprint $table) {
                $table->foreignId('transportation_id')->nullable()->constrained('transportations')->onDelete('cascade');
            });
        }
    }
};
