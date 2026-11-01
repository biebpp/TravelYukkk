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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'theme')) {
                $table->string('theme')->default('light')->after('role');
            }
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->string('contact')->nullable()->change();
            $table->string('native')->nullable()->change();
            $table->date('birth')->nullable()->change();
            $table->string('gender')->nullable()->change();
            $table->string('profile')->nullable()->change();
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->string('contact')->nullable()->change();
            $table->string('profile')->nullable()->change();
            $table->date('birth_date')->nullable()->change();
            $table->string('gender')->nullable()->change();
            $table->string('native')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'theme')) {
                $table->dropColumn('theme');
            }
        });
    }
};
