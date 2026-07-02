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
        Schema::table('members', function (Blueprint $table) {

            // Join Date
            if (!Schema::hasColumn('members', 'join_date')) {
                $table->date('join_date')
                    ->nullable()
                    ->after('gender');
            }

            // Expiry Date
            if (!Schema::hasColumn('members', 'expiry_date')) {
                $table->date('expiry_date')
                    ->nullable()
                    ->after('join_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {

            // Drop expiry first (safe order)
            if (Schema::hasColumn('members', 'expiry_date')) {
                $table->dropColumn('expiry_date');
            }

            // Then join_date
            if (Schema::hasColumn('members', 'join_date')) {
                $table->dropColumn('join_date');
            }
        });
    }
};