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

            // Membership Plan (ADD ONLY IF NOT EXISTS)
            if (!Schema::hasColumn('members', 'membership_id')) {
                $table->foreignId('membership_id')
                    ->nullable()
                    ->after('gym_id')
                    ->constrained('memberships')
                    ->nullOnDelete();
            }

            // Member Password
            if (!Schema::hasColumn('members', 'password')) {
                $table->string('password')
                    ->nullable()
                    ->after('email');
            }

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

            // Drop foreign key first
            if (Schema::hasColumn('members', 'membership_id')) {
                $table->dropForeign(['membership_id']);
            }

            $table->dropColumn([
                'membership_id',
                'password',
                'join_date',
                'expiry_date',
            ]);
        });
    }
};