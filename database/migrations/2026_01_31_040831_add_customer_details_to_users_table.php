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
            // Only add columns if they don't exist
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 20)->nullable()->unique();
            }
            if (!Schema::hasColumn('users', 'home_number')) {
                $table->string('home_number', 50)->nullable();
            }
            if (!Schema::hasColumn('users', 'street_number')) {
                $table->string('street_number', 50)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'phone')) {
                $table->dropColumn('phone');
            }
            if (Schema::hasColumn('users', 'home_number')) {
                $table->dropColumn('home_number');
            }
            if (Schema::hasColumn('users', 'street_number')) {
                $table->dropColumn('street_number');
            }
        });
    }
};
