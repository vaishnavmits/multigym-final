<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {

            // ONLY add if column does not exist
            if (!Schema::hasColumn('members', 'membership_id')) {
                $table->foreignId('membership_id')
                    ->nullable()
                    ->after('gym_id');
            }

            if (Schema::hasColumn('members', 'membership_id')) {
                $table->foreign('membership_id')
                    ->references('id')
                    ->on('memberships')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('members', 'join_date')) {
                $table->date('join_date')->nullable();
            }

            if (!Schema::hasColumn('members', 'expiry_date')) {
                $table->date('expiry_date')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {

            if (Schema::hasColumn('members', 'membership_id')) {
                $table->dropColumn('membership_id');
            }

            if (Schema::hasColumn('members', 'join_date')) {
                $table->dropColumn('join_date');
            }

            if (Schema::hasColumn('members', 'expiry_date')) {
                $table->dropColumn('expiry_date');
            }
        });
    }
};